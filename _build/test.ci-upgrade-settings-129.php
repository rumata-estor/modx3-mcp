<?php
// Compare all administrator settings across a transport upgrade on disposable CI.
$config = (string)getenv('MODX_CONFIG_CORE');
$temp = (string)getenv('RUNNER_TEMP');
if (PHP_SAPI !== 'cli' || getenv('MODXMCP_DISPOSABLE_CI') !== '1'
    || strpos($temp, '/home/runner/') !== 0 || !is_file($config)
    || realpath($config) !== realpath($temp . '/modx-site/config.core.php')) exit(3);
require $config;
if (is_file(MODX_CORE_PATH . 'src/Revolution/modX.php')) {
    require MODX_CORE_PATH . 'vendor/autoload.php';
    $modx = \MODX\Revolution\modX::getInstance();
    $class = 'MODX\\Revolution\\modSystemSetting';
} else {
    require MODX_CORE_PATH . 'model/modx/modx.class.php';
    $modx = new modX();
    $class = 'modSystemSetting';
}
$modx->initialize('mgr');
$mode = isset($argv[1]) ? $argv[1] : '';
if (!in_array($mode, array('seed', 'verify'), true)) exit(2);
$values = array(
    'enabled' => '0',
    'api_token' => bin2hex(random_bytes(32)),
    'service_user_id' => '1',
    'audit_log' => '0',
    'debug' => '1',
    'auto_static' => '1',
    'disabled_groups' => 'versionx,migx,access',
    'allow_run_processor' => '1',
    'max_payload_bytes' => '524288',
    'max_read_bytes' => '131072',
    'allow_root_filesystem_read' => '1',
    'require_https' => '1',
    'trust_proxy_https' => '1',
    'allowed_ips' => '127.0.0.1,::1',
    'component_code_roots' => 'core/components',
    'core_path' => MODX_CORE_PATH . 'components/modxmcp/',
);
$hashes = array();
foreach ($values as $suffix => $value) {
    $key = 'modxmcp.' . $suffix;
    $setting = $modx->getObject($class, array('key' => $key), false);
    if (!$setting) throw new RuntimeException('Missing setting: ' . $key);
    if ($mode === 'seed') {
        $setting->set('value', $value);
        if (!$setting->save()) throw new RuntimeException('Fixture save failed: ' . $key);
    }
    $setting = $modx->getObject($class, array('key' => $key), false);
    $actual = (string)$setting->get('value');
    if ($mode === 'seed' && $actual !== $value) throw new RuntimeException('Fixture readback failed: ' . $key);
    $hashes[$key] = hash('sha256', $actual);
}
ksort($hashes);
$path = $temp . '/settings-before-upgrade.json';
if ($mode === 'seed') {
    if (file_put_contents($path, json_encode($hashes)) === false) throw new RuntimeException('Snapshot failed');
    echo 'SETTINGS_FIXTURE_SEEDED count=' . count($hashes) . PHP_EOL;
} else {
    $before = json_decode(file_get_contents($path), true);
    if (!is_array($before) || count($before) !== count($hashes)) throw new RuntimeException('Snapshot mismatch');
    foreach ($hashes as $key => $hash) {
        if (!isset($before[$key]) || !hash_equals($before[$key], $hash)) throw new RuntimeException('Setting changed: ' . $key);
        echo 'SETTING_PRESERVED ' . $key . PHP_EOL;
    }
    echo 'ALL_USER_SETTINGS_PRESERVED count=' . count($hashes) . PHP_EOL;
}
