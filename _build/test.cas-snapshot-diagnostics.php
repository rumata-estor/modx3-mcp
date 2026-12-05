<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Реальные пути проверки снимка CAS на изолированных тестовых данных.
 * EN: Exercise actual CAS snapshot checks with isolated fake MODX/DB adapters.
 */
class ModxMCPClientException extends RuntimeException {}
$root = dirname(__DIR__).'/core/components/modxmcp/src/';
foreach (array('Tools/ToolInterface.php','Tools/ElementSupport.php',
    'Tools/ElementGetTool.php','Tools/StateSupport.php',
    'Diagnostics/ErrorCatalog.php') as $file) {
    require_once $root.$file;
}
use ModxMcp\Tools\StateSupport;
use ModxMcp\Diagnostics\ErrorCatalog;
class SnapshotDiagnosticStatement {
    private $value;
    public function __construct($value) {$this->value=$value;}
    public function execute($args) {return true;}
    public function fetchColumn() {return $this->value;}
}
class SnapshotDiagnosticDb {
    public $path;
    public $revision=12;
    public $lock=true;
    public $locksAcquired=0;
    public $locksReleased=0;
    public function getOption($key,$options=null,$default=null) {return $this->path;}
    public function query($sql) {return new SnapshotDiagnosticStatement('disposable');}
    public function getTableName($class) {return 'fake_settings';}
    public function prepare($sql) {
        if (strpos($sql,'GET_LOCK')!==false) {
            if ($this->lock) $this->locksAcquired++;
            return new SnapshotDiagnosticStatement($this->lock?'1':'0');
        }
        if (strpos($sql,'RELEASE_LOCK')!==false) {
            $this->locksReleased++;
            return new SnapshotDiagnosticStatement('1');
        }
        if (strpos($sql,'SELECT `value`')===0) return new SnapshotDiagnosticStatement($this->revision);
        throw new RuntimeException('Unexpected SQL in fake diagnostic fixture.');
    }
}
class SnapshotDiagnosticResponse {
    private $content;
    public function __construct($content) {$this->content=$content;}
    public function isError() {return false;}
    public function getObject() {return array('id'=>136,'name'=>'fixture','snippet'=>$this->content,'static'=>0);}
}
class SnapshotDiagnosticPlatform {
    public $content='initial';
    public function className($type) {return $type;}
    public function runProcessor($modx,$action,$args) {
        if ($action!=='element/chunk/get' || $args['id']!==136)
            throw new RuntimeException('Unexpected processor in fake diagnostic fixture.');
        return new SnapshotDiagnosticResponse($this->content);
    }
}
class SnapshotDiagnosticContext {
    public $db;
    public $adapter;
    public function __construct($path) {
        $this->db=new SnapshotDiagnosticDb();
        $this->db->path=$path;
        $this->adapter=new SnapshotDiagnosticPlatform();
    }
    public function modx() {return $this->db;}
    public function platform() {return $this->adapter;}
}
function checkSnapshotDiagnostic($ok,$label) {
    if (!$ok) throw new RuntimeException('CAS_SNAPSHOT_DIAGNOSTIC_FAIL '.$label);
}
function expectSnapshotDiagnostic($code,$callback,$retry) {
    try {$callback();}
    catch (ModxMCPClientException $e) {
        $fields=ErrorCatalog::fields($e->getMessage());
        checkSnapshotDiagnostic($fields['code']===$code,$code.' classification');
        checkSnapshotDiagnostic($fields['outcome']==='not_applied',$code.' outcome');
        checkSnapshotDiagnostic($fields['retry_policy']===$retry,$code.' retry');
        return;
    }
    throw new RuntimeException('Expected refusal '.$code);
}
$path=sys_get_temp_dir().'/modxmcp-cas-diag-'.bin2hex(random_bytes(6));
if (!mkdir($path,0700)) throw new RuntimeException('Cannot create disposable fixture.');
try {
    $ctx=new SnapshotDiagnosticContext($path);
    $selector=array('role'=>'target','type'=>'chunk','id'=>136);
    $state=StateSupport::observedState($ctx,array('read_set'=>array($selector)));
    checkSnapshotDiagnostic($state['site_revision']===12,'revision');
    checkSnapshotDiagnostic((bool)preg_match('/^[a-f0-9]{64}$/D',$state['read_set'][0]['fingerprint']),'valid snapshot');
    $guard=array('observed_site_revision'=>12,'strict_site_revision'=>true,'read_set'=>$state['read_set']);
    StateSupport::assertPreconditions($ctx,$guard);
    expectSnapshotDiagnostic('CAS_SNAPSHOT_INVALID',function() use ($ctx) {
        StateSupport::observedState($ctx,array('read_set'=>'invalid'));
    },'after_client_fix');
    expectSnapshotDiagnostic('CAS_SNAPSHOT_INVALID',function() use ($ctx,$selector) {
        StateSupport::observedState($ctx,array('read_set'=>array_fill(0,33,$selector)));
    },'after_client_fix');
    foreach (array(array('type'=>'chunk'),array('type'=>'unsupported','id'=>136),$selector) as $index=>$bad) {
        expectSnapshotDiagnostic('CAS_SELECTOR_INVALID',function() use ($ctx,$bad,$index) {
            StateSupport::observedState($ctx,array('read_set'=>$index===2?$bad:array($bad)));
        },'after_client_fix');
    }
    expectSnapshotDiagnostic('CAS_TARGET_INCOMPLETE',function() use ($ctx,$selector) {
        StateSupport::observedState($ctx,array('read_set'=>array($selector+array('fields'=>array('snippet')))));
    },'after_client_fix');
    $ctx->db->lock=false;
    expectSnapshotDiagnostic('CAS_LOCK_UNAVAILABLE',function() use ($ctx,$selector) {
        StateSupport::observedState($ctx,array('read_set'=>array($selector)));
    },'after_admin_check');
    $ctx->db->lock=true;
    $ctx->db->revision=13;
    expectSnapshotDiagnostic('STALE_STATE',function() use ($ctx,$guard) {
        StateSupport::assertPreconditions($ctx,$guard);
    },'after_review');
    $ctx->db->revision=12;
    $ctx->adapter->content='changed';
    expectSnapshotDiagnostic('STALE_STATE',function() use ($ctx,$guard) {
        StateSupport::assertPreconditions($ctx,$guard);
    },'after_review');
    checkSnapshotDiagnostic($ctx->db->locksAcquired===$ctx->db->locksReleased,'all acquired locks released');
    echo "CAS_SNAPSHOT_DIAGNOSTICS_OK valid_snapshot=1 refusals=9 locks_balanced=1\n";
} finally {
    @unlink($path.'/modxmcp/runtime-cas.lock');
    @rmdir($path.'/modxmcp');
    @rmdir($path);
}
