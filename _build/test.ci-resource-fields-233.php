<?php
// Run exclusively on a fresh, disposable GitHub Actions site.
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
$class = $prefix . 'modResource';
$settingClass = $prefix . 'modSystemSetting';
$ctClass = $prefix . 'modContentType';
$tag = 'ci233-' . bin2hex(random_bytes(6));
$ids = array();
$checks = 0;
$defects = 0;
function native233($ok, $label) {
    global $checks;
    if (!$ok) { throw new RuntimeException('ISSUE233_FAIL ' . $label); }
    ++$checks;
}
native233(getenv('BUILD_PLATFORM') === $platform && modxMCP::VARIANT === $platform
    && (int)$modx->getVersionData()['version'] === ($is2 ? 2 : 3), 'actual installed platform');
function rpc233($action, array $data) {
    global $api, $modx;
    $modx->setOption('modxmcp.disabled_groups', '');
    // Independent HTTP calls have fresh native error state; mirror that in this CLI fixture.
    if ($modx->error) { $modx->error->reset(); }
    return $api->processRequest($action, 'resource', array('type' => 'resource') + $data);
}
function row233($id) {
    global $modx, $class;
    $row = $modx->getObject($class, $id, false);
    native233((bool)$row, 'fixture exists');
    return $row;
}
function date233($row, $field) {
    $value = $row->get($field);
    return empty($value) ? 0 : (is_numeric($value) ? (int)$value : strtotime($value));
}
function checkFields233($id, array $expected, $phase) {
    $row = row233($id);
    $read = rpc233('get_element', array('id' => $id));
    foreach ($expected as $key => $value) {
        if (in_array($key, array('pub_date', 'unpub_date', 'publishedon'), true)) {
            native233(date233($row, $key) === $value, $phase . ' persisted date ' . $key);
        } elseif (is_int($value)) {
            // xPDO maps published to boolean; false and numeric zero are equivalent.
            native233((int)$row->get($key) === $value, $phase . ' DB ' . $key . ' actual=' . json_encode($row->get($key)));
            native233(array_key_exists($key, $read) && (int)$read[$key] === $value, $phase . ' API ' . $key);
        } else {
            native233((string)$row->get($key) === (string)$value, $phase . ' DB ' . $key);
            native233(array_key_exists($key, $read) && (string)$read[$key] === (string)$value, $phase . ' API ' . $key);
        }
    }
}
function create233(array $data) {
    global $ids;
    $created = rpc233('create_element', $data + array('template' => 0, 'parent' => 0, 'context_key' => 'web', 'published' => 1));
    $id = (int)($created['id'] ?? 0);
    native233($id > 0, 'returned ID');
    $ids[] = $id;
    return $id;
}
function setting233($key, $value) {
    global $modx, $settingClass;
    $row = $modx->getObject($settingClass, array('key' => $key));
    native233((bool)$row, 'system setting exists ' . $key);
    $row->set('value', (string)$value);
    native233($row->save(), 'save fixture setting ' . $key);
    $modx->setOption($key, $value);
}
try {
    setting233('friendly_urls', 1);
    setting233('cache_alias_map', 0);
    $modx->getCacheManager()->refresh();
    $modx->setOption('friendly_urls', true);
    $modx->setOption('cache_alias_map', false);
    $web = $modx->getContext('web');
    $web->prepare(true);
    $xml = $modx->getObject($ctClass, array('mime_type' => 'text/xml'));
    if (!$xml) { $xml = $modx->getObject($ctClass, array('mime_type' => 'application/xml')); }
    native233((bool)$xml, 'native XML content type');
    $xmlId = (int)$xml->get('id');
    $now = time();
    $old = 1670934120;
    $until = $now + 86400 * 10 + 17;
    $later = $now + 86400 * 5 + 13;
    foreach (array('modular', 'legacy') as $mode) {
        $api = new modxMCP($modx);
        $runtime = new ReflectionProperty('modxMCP', 'modularRuntime');
        $runtime->setAccessible(true);
        native233($runtime->getValue($api) !== null, 'modular runtime available');
        if ($mode === 'legacy') { $runtime->setValue($api, null); }
        $name = $tag . '-' . $mode;
        $uri = $name . '-sitemap.xml';
        $expected = array('uri' => $uri, 'uri_override' => 1, 'content_type' => $xmlId,
            'publishedon' => $old, 'unpub_date' => $until,
            'link_attributes' => 'rel="nofollow"', 'hide_children_in_tree' => 1);
        $id = create233(array('name' => $name, 'alias' => $name, 'content' => '<urlset/>') + $expected);
        if ($variant === 'baseline') {
            $row = row233($id);
            native233((string)$row->get('uri') !== $uri && !(int)$row->get('uri_override'), $mode . ' original URI defect');
            native233((int)$row->get('content_type') !== $xmlId && date233($row, 'publishedon') !== $old, $mode . ' original XML/date defect');
            native233(date233($row, 'unpub_date') === 0 && (int)$row->get('hide_children_in_tree') === 0, $mode . ' original schedule/tree defect');
            ++$defects;
            continue;
        }
        checkFields233($id, $expected, $mode . ' create');
        native233((int)$modx->findResource($uri, 'web') === $id, $mode . ' native URI resolution');
        native233((int)row233($id)->get('published') === 1, $mode . ' actually published');
        $newUri = $name . '-changed.xml';
        $changed = array('uri' => $newUri, 'uri_override' => 1, 'content_type' => $xmlId,
            'publishedon' => '2021-08-03T11:12:13+02:00', 'unpub_date' => (string)($until + 99),
            'link_attributes' => 'rel="noopener"', 'hide_children_in_tree' => 0);
        rpc233('update_element', array('id' => $id) + $changed);
        $changed['publishedon'] = strtotime($changed['publishedon']);
        $changed['unpub_date'] = (int)$changed['unpub_date'];
        checkFields233($id, $changed, $mode . ' update');
        native233((int)$modx->findResource($newUri, 'web') === $id, $mode . ' updated URI resolution');
        rpc233('update_element', array('id' => $id, 'content' => '<urlset><url/></urlset>'));
        checkFields233($id, $changed, $mode . ' partial update');
        native233((string)row233($id)->get('content') === '<urlset><url/></urlset>', $mode . ' content persisted');
        try {
            rpc233('update_element', array('id' => $id, 'content' => 'must-not-write', 'publishedon' => 'invalid date'));
            throw new RuntimeException('Invalid date accepted');
        } catch (ModxMCPClientException $e) {
            native233(strpos($e->getMessage(), 'Invalid resource date') !== false, $mode . ' invalid date rejected');
        }
        native233((string)row233($id)->get('content') === '<urlset><url/></urlset>', $mode . ' rejected request did not mutate');
        $scheduled = create233(array('name' => $name . '-scheduled', 'alias' => $name . '-scheduled',
            'pub_date' => $later, 'unpub_date' => $until, 'content' => 'scheduled'));
        checkFields233($scheduled, array('pub_date' => $later, 'unpub_date' => $until, 'published' => 0), $mode . ' future schedule');
        rpc233('update_element', array('id' => $scheduled, 'content' => 'scheduled partial'));
        checkFields233($scheduled, array('pub_date' => $later, 'unpub_date' => $until, 'published' => 0), $mode . ' schedule preserved');
        rpc233('update_element', array('id' => $scheduled, 'pub_date' => 0, 'unpub_date' => 0));
        checkFields233($scheduled, array('pub_date' => 0, 'unpub_date' => 0, 'published' => 0), $mode . ' clear schedule');
        // Native site-start protection must still block scheduling unpublication.
        $home = (int)$modx->getOption('site_start');
        try {
            rpc233('update_element', array('id' => $home, 'unpub_date' => $until));
            throw new RuntimeException('Native site-start protection bypassed');
        } catch (ModxMCPClientException $e) {
            native233(stripos($e->getMessage(), 'site_start') !== false, $mode . ' site-start rejection reason');
            native233(date233(row233($home), 'unpub_date') === 0, $mode . ' site-start protection');
        }
        echo 'RESOURCE_FIELDS_NATIVE_OK ' . $platform . ' ' . $mode . PHP_EOL;
    }
    if ($variant === 'baseline') { native233($defects === 2, 'both original defects reproduced'); }
    echo 'ISSUE233_NATIVE_OK variant=' . $variant . ' platform=' . $platform . ' checks=' . $checks . ' defects=' . $defects . PHP_EOL;
} finally {
    foreach ($ids as $id) {
        $row = $modx->getObject($class, $id, false);
        if ($row) { $row->remove(); }
    }
}
