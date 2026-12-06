<?php
$temp=(string)getenv('RUNNER_TEMP');
$config=(string)getenv('MODX_CONFIG_CORE');
if(PHP_SAPI!=='cli'||getenv('MODXMCP_DISPOSABLE_CI')!=='1'||strpos($temp,'/home/runner/')!==0
    ||!is_file($config)||realpath($config)!==realpath($temp.'/modx-site/config.core.php'))exit(3);
require $config;
if(is_file(MODX_CORE_PATH.'model/modx/modx.class.php')){
    require MODX_CORE_PATH.'model/modx/modx.class.php';$modx=new modX();$prefix='';
}else{
    require MODX_CORE_PATH.'vendor/autoload.php';$modx=\MODX\Revolution\modX::getInstance();$prefix='MODX\\Revolution\\';
}
$modx->initialize('mgr');
foreach(array('modxmcp.enabled'=>'1','modxmcp.trust_proxy_https'=>'1','modxmcp.disabled_groups'=>'versionx,virtualpage,minishop2,migx,access,contexts,package_management,namespaces,lexicon') as $key=>$value){
    $s=$modx->getObject($prefix.'modSystemSetting',array('key'=>$key));
    if(!$s)throw new RuntimeException('Missing fixture setting');
    $s->set('value',$value);if(!$s->save())throw new RuntimeException('Fixture config failed');
}
$ps=$modx->newObject($prefix.'modPropertySet');
$ps->fromArray(array('name'=>'CI stock client property set','description'=>'fixture description','properties'=>array('foo'=>array('name'=>'foo','value'=>'bar','type'=>'textfield'))));
if(!$ps->save())throw new RuntimeException('Fixture property set failed');
$t=$modx->getObject($prefix.'modSystemSetting',array('key'=>'modxmcp.api_token'));
if(!$t||strlen((string)$t->get('value'))!==64)throw new RuntimeException('Fixture token absent');
umask(0077);
file_put_contents($temp.'/client-fixture.json',json_encode(array('token'=>$t->get('value'),'id'=>(int)$ps->get('id'))));
$modx->getCacheManager()->refresh();
echo 'STOCK_CLIENT_FIXTURE_OK'.PHP_EOL;
