<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Проверка ClientConfig 2.5.0: глобальные и три контекста без Manager Save.
 * EN: Real ClientConfig 2.5.0 global and three-context readback without Manager Save.
 */
/**
 * Source of the upstream ClientConfig addon is provisioned into this disposable
 * MODX fixture by GitHub CI. DB tables are created through the MODX xPDO
 * manager, never raw SQL or on any installed/production site.
 */
if (PHP_SAPI !== 'cli' || getenv('MODXMCP_DISPOSABLE_CI') !== '1'
    || strpos((string)getenv('MODX_CONFIG_CORE'),'/home/runner/') !== 0
    || !is_file((string)getenv('MODX_CONFIG_CORE'))
    || strpos((string)getenv('RUNNER_TEMP'),'/home/runner/') !== 0) {
    fwrite(STDERR,"Refusing ClientConfig addon E2E outside disposable CI.\n");
    exit(3);
}
require_once getenv('MODX_CONFIG_CORE');
$is2=!is_file(MODX_CORE_PATH.'src/Revolution/modX.php');
if($is2) {
    require_once MODX_CORE_PATH.'model/modx/modx.class.php';
    $modx=new modX();
} else {
    require_once MODX_CORE_PATH.'vendor/autoload.php';
    $modx=\MODX\Revolution\modX::getInstance();
}
$modx->initialize('mgr');
$modx->setOption('modxmcp.disabled_groups','');
$modx->setOption('clientconfig.context_aware',true);
$modx->setOption('clientconfig.clear_cache',false);
$path=MODX_CORE_PATH.'components/clientconfig/model/';
if(!is_file($path.'clientconfig/clientconfig.class.php')) {
    throw new RuntimeException('Pinned ClientConfig model source absent');
}
if(!$modx->addPackage('clientconfig',$path)) {
    throw new RuntimeException('ClientConfig xPDO package cannot be loaded');
}
$manager=$modx->getManager();
foreach(array('cgSetting','cgContextValue') as $class) {
    if(!$manager->createObjectContainer($class)) {
        throw new RuntimeException('Cannot prepare disposable addon model '.$class);
    }
}
require_once $path.'clientconfig/clientconfig.class.php';
require_once MODX_CORE_PATH.'components/modxmcp/model/modxmcp.class.php';
$client=new ClientConfig($modx);
$api=new modxMCP($modx);
$uid=bin2hex(random_bytes(5));
$key='cicache'.$uid;
$other='cictx'.$uid;
$createdContext=false;
$createdSetting=false;
$checks=0;
function clientConfigLiveCheck($ok,$label) {
    global $checks;
    if(!$ok) throw new RuntimeException('CLIENTCONFIG_ADDON_E2E_FAILED: '.$label);
    $checks++;
}
function clientConfigLiveRpc($action,array $data=array()) {
    global $modx,$api;
    $modx->setOption('modxmcp.disabled_groups','');
    $modx->setOption('clientconfig.context_aware',true);
    $modx->setOption('clientconfig.clear_cache',false);
    return $api->processRequest($action,'',$data);
}
function clientConfigLiveValue($context,$key) {
    global $client,$modx;
    $modx->setOption('clientconfig.context_aware',true);
    $options=$client->getSettings($context);
    return array_key_exists($key,$options)?$options[$key]:null;
}

function invalidPayloadState($key) {
    global $modx;
    $row=$modx->getObject('cgSetting',array('key'=>$key),false);
    if(!$row)return null;
    $values=array();
    foreach($modx->getCollection('cgContextValue',array('setting'=>(int)$row->get('id')),false) as $v) {
        $values[$v->get('context')]=$v->get('value');
    }
    ksort($values);
    return array('value'=>$row->get('value'),'contexts'=>$values);
}
function rejectInvalidPayload($action,$request) {
    try { clientConfigLiveRpc($action,$request); }
    catch(ModxMCPClientException $e) { return true; }
    return false;
}
$baseline=getenv('VARIANT')==='baseline';
$invalid=array(
    'not_map'=>'invalid',
    'nested_value'=>array('web'=>'should_not_write','mgr'=>array('bad')),
    'empty_key'=>array('web'=>'should_not_write',''=>'bad'),
    'numeric_key'=>array('web'=>'should_not_write',0=>'bad'),
);
$defects=array();
foreach($invalid as $label=>$payload) {
    $fixture=$key.$label;
    try {
        $denied=rejectInvalidPayload('clientconfig_create_setting',array(
            'key'=>$fixture,'label'=>$fixture,'xtype'=>'textfield',
            'value'=>'should_not_write','context_values'=>$payload
        ));
        $unchanged=invalidPayloadState($fixture)===null;
        if(!$denied || !$unchanged)$defects[]='create_'.$label;
        if(!$baseline)clientConfigLiveCheck($denied && $unchanged,'invalid create '.$label.' leaves no row');
    } finally {
        if(invalidPayloadState($fixture)!==null)clientConfigLiveRpc('clientconfig_delete_setting',array('key'=>$fixture));
    }
    try {
        clientConfigLiveRpc('clientconfig_create_setting',array(
            'key'=>$fixture,'label'=>$fixture,'xtype'=>'textfield','value'=>'original',
            'context_values'=>array('web'=>'original_web','mgr'=>'original_mgr')
        ));
        $before=invalidPayloadState($fixture);
        clientConfigLiveCheck($before===array('value'=>'original','contexts'=>array(
            'mgr'=>'original_mgr','web'=>'original_web'
        )),'initial row and overrides');
        $denied=rejectInvalidPayload('clientconfig_update_setting',array(
            'key'=>$fixture,'value'=>'should_not_write','context_values'=>$payload
        ));
        $unchanged=invalidPayloadState($fixture)===$before;
        if(!$denied || !$unchanged)$defects[]='update_'.$label;
        if(!$baseline)clientConfigLiveCheck($denied && $unchanged,'invalid update '.$label.' leaves both levels unchanged');
    } finally {
        if(invalidPayloadState($fixture)!==null)clientConfigLiveRpc('clientconfig_delete_setting',array('key'=>$fixture));
    }
}
if($baseline) {
    clientConfigLiveCheck(in_array('create_not_map',$defects,true) && in_array('update_not_map',$defects,true),
        'baseline must demonstrate late rejection after parent write');
    echo 'CLIENTCONFIG_PARTIAL_BASELINE_REPRODUCED '.implode(',',$defects).PHP_EOL;
} else {
    clientConfigLiveCheck(count($defects)===0,'no invalid payload writes');
    try {
        clientConfigLiveRpc('clientconfig_create_setting',array(
            'key'=>$key,'label'=>$key,'xtype'=>'textfield','value'=>'global',
            'context_values'=>array('web'=>'0','mgr'=>'')
        ));
        $before=invalidPayloadState($key);
        clientConfigLiveCheck($before===array('value'=>'global','contexts'=>array('mgr'=>'','web'=>'0')),'valid zero and empty values');
        clientConfigLiveRpc('clientconfig_update_setting',array(
            'key'=>$key,'value'=>'new','context_values'=>array('web'=>null,'mgr'=>42)
        ));
        clientConfigLiveCheck(invalidPayloadState($key)===array('value'=>'new','contexts'=>array('mgr'=>'42')),'null removal and scalar conversion');
        clientConfigLiveCheck(clientConfigLiveValue('web',$key)==='new','addon fallback after removal');
    } finally {
        if(invalidPayloadState($key)!==null)clientConfigLiveRpc('clientconfig_delete_setting',array('key'=>$key));
    }
    echo 'CLIENTCONFIG_PREVALIDATION_E2E_OK platform='.($is2?'modx2':'modx3').' checks='.$checks.PHP_EOL;
}
