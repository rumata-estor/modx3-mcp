<?php
// Run only on a fresh, disposable GitHub Actions site. No external requests.
$config = (string)getenv('MODX_CONFIG_CORE');
$temp = (string)getenv('RUNNER_TEMP');
if (PHP_SAPI !== 'cli' || getenv('MODXMCP_DISPOSABLE_CI') !== '1'
    || strpos($temp, '/home/runner/') !== 0 || !is_file($config)
    || realpath($config) !== realpath($temp . '/modx-site/config.core.php')) { exit(3); }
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
$checks = 0;
function checkNative232($ok, $label) {
    global $checks;
    if (!$ok) { throw new RuntimeException('ISSUE232_FAIL ' . $label); }
    ++$checks;
}
checkNative232(getenv('BUILD_PLATFORM') === $platform && modxMCP::VARIANT === $platform
    && (int)$modx->getVersionData()['version'] === ($is2 ? 2 : 3), 'actual installed platform');
$class = $prefix . 'modCategory';
$settingClass = $prefix . 'modSystemSetting';
$token = bin2hex(random_bytes(32));
$tag = 'ci232_' . bin2hex(random_bytes(6));
$names = array($tag . '_modular', $tag . '_legacy', $tag . '_http', $tag . '_denied');
$server = null;
$log = $temp . '/issue232-http.log';
function count232($name) {
    global $modx, $class;
    return (int)$modx->getCount($class, array('category' => $name));
}
function id232($name) {
    global $modx, $class;
    $row = $modx->getObject($class, array('category' => $name), false);
    return $row ? (int)$row->get('id') : 0;
}
function createData232($name) {
    return array('processor' => 'element/category/create', 'properties' => array('category' => $name, 'parent' => 0));
}
function resultId232($value) {
    return (int)($value['id'] ?? $value['object']['id'] ?? 0);
}
function options232(array $values) {
    global $modx, $settingClass;
    foreach ($values as $key => $value) {
        $row = $modx->getObject($settingClass, array('key' => $key));
        if (!$row) { throw new RuntimeException('Missing installed setting: ' . $key); }
        $row->set('value', (string)$value);
        checkNative232($row->save(), 'persist fixture setting ' . $key);
        $modx->setOption($key, $value);
    }
    $modx->getCacheManager()->refresh();
    foreach ($values as $key => $value) { $modx->setOption($key, $value); }
}
function rpcHttp232($action, array $data, $providedToken, $type = '') {
    $headers = "Content-Type: application/json\r\n";
    if ($providedToken !== '') { $headers .= 'X-MCP-Token: ' . $providedToken . "\r\n"; }
    $context = stream_context_create(array('http' => array(
        'method' => 'POST', 'header' => $headers,
        'content' => json_encode(array('action' => $action, 'type' => $type, 'data' => $data)),
        'ignore_errors' => true, 'timeout' => 20,
    )));
    $raw = file_get_contents('http://127.0.0.1:18732/assets/components/modxmcp/api.php', false, $context);
    if ($raw === false || !preg_match('/^HTTP\/\S+ (\d{3})/', $http_response_header[0] ?? '', $match)) {
        throw new RuntimeException('HTTP transport failure');
    }
    $body = json_decode($raw, true);
    if (!is_array($body)) { throw new RuntimeException('HTTP returned invalid JSON'); }
    return array((int)$match[1], $body);
}
try {
    // Loopback only. These persisted settings belong solely to the throwaway installation.
    options232(array('modxmcp.enabled' => '1', 'modxmcp.api_token' => $token,
        'modxmcp.require_https' => '0', 'modxmcp.allowed_ips' => '127.0.0.1',
        'modxmcp.allow_run_processor' => '0', 'modxmcp.disabled_groups' => '',
        'modxmcp.audit_log' => '1'));
    foreach (array('modular', 'legacy') as $index => $mode) {
        $api = new modxMCP($modx);
        $runtime = new ReflectionProperty('modxMCP', 'modularRuntime');
        $runtime->setAccessible(true);
        checkNative232($runtime->getValue($api) !== null, 'modular runtime available');
        if ($mode === 'legacy') { $runtime->setValue($api, null); }
        $name = $names[$index];
        $modx->setOption('modxmcp.allow_run_processor', false);
        try {
            $api->processRequest('run_processor', '', createData232($name));
            throw new RuntimeException('disabled native call succeeded');
        } catch (ModxMCPClientException $e) {
            checkNative232(strpos($e->getMessage(), 'disabled') !== false, $mode . ' disabled denial');
        }
        checkNative232(count232($name) === 0, $mode . ' no denied mutation');
        $modx->setOption('modxmcp.allow_run_processor', true);
        $result = $api->processRequest('run_processor', '', createData232($name));
        checkNative232(is_array($result) && resultId232($result) > 0, $mode . ' successful native response');
        checkNative232(count232($name) === 1 && id232($name) === resultId232($result), $mode . ' exactly one real category / matching ID');
        $list = $api->processRequest('run_processor', '', array('processor' => 'element/chunk/getlist', 'properties' => array('limit' => 2)));
        checkNative232(is_array($list) && isset($list['results']) && isset($list['total']), $mode . ' native list envelope');
        echo 'NATIVE_OK ' . $platform . ' ' . $mode . PHP_EOL;
    }
    $modx->setOption('modxmcp.allow_run_processor', false);
    $server = proc_open(array(PHP_BINARY, '-S', '127.0.0.1:18732', '-t', dirname($config)),
        array(0 => array('pipe', 'r'), 1 => array('file', $log, 'a'), 2 => array('file', $log, 'a')), $pipes, dirname($config));
    checkNative232(is_resource($server), 'loopback server started');
    fclose($pipes[0]);
    $ready = false;
    for ($i = 0; $i < 50; ++$i) {
        $socket = @fsockopen('127.0.0.1', 18732, $errno, $errstr, 0.1);
        if ($socket) { fclose($socket); $ready = true; break; }
        usleep(100000);
    }
    checkNative232($ready, 'loopback server ready');
    list($status, $body) = rpcHttp232('run_processor', createData232($names[3]), '');
    checkNative232($status === 401 && $body['success'] === false && count232($names[3]) === 0, 'unauthenticated request denied');
    list($status, $body) = rpcHttp232('run_processor', createData232($names[3]), $token);
    checkNative232($status === 400 && $body['success'] === false && count232($names[3]) === 0, 'disabled HTTP request denied');
    options232(array('modxmcp.allow_run_processor' => '1'));
    list($status, $body) = rpcHttp232('run_processor', createData232($names[2]), $token);
    checkNative232($status === 200 && $body['success'] === true && is_array($body['data']), 'HTTP create returns 200 success');
    checkNative232(resultId232($body['data']) > 0 && count232($names[2]) === 1 && id232($names[2]) === resultId232($body['data']), 'HTTP response matches exactly one real category');
    list($status, $body) = rpcHttp232('run_processor', array('processor' => 'element/chunk/getlist', 'properties' => array('limit' => 2)), $token);
    checkNative232($status === 200 && $body['success'] === true && isset($body['data']['results']), 'HTTP list returns 200 and results');
    list($status, $body) = rpcHttp232('run_processor', array('processor' => 'element/category/create', 'properties' => array('category' => '')), $token);
    checkNative232($status === 400 && $body['success'] === false, 'native validation error remains HTTP 400');
    echo 'ISSUE232_NATIVE_HTTP_OK platform=' . $platform . ' php=' . PHP_VERSION . ' checks=' . $checks . PHP_EOL;
} finally {
    if (is_resource($server)) { proc_terminate($server); proc_close($server); }
    foreach ($names as $name) {
        foreach ($modx->getCollection($class, array('category' => $name)) as $row) { $row->remove(); }
    }
}
