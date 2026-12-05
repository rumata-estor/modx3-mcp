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


$baseline=getenv('VARIANT')==='baseline';
$defects=0;
function expectSecretField($actual,$raw,$secret,$label) {
    global $baseline,$defects;
    clientConfigLiveCheck($actual!==null,$label.' present');
    $expected=$secret?'[REDACTED]':$raw;
    if($actual!==$expected) {
        if($baseline&&$secret&&$actual===$raw){$defects++;return;}
        throw new RuntimeException('SECRET_FIELD_MISMATCH '.$label);
    }
}
function checkAddonRow($row,$payload,$secret,$label) {
    foreach(array('value','default') as $f)expectSecretField($row[$f]??null,$payload[$f],$secret,$label.' '.$f);
    foreach($payload['context_values'] as $ctx=>$v)expectSecretField($row['context_values'][$ctx]??null,$v,$secret,$label.' '.$ctx);
}
$ctxClass=$is2?'modContextSetting':'MODX\\Revolution\\modContextSetting';
foreach(array('modular','legacy') as $mode) {
    $api=new modxMCP($modx);
    $rp=new ReflectionProperty('modxMCP','modularRuntime');
    $rp->setAccessible(true);
    clientConfigLiveCheck($rp->getValue($api)!==null,'modular runtime available');
    if($mode==='legacy')$rp->setValue($api,null);
    foreach(array(true,false) as $secret) {
        $key='ci_'.$uid.'_'.$mode.($secret?'_api_token':'_contact_phone');
        $value='CI_ONLY_'.bin2hex(random_bytes(6));
        $p=array('context_key'=>'web','key'=>$key,'value'=>$value,'xtype'=>'textfield');
        $created=false;
        try {
            $row=clientConfigLiveRpc('create_context_setting',$p);
            $created=true;
            if(array_key_exists('value',$row))expectSecretField($row['value'],$value,$secret,$mode.' ctx create');
            $p['value']='CI_UPDATED_'.bin2hex(random_bytes(6));
            $row=clientConfigLiveRpc('update_context_setting',$p);
            if(array_key_exists('value',$row))expectSecretField($row['value'],$p['value'],$secret,$mode.' ctx update');
            $row=clientConfigLiveRpc('get_context_setting',$p);
            expectSecretField($row['value']??null,$p['value'],$secret,$mode.' ctx get');
            $list=clientConfigLiveRpc('list_context_settings',array('context_key'=>'web','limit'=>500));
            $seen=null;
            foreach($list['results'] as $r)if(($r['key']??null)===$key)$seen=$r;
            expectSecretField($seen['value']??null,$p['value'],$secret,$mode.' ctx list');
            $db=$modx->getObject($ctxClass,array('context_key'=>'web','key'=>$key),false);
            clientConfigLiveCheck($db&&$db->get('value')===$p['value'],'context DB unchanged');
        } finally {
            if($created)clientConfigLiveRpc('delete_context_setting',array('context_key'=>'web','key'=>$key));
        }
        $payload=array('key'=>$key,'label'=>$key,'xtype'=>'textfield',
            'value'=>$value,'default'=>'CI_DEFAULT','context_values'=>array('web'=>'CI_WEB','mgr'=>'CI_MGR'));
        $created=false;
        try {
            $row=clientConfigLiveRpc('clientconfig_create_setting',$payload);
            $created=true;
            checkAddonRow($row,$payload,$secret,$mode.' addon create');
            $payload['value']='CI_UPDATED';
            $row=clientConfigLiveRpc('clientconfig_update_setting',$payload);
            checkAddonRow($row,$payload,$secret,$mode.' addon update');
            $row=clientConfigLiveRpc('clientconfig_get_setting',array('key'=>$key));
            checkAddonRow($row,$payload,$secret,$mode.' addon get');
            $list=clientConfigLiveRpc('clientconfig_list_settings',array('query'=>$key));
            $seen=null;
            foreach($list['results'] as $r)if(($r['key']??null)===$key)$seen=$r;
            checkAddonRow($seen??array(),$payload,$secret,$mode.' addon list');
            $db=$modx->getObject('cgSetting',array('key'=>$key),false);
            clientConfigLiveCheck($db&&$db->get('value')===$payload['value']&&$db->get('default')===$payload['default'],'addon DB unchanged');
            foreach($payload['context_values'] as $ctx=>$v){
                $raw=$modx->getObject('cgContextValue',array('setting'=>(int)$db->get('id'),'context'=>$ctx),false);
                clientConfigLiveCheck($raw&&$raw->get('value')===$v,'addon context DB unchanged');
            }
        }finally{
            if($created)clientConfigLiveRpc('clientconfig_delete_setting',array('key'=>$key));
        }
    }
}
if($baseline){
    clientConfigLiveCheck($defects>=36,'baseline credential exposures reproduced');
    echo 'CONTEXT_ADDON_SECRET_BASELINE_REPRODUCED cases='.$defects.PHP_EOL;
}else{
    clientConfigLiveCheck($defects===0,'no tested disclosure');
    echo 'CONTEXT_ADDON_SECRET_READBACK_OK platform='.($is2?'modx2':'modx3').' checks='.$checks.PHP_EOL;
}
