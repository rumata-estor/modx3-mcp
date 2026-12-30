<?php
if (PHP_SAPI !== 'cli' || getenv('MODXMCP_DISPOSABLE_CI') !== '1'
    || strpos((string)getenv('RUNNER_TEMP'), '/home/runner/') !== 0
    || !is_file((string)getenv('MODX_CONFIG_CORE'))
    || realpath(getenv('MODX_CONFIG_CORE')) !== realpath(getenv('RUNNER_TEMP').'/modx-site/config.core.php')) exit(3);
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);

$config = getenv('MODX_CONFIG_CORE');
if (!$config || !is_file($config)) {
    $dir = __DIR__;
    for ($i = 0; $i < 12; $i++) {
        $candidate = $dir . DIRECTORY_SEPARATOR . 'config.core.php';
        if (is_file($candidate)) { $config = $candidate; break; }
        $parent = dirname($dir);
        if ($parent === $dir) { break; }
        $dir = $parent;
    }
}
if (!$config || !is_file($config)) { exit(2); }
if (empty($_SERVER['DOCUMENT_ROOT'])) {
    $probe = dirname((string)(realpath($config) ?: $config));
    for ($i = 0; $i < 12; $i++) {
        if (is_file($probe . '/core/vendor/autoload.php')) {
            $_SERVER['DOCUMENT_ROOT'] = rtrim($probe, '/\\');
            break;
        }
        $parent = dirname($probe);
        if ($parent === $probe) { break; }
        $probe = $parent;
    }
}

require_once $config;
if (is_file(rtrim(MODX_CORE_PATH, '/\\') . '/model/modx/modx.class.php')) {
    require_once rtrim(MODX_CORE_PATH, '/\\') . '/model/modx/modx.class.php';
    $modx = new modX();
} else {
    require_once rtrim(MODX_CORE_PATH, '/\\') . '/vendor/autoload.php';
    $modx = \MODX\Revolution\modX::getInstance();
}
$modx->initialize('mgr');

function live_class($modx, $modx2, $modx3)
{
    $version = $modx->getVersionData();
    return isset($version['version']) && (int)$version['version'] === 2
        ? $modx2
        : $modx3;
}

if (method_exists($modx, 'setOption')) {
    $modx->setOption('modxmcp.disabled_groups', '');
    $modx->setOption('modxmcp.audit_log', false);
} else {
    $modx->config['modxmcp.disabled_groups'] = '';
    $modx->config['modxmcp.audit_log'] = false;
}

$corePath = $modx->getOption('modxmcp.core_path', null, $modx->getOption('core_path') . 'components/modxmcp/');
$corePath = str_replace(
    array('{core_path}', '[[++core_path]]'),
    rtrim((string)$modx->getOption('core_path'), '/\\') . DIRECTORY_SEPARATOR,
    (string)$corePath
);
require_once $corePath . 'model/modxmcp.class.php';

function media_legacy($modx)
{
    $mcp = new modxMCP($modx);
    $property = new ReflectionProperty('modxMCP', 'modularRuntime');
    $property->setAccessible(true);
    $property->setValue($mcp, null);
    return $mcp;
}


function check240($ok,$label){if(!$ok)throw new RuntimeException('SETTING_KEY_FAIL '.$label);}
function get240($args){
 global $mcp,$modx;
 if($modx->error)$modx->error->reset();
 return $mcp->processRequest('get_system_setting','',$args);
}
function denied240($args,$expected){
 try{get240($args);throw new RuntimeException('Expected rejection');}
 catch(ModxMCPClientException $e){check240($e->getMessage()===$expected,'unexpected diagnostic: '.$e->getMessage());}
}
$settingClass=live_class($modx,'modSystemSetting','MODX\Revolution\modSystemSetting');
$tag='ci240_'.bin2hex(random_bytes(6));
$fixture=$modx->newObject($settingClass);
$fixture->fromArray(array('key'=>$tag.'_token','value'=>'synthetic-fixture-only','xtype'=>'textfield','namespace'=>'core','area'=>'ci'),'',true,true);
check240($fixture->save(),'synthetic setting created');
try{
 foreach(array('modular','legacy') as $mode){
  $mcp=$mode==='modular'?new modxMCP($modx):media_legacy($modx);
  $expected=$modx->getObject($settingClass,array('key'=>'site_name'));
  $out=get240(array('key'=>'site_name'));
  check240($out['key']==='site_name'&&$out['value']===$expected->get('value'),'existing key');
  denied240(array('key'=>$tag.'_missing'),'System setting not found.');
  $masked=get240(array('key'=>$tag.'_token'));
  check240($masked['value']==='[REDACTED]','redaction preserved');
  if(getenv('VARIANT')==='baseline'){
   denied240(array(),'System setting not found.');
   denied240(array('key'=>''),'System setting not found.');
  }else{
   foreach(array(array(),array('key'=>''),array('key'=>'   '),array('key'=>null),array('key'=>array()),array('key'=>7),array('id'=>1)) as $bad){
    denied240($bad,'get_system_setting: key is required.');
   }
   check240(get240(array('key'=>'site_name','id'=>1))==$out,'valid key takes precedence');
  }
  echo 'SETTING_KEY_NATIVE_OK '.$mode.PHP_EOL;
 }
 echo 'ISSUE240_NATIVE_OK '.getenv('VARIANT').PHP_EOL;
}finally{$fixture->remove();}
