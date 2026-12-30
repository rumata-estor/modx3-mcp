<?php
class ModxMCPClientException extends Exception {}
require dirname(__DIR__).'/core/components/modxmcp/src/Tools/MediaSourceSupport.php';
use ModxMcp\Tools\MediaSourceSupport as Support;
function check239($ok){if(!$ok)throw new RuntimeException('Selector regression');}
foreach(array(7,'7') as $id){check239(Support::fileReadSelector(array('source'=>$id))['id']===7);}
check239(Support::fileReadSelector(array('source'=>'fixture'))['name']==='fixture');
check239(Support::fileReadSelector(array('id'=>9,'source'=>7))['id']===9);
check239(Support::fileReadSelector(array('name'=>'old','source'=>7))['name']==='old');
foreach(array(array(),array('source'=>''),array('source'=>array()),array('source'=>true)) as $bad){
 try{Support::fileReadSelector($bad);throw new RuntimeException('invalid selector accepted');}catch(ModxMCPClientException $e){}
}
echo "MEDIA_READ_SELECTOR_OK\n";
