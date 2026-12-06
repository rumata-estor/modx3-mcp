<?php
// This suite writes only fixtures on the disposable GitHub Actions installation.
$config=(string)getenv('MODX_CONFIG_CORE');
$temp=(string)getenv('RUNNER_TEMP');
if(PHP_SAPI!=='cli'||getenv('MODXMCP_DISPOSABLE_CI')!=='1'||strpos($temp,'/home/runner/')!==0
    ||!is_file($config)||realpath($config)!==realpath($temp.'/modx-site/config.core.php'))exit(3);
$variant=getenv('VARIANT');
if(!in_array($variant,array('baseline','candidate'),true))exit(3);
require $config;
if(!is_file(MODX_CORE_PATH.'src/Revolution/modX.php')){
    require MODX_CORE_PATH.'model/modx/modx.class.php';$modx=new modX();$prefix='';
}else{
    require MODX_CORE_PATH.'vendor/autoload.php';$modx=\MODX\Revolution\modX::getInstance();$prefix='MODX\\Revolution\\';
}
$modx->initialize('mgr');
$modx->setOption('modxmcp.disabled_groups','');
$modx->setOption('modxmcp.audit_log',false);
require MODX_CORE_PATH.'components/modxmcp/model/modxmcp.class.php';
$platform=$prefix===''?'modx2':'modx3';
if(getenv('BUILD_PLATFORM')!==$platform||modxMCP::VARIANT!==$platform||(int)$modx->getVersionData()['version']!==($platform==='modx2'?2:3))throw new RuntimeException('Unexpected installed MODX platform');
$class=$prefix.'modPropertySet';$linkClass=$prefix.'modElementPropertySet';
$checks=0;$defects=0;
function psCheck($ok,$label){global $checks;if(!$ok)throw new RuntimeException('PROPERTY_SET_FAIL '.$label);$checks++;}
function psRpc($action,array $data){global $api,$modx;$modx->setOption('modxmcp.disabled_groups','');return $api->processRequest($action,'',$data);}
function psRaw($id){
    global $modx,$class;
    $stmt=$modx->query('SELECT properties, description FROM '.$modx->getTableName($class).' WHERE id='.(int)$id);
    if(!$stmt)throw new RuntimeException('Cannot read fixture row');
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    if($row===false)return null;
    // Native xPDO phptype=array stores PHP-serialized fixture data, not JSON.
    $row['properties']=unserialize($row['properties'],array('allowed_classes'=>false));
    if(!is_array($row['properties']))throw new RuntimeException('Cannot decode fixture properties');
    return $row;
}
function psDenied($action,$data){
    try{psRpc($action,$data);return false;}
    catch(ModxMCPClientException $e){if(strpos($e->getMessage(),'VALIDATION_ERROR:')!==0)throw $e;return true;}
}
$tag='ci_ps_'.bin2hex(random_bytes(6));
foreach(array('modular','legacy') as $mode){
    $api=new modxMCP($modx);
    $runtime=new ReflectionProperty('modxMCP','modularRuntime');$runtime->setAccessible(true);
    psCheck($runtime->getValue($api)!==null,'runtime present');
    if($mode==='legacy')$runtime->setValue($api,null);
    $name=$tag.'_'.$mode;
    $snippet=$modx->newObject($prefix.'modSnippet');$snippet->set('name',$name.'_fixture_element');$snippet->set('snippet','return true;');
    psCheck($snippet->save(),'element fixture saved');
    $id=0;$nativeId=0;
    try{
        $props=array(
            'limit'=>array('name'=>'limit','desc'=>'','type'=>'numberfield','value'=>0,'options'=>array(),'lexicon'=>null,'area'=>''),
            'visible'=>array('name'=>'visible','desc'=>'','type'=>'combo-boolean','value'=>0,'options'=>array(),'lexicon'=>null,'area'=>'','extra_metadata'=>array('keep'=>true)),
            'mode'=>array('name'=>'mode','desc'=>'','type'=>'list','value'=>'0','options'=>array(array('text'=>'Zero','value'=>'0'),array('name'=>'Legacy',0=>'old')),'lexicon'=>null,'area'=>''),
        );
        $created=psRpc('create_property_set',array('name'=>$name,'description'=>'initial','properties'=>$props));
        $id=(int)$created['id'];psCheck($id>0,'created ID');
        psCheck(psRaw($id)['properties']===$props,'exact create storage');
        $list=psRpc('list_property_sets',array('query'=>$name));
        psCheck(in_array($id,array_column($list['results'],'id'),true),'list contains fixture');
        $read=psRpc('get_property_set',array('id'=>$id));
        psCheck($read['properties']['limit']['value']===0&&$read['properties']['mode']['value']==='0','readback values');
        psRpc('update_property_set',array('id'=>$id,'description'=>'metadata only'));
        psCheck(psRaw($id)['properties']===$props&&psRaw($id)['description']==='metadata only','metadata-only update');
        psRpc('update_property_set',array('id'=>$id,'properties'=>$read['properties']));
        psCheck(psRaw($id)['properties']===$read['properties'],'readback resubmission preserved');
        $native=$modx->newObject($class);$native->set('name',$name.' native');
        $native->setProperties(array('nativeText'=>'original','nativeBool'=>array('name'=>'nativeBool','type'=>'combo-boolean','value'=>1)));
        psCheck($native->save(),'native property set saved');$nativeId=(int)$native->get('id');
        $nativeBefore=psRaw($nativeId)['properties'];
        psRpc('update_property_set',array('id'=>$nativeId,'description'=>'native metadata'));
        psCheck(psRaw($nativeId)['properties']===$nativeBefore,'existing native set unchanged');
        $nativeRead=psRpc('get_property_set',array('id'=>$nativeId));
        psRpc('update_property_set',array('id'=>$nativeId,'properties'=>$nativeRead['properties']));
        psCheck(psRaw($nativeId)['properties']===$nativeRead['properties'],'native readback resubmission');
        $args=array('element'=>(int)$snippet->get('id'),'element_type'=>'snippet','property_set'=>$id);
        $assigned=psRpc('assign_property_set',$args);
        psCheck($assigned['status']==='assigned'&&(int)$modx->getCount($linkClass,array('element'=>$args['element'],'property_set'=>$id))===1,'assigned persistently');
        psCheck(count(psRpc('get_property_set',array('id'=>$id))['assignments'])===1,'assignment readback');
        $unassigned=psRpc('unassign_property_set',$args);
        psCheck($unassigned['status']==='unassigned'&&(int)$modx->getCount($linkClass,array('element'=>$args['element'],'property_set'=>$id))===0,'unassigned persistently');
        $bad=array('broken'=>array('name'=>'broken','value'=>array('invalid')));
        $before=psRaw($id);
        $denied=psDenied('update_property_set',array('id'=>$id,'description'=>'invalid update','properties'=>$bad));
        if($variant==='baseline'){
            psCheck(!$denied&&psRaw($id)['properties']===$bad,'baseline accepted malformed update');$defects++;
        }else psCheck($denied&&psRaw($id)===$before,'invalid update leaves row unchanged');
        $badName=$name.' malformed';
        $denied=psDenied('create_property_set',array('name'=>$badName,'properties'=>$bad));
        $badRow=$modx->getObject($class,array('name'=>$badName),false);
        if($variant==='baseline'){
            psCheck(!$denied&&$badRow&&psRaw((int)$badRow->get('id'))['properties']===$bad,'baseline accepted malformed create');$defects++;
            $badRow->remove();
        }else psCheck($denied&&!$badRow,'invalid create leaves no row');
        psRpc('update_property_set',array('id'=>$id,'properties'=>array()));
        psCheck(psRaw($id)['properties']===array(),'explicit clear persisted');
        $deleted=psRpc('delete_property_set',array('id'=>$id));
        psCheck($deleted['deleted']===true&&psRaw($id)===null,'deleted persistently');$id=0;
    }finally{
        foreach(array($id,$nativeId) as $cleanup){if($cleanup>0){$row=$modx->getObject($class,$cleanup,false);if($row)$row->remove();}}
        $snippet->remove();
    }
}
if($variant==='baseline')psCheck($defects===4,'all baseline defects reproduced');
echo 'PROPERTY_SET_NATIVE_OK variant='.$variant.' platform='.$platform.' checks='.$checks.' baseline_defects='.$defects.PHP_EOL;
