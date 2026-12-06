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
            'value' => true,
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


$relative='assets/media-relative-fixture-'.bin2hex(random_bytes(6));
$root=getenv('RUNNER_TEMP').'/modx-site/'.$relative;
if(!mkdir($root,0755))throw new RuntimeException('fixture directory missing');
$source=media_make_source($modx,basename($root),$relative.'/');
$id=(int)$source->get('id');
$checks=0;
function mpCheck($ok,$label){global $checks;if(!$ok)throw new RuntimeException('MEDIA_PATHS_FAIL '.$label);$checks++;}
function mpRpc($action,$args){
    global $mcp,$modx,$id;
    $modx->setOption('modxmcp.disabled_groups','');
    $modx->setOption('modxmcp.allow_root_filesystem_read',true);
    return $mcp->processRequest($action,'',array_merge(array('source'=>$id),$args));
}
try {
    foreach(array('modular','legacy') as $mode){
        $mcp=$mode==='modular'?new modxMCP($modx):media_legacy($modx);
        mpRpc('create_media_folder',array('parent'=>'/','name'=>$mode));
        mpCheck(is_dir($root.'/'.$mode),'root folder created');
        mpRpc('create_media_folder',array('parent'=>$mode.'/','name'=>'nested'));
        $dir=$mode.'/nested';
        mpCheck(is_dir($root.'/'.$dir),'nested folder created');
        mpRpc('create_media_file',array('path'=>$dir,'name'=>'fixture.txt','content'=>'alpha'));
        mpCheck(file_get_contents($root.'/'.$dir.'/fixture.txt')==='alpha','file created');
        mpRpc('update_media_file',array('path'=>$dir.'/fixture.txt','content'=>'beta'));
        mpCheck(file_get_contents($root.'/'.$dir.'/fixture.txt')==='beta','file updated');
        mpRpc('rename_media_file',array('path'=>$dir.'/fixture.txt','new_name'=>'renamed.txt'));
        mpCheck(!file_exists($root.'/'.$dir.'/fixture.txt')&&file_get_contents($root.'/'.$dir.'/renamed.txt')==='beta','file renamed');
        $listed=mpRpc('list_media_source_files',array('id'=>$id,'path'=>$dir));
        mpCheck(in_array('renamed.txt',array_column($listed['entries'],'name'),true),'relative listing');
        $read=mpRpc('read_media_source_file',array('id'=>$id,'path'=>$dir.'/renamed.txt'));
        mpCheck(($read['encoding']==='base64'?base64_decode($read['content']):$read['content'])==='beta','relative read');
        $denied=false;
        try{mpRpc('create_media_folder',array('path'=>$dir,'name'=>'wrong-location-'.$mode));}
        catch(ModxMCPClientException $e){$denied=strpos($e->getMessage(),'use parent')!==false;}
        if(getenv('VARIANT')==='baseline'){
            mpCheck(!$denied&&is_dir($root.'/wrong-location-'.$mode),'ignored path reproduced');
        }else{
            mpCheck($denied&&!file_exists($root.'/wrong-location-'.$mode),'wrong location refused');
        }
        mpRpc('delete_media_file',array('path'=>$dir.'/renamed.txt'));
        mpCheck(!file_exists($root.'/'.$dir.'/renamed.txt'),'file deleted');
        mpRpc('delete_media_folder',array('path'=>$dir));
        mpCheck(!is_dir($root.'/'.$dir),'nested folder deleted');
        mpRpc('delete_media_folder',array('path'=>$mode));
        mpCheck(!is_dir($root.'/'.$mode),'root child deleted');
    }
    echo (getenv('VARIANT')==='baseline'?'MEDIA_PATH_BASELINE_REPRODUCED':'MEDIA_RELATIVE_NATIVE_OK').' checks='.$checks.PHP_EOL;
}finally{
    // Runner owns this isolated fixture. Native file operations above test only its children.
    $source->remove();
}
