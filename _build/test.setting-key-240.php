<?php
class ModxMCPClientException extends Exception {}
$base=dirname(__DIR__).'/core/components/modxmcp/src/Tools/';
require $base.'ToolInterface.php';
require $base.'SystemSettingGetTool.php';
require $base.'SystemSettingListTool.php';
class FixtureSetting240 {
 function get($key){return $key==='key'?'site_name':($key==='value'?'fixture':null);}
}
class FixtureContext240 {
 public $queries=0;
 function modx(){return $this;}
 function platform(){return $this;}
 function className($name){return $name;}
 function getObject($class,$criteria){$this->queries++;return $criteria===array('key'=>'site_name')?new FixtureSetting240():null;}
}
$c=new FixtureContext240();
$t=new ModxMcp\Tools\SystemSettingGetTool();
foreach(array(array(),array('key'=>''),array('key'=>' '),array('id'=>1),array('key'=>array()),array('key'=>5)) as $bad){
 try{$t->execute($c,$bad);throw new RuntimeException('invalid key accepted');}
 catch(ModxMCPClientException $e){if($e->getMessage()!=='get_system_setting: key is required.')throw $e;}
}
if($c->queries!==0)throw new RuntimeException('invalid input reached database');
try{$t->execute($c,array('key'=>'missing'));throw new RuntimeException('missing accepted');}
catch(ModxMCPClientException $e){if($e->getMessage()!=='System setting not found.')throw $e;}
if($t->execute($c,array('key'=>'site_name'))['value']!=='fixture')throw new RuntimeException('valid setting');
echo "SETTING_KEY_OK\n";
