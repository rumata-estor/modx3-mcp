<?php
// Disposable integration regression: partial resource updates must retain
// editor, search and cache flags; explicitly supplied flags must persist.
$config=(string)getenv('MODX_CONFIG_CORE');
$temp=(string)getenv('RUNNER_TEMP');
if(PHP_SAPI!=='cli' || getenv('MODXMCP_DISPOSABLE_CI')!=='1'
    || strpos($temp,'/home/runner/')!==0 || !is_file($config)
    || realpath($config)!==realpath($temp.'/modx-site/config.core.php'))exit(3);
require $config;
$is2=!is_file(MODX_CORE_PATH.'src/Revolution/modX.php');
if($is2){
    require_once MODX_CORE_PATH.'model/modx/modx.class.php';
    $modx=new modX();$resourceClass='modResource';
}else{
    require_once MODX_CORE_PATH.'vendor/autoload.php';
    $modx=\MODX\Revolution\modX::getInstance();
    $resourceClass='MODX\\Revolution\\modResource';
}
$modx->initialize('mgr');
require_once MODX_CORE_PATH.'components/modxmcp/model/modxmcp.class.php';
$api=new modxMCP($modx);
$checks=0;
function flagsCheck($condition,$label){
    global $checks;
    if(!$condition)throw new RuntimeException($label);
    $checks++;
}
function flagsRpc($action,array $data=array()){
    global $modx,$api;
    $modx->setOption('modxmcp.disabled_groups','');
    return $api->processRequest($action,'',$data);
}
function flagsRead($id){
    global $modx,$resourceClass;
    $r=$modx->getObject($resourceClass,array('id'=>$id),false);
    flagsCheck((bool)$r,'RESOURCE_FLAGS_FIXTURE_MISSING');
    return $r;
}
function flagsAssert($id,array $expected,$phase){
    $row=flagsRead($id);
    $read=flagsRpc('get_element',array('type'=>'resource','id'=>$id));
    foreach($expected as $field=>$value){
        flagsCheck((int)$row->get($field)===$value,
            'RESOURCE_FLAGS_DEFECT '.$phase.' '.$field);
        flagsCheck(isset($read[$field]) && (int)$read[$field]===$value,
            'RESOURCE_FLAGS_READBACK_MISMATCH '.$phase.' '.$field);
    }
}
// Match the types accepted by Runtime's independent post-write verification.
function flagsAssertResource($id,array $expected,$phase){
    $row=flagsRead($id);
    $read=flagsRpc('get_element',array('type'=>'resource','id'=>$id));
    foreach($expected as $field=>$value){
        foreach(array('DB'=>$row->get($field),'API'=>$read[$field]??null) as $source=>$actual){
            $ok=is_int($value)?((is_int($actual)||is_bool($actual)) && (int)$actual===$value):$actual===$value;
            flagsCheck($ok,'RESOURCE_CONTRACT_MISMATCH '.$phase.' '.$source.' '.$field.' actual='.json_encode($actual));
        }
    }
}
$id=0;
$tag=bin2hex(random_bytes(6));
try{
    $state=flagsRpc('get_site_state');
    flagsCheck(($state['resource_context_fields_v1']??false)===true,'RESOURCE_CAPABILITY_MISSING');
    flagsCheck(($state['atomic_preconditions']??false)===true,'RESOURCE_CAS_MISSING');
    $revision=$state['site_revision'];
    $guard=array('observed_site_revision'=>$revision,'strict_site_revision'=>true,'read_set'=>array());
    $created=flagsRpc('create_element',array(
        '_runtime_preconditions'=>$guard,
        'type'=>'resource','name'=>'CI resource flags '.$tag,
        'alias'=>'ci-flags-'.$tag,'content'=>'BEFORE',
        'published'=>0,'hidemenu'=>1,'template'=>0,'parent'=>0));
    $id=(int)($created['id']??0);
    flagsCheck($id>0,'RESOURCE_FLAGS_CREATE_FAILED');
    flagsCheck(($created['_site_revision']??null)===$revision+1,'RESOURCE_RECEIPT_REVISION_MISMATCH');
    $staleRejected=false;
    try{
        flagsRpc('create_element',array('type'=>'resource','name'=>'CI stale '.$tag,
            'alias'=>'ci-stale-'.$tag,'published'=>0,'template'=>0,
            '_runtime_preconditions'=>$guard));
    }catch(\Throwable $e){$staleRejected=strpos($e->getMessage(),'STALE_STATE')!==false;}
    flagsCheck($staleRejected,'RESOURCE_STALE_CREATE_NOT_REJECTED');
    flagsCheck(!$modx->getObject($resourceClass,array('alias'=>'ci-stale-'.$tag)),'RESOURCE_STALE_CREATE_WROTE');
    // Simulate prior administrator edits via the native MODX object API.
    // This does not depend on MCP's ability to accept those fields on create.
    foreach(array(0,1) as $value){
        $expected=array('richtext'=>$value,'searchable'=>$value,'cacheable'=>$value);
        $row=flagsRead($id);
        foreach($expected as $field=>$flag)$row->set($field,$flag);
        flagsCheck($row->save(),'RESOURCE_FLAGS_FIXTURE_SAVE_FAILED');
        flagsAssert($id,$expected,'seed');
        $content='AFTER_'.$value;
        flagsRpc('update_element',array('type'=>'resource','id'=>$id,'content'=>$content));
        flagsCheck((string)flagsRead($id)->get('content')===$content,'RESOURCE_CONTENT_UPDATE_FAILED');
        flagsAssert($id,$expected,'partial');
    }
    $expected=array('richtext'=>0,'searchable'=>0,'cacheable'=>0);
    flagsRpc('update_element',array('type'=>'resource','id'=>$id)+$expected);
    flagsAssert($id,$expected,'explicit_update');
    // Explicit creation also uses the same field filter.
    $created=flagsRpc('create_element',array(
        'type'=>'resource','name'=>'CI resource flags explicit '.$tag,
        'alias'=>'ci-flags-explicit-'.$tag,'content'=>'EXPLICIT',
        'published'=>0,'hidemenu'=>1,'template'=>0,'parent'=>0)+$expected);
    $second=(int)($created['id']??0);
    flagsCheck($second>0,'RESOURCE_FLAGS_EXPLICIT_CREATE_FAILED');
    try{flagsAssert($second,$expected,'explicit_create');}
    finally{flagsRpc('delete_element',array('type'=>'resource','id'=>$second));}
    // Use a separate context in the disposable site, with explicit flags and
    // text fields. Verify the same independent read-back as the Runtime CLI.
    $other='ci256-'.$tag;
    flagsRpc('create_context',array('key'=>$other,'name'=>'CI resource context '.$tag));
    $third=0;
    try{
        $name='CI context resource '.$tag;
        $fields=array('context_key'=>$other,'alias'=>'ci-context-'.$tag,
            'content'=>'CONTEXT CONTENT','parent'=>0,'template'=>0,
            'published'=>0,'hidemenu'=>1,'isfolder'=>0,
            'searchable'=>0,'cacheable'=>0,'richtext'=>1,
            'description'=>'CI description','longtitle'=>'CI long title',
            'introtext'=>'CI intro','menutitle'=>'CI menu','menuindex'=>7);
        $before=flagsRpc('get_site_state');
        $created=flagsRpc('create_element',array('type'=>'resource','name'=>$name,
            '_runtime_preconditions'=>array('observed_site_revision'=>$before['site_revision'],
                'strict_site_revision'=>true,'read_set'=>array()))+$fields);
        $third=(int)($created['id']??0);
        flagsCheck($third>0,'CONTEXT_RESOURCE_CREATE_FAILED');
        flagsCheck(($created['_site_revision']??null)===$before['site_revision']+1,'CONTEXT_RECEIPT_MISMATCH');
        flagsAssertResource($third,$fields+array('id'=>$third,'pagetitle'=>$name,'deleted'=>0),'context_create');
        $list=flagsRpc('list_resources',array('context'=>$other,'limit'=>100,'start'=>0));
        flagsCheck($list['total']===1 && count($list['results'])===1 &&
            $list['results'][0]['id']===$third && $list['results'][0]['context_key']===$other,
            'CONTEXT_RESOURCE_LIST_MISMATCH');
        $list=flagsRpc('list_resources',array('context'=>'web','query'=>$fields['alias'],'limit'=>100,'start'=>0));
        flagsCheck($list['total']===0,'CONTEXT_RESOURCE_LEAKED_TO_WEB');
        flagsRpc('delete_element',array('type'=>'resource','id'=>$third));
        flagsAssertResource($third,array('id'=>$third,'deleted'=>1,'published'=>0),'context_delete');
        echo 'RESOURCE_CONTEXT_CONTRACT_OK platform='.($is2?'modx2':'modx3').PHP_EOL;
    }finally{
        // All rows belong to this fresh CI database; remove only our fixture
        // resource before removing its fixture context.
        if($third>0){$fixture=flagsRead($third);$fixture->remove();}
        flagsRpc('delete_context',array('key'=>$other));
    }
    echo 'RESOURCE_FLAGS_E2E_OK platform='.($is2?'modx2':'modx3').' checks='.$checks.PHP_EOL;
}finally{
    if($id>0)flagsRpc('delete_element',array('type'=>'resource','id'=>$id));
}
