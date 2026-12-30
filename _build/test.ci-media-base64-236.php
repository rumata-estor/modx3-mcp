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

function media_call($mcp, $action, array $data)
{
    try {
        return array('ok' => true, 'value' => $mcp->processRequest($action, '', $data));
    } catch (Throwable $e) {
        return array('ok' => false, 'error' => $e->getMessage());
    }
}

function media_normalize($value)
{
    if (!is_array($value)) { return $value; }
    $out = array();
    foreach ($value as $key => $item) {
        if ((string)$key === '_site_revision') { continue; }
        if ((string)$key === 'id' && (is_int($item) || ctype_digit((string)$item))) {
            $out[$key] = '__ID__';
            continue;
        }
        $out[$key] = media_normalize($item);
    }
    ksort($out);
    return $out;
}

function media_compare($label, $a, $b, &$failures)
{
    $a = media_normalize($a);
    $b = media_normalize($b);
    if ($a !== $b) {
        $failures[] = array('case' => $label, 'modular' => $a, 'legacy' => $b);
        echo "DIFF {$label}\n";
    } else {
        echo "OK {$label}\n";
    }
}

function media_tx($modx, $mcp, $action, array $data, $setup = null)
{
    $modx->beginTransaction();
    try {
        if ($setup) { $data = call_user_func($setup, $modx, $data); }
        return media_call($mcp, $action, $data);
    } finally {
        $modx->rollback();
    }
}

function media_make_source($modx, $name, $basePath)
{
    $class = live_class($modx, 'sources.modFileMediaSource', 'MODX\Revolution\Sources\modFileMediaSource');
    $source = $modx->newObject($class);
    $source->set('name', $name);
    $source->set('class_key', $class);
    $source->set('description', 'modxMCP parity source');
    if (!$source->save()) {
        throw new RuntimeException('Could not create temporary media source.');
    }
    $source->setProperties(array(
        'basePath' => array(
            'name' => 'basePath',
            'desc' => '',
            'type' => 'textfield',
            'options' => array(),
            'value' => $basePath,
            'area' => '',
        ),
        'basePathRelative' => array(
            'name' => 'basePathRelative',
            'desc' => '',
            'type' => 'combo-boolean',
            'options' => array(),
            'value' => false,
            'area' => '',
        ),
        'baseUrl' => array(
            'name' => 'baseUrl',
            'desc' => '',
            'type' => 'textfield',
            'options' => array(),
            'value' => '',
            'area' => '',
        ),
        'baseUrlRelative' => array(
            'name' => 'baseUrlRelative',
            'desc' => '',
            'type' => 'combo-boolean',
            'options' => array(),
            'value' => false,
            'area' => '',
        ),
    ));
    $source->save();
    return $source;
}

function media_rm_tree($path)
{
    if (!file_exists($path)) { return; }
    if (is_file($path) || is_link($path)) {
        @unlink($path);
        return;
    }
    foreach (scandir($path) ?: array() as $name) {
        if ($name === '.' || $name === '..') { continue; }
        media_rm_tree($path . DIRECTORY_SEPARATOR . $name);
    }
    @rmdir($path);
}



$root=getenv('RUNNER_TEMP').'/media-binary-fixture-'.bin2hex(random_bytes(6));
if(!mkdir($root,0755))throw new RuntimeException('fixture directory missing');
$source=media_make_source($modx,basename($root),$root.'/');
$id=(int)$source->get('id');
function check236($ok,$label){if(!$ok)throw new RuntimeException('MEDIA_BASE64_FAIL '.$label);}
function rpc236($action,$args){
 global $mcp,$modx,$id;
 if($modx->error)$modx->error->reset();
 return $mcp->processRequest($action,'',array_merge(array('source'=>$id),$args));
}
try {
 foreach(array('modular','legacy') as $mode){
  $mcp=$mode==='modular'?new modxMCP($modx):media_legacy($modx);
  $raw=hex2bin('89504e470d0a1a0a00ff');
  $encoded=base64_encode($raw);
  $name=$mode.'.png';
  rpc236('create_media_file',array('path'=>'/','name'=>$name,'content'=>$encoded,'encoding'=>'base64'));
  if(getenv('VARIANT')==='baseline'){
   check236(file_get_contents($root.'/'.$name)===$encoded,'original text corruption reproduced');
   continue;
  }
  check236(file_get_contents($root.'/'.$name)===$raw,'exact binary create');
  $next=hex2bin('255044462d312e3700ff');
  rpc236('update_media_file',array('path'=>$name,'content'=>base64_encode($next),'encoding'=>'base64'));
  check236(file_get_contents($root.'/'.$name)===$next,'exact binary update');
  foreach(array('base64','hex') as $encoding){
   try{rpc236('update_media_file',array('path'=>$name,'content'=>'%%%','encoding'=>$encoding));throw new RuntimeException('invalid update accepted');}catch(ModxMCPClientException $e){}
   check236(file_get_contents($root.'/'.$name)===$next,'invalid update leaves bytes unchanged');
   try{rpc236('create_media_file',array('name'=>$mode.'-invalid.png','content'=>'%%%','encoding'=>$encoding));throw new RuntimeException('invalid create accepted');}catch(ModxMCPClientException $e){}
   check236(!file_exists($root.'/'.$mode.'-invalid.png'),'invalid create leaves no file');
  }
  rpc236('create_media_file',array('name'=>$mode.'.txt','content'=>$encoded));
  check236(file_get_contents($root.'/'.$mode.'.txt')===$encoded,'legacy text unchanged');
  rpc236('update_media_file',array('path'=>$mode.'.txt','content'=>'text','encoding'=>'utf-8'));
  check236(file_get_contents($root.'/'.$mode.'.txt')==='text','explicit text');
  try{rpc236('create_media_file',array('path'=>'../','name'=>$mode.'.png','content'=>$encoded,'encoding'=>'base64'));throw new RuntimeException('traversal accepted');}catch(ModxMCPClientException $e){}
  echo 'MEDIA_BASE64_NATIVE_OK '.$mode.PHP_EOL;
 }
 echo 'ISSUE236_NATIVE_OK '.getenv('VARIANT').PHP_EOL;
}finally{$source->remove();media_rm_tree($root);}
