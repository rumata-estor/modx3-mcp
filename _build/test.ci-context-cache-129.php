<?php
// Compare native context cache with the database after MCP mutations.
// This test is intentionally restricted to disposable GitHub runners.
$config=(string)getenv('MODX_CONFIG_CORE');
$temp=(string)getenv('RUNNER_TEMP');
if(PHP_SAPI!=='cli' || getenv('MODXMCP_DISPOSABLE_CI')!=='1'
    || strpos($temp,'/home/runner/')!==0 || !is_file($config)
    || realpath($config)!==realpath($temp.'/modx-site/config.core.php'))exit(3);
require $config;
$is2=!is_file(MODX_CORE_PATH.'src/Revolution/modX.php');
if($is2){
    require_once MODX_CORE_PATH.'model/modx/modx.class.php';
    $modx=new modX();$settingClass='modContextSetting';$contextClass='modContext';
}else{
    require_once MODX_CORE_PATH.'vendor/autoload.php';
    $modx=\MODX\Revolution\modX::getInstance();
    $settingClass='MODX\\Revolution\\modContextSetting';
    $contextClass='MODX\\Revolution\\modContext';
}
$modx->initialize('mgr');
require_once MODX_CORE_PATH.'components/modxmcp/model/modxmcp.class.php';
$api=new modxMCP($modx);
$checks=0;$stale=array();
function ctxCheck($ok,$message){
    global $checks;
    if(!$ok)throw new RuntimeException($message);
    $checks++;
}
function ctxRpc($action,array $data){
    global $modx,$api;
    $modx->setOption('modxmcp.disabled_groups','');
    return $api->processRequest($action,'',$data);
}
function ctxCache($context,$key){
    global $modx,$contextClass;
    $row=$modx->getObject($contextClass,array('key'=>$context),false);
    ctxCheck((bool)$row,'CONTEXT_FIXTURE_MISSING');
    $options=array('cache_key'=>$modx->getOption('cache_context_settings_key',null,'context_settings'));
    $data=$modx->getCacheManager()->get($row->getCacheKey(),$options);
    ctxCheck(is_array($data)&&isset($data['config'])&&is_array($data['config']),'CONTEXT_CACHE_NOT_SEEDED');
    return $data['config'][$key]??null;
}
function ctxWarm($context){
    global $modx;
    $result=$modx->getCacheManager()->generateContext($context);
    ctxCheck(is_array($result),'CONTEXT_FIXTURE_CACHE_WARM_FAILED');
}
function ctxVerify($context,$key,$expected,$phase){
    global $modx,$settingClass,$stale;
    $row=$modx->getObject($settingClass,array('context_key'=>$context,'key'=>$key),false);
    ctxCheck(($row?(string)$row->get('value'):null)===$expected,'CONTEXT_DB_MISMATCH '.$phase);
    $actual=ctxCache($context,$key);
    if($actual!==$expected){
        $stale[]=$phase;
        echo 'CONTEXT_CACHE_STALE '.$phase.PHP_EOL;
    }else{
        echo 'CONTEXT_CACHE_CURRENT '.$phase.PHP_EOL;
    }
}
$key='mcpctxcache'.bin2hex(random_bytes(6));
$context='web';$other='mgr';
$args=array('context_key'=>$context,'key'=>$key);
try{
    ctxWarm($context);ctxWarm($other);
    ctxCheck(ctxCache($context,$key)===null,'CONTEXT_CACHE_BASELINE_NOT_EMPTY');
    ctxRpc('create_context_setting',$args+array('value'=>'alpha','namespace'=>'core','area'=>'default'));
    ctxVerify($context,$key,'alpha','create');
    ctxCheck(ctxCache($other,$key)===null,'CONTEXT_CACHE_CROSS_CONTEXT_CREATE');
    // Re-warm before each operation to test update and deletion independently.
    ctxWarm($context);
    ctxCheck(ctxCache($context,$key)==='alpha','CONTEXT_CACHE_ALPHA_NOT_SEEDED');
    ctxRpc('update_context_setting',$args+array('value'=>'beta'));
    ctxVerify($context,$key,'beta','update');
    ctxCheck(ctxCache($other,$key)===null,'CONTEXT_CACHE_CROSS_CONTEXT_UPDATE');
    ctxWarm($context);
    ctxCheck(ctxCache($context,$key)==='beta','CONTEXT_CACHE_BETA_NOT_SEEDED');
    ctxRpc('delete_context_setting',$args);
    ctxVerify($context,$key,null,'delete');
    ctxCheck(ctxCache($other,$key)===null,'CONTEXT_CACHE_CROSS_CONTEXT_DELETE');
    if(getenv('VARIANT')==='baseline'){
        ctxCheck(count($stale)>0,'CONTEXT_BASELINE_DEFECT_NOT_REPRODUCED');
        echo 'CONTEXT_BASELINE_DEFECT_REPRODUCED phases='.implode(',',$stale).PHP_EOL;
    }else{
        ctxCheck(count($stale)===0,'CONTEXT_CANDIDATE_STALE_CACHE');
        // Conflicting selectors must be rejected before changing either context.
        $denied=false;
        try{ctxRpc('create_context_setting',$args+array('fk'=>$other,'value'=>'bad'));}
        catch(ModxMCPClientException $e){$denied=strpos($e->getMessage(),'consistent context_key or fk')!==false;}
        ctxCheck($denied,'CONTEXT_CONFLICT_NOT_REJECTED');
        foreach(array($context,$other) as $ctx){
            ctxCheck(!$modx->getObject($settingClass,array('context_key'=>$ctx,'key'=>$key),false),
                'CONTEXT_CONFLICT_WROTE_DATA');
        }
        echo 'CONTEXT_CACHE_E2E_OK platform='.($is2?'modx2':'modx3').' checks='.$checks.PHP_EOL;
    }
}finally{
    foreach(array($context,$other) as $ctx){
        $row=$modx->getObject($settingClass,array('context_key'=>$ctx,'key'=>$key),false);
        if($row)$row->remove();
        ctxWarm($ctx);
    }
}
