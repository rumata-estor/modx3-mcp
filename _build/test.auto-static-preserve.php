<?php
$root = dirname(__DIR__) . '/core/components/modxmcp';
$mode = $argv[1] ?? 'modular';
if ($mode === 'modular') {
    class ModxMCPClientException extends Exception {}
    require $root . '/src/Autoloader.php';
    \ModxMcp\Autoloader::register($root . '/src');
} elseif ($mode === 'modx2') {
    require $root . '/legacy/modx2/modxmcp.class.php';
} elseif ($mode === 'modx3') {
    require $root . '/model/modxmcp.class.php';
} else { throw new RuntimeException('Invalid test mode'); }

class Element234 {
    public $data;
    public $saves = 0;
    public function __construct(array $data) { $this->data = $data; }
    public function get($name) { return $this->data[$name] ?? null; }
    public function set($name, $value) { $this->data[$name] = $value; }
    public function save() { ++$this->saves; return true; }
}
class Context234 {
    public $element;
    public $base;
    public function modx() { return $this; }
    public function platform() { return $this; }
    public function className($type) { return $type; }
    public function getOption($name) { return $name === 'base_path' ? $this->base . '/' : null; }
    public function getObject($class, $id, $cache = true) { return $this->element; }
}
function check234($ok, $label) {
    if (!$ok) { throw new RuntimeException('AUTO_STATIC_FAIL ' . $label); }
}
function clean234($dir) {
    if (!is_dir($dir)) { return; }
    foreach (new FilesystemIterator($dir) as $item) {
        if ($item->isDir() && !$item->isLink()) { clean234($item->getPathname()); }
        else { unlink($item->getPathname()); }
    }
    rmdir($dir);
}
$c = new Context234();
$c->base = sys_get_temp_dir() . '/modxmcp-auto-static-' . bin2hex(random_bytes(6));
$dir = $c->base . '/core/elements/templates';
mkdir($dir, 0700, true);
if ($mode === 'modular') {
    $make = function ($auto) use ($c) {
        return \ModxMcp\Tools\ElementMutationSupport::makeStatic($c, 'template', 42, $auto);
    };
} else {
    $ref = new ReflectionClass('modxMCP');
    $mcp = $ref->newInstanceWithoutConstructor();
    $mcp->modx = $c;
    $mcp->config = array('corePath' => $root);
    $method = $ref->getMethod('makeElementStatic');
    $method->setAccessible(true);
    $make = function ($auto) use ($method, $mcp) {
        return $method->invoke($mcp, 'template', 42, $auto);
    };
}
try {
    $path = 'core/elements/templates/chosen.tpl';
    file_put_contents($c->base . '/' . $path, 'existing file');
    $c->element = new Element234(array('templatename' => 'generated-name', 'content' => 'DB content',
        'static' => true, 'static_file' => $path, 'source' => 7));
    $result = $make(true);
    check234($result['static_file'] === $path && $c->element->get('static_file') === $path, 'preserve chosen path');
    check234($c->element->get('source') === 7 && $c->element->saves === 0, 'preserve source / no redundant save');
    check234(file_get_contents($c->base . '/' . $path) === 'existing file' && !file_exists($dir . '/generated-name.tpl'), 'no extra write');

    $c->element = new Element234(array('templatename' => 'new-dynamic', 'content' => 'dynamic content',
        'static' => false, 'static_file' => '', 'source' => 0));
    $result = $make(true);
    check234($result['static_file'] === 'core/elements/templates/new-dynamic.tpl'
        && (bool)$c->element->get('static') && $c->element->get('source') === 1
        && file_get_contents($dir . '/new-dynamic.tpl') === 'dynamic content', 'dynamic auto conversion preserved');

    $c->element = new Element234(array('templatename' => 'missing-path', 'content' => 'missing path',
        'static' => true, 'static_file' => '', 'source' => 0));
    $result = $make(true);
    check234($result['static_file'] === 'core/elements/templates/missing-path.tpl'
        && file_get_contents($dir . '/missing-path.tpl') === 'missing path', 'incomplete static conversion preserved');

    $c->element = new Element234(array('templatename' => 'explicit-conversion', 'content' => 'explicit',
        'static' => true, 'static_file' => $path, 'source' => 7));
    $result = $make(false);
    check234($result['static_file'] === 'core/elements/templates/explicit-conversion.tpl'
        && file_get_contents($dir . '/explicit-conversion.tpl') === 'explicit', 'explicit make_static contract unchanged');
    // Cyrillic, mixed names, empty transliteration and collision handling.
    foreach (array('Главная'=>'Glavnaya', 'Услуга (service)'=>'Usluga-service',
        'Щука ёж'=>'Shchuka-yozh', 'ASCII.Name'=>'ASCII.Name', 'ъь'=>'template-42',
        '../Главная/..'=>'Glavnaya') as $name=>$slug) {
        $c->element = new Element234(array('templatename'=>$name,'content'=>'fixture '.$name,
            'static'=>false,'static_file'=>'','source'=>0));
        $expected = $dir . '/' . $slug . '.tpl';
        $collision = file_exists($expected);
        $result = $make(true);
        $actual = $collision ? $slug . '-42' : $slug;
        check234($result['static_file'] === 'core/elements/templates/' . $actual . '.tpl', 'filename ' . $name);
        check234(file_get_contents($dir . '/' . $actual . '.tpl') === 'fixture ' . $name, 'content ' . $name);
    }
    check234(file_get_contents($dir . '/Glavnaya.tpl') === 'fixture Главная', 'original collision file preserved');
    $c->element = new Element234(array('templatename'=>'Главная','content'=>'third',
        'static'=>false,'static_file'=>'','source'=>0));
    $result = $make(true);
    check234($result['static_file'] === 'core/elements/templates/Glavnaya-42-2.tpl', 'occupied ID suffix');
    check234(file_get_contents($dir . '/Glavnaya-42.tpl') === 'fixture ../Главная/..', 'second collision file preserved');
    $name = str_repeat('щ', 100);
    $c->element = new Element234(array('templatename'=>$name,'content'=>'long','static'=>false,'static_file'=>'','source'=>0));
    $result = $make(true);
    check234(strlen(basename($result['static_file'])) <= 204, 'expanded name fits filesystem limit');
    echo "STATIC_FILENAME_235_OK $mode\n";
    echo "AUTO_STATIC_PRESERVE_OK $mode\n";
} finally { clean234($c->base); }
