<?php
class ModxMCPClientException extends Exception {}
require dirname(__DIR__).'/core/components/modxmcp/src/Tools/MediaSourceMutationSupport.php';
use ModxMcp\Tools\MediaSourceMutationSupport as Media;
function verify236($ok,$label){if(!$ok)throw new RuntimeException($label);}
$raw="\x89PNG\r\n\x1a\n\x00\xff";
verify236(Media::decodeContent(array('encoding'=>'base64','content'=>base64_encode($raw)))===$raw,'binary');
verify236(Media::decodeContent(array('content'=>'iVBORw0KGgo='))==='iVBORw0KGgo=','legacy text');
verify236(Media::decodeContent(array('encoding'=>'utf-8','content'=>'текст'))==='текст','explicit text');
verify236(Media::decodeContent(array())==='','empty create');
verify236(Media::decodeContent(array('encoding'=>'base64','content'=>''))==='','empty binary');
foreach(array(array('encoding'=>'base64','content'=>'%%%'),array('encoding'=>'base64','content'=>array()),array('encoding'=>'base64'),array('encoding'=>'hex','content'=>'aa'),array('encoding'=>null,'content'=>'a')) as $bad){
 try{Media::decodeContent($bad);throw new RuntimeException('Invalid input accepted');}catch(ModxMCPClientException $e){}
}
echo "MEDIA_BASE64_OK\n";
