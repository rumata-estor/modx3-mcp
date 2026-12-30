<?php
// Isolated regression: real tool and both legacy dispatchers, synthetic processor responses.
$root = dirname(__DIR__) . '/core/components/modxmcp';
$variant = isset($argv[1]) ? $argv[1] : 'modular';
if ($variant === 'modular') {
    class ModxMCPClientException extends Exception {}
    require_once $root . '/src/Autoloader.php';
    \ModxMcp\Autoloader::register($root . '/src');
} elseif ($variant === 'modx2') {
    require_once $root . '/legacy/modx2/modxmcp.class.php';
} elseif ($variant === 'modx3') {
    require_once $root . '/model/modxmcp.class.php';
} else {
    throw new Exception('Unknown variant');
}
class Response232 {
    private $raw;
    private $error;
    public function __construct($raw, $error = false) { $this->raw = $raw; $this->error = $error; }
    public function getResponse() { return $this->raw; }
    public function getObject() { return array('fallback' => true); }
    public function isError() { return $this->error; }
    public function getMessage() { return 'processor refused'; }
    public function hasFieldErrors() { return false; }
    public function getFieldErrors() { return array(); }
}
class FakeModx232 {
    const LOG_LEVEL_INFO = 1;
    public $enabled = true;
    public $response;
    public $calls = 0;
    public $logs = array();
    public $user = null;
    public $core;
    public function getOption($key, $options = null, $default = null) {
        if ($key === 'modxmcp.allow_run_processor') { return $this->enabled; }
        if ($key === 'modxmcp.audit_log') { return true; }
        if ($key === 'core_path') { return $this->core; }
        return $default;
    }
    public function runProcessor($name, $props = array(), $options = array()) {
        ++$this->calls;
        return $this->response;
    }
    public function log($level, $message) { $this->logs[] = $message; }
}
class_alias('FakeModx232', 'modX');
class_alias('FakeModx232', 'MODX\\Revolution\\modX');
class Context232 {
    private $modx;
    public function __construct($modx) { $this->modx = $modx; }
    public function modx() { return $this->modx; }
    public function platform() { return $this; }
    public function runProcessor($modx, $name, $props) { return $modx->runProcessor($name, $props); }
    public function processorTarget($name) { return $name; }
}
function check232($condition, $message) {
    if (!$condition) { throw new Exception($message); }
}
$m = new FakeModx232();
$m->core = sys_get_temp_dir() . '/modxmcp-232-' . bin2hex(random_bytes(8));
mkdir($m->core, 0700);
try {
    if ($variant === 'modular') {
        $tool = new \ModxMcp\Tools\RunProcessorTool();
        check232($tool->isMutation(), 'mutation classification changed');
        $ctx = new Context232($m);
        $invoke = function () use ($tool, $ctx) {
            return $tool->execute($ctx, array('processor' => 'example/create'));
        };
    } else {
        $ref = new ReflectionClass('modxMCP');
        $tool = $ref->newInstanceWithoutConstructor();
        $tool->modx = $m;
        $method = $ref->getMethod('runProcessorPassthrough');
        $method->setAccessible(true);
        $invoke = function () use ($method, $tool) {
            return $method->invoke($tool, array('processor' => 'example/create'));
        };
    }
    $payload = array('success' => true, 'message' => 'created', 'object' => array('id' => 42));
    // Preserve the established PHP 7 normalized array response; JSON retains its original envelope.
    $cases = array(
        array($payload, array('id' => 42)),
        array(json_encode($payload), $payload),
        array(array('success' => true, 'object' => array()), array('success' => true)),
        array(array('total' => 1, 'results' => array(array('id' => 42))), array('total' => 1, 'results' => array(array('id' => 42)))),
        array('not JSON', array('fallback' => true)),
        array(null, array('fallback' => true)),
    );
    foreach ($cases as $case) {
        $m->response = new Response232($case[0]);
        $before = $m->calls;
        $audit = count($m->logs);
        check232($invoke() === $case[1], 'response contract mismatch');
        check232($m->calls === $before + 1, 'processor executed more than once');
        check232(count($m->logs) === $audit + 1, 'audit count mismatch');
    }
    $m->response = new Response232($payload, true);
    $audit = count($m->logs);
    try { $invoke(); throw new Exception('accepted processor error'); }
    catch (ModxMCPClientException $e) { check232($e->getMessage() === 'processor refused', 'wrong error'); }
    check232(count($m->logs) === $audit, 'error audit behavior changed');
    $m->enabled = false;
    $before = $m->calls;
    try { $invoke(); throw new Exception('disabled tool executed'); }
    catch (ModxMCPClientException $e) { check232(strpos($e->getMessage(), 'disabled') !== false, 'wrong denial'); }
    check232($m->calls === $before, 'disabled tool reached processor');
    echo "PASS: $variant — response types, compatibility, single execution, audit, errors, disabled gate\n";
} finally {
    $dir = $m->core . '/components/modxmcp/logs';
    if (is_file($dir . '/audit.log')) { unlink($dir . '/audit.log'); }
    foreach (array($dir, dirname($dir), dirname(dirname($dir)), $m->core) as $path) {
        if (is_dir($path)) { rmdir($path); }
    }
}
