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



function check241($ok,$label){if(!$ok)throw new RuntimeException('SETTINGS_PAGINATION_FAIL '.$label);}
function list241($args){
 global $mcp,$modx;
 if($modx->error)$modx->error->reset();
 return $mcp->processRequest('list_system_settings','',$args);
}
$settingClass=live_class($modx,'modSystemSetting','MODX\Revolution\modSystemSetting');
$tag='ci241'.bin2hex(random_bytes(6));
$fixtures=array();
try{
 foreach(array('a','b','c','token') as $suffix){
  $fixture=$modx->newObject($settingClass);
  $fixture->fromArray(array('key'=>$tag.'_'.$suffix,'value'=>'synthetic-fixture-only','xtype'=>'textfield','namespace'=>'core','area'=>$tag),'',true,true);
  check241($fixture->save(),'synthetic setting created');
  $fixtures[]=$fixture;
 }
 foreach(array('modular','legacy') as $mode){
  $mcp=$mode==='modular'?new modxMCP($modx):media_legacy($modx);
  $all=list241(array('area'=>$tag));
  check241(count($all)===4,'legacy area filter');
  foreach($all as $row){
   check241(array_key_exists('id',$row),'legacy response field');
   if($row['key']===$tag.'_token'){check241($row['value']==='[REDACTED]','redaction preserved');}
  }
  $first=list241(array('area'=>$tag,'namespace'=>'core','query'=>$tag,'limit'=>2));
  if(getenv('VARIANT')==='baseline'){
   check241(count($first)===4,'original ignored pagination reproduced');
  }else{
   check241(count($first)===2,'first page size');
   check241(array_column($first,'key')===array($tag.'_a',$tag.'_b'),'stable order first page');
   $second=list241(array('area'=>$tag,'query'=>$tag,'limit'=>2,'start'=>2));
   check241(array_column($second,'key')===array($tag.'_c',$tag.'_token'),'second page');
   check241($second[1]['value']==='[REDACTED]','paged redaction');
   check241(count(list241(array('query'=>$tag.'_a')))===1,'query alone');
   check241(count(list241(array('area'=>$tag,'start'=>3)))===1,'start alone');
   check241(count(list241(array('area'=>$tag,'limit'=>2,'start'=>99)))===0,'past end');
   check241(count(list241(array('area'=>$tag,'namespace'=>'missingnamespace','query'=>$tag)))===0,'combined filters');
   check241(count(list241(array('area'=>$tag,'query'=>'nonexistentfixture')))===0,'no matches');
   check241(strlen(json_encode($first))<strlen(json_encode($all)),'smaller serialized response');
  }
  echo 'SETTINGS_PAGINATION_NATIVE_OK '.$mode.PHP_EOL;
 }
 echo 'ISSUE241_NATIVE_OK '.getenv('VARIANT').PHP_EOL;
}finally{foreach($fixtures as $fixture){$fixture->remove();}}
