<?php
// Only the explicitly provisioned disposable MODX 2 installation.
$temp=(string)getenv('RUNNER_TEMP');
$config=(string)getenv('MODX_CONFIG_CORE');
if(PHP_SAPI!=='cli'||getenv('MODXMCP_DISPOSABLE_CI')!=='1'
    ||strpos($temp,'/home/runner/')!==0||!is_file($config)
    ||realpath($config)!==realpath($temp.'/modx-site/config.core.php'))exit(3);
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
require $config;
require MODX_CORE_PATH.'model/modx/modx.class.php';
$modx=new modX();
$modx->initialize('mgr');
$modx->user=$modx->getObject('modUser',1);
if(!$modx->user||!$modx->user->get('sudo'))throw new RuntimeException('Disposable admin absent');
function nativeInstall($modx,$name,$version){
    $sig=$name.'-'.$version.'-pl';
    $parts=explode('.',$version);
    $p=$modx->newObject('transport.modTransportPackage');
    $p->fromArray(array('signature'=>$sig,'state'=>1,'workspace'=>1,'provider'=>0,
        'source'=>$sig.'.transport.zip','package_name'=>$name==='pdotools'?'pdoTools':'miniShop2',
        'version_major'=>(int)$parts[0],'version_minor'=>(int)$parts[1],
        'version_patch'=>(int)$parts[2],'release'=>'pl','release_index'=>0), '', true, true);
    if(!$p->save()||!$p->install())throw new RuntimeException('Addon installation failed: '.$name);
    echo 'NATIVE_ADDON_INSTALLED '.$sig.PHP_EOL;
    $modx->getCacheManager()->refresh();
}
if(($argv[1]??'')==='install'){
    nativeInstall($modx,'pdotools','2.12.3');
    nativeInstall($modx,'minishop2','2.9.3');
    exit(0);
}
require MODX_CORE_PATH.'components/modxmcp/model/modxmcp.class.php';
if(modxMCP::VERSION!=='1.2.8')throw new RuntimeException('Wrong MCP version');
$shop=$modx->getService('miniShop2','miniShop2',MODX_CORE_PATH.'components/minishop2/model/minishop2/');
if(!$shop||$shop->version!=='2.9.3-pl')throw new RuntimeException('Native miniShop2 service not available');
$shop->initialize('mgr');
$checks=0;
function ck($ok,$msg){global $checks;if(!$ok)throw new RuntimeException('MS2_NATIVE_FAIL '.$msg);$checks++;}
function rpc($api,$action,$args){
    global $modx;
    $modx->setOption('modxmcp.disabled_groups','');
    return $api->processRequest($action,'',$args);
}
function nativeProduct($modx,$name,$parent){
    $p=$modx->newObject('msProduct');
    $p->fromArray(array('pagetitle'=>$name,'alias'=>$name,'parent'=>$parent,
        'context_key'=>'web','published'=>0,'class_key'=>'msProduct','template'=>0));
    ck($p->save(),'create product fixture');
    return (int)$p->get('id');
}
$uid='mcp-native-'.bin2hex(random_bytes(5));
$cat=$modx->newObject('msCategory');
$cat->fromArray(array('pagetitle'=>$uid,'alias'=>$uid,'parent'=>0,'context_key'=>'web',
    'published'=>0,'class_key'=>'msCategory','isfolder'=>1,'template'=>0));
ck($cat->save(),'category fixture');
$a=nativeProduct($modx,$uid.'-a',(int)$cat->get('id'));
$b=nativeProduct($modx,$uid.'-b',(int)$cat->get('id'));
foreach(array('modular','legacy') as $mode){
    $api=new modxMCP($modx);
    $r=new ReflectionProperty('modxMCP','modularRuntime');
    $r->setAccessible(true);
    ck($r->getValue($api)!==null,'modular runtime present');
    if($mode==='legacy')$r->setValue($api,null);
    foreach(array('one_to_many','many_to_many') as $type){
        $l=$modx->newObject('msLink');
        $l->fromArray(array('name'=>$uid.'-'.$mode.'-'.$type,'type'=>$type));
        ck($l->save(),'link type fixture');
        $link=(int)$l->get('id');
        $args=array('link'=>$link,'master'=>$a,'slave'=>$b);
        ck($modx->getCount('msProductLink',array('link'=>$link))===0,'initially empty');
        rpc($api,'ms2_create_product_link',$args);
        $expected=$type==='many_to_many'?2:1;
        ck((int)$modx->getCount('msProductLink',array('link'=>$link))===$expected,'real rows created');
        ck((int)$modx->getCount('msProductLink',$args)===1,'forward row exists');
        if($expected===2)ck((int)$modx->getCount('msProductLink',array('link'=>$link,'master'=>$b,'slave'=>$a))===1,'reverse row exists');
        rpc($api,'ms2_delete_product_link',array_map('strval',$args));
        ck((int)$modx->getCount('msProductLink',array('link'=>$link))===0,'real rows removed');
        ck((bool)$modx->getObject('msProduct',$a,false)&&(bool)$modx->getObject('msProduct',$b,false),'products preserved');
        echo 'MS2_NATIVE_LINK_CYCLE_OK '.$mode.' '.$type.PHP_EOL;
    }
}
echo 'MS2_NATIVE_E2E_OK checks='.$checks.PHP_EOL;
