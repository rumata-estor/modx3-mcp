<?php
class ModxMCPClientException extends Exception {}
$base=dirname(__DIR__).'/core/components/modxmcp/src/Tools/';
require $base.'ToolInterface.php';
require $base.'SystemSettingListTool.php';
use ModxMcp\Tools\SystemSettingListTool as Tool;
class Query241 {
 public $where=array(),$sort=null,$page=null;
 function where($v){$this->where[]=$v;}
 function sortby($key,$dir){$this->sort=array($key,$dir);}
 function limit($n,$start){$this->page=array($n,$start);}
}
class Modx241 {
 function newQuery($class){return new Query241();}
 function getCollection($class,$criteria){return $criteria;}
}
function check241($ok){if(!$ok)throw new RuntimeException('pagination contract');}
$m=new Modx241();
check241(Tool::collection($m,'setting',array('area'=>'core'))===array('area'=>'core'));
$q=Tool::collection($m,'setting',array('namespace'=>'core','query'=>'site','limit'=>2,'start'=>4));
check241($q->where===array(array('namespace'=>'core'),array('key:LIKE'=>'%site%')));
check241($q->sort===array('`key`','ASC')&&$q->page===array(2,4));
check241(Tool::collection($m,'setting',array('start'=>3))->page===array(100,3));
check241(Tool::collection($m,'setting',array('limit'=>900,'start'=>-2))->page===array(500,0));
check241(Tool::collection($m,'setting',array('query'=>'site'))->page===null);
try{Tool::collection($m,'setting',array('query'=>array()));throw new RuntimeException('invalid query accepted');}catch(ModxMCPClientException $e){}
echo "SETTINGS_PAGINATION_OK\n";
