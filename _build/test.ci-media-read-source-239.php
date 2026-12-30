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




$root=getenv('RUNNER_TEMP').'/media-selector-fixture-'.bin2hex(random_bytes(6));
if(!mkdir($root,0755))throw new RuntimeException('fixture directory missing');
$source=media_make_source($modx,basename($root),$root.'/');
$id=(int)$source->get('id');
$name=$source->get('name');
file_put_contents($root.'/fixture.txt','selector fixture');
function check239($ok,$label){if(!$ok)throw new RuntimeException('MEDIA_SELECTOR_FAIL '.$label);}
function rpc239($action,$args){
 global $mcp,$modx;
 if($modx->error)$modx->error->reset();
 return $mcp->processRequest($action,'',$args);
}
function denied239($action,$args,$expected){
 try{rpc239($action,$args);throw new RuntimeException('Expected rejection');}
 catch(ModxMCPClientException $e){check239(strpos($e->getMessage(),$expected)!==false,'rejection: '.$e->getMessage());}
}
try {
 foreach(array('modular','legacy') as $mode){
  $mcp=$mode==='modular'?new modxMCP($modx):media_legacy($modx);
  $modx->setOption('modxmcp.allow_root_filesystem_read',true);
  foreach(array('list_media_source_files','read_media_source_file') as $action){
   $args=$action==='read_media_source_file'?array('path'=>'fixture.txt'):array();
   $reference=rpc239($action,array_merge($args,array('id'=>$id)));
   if($action==='read_media_source_file'){check239($reference['content']==='selector fixture','fixture content');}
   else{check239(count($reference['entries'])===1&&$reference['entries'][0]['name']==='fixture.txt','fixture listing');}
   check239(rpc239($action,array_merge($args,array('name'=>$name)))==$reference,'old name works');
   if(getenv('VARIANT')==='baseline'){
    denied239($action,array_merge($args,array('source'=>$id)),'Media source not found');
    continue;
   }
   foreach(array($id,(string)$id,$name) as $selector){
    check239(rpc239($action,array_merge($args,array('source'=>$selector)))==$reference,'alias equivalent to id');
   }
   check239(rpc239($action,array_merge($args,array('id'=>$id,'source'=>'nonexistent-fixture')))==$reference,'id precedence');
   check239(rpc239($action,array_merge($args,array('name'=>$name,'source'=>'nonexistent-fixture')))==$reference,'name precedence');
   denied239($action,$args,'Specify media source');
   denied239($action,array_merge($args,array('source'=>'nonexistent-fixture')),'Media source not found');
   $modx->setOption('modxmcp.allow_root_filesystem_read',false);
   denied239($action,array_merge($args,array('source'=>$id)),'Filesystem media source browsing is disabled');
   $modx->setOption('modxmcp.allow_root_filesystem_read',true);
  }
  echo 'MEDIA_READ_SELECTOR_NATIVE_OK '.$mode.PHP_EOL;
 }
 echo 'ISSUE239_NATIVE_OK '.getenv('VARIANT').PHP_EOL;
}finally{$source->remove();unlink($root.'/fixture.txt');rmdir($root);}
