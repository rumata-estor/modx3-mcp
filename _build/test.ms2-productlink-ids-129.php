<?php
// Pure boundary test: no database, no network, no installed shop.
$platform=$argv[1]??'';
if(!in_array($platform,array('modx2','modx3'),true))exit(2);
$base=dirname(__DIR__).'/core/components/modxmcp';
require $base.($platform==='modx2'?'/legacy/modx2/modxmcp.class.php':'/model/modxmcp.class.php');
require $base.'/src/Autoloader.php';
\ModxMcp\Autoloader::register($base.'/src');
class LinkResponse {
    public function isError(){return false;}
    public function getResponse(){return array('success'=>true,'object'=>array('fixture'=>true));}
}
class LinkService {
    public function initialize($context){}
}
class LinkModx {
    public $context=null;
    public $calls=array();
    public $loads=0;
    public function getOption($name,$opts=null,$default=null){
        if($name==='modxmcp.audit_log')return false;
        if($name==='core_path')return '/fixture/core/';
        return $default;
    }
    public function getService($name,$class,$path){$this->loads++;return new LinkService();}
    public function runProcessor($action,$props,$opts){$this->calls[]=array($action,$props);return new LinkResponse();}
}
class LinkContext {
    public $site;
    public function __construct($site){$this->site=$site;}
    public function modx(){return $this->site;}
}
$baseline=getenv('VARIANT')==='baseline';
$checks=0;$defects=0;
function linkAssert($ok,$label){global $checks;if(!$ok)throw new RuntimeException('MS2_LINK_IDS_FAIL '.$label);$checks++;}
$site=new LinkModx();
$context=new LinkContext($site);
$rc=new ReflectionClass('modxMCP');
$legacy=$rc->newInstanceWithoutConstructor();
$legacy->modx=$site;$legacy->config=array('corePath'=>$base.'/');
$method=$rc->getMethod('ms2LinkAction');$method->setAccessible(true);
$tools=array(
    'ms2_create_product_link'=>new \ModxMcp\Tools\Ms2ProductLinkCreateTool(),
    'ms2_delete_product_link'=>new \ModxMcp\Tools\Ms2ProductLinkDeleteTool()
);
$valid=array('link'=>5,'master'=>6,'slave'=>7);
$invalid=array(null,'',0,'0',-1,'-1',1.5,true,false,array(1),'01','+1','1.5','1e2','text',' 1','9999999999999999999999999999');
foreach(array('modular','legacy') as $mode){
    foreach($tools as $action=>$tool){
        $run=function($payload)use($mode,$tool,$context,$method,$legacy,$action){
            return $mode==='modular'?$tool->execute($context,$payload):$method->invoke($legacy,$action,$payload);
        };
        foreach(array('link','master','slave') as $field){
            $requests=array();
            foreach($invalid as $bad){$payload=$valid;$payload[$field]=$bad;$requests[]=$payload;}
            $missing=$valid;unset($missing[$field]);$requests[]=$missing;
            foreach($requests as $payload){
                $site->calls=array();$site->loads=0;$denied=false;
                try{$run($payload);}catch(ModxMCPClientException $e){$denied=strpos($e->getMessage(),$field)!==false;}
                $safe=$denied&&$site->calls===array()&&$site->loads===0;
                if(!$safe)$defects++;
                if(!$baseline)linkAssert($safe,$mode.' '.$action.' '.$field.' refused before addon');
            }
        }
        foreach(array($valid,array('link'=>'5','master'=>6,'slave'=>'7','unused'=>'fixture')) as $payload){
            $site->calls=array();$site->loads=0;
            $out=$run($payload);
            linkAssert($out===array('fixture'=>true),'processor response preserved');
            $route=$action==='ms2_create_product_link'?'mgr/product/productlink/create':'mgr/product/productlink/remove';
            linkAssert(count($site->calls)===1&&$site->calls[0][0]===$route,'correct processor invoked');
            if(!$baseline)linkAssert($site->calls[0][1]===$valid,'only three validated integer IDs forwarded');
        }
    }
}
if($baseline){
    linkAssert($defects>0,'baseline passes invalid IDs to addon');
    echo 'MS2_LINK_IDS_BASELINE_REPRODUCED platform='.$platform.' cases='.$defects.PHP_EOL;
}else{
    linkAssert($defects===0,'all invalid IDs refused');
    echo 'MS2_LINK_IDS_BOUNDARY_OK platform='.$platform.' checks='.$checks.PHP_EOL;
}
