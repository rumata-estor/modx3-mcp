<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Проверка миграции настройки внешней авторизации из #195, только disposable CI.
 * EN: Verify authorization mode migration from #195, disposable CI only.
 */
$config=(string)getenv('MODX_CONFIG_CORE');
$temp=(string)getenv('RUNNER_TEMP');
if(PHP_SAPI!=='cli' || getenv('MODXMCP_DISPOSABLE_CI')!=='1'
    || strpos($config,'/home/runner/')!==0 || !is_file($config)
    || strpos($temp,'/home/runner/')!==0
    || realpath($config)!==realpath($temp.'/modx-site/config.core.php'))exit(3);
require $config;
$is2=!is_file(MODX_CORE_PATH.'src/Revolution/modX.php');
if($is2){require_once MODX_CORE_PATH.'model/modx/modx.class.php';$modx=new modX();$cls='modSystemSetting';}
else{require_once MODX_CORE_PATH.'vendor/autoload.php';$modx=\MODX\Revolution\modX::getInstance();$cls='MODX\\Revolution\\modSystemSetting';}
$modx->initialize('mgr');
require_once MODX_CORE_PATH.'components/modxmcp/model/modxmcp.class.php';
$api=new modxMCP($modx);
$key='modxmcp.external_authorization_required';
function authModeCheck($ok,$label){if(!$ok)throw new RuntimeException('PR195_AUTH_MODE_FAILED '.$label);}
function authModeDenied($api,$modx,$chunkClass){
    $before=$api->processRequest('get_site_state','',array());
    $name='MCP_PR195_'.bin2hex(random_bytes(6));
    $data=array('type'=>'chunk','name'=>$name,'content'=>'must not persist',
        '_runtime_preconditions'=>array('observed_site_revision'=>$before['site_revision'],
        'strict_site_revision'=>true,'read_set'=>array()));
    $denied=false;
    try{$api->processRequest('create_element','',$data);}
    catch(ModxMCPClientException $e){$denied=strpos($e->getMessage(),'AUTH_DENIED')!==false;}
    authModeCheck($denied,'unsigned write refused');
    authModeCheck((int)$modx->getCount($chunkClass,array('name'=>$name))===0,'no chunk written');
    authModeCheck($api->processRequest('get_site_state','',array())['site_revision']===$before['site_revision'],'no revision consumed');
}
$chunkClass=$is2?'modChunk':'MODX\\Revolution\\modChunk';
$setting=$modx->getObject($cls,array('key'=>$key),false);
authModeCheck((bool)$setting,'mode row exists after install');
$phase=$argv[1]??'';
if($phase==='enable'){
    authModeCheck((string)$setting->get('value')==='0','upgrade defaults to ordinary mode');
    authModeCheck(!\ModxMcp\Security\ProtectedAuthorization::required($modx),'ordinary mode verified from DB');
    $setting->set('value','1');authModeCheck($setting->save(),'enable protected fixture');
    authModeCheck(\ModxMcp\Security\ProtectedAuthorization::required($modx),'protected mode verified from DB');
    authModeDenied($api,$modx,$chunkClass);
    echo "PR195_UPGRADE_DEFAULT_AND_PROTECTED_DENIAL_OK\n";exit(0);
}
authModeCheck($phase==='verify','valid phase');
authModeCheck((string)$setting->get('value')==='1','in-place reinstall preserves protected mode');
authModeCheck(\ModxMcp\Security\ProtectedAuthorization::required($modx),'protected mode remains active');
authModeDenied($api,$modx,$chunkClass);
// RU: Удаление выполняется только как тестовая административная неисправность.
// EN: Remove the setting only as a disposable administrative fault fixture.
$row=$setting->toArray();
try{
    authModeCheck($setting->remove(),'simulate missing mode');
    authModeDenied($api,$modx,$chunkClass);
    echo "PR195_PROTECTED_REINSTALL_AND_MISSING_MODE_FAIL_CLOSED_OK\n";
}finally{
    $restore=$modx->getObject($cls,array('key'=>$key),false);
    if(!$restore){$restore=$modx->newObject($cls);$restore->fromArray($row,'',true,true);}
    $restore->set('value','0');
    authModeCheck($restore->save(),'restore ordinary disposable fixture');
    authModeCheck(!\ModxMcp\Security\ProtectedAuthorization::required($modx),'ordinary fixture restored');
}
