<?php
// Functional TV regression, exclusively on the disposable CI installation.
$config = (string)getenv('MODX_CONFIG_CORE');
$temp = (string)getenv('RUNNER_TEMP');
if (PHP_SAPI !== 'cli' || getenv('MODXMCP_DISPOSABLE_CI') !== '1'
    || strpos($temp, '/home/runner/') !== 0 || !is_file($config)
    || realpath($config) !== realpath($temp . '/modx-site/config.core.php')) exit(3);
$_SERVER['DOCUMENT_ROOT'] = dirname($config);
require $config;
$is2 = !is_file(MODX_CORE_PATH . 'src/Revolution/modX.php');
if ($is2) {
    require MODX_CORE_PATH . 'model/modx/modx.class.php';
    $modx = new modX();
    $prefix = '';
    $sourcePrefix = 'sources.';
} else {
    require MODX_CORE_PATH . 'vendor/autoload.php';
    $modx = \MODX\Revolution\modX::getInstance();
    $prefix = 'MODX\\Revolution\\';
    $sourcePrefix = $prefix . 'Sources\\';
}
$modx->initialize('mgr');
require MODX_CORE_PATH . 'components/modxmcp/model/modxmcp.class.php';
$checks = 0;
function check238($ok, $label) {
    global $checks;
    if (!$ok) throw new RuntimeException('TV_SOURCE_FAIL ' . $label);
    ++$checks;
}
function rpc238($action, $type, array $data) {
    global $modx, $api;
    if ($modx->error) $modx->error->reset();
    return $api->processRequest($action, $type, $data);
}
$tag = 'ci238' . bin2hex(random_bytes(5));
$tvClass = $prefix . 'modTemplateVar';
$relationClass = $sourcePrefix . 'modMediaSourceElement';
$sourceClass = $sourcePrefix . 'modMediaSource';
$tplClass = $prefix . 'modTemplate';
$resClass = $prefix . 'modResource';
$originalDefault = (int)$modx->getOption('default_media_source', null, 1);
check238((bool)$modx->getObject($sourceClass, $originalDefault), 'installed default source');
$source = $modx->newObject($sourcePrefix . 'modFileMediaSource');
$source->set('name', $tag);
$source->set('class_key', $sourcePrefix . 'modFileMediaSource');
$source->setProperties(array('baseUrl' => array('name'=>'baseUrl','type'=>'textfield','value'=>'/ci238/','options'=>array())));
check238($source->save(), 'alternative source fixture');
$alternative = (int)$source->get('id');
$tpl = $modx->newObject($tplClass);
$tpl->set('templatename', $tag);
$tpl->set('content', '[[*content]]');
check238($tpl->save(), 'template fixture');
$resource = $modx->newObject($prefix . 'modDocument');
$resource->fromArray(array('pagetitle'=>$tag,'alias'=>$tag,'context_key'=>'web',
    'template'=>(int)$tpl->get('id'),'published'=>0,'hidemenu'=>1,'parent'=>0));
check238($resource->save(), 'resource fixture');
$rid = (int)$resource->get('id');
$warnings = array();
set_error_handler(function ($severity, $message, $file) use (&$warnings) {
    if (strpos($message, 'class_key') !== false && stripos($file, 'templatevar') !== false) {
        $warnings[] = $message;
    }
    return false;
});
try {
    foreach (array('modular','legacy') as $mode) {
        $api = new modxMCP($modx);
        $runtime = new ReflectionProperty('modxMCP', 'modularRuntime');
        $runtime->setAccessible(true);
        check238($runtime->getValue($api) !== null, 'modular runtime available');
        if ($mode === 'legacy') $runtime->setValue($api, null);
        // Use a non-default numeric ID to verify the configured value, not hardcoded 1.
        foreach (array('image','file','explicit','text','invalid') as $case) {
            $name = $tag . $mode . $case;
            $kind = $case === 'explicit' || $case === 'invalid' ? 'image' : $case;
            $data = array('name'=>$name,'caption'=>$name,'field_type'=>$kind,
                'templates'=>array((int)$tpl->get('id')));
            if ($case === 'explicit') $data['media_source'] = $originalDefault;
            if ($case === 'invalid') $data['media_source'] = 99999999;
            $modx->setOption('default_media_source', $alternative);
            if ($case === 'invalid') {
                $denied = false;
                try { rpc238('create_element','tv',$data); }
                catch (ModxMCPClientException $e) { $denied = strpos($e->getMessage(), 'media_source') !== false; }
                check238($denied, $mode . ' invalid source rejected');
                check238(!$modx->getObject($tvClass,array('name'=>$name),false), 'no partial TV');
                continue;
            }
            $created = rpc238('create_element','tv',$data);
            $id = (int)$created['id'];
            $tv = $modx->getObject($tvClass,$id,false);
            check238($tv && $tv->get('type') === $kind, $mode . ' ' . $case . ' saved type');
            check238((bool)$modx->getObject($prefix . 'modTemplateVarTemplate',
                array('tmplvarid'=>$id,'templateid'=>(int)$tpl->get('id')),false), 'template relation');
            $relation = $modx->getObject($relationClass,
                array('object'=>$id,'object_class'=>$tvClass,'context_key'=>'web'),false);
            if ($case === 'text') {
                check238(!$relation, 'text TV unchanged');
            } else {
                $expectedSource = $case === 'explicit' ? $originalDefault : $alternative;
                check238($relation && (int)$relation->get('source') === $expectedSource, $mode . ' ' . $case . ' source relation');
            }
            $value = $kind === 'image' ? 'fixture.png' : ($kind === 'file' ? 'fixture.txt' : 'fixture text');
            rpc238('update_resource_tvs','',array('resource_id'=>$rid,'tvs'=>array($name=>$value)));
            $tv = $modx->getObject($tvClass,$id,false);
            check238((string)$tv->getValue($rid) === $value, 'stored TV value');
            $resource = $modx->getObject($resClass,$rid,false);
            $expected = $case === 'text' ? $value : $modx->getObject($sourceClass,$expectedSource)->prepareOutputUrl($value);
            check238((string)$resource->getTVValue($id) === $expected, $mode . ' ' . $case . ' native resource output');
            $modx->resource = $resource;
            $modx->resourceIdentifier = $rid;
            $page = '<span>[[*' . $name . ']]</span>';
            $modx->getParser()->processElementTags('', $page, true, true);
            check238($page === '<span>' . $expected . '</span>', $mode . ' ' . $case . ' native page tag output');
            check238(count($warnings) === 0, 'no original PHP warning');
            echo 'TV_SOURCE_CASE_OK ' . $mode . ' ' . $case . PHP_EOL;
        }
        echo 'TV_SOURCE_MODE_OK ' . $mode . PHP_EOL;
    }
    echo 'ISSUE238_NATIVE_OK checks=' . $checks . ' warnings=' . count($warnings) . PHP_EOL;
} finally {
    restore_error_handler();
    $modx->setOption('default_media_source', $originalDefault);
    // Each job owns a fresh disposable database, so no production data is touched.
}
