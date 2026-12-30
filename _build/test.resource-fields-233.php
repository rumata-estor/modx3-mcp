<?php
$root = dirname(__DIR__) . '/core/components/modxmcp';
$mode = $argv[1] ?? 'modular';
if ($mode === 'modular') {
    class ModxMCPClientException extends Exception {}
    require $root . '/src/Autoloader.php';
    \ModxMcp\Autoloader::register($root . '/src');
    $normalize = function (array $data) { return \ModxMcp\Tools\ElementMutationSupport::normalizeResourceDates($data); };
    $filter = function ($type, array $data) { return \ModxMcp\Tools\ElementMutationSupport::filterData($type, $data); };
} else {
    if (!in_array($mode, array('modx2', 'modx3'), true)) { throw new RuntimeException('Invalid test mode'); }
    require $root . ($mode === 'modx2' ? '/legacy/modx2/modxmcp.class.php' : '/model/modxmcp.class.php');
    $ref = new ReflectionClass('modxMCP');
    $mcp = $ref->newInstanceWithoutConstructor();
    $method = $ref->getMethod('normalizeResourceDates');
    $method->setAccessible(true);
    $normalize = function (array $data) use ($method, $mcp) { return $method->invoke($mcp, $data); };
    $method = $ref->getMethod('filterProcessorData');
    $method->setAccessible(true);
    $filter = function ($type, array $data) use ($method, $mcp) { return $method->invoke($mcp, $type, $data); };
}
function assert233($ok, $label) {
    if (!$ok) { throw new RuntimeException('RESOURCE_FIELDS_FAIL ' . $label); }
}
date_default_timezone_set('Europe/Amsterdam');
$fields = array('uri' => 'sitemap.xml', 'uri_override' => 1, 'content_type' => 2,
    'publishedon' => 1670934120, 'pub_date' => '1893456000',
    'unpub_date' => '2030-01-02T03:04:05+03:00', 'link_attributes' => 'rel="nofollow"',
    'hide_children_in_tree' => 1);
assert233($filter('resource', $fields) === $fields, 'all eight fields retained');
assert233($filter('chunk', $fields) === array(), 'resource-only fields remain restricted');
assert233($filter('resource', array('createdby' => 4, 'publishedby' => 5, 'deleted' => 1, 'properties' => array('x'))) === array(), 'unrelated privileged fields not added');
$normalized = $normalize($fields);
assert233(strtotime($normalized['publishedon']) === 1670934120, 'integer timestamp');
assert233(strtotime($normalized['pub_date']) === 1893456000, 'numeric string timestamp');
assert233(strtotime($normalized['unpub_date']) === strtotime($fields['unpub_date']), 'ISO offset preserved');
assert233($normalize(array('pub_date' => 0, 'unpub_date' => '', 'publishedon' => '0')) === array('pub_date' => 0, 'unpub_date' => 0, 'publishedon' => 0), 'zero dates');
assert233($normalize(array('content' => 'changed')) === array('content' => 'changed'), 'omitted dates unchanged');
foreach (array('nonsense date', array(1), false, -1, 123.5, '99999999999999999999999999999') as $bad) {
    try {
        $normalize(array('publishedon' => $bad));
        throw new RuntimeException('Invalid date accepted');
    } catch (ModxMCPClientException $e) {
        assert233(strpos($e->getMessage(), 'Invalid resource date') !== false, 'explicit validation error');
    }
}
echo 'RESOURCE_FIELDS_OK ' . $mode . PHP_EOL;
