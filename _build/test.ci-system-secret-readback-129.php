<?php
// Only synthetic credentials on disposable runners. Never print values.
$config=(string)getenv('MODX_CONFIG_CORE');
$temp=(string)getenv('RUNNER_TEMP');
if(PHP_SAPI!=='cli' || getenv('MODXMCP_DISPOSABLE_CI')!=='1'
    || strpos($temp,'/home/runner/')!==0 || !is_file($config)
    || realpath($config)!==realpath($temp.'/modx-site/config.core.php'))exit(3);
require $config;
$is2=!is_file(MODX_CORE_PATH.'src/Revolution/modX.php');
if($is2){
    require_once MODX_CORE_PATH.'model/modx/modx.class.php';
    $modx=new modX();$class='modSystemSetting';
}else{
    require_once MODX_CORE_PATH.'vendor/autoload.php';
    $modx=\MODX\Revolution\modX::getInstance();
    $class='MODX\\Revolution\\modSystemSetting';
}
$modx->initialize('mgr');
require MODX_CORE_PATH.'components/modxmcp/model/modxmcp.class.php';
$checks=0;$defects=array();$created=array();
$baseline=getenv('VARIANT')==='baseline';
function secretCheck($ok,$label){
    global $checks;
    if(!$ok)throw new RuntimeException('SYSTEM_SECRET_CHECK_FAILED '.$label);
    $checks++;
}
function secretReadback($row,$key,$expected,$label){
    global $baseline,$defects;
    secretCheck(is_array($row)&&($row['key']??null)===$key&&array_key_exists('value',$row),$label.' response shape');
    if($row['value']!==$expected){
        if($baseline&&$expected==='[REDACTED]')$defects[]=$label;
        else throw new RuntimeException('SYSTEM_SECRET_READBACK_FAILED '.$label);
    }
}
$prefix='ci_secretcheck_'.bin2hex(random_bytes(5));
$cases=array(
    $prefix.'_api_token'=>true,
    $prefix.'_smtp_password'=>true,
    $prefix.'_client_secret'=>true,
    $prefix.'_private_key'=>true,
    $prefix.'_api_key'=>true,
    $prefix.'_access_key'=>true,
    $prefix.'_credentials'=>true,
    $prefix.'_public_key'=>false,
    $prefix.'_contact_phone'=>false
);
try{
    $api=new modxMCP($modx);
    foreach($cases as $key=>$secret){
        $value=$secret?'CI_SYNTHETIC_'.bin2hex(random_bytes(8)):'VISIBLE_VALUE';
        $row=$api->processRequest('create_system_setting','',array(
            'key'=>$key,'value'=>$value,'namespace'=>'core','area'=>$prefix
        ));
        $created[$key]=$value;
        secretReadback($row,$key,$secret?'[REDACTED]':$value,'create '.$key);
        $db=$modx->getObject($class,array('key'=>$key),false);
        secretCheck($db&&(string)$db->get('value')===$value,'stored value unchanged');
    }
    foreach(array('modular','legacy') as $mode){
        $reader=new modxMCP($modx);
        if($mode==='legacy'){
            $rp=new ReflectionProperty('modxMCP','modularRuntime');
            $rp->setAccessible(true);$rp->setValue($reader,null);
        }
        foreach($cases as $key=>$secret){
            $value=$secret?'CI_UPDATED_'.bin2hex(random_bytes(8)):'VISIBLE_UPDATED';
            $row=$reader->processRequest('update_system_setting','',array('key'=>$key,'value'=>$value));
            $created[$key]=$value;
            secretReadback($row,$key,$secret?'[REDACTED]':$value,$mode.' update '.$key);
            $row=$reader->processRequest('get_system_setting','',array('key'=>$key));
            secretReadback($row,$key,$secret?'[REDACTED]':$value,$mode.' get '.$key);
            $db=$modx->getObject($class,array('key'=>$key),false);
            secretCheck($db&&(string)$db->get('value')===$value,$mode.' stored value unchanged');
        }
        $list=$reader->processRequest('list_system_settings','',array('area'=>$prefix));
        $byKey=array();
        foreach($list as $row){if(isset($row['key']))$byKey[$row['key']]=$row;}
        foreach($cases as $key=>$secret){
            secretReadback($byKey[$key]??null,$key,$secret?'[REDACTED]':$created[$key],$mode.' list '.$key);
        }
        // Real installed token: verify only mask, never print the token.
        $row=$reader->processRequest('get_system_setting','',array('key'=>'modxmcp.api_token'));
        secretReadback($row,'modxmcp.api_token','[REDACTED]',$mode.' installed token');
        $list=$reader->processRequest('list_system_settings','',array('namespace'=>'modxmcp'));
        $tokenRow=null;
        foreach($list as $r){if(($r['key']??null)==='modxmcp.api_token')$tokenRow=$r;}
        secretReadback($tokenRow,'modxmcp.api_token','[REDACTED]',$mode.' installed token list');
    }
    if($baseline){
        secretCheck(count($defects)>0,'baseline must expose credentials');
        echo 'SYSTEM_SECRET_BASELINE_REPRODUCED cases='.count($defects).PHP_EOL;
    }else{
        secretCheck(count($defects)===0,'no credential exposure in tested paths');
        echo 'SYSTEM_SECRET_READBACK_OK platform='.($is2?'modx2':'modx3').' checks='.$checks.PHP_EOL;
    }
}finally{
    foreach($created as $key=>$value){
        $row=$modx->getObject($class,array('key'=>$key),false);
        if($row)$row->remove();
    }
}
