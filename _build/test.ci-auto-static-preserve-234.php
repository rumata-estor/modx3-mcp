<?php
// Native regression on disposable GitHub Actions installations only.
$config = (string)getenv('MODX_CONFIG_CORE');
$temp = (string)getenv('RUNNER_TEMP');
$variant = (string)getenv('VARIANT');
if (PHP_SAPI !== 'cli' || getenv('MODXMCP_DISPOSABLE_CI') !== '1'
    || strpos($temp, '/home/runner/') !== 0 || !is_file($config)
    || realpath($config) !== realpath($temp . '/modx-site/config.core.php')
    || !in_array($variant, array('baseline', 'candidate'), true)) { exit(3); }
$_SERVER['DOCUMENT_ROOT'] = dirname($config);
require $config;
$is2 = !is_file(MODX_CORE_PATH . 'src/Revolution/modX.php');
if ($is2) {
    require MODX_CORE_PATH . 'model/modx/modx.class.php';
    $modx = new modX();
    $prefix = '';
} else {
    require MODX_CORE_PATH . 'vendor/autoload.php';
    $modx = \MODX\Revolution\modX::getInstance();
    $prefix = 'MODX\\Revolution\\';
}
$modx->initialize('mgr');
require MODX_CORE_PATH . 'components/modxmcp/model/modxmcp.class.php';
$platform = $is2 ? 'modx2' : 'modx3';
$class = $prefix . 'modTemplate';
$base = rtrim($modx->getOption('base_path'), '/\\') . '/';
$relDir = 'core/elements/templates/';
$dir = $base . $relDir;
if (!is_dir($dir) && !mkdir($dir, 0755, true)) { throw new RuntimeException('fixture directory missing'); }
$tag = 'ci234-' . bin2hex(random_bytes(6));
$ids = array();
$checks = 0;
$defects = 0;
function native234($ok, $label) {
    global $checks;
    if (!$ok) { throw new RuntimeException('ISSUE234_FAIL ' . $label); }
    ++$checks;
}
native234(getenv('BUILD_PLATFORM') === $platform && modxMCP::VARIANT === $platform
    && (int)$modx->getVersionData()['version'] === ($is2 ? 2 : 3), 'actual installed platform');
function rpc234($action, array $data, $auto = true) {
    global $api, $modx;
    $modx->setOption('modxmcp.disabled_groups', '');
    $modx->setOption('modxmcp.auto_static', $auto);
    return $api->processRequest($action, 'template', array('type' => 'template') + $data);
}
function get234($id) {
    global $modx, $class;
    $row = $modx->getObject($class, $id, false);
    native234((bool)$row, 'fixture exists');
    return $row;
}
function create234($name, $content, $path = '', $auto = true) {
    global $ids;
    $data = array('name' => $name, 'content' => $content);
    if ($path !== '') { $data += array('static' => 1, 'source' => 1, 'static_file' => $path); }
    $result = rpc234('create_element', $data, $auto);
    $id = (int)($result['id'] ?? 0);
    native234($id > 0, 'create returned fixture ID');
    $ids[] = $id;
    return $id;
}
function state234($id, $path, $content, $label) {
    global $base;
    $row = get234($id);
    $read = rpc234('get_element', array('id' => $id));
    native234((bool)$row->get('static') && (int)$row->get('source') === 1
        && (string)$row->get('static_file') === $path, $label . ' native static metadata');
    native234((string)$read['static_file'] === $path, $label . ' API readback');
    native234(is_file($base . $path) && (string)file_get_contents($base . $path) === $content, $label . ' file content');
}
try {
    foreach (array('modular', 'legacy') as $mode) {
        $api = new modxMCP($modx);
        $runtime = new ReflectionProperty('modxMCP', 'modularRuntime');
        $runtime->setAccessible(true);
        native234($runtime->getValue($api) !== null, 'modular runtime available');
        if ($mode === 'legacy') { $runtime->setValue($api, null); }
        $name = $tag . '-' . $mode . '-explicit';
        $chosen = $relDir . $name . '-chosen.tpl';
        $generated = $relDir . $name . '.tpl';
        $initial = '<p>explicit initial</p>';
        $id = create234($name, $initial, $chosen);
        if ($variant === 'baseline') {
            state234($id, $generated, $initial, $mode . ' baseline create rewrote path');
            native234(is_file($base . $chosen), $mode . ' baseline orphaned original file');
            ++$defects;
        } else {
            state234($id, $chosen, $initial, $mode . ' explicit create');
            native234(!file_exists($base . $generated), $mode . ' no generated duplicate on create');
            $updated = '<p>explicit updated</p>';
            rpc234('update_element', array('id' => $id, 'content' => $updated));
            state234($id, $chosen, $updated, $mode . ' explicit update');
            native234(!file_exists($base . $generated), $mode . ' no generated duplicate on update');
        }

        // A pre-existing static element created with auto_static disabled.
        $name = $tag . '-' . $mode . '-stored';
        $chosen = $relDir . $name . '-custom.tpl';
        $generated = $relDir . $name . '.tpl';
        $id = create234($name, '<p>stored initial</p>', $chosen, false);
        state234($id, $chosen, '<p>stored initial</p>', $mode . ' pre-existing custom static file');
        $updated = '<p>stored updated</p>';
        rpc234('update_element', array('id' => $id, 'content' => $updated));
        if ($variant === 'baseline') {
            state234($id, $generated, $updated, $mode . ' baseline update rewrote path');
            native234(is_file($base . $chosen), $mode . ' baseline update orphaned original file');
            ++$defects;
        } else {
            state234($id, $chosen, $updated, $mode . ' pre-existing path preserved');
            native234(!file_exists($base . $generated), $mode . ' no extra file');
            // Issue 235: Cyrillic names are transliterated by both routes.
            if (getenv('TEST_STATIC_FILENAME_235') === '1') {
                $name = $tag . '-' . $mode . '-Главная';
                $path = $relDir . $tag . '-' . $mode . '-glavnaya.tpl';
                $cid = create234($name, '<p>Cyrillic content</p>');
                state234($cid, $path, '<p>Cyrillic content</p>', $mode . ' Cyrillic filename');
                $collision = create234($tag . '-' . $mode . '-Glavnaya', '<p>collision</p>');
                state234($collision, substr($path, 0, -4) . '-' . $collision . '.tpl', '<p>collision</p>', $mode . ' transliteration collision');
                state234($cid, $path, '<p>Cyrillic content</p>', $mode . ' original collision file untouched');
                rpc234('update_element', array('id'=>$cid,'templatename'=>$name.'-новая','content'=>'<p>updated Cyrillic</p>'));
                state234($cid, $path, '<p>updated Cyrillic</p>', $mode . ' assigned path preserved');
            }
            // Normal automatic conversion must still work when no path was set.
            $name = $tag . '-' . $mode . '-automatic';
            $generated = $relDir . $name . '.tpl';
            $id = create234($name, '<p>auto initial</p>');
            state234($id, $generated, '<p>auto initial</p>', $mode . ' automatic conversion');
            $newName = $name . '-renamed';
            rpc234('update_element', array('id' => $id, 'templatename' => $newName, 'content' => '<p>auto updated</p>'));
            state234($id, $generated, '<p>auto updated</p>', $mode . ' renamed template keeps assigned path');
            native234((string)get234($id)->get('templatename') === $newName, $mode . ' actual rename');
            native234(!file_exists($dir . $newName . '.tpl'), $mode . ' no duplicate file after rename');
        }
        echo 'AUTO_STATIC_NATIVE_' . strtoupper($variant) . '_OK ' . $platform . ' ' . $mode . PHP_EOL;
    }
    if ($variant === 'baseline') { native234($defects === 4, 'four original defects reproduced'); }
    echo 'ISSUE234_NATIVE_OK variant=' . $variant . ' platform=' . $platform . ' checks=' . $checks . ' defects=' . $defects . PHP_EOL;
} finally {
    foreach ($ids as $id) {
        $row = $modx->getObject($class, $id, false);
        if ($row) { $row->remove(); }
    }
    foreach (glob($dir . $tag . '-*.tpl') as $path) { if (is_file($path)) { unlink($path); } }
}
