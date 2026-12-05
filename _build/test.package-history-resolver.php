<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Проверка безопасного снятия отметки установки старых пакетов.
 * EN: Fail-closed tests for retiring superseded package installation markers.
 */
class xPDOTransport {
    const PACKAGE_ACTION='package_action';
    const ACTION_UNINSTALL=0;
    const ACTION_INSTALL=1;
    const ACTION_UPGRADE=2;
    const PREEXISTING_MODE='preexisting_mode';
    const RESTORE_PREEXISTING=2;
    public static function compareSignature($a,$b) {
        return version_compare(substr($a,strpos($a,'-')+1),substr($b,strpos($b,'-')+1));
    }
}
class HistoryPackage {
    public $data;
    public $saves=0;public $removes=0;public $removeFail=false;public $customWorkspace=false;
    public $fail=false;
    public function __construct($signature,$name,$installed='2026-01-01 00:00:00'){
        $this->data=array('signature'=>$signature,'package_name'=>$name,'installed'=>$installed,'workspace'=>1,'provider'=>0,'source'=>$signature.'.transport.zip');
    }
    public function get($k){return $this->data[$k];}
    public function set($k,$v){$this->data[$k]=$v;return true;}
    public function save(){$this->saves++;return !$this->fail;}
    public function getOne($name){return new HistoryWorkspace($this->customWorkspace);}
    public function removePackage($force=false,$uninstall=true){$this->removes++;return !$force && !$uninstall && !$this->get('installed') && !$this->removeFail;}
}
class HistoryWorkspace {
    private $custom;public function __construct($custom){$this->custom=$custom;}
    public function get($key){return $this->custom ? MODX_ASSETS_PATH : MODX_CORE_PATH;}
}
class HistoryQuery {
    private $value;private $fail;
    public function __construct($value,$fail){$this->value=$value;$this->fail=$fail;}
    public function select($v){}
    public function limit($v){}
    public function prepare(){return $this;}
    public function execute(){return !$this->fail;}
    public function fetchColumn(){return $this->value;}
    public function errorCode(){return '00000';}
    public function closeCursor(){}
}
class HistoryModx {
    public $major;public $records;public $queryFail=false;public $present=false;public $missingCurrent=false;
    public function __construct($major,$records){$this->major=$major;$this->records=$records;}
    public function getVersionData(){return array('version'=>$this->major);}
    public function getObject($class,$criteria,$cache=false){
        if($this->missingCurrent)return null;
        foreach($this->records as $r)if($r->get('signature')===$criteria['signature'])return $r;
        return null;
    }
    public function getCollection($class,$criteria,$cache=false){
        $prefix=substr($criteria['signature:LIKE'],0,-1);
        return array_values(array_filter($this->records,function($r)use($prefix){
            return strpos($r->get('signature'),$prefix)===0;
        }));
    }
    public function newQuery($class,$criteria){return new HistoryQuery($this->present?'existing':false,$this->queryFail);}
    public function escape($v){return $v;}
    public function log($level,$message){}
}
$root=sys_get_temp_dir().'/modxmcp-history-'.bin2hex(random_bytes(8));
mkdir($root.'/core/components',0700,true);
mkdir($root.'/assets/components',0700,true);
mkdir($root.'/core/packages',0700,true);
define('MODX_CORE_PATH',$root.'/core/');
define('MODX_ASSETS_PATH',$root.'/assets/');
function historyRun($modx,$signature,$action=0,$restore=false){
    $transport=(object)array('xpdo'=>$modx,'signature'=>$signature);
    $options=array('package_action'=>$action,'preexisting_mode'=>$restore?2:0);
    return include __DIR__.'/resolvers/resolve.package-history.php';
}
function identityRun($modx,$signature,$action){
    $transport=(object)array('xpdo'=>$modx,'signature'=>$signature);
    $options=array('package_action'=>$action);
    return include __DIR__.'/resolvers/resolve.package-identity.php';
}
function historyCheck($condition,$label){global $checks;if(!$condition)throw new RuntimeException($label);$checks++;}
$checks=0;
try {
    foreach(array(2,3) as $major){
        $prefix='modx'.$major.'mcp';
        $cur=$prefix.'-1.2.8-beta5';
        foreach(array('normal','install','upgrade','restore','files','symlink','records','query_fail','newer','unknown','missing_current','failed_save','alien','not_installed','provider_alias','unknown_alias','other_platform','orphan','orphan_remove_fail','custom_workspace') as $case){
            $current=new HistoryPackage($cur,strtoupper($prefix));
            $old=new HistoryPackage($prefix.'-1.2.7-pl',strtoupper($prefix));
            $older=new HistoryPackage($prefix.'-1.2.4-pl',strtoupper($prefix));
            $inactive=new HistoryPackage($prefix.'-1.2.3-pl',strtoupper($prefix),null);
            $m=new HistoryModx($major,array($current,$old,$older,$inactive));
            $action=0;$restore=false;
            if($case==='install')$action=1;
            if($case==='upgrade')$action=2;
            if($case==='restore')$restore=true;
            if($case==='files')mkdir(MODX_CORE_PATH.'components/modxmcp');
            if($case==='symlink')symlink($root.'/missing',MODX_ASSETS_PATH.'components/modxmcp');
            if($case==='records')$m->present=true;
            if($case==='query_fail')$m->queryFail=true;
            if($case==='newer')$m->records[]=new HistoryPackage($prefix.'-1.2.9-pl',strtoupper($prefix));
            if($case==='unknown')$m->records[]=new HistoryPackage($prefix.'-unknown',strtoupper($prefix));
            if($case==='alien')$m->records[]=new HistoryPackage('other-1.0.0-pl','other');
            if($case==='missing_current')$m->missingCurrent=true;
            if($case==='failed_save')$old->fail=true;
            if($case==='provider_alias') {
                $old->data['signature']=$prefix.'-1.2.7-pl-2';
                $old->data['source']=$old->get('signature').'.transport.zip';
                $old->data['provider']=1;
                $old->data['package_name']='MODX MCP';
                $older->data['package_name']=($major===3?'MODX3 MCP':'MODX2 MCP');
            }
            if($case==='unknown_alias')$old->data['package_name']='unknown';
            if($case==='other_platform')$m->records[]=new HistoryPackage(($major===3?'modx2mcp':'modx3mcp').'-1.2.7-pl-2','MODX MCP');
            if($case==='not_installed')$current->data['installed']=null;
            $older->data['provider']=2;
            $archive=MODX_CORE_PATH.'packages/'.$old->get('signature').'.transport.zip';
            if(!in_array($case,array('orphan','orphan_remove_fail','custom_workspace'),true))file_put_contents($archive,'ROLLBACK_FIXTURE');
            if($case==='orphan_remove_fail')$old->removeFail=true;
            if($case==='custom_workspace')$old->customWorkspace=true;
            $result=historyRun($m,$cur,$action,$restore);
            historyCheck($current->saves===0 && $inactive->saves===0,'current or inactive mutated: '.$case);
            if(in_array($case,array('normal','alien','provider_alias','other_platform','orphan','custom_workspace'),true)){
                historyCheck($result===true && $old->saves===1 && $older->saves===1
                    && $old->get('installed')===null && $older->get('installed')===null,'normal retirement');
                historyCheck($old->removes===($case==='orphan'?1:0) && $older->removes===0 && $inactive->removes===1,'only local orphans removed');
            }elseif($case==='orphan_remove_fail'){
                historyCheck($result===false && $old->removes===1,'orphan failure reported');
            }elseif($case==='failed_save'){
                historyCheck($result===false && $old->saves===1 && $older->saves===0,'save failure stops');
            }else{
                $expected=in_array($case,array('install','upgrade','restore'),true);
                historyCheck($result===$expected && $old->saves===0 && $older->saves===0,'unexpected retirement: '.$case);
            }
            if(is_file($archive))unlink($archive);
            if($case==='files')rmdir(MODX_CORE_PATH.'components/modxmcp');
            if($case==='symlink')unlink(MODX_ASSETS_PATH.'components/modxmcp');
        }
    }
    foreach(array(2,3) as $major){
        $prefix='modx'.$major.'mcp';
        $sig=$prefix.'-1.2.8-beta5';
        foreach(array('install','upgrade','provider_current','uninstall','unknown','newer','missing','failed_save') as $case){
            $current=new HistoryPackage($sig,$case==='provider_current'?'MODX MCP':$prefix,null);
            $old=new HistoryPackage($prefix.'-1.2.7-pl-2','MODX MCP');
            $old->data['provider']=1;
            $inactive=new HistoryPackage($prefix.'-1.2.6-dev',strtoupper($prefix),null);
            $other=new HistoryPackage(($major===3?'modx2mcp':'modx3mcp').'-1.2.7-pl-2','MODX MCP');
            $m=new HistoryModx($major,array($current,$old,$inactive,$other));
            if($case==='unknown')$old->data['package_name']='unknown';
            if($case==='newer')$old->data['signature']=$prefix.'-1.2.9-pl';
            if($case==='missing')array_shift($m->records);
            if($case==='failed_save')$old->fail=true;
            $transport=(object)array('xpdo'=>$m,'signature'=>$sig);
            $options=array('package_action'=>$case==='uninstall'?0:($case==='upgrade'?2:1));
            $before=$old->data;
            $result=identityRun($m,$sig,$options['package_action']);
            historyCheck($other->saves===0,'other platform untouched');
            if(in_array($case,array('install','upgrade','provider_current'),true)){
                historyCheck($result===true && $current->get('package_name')===$prefix && $old->get('package_name')===$prefix && $inactive->get('package_name')===$prefix,'identity canonical');
                $before['package_name']=$prefix;
                historyCheck($old->data===$before,'identity preserves all other metadata');
                historyCheck($current->get('installed')===null && $inactive->get('installed')===null,'no installation marker changes');
            }elseif($case==='failed_save'){
                historyCheck($result===false && $old->saves===1 && $inactive->saves===0,'identity failed save stops');
            }else{
                historyCheck($result===($case==='uninstall') && $old->saves===0 && $inactive->saves===0,'identity fail closed '.$case);
            }
        }
    }
    echo 'PACKAGE_HISTORY_RESOLVER_OK checks='.$checks.PHP_EOL;
} finally {
    if(is_dir(MODX_CORE_PATH.'components/modxmcp'))rmdir(MODX_CORE_PATH.'components/modxmcp');
    if(is_link(MODX_ASSETS_PATH.'components/modxmcp'))unlink(MODX_ASSETS_PATH.'components/modxmcp');
    rmdir(MODX_CORE_PATH.'packages');
    foreach(array('core','assets') as $part){rmdir($root.'/'.$part.'/components');rmdir($root.'/'.$part);}
    rmdir($root);
}
