<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Поиск по статическим элементам не может читать файл вне core/elements.
 * EN: Static search must reject external symlinks and avoid getContent().
 */
namespace ModxMcp\Tools {
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/FilesystemSupport.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/StaticFileWriteSupport.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/ElementContentSupport.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/SearchSupport.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/DependencyGraphService.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/ToolInterface.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/ElementSupport.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/ElementMutationSupport.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/FindUsagesTool.php';
    require_once __DIR__.'/../core/components/modxmcp/src/Tools/ReplaceAcrossTool.php';
}
namespace {
class ModxMCPClientException extends \RuntimeException {}
class SearchFakeQuery {
    public $conditions=array();
    public function where($value){$this->conditions[]=$value;return $this;}
    public function limit($value){return $this;}
    public function select($value){return $this;}
}
class SearchFakeChunk {
    public $file;public $id;public $name;
    public $getContentCalls=0;
    public function __construct($file,$id=77,$name="static-fixture"){$this->file=$file;$this->id=$id;$this->name=$name;}
    public function get($name){
        switch($name){
            case 'static':return 1;
            case 'static_file':return $this->file;
            case 'name':return $this->name;
            case 'id':return $this->id;
            case 'snippet':return 'DB_FALLBACK';
        }
        return null;
    }
    public function getContent(){
        $this->getContentCalls++;
        throw new \RuntimeException('UNSAFE_GETCONTENT_INVOKED');
    }
}
class SearchFakeModx {
    public $root;public $chunk;public $others=array();public $template=null;
    public function __construct($root,$chunk){$this->root=$root;$this->chunk=$chunk;}
    public function getOption($name){
        if($name==='core_path')return $this->root.'/core/';
        if($name==='base_path')return $this->root.'/';
        if($name==='assets_path')return $this->root.'/assets/';
        return null;
    }
    public function getCount($class,$query=null){return 0;}
    public function newQuery($class,$criteria=array()){return new SearchFakeQuery();}
    public function getObject($class,$criteria,$cache=false){
        if($class==='template')return $this->template;
        if($class!=='FakeChunk')return null;
        foreach(array_merge(array($this->chunk),$this->others) as $o)if($o->id===$criteria)return $o;
        return null;
    }
    public function getCollection($class,$query=null){
        if($class!=='FakeChunk')return array();
        if($query===null)return array_merge(array($this->chunk),$this->others);
        foreach($query->conditions as $condition){
            if(is_array($condition) && ($condition['static']??null)===1){
                return array_merge(array($this->chunk),$this->others);
            }
        }
        return array();
    }
}
class SearchFakePlatform {
    public function className($name){return $name==='chunk'?'FakeChunk':$name;}
}
class SearchFakeContext {
    public $m;public $p;
    public function __construct($root,$chunk){
        $this->m=new SearchFakeModx($root,$chunk);
        $this->p=new SearchFakePlatform();
    }
    public function modx(){return $this->m;}
    public function platform(){return $this->p;}
}
function searchAssert($ok,$message){
    if(!$ok)throw new \RuntimeException('STATIC_SEARCH_BOUNDARY_FAILED: '.$message);
}
$root=sys_get_temp_dir().'/modxmcp-search-boundary-'.bin2hex(random_bytes(5));
mkdir($root.'/core/elements/chunks',0700,true);
mkdir($root.'/outside',0700,true);
file_put_contents($root.'/core/elements/chunks/safe.tpl','SAFE_SEARCH_NEEDLE');
file_put_contents($root.'/outside/secret.txt','PRIVATE_SEARCH_NEEDLE');
symlink($root.'/outside',$root.'/core/elements/chunks/escape');
$chunk=new SearchFakeChunk('core/elements/chunks/safe.tpl');
$ctx=new SearchFakeContext($root,$chunk);
try{
    $safe=\ModxMcp\Tools\SearchSupport::search($ctx,array(
        'query'=>'SAFE_SEARCH_NEEDLE','types'=>array('chunk'),
        'case_sensitive'=>true,
    ));
    searchAssert(($safe['count']??0)===1,'valid static chunk not found');
    searchAssert($chunk->getContentCalls===0,'getContent called on safe static chunk');
    $chunk->file='core/elements/chunks/escape/secret.txt';
    $denied=false;
    try{\ModxMcp\Tools\SearchSupport::search($ctx,array(
        'query'=>'PRIVATE_SEARCH_NEEDLE','types'=>array('chunk'),
        'case_sensitive'=>true,
    ));}catch(ModxMCPClientException $e){$denied=true;}
    searchAssert($denied,'external symlink was read by static search');
    searchAssert($chunk->getContentCalls===0,'unsafe getContent invoked after path failure');
    $safeChunk=new SearchFakeChunk('core/elements/chunks/safe.tpl',78,'SAFE_SEARCH_NEEDLE');
    $ctx->m->others=array($safeChunk);
    $find=new \ModxMcp\Tools\FindUsagesTool();
    $partial=$find->execute($ctx,array('name'=>'SAFE_SEARCH_NEEDLE'));
    searchAssert($partial['search_complete']===false && $partial['skipped_static_count']===1,'partial coverage missing');
    searchAssert(count($partial['content_matches'])===1 && $partial['content_matches'][0]['id']===78,'safe match lost');
    $ctx->m->template=$safeChunk;
    $template=$find->execute($ctx,array('name'=>'SAFE_SEARCH_NEEDLE'));
    searchAssert($template['template_id']===78 && !$template['search_complete'] && $template['skipped_static_count']===1,'template coverage missing');
    $ctx->m->template=null;
    $secret=$find->execute($ctx,array('name'=>'PRIVATE_SEARCH_NEEDLE'));
    searchAssert(!$secret['search_complete'] && !$secret['content_matches'],'secret or false completeness');
    searchAssert(strpos(json_encode($secret),$root)===false,'path leak');
    $preview=\ModxMcp\Tools\ElementMutationSupport::previewDelete($ctx,'chunk',78);
    searchAssert($preview['dry_run'] && $preview['would_delete']['id']===78 && !$preview['usages']['search_complete'] && strpos($preview['warning'],'incomplete')!==false,'unsafe preview not warned');
    $denied=false;
    try{\ModxMcp\Tools\ReplaceAcrossTool::validateSelection($ctx,array('find'=>'SAFE_SEARCH_NEEDLE','replacement'=>'CHANGED','types'=>array('chunk')));}
    catch(ModxMCPClientException $e){$denied=true;}
    searchAssert($denied,'replace_across must still fail closed');
    searchAssert(file_get_contents($root.'/core/elements/chunks/safe.tpl')==='SAFE_SEARCH_NEEDLE','safe content modified');
    $chunk->file='core/elements/chunks/safe.tpl';
    $complete=$find->execute($ctx,array('name'=>'SAFE_SEARCH_NEEDLE'));
    searchAssert($complete['search_complete']===true && $complete['skipped_static_count']===0,'complete coverage');
    $limited=$find->execute($ctx,array('name'=>'SAFE_SEARCH_NEEDLE','limit'=>1));
    searchAssert(!$limited['search_complete'] && $limited['search_limit_reached'],'result limit not disclosed');
    echo 'STATIC_SEARCH_BOUNDARY_OK checks=14'.PHP_EOL;
    // RU: Реальный построитель графа должен сохранить разрешённые связи,
    // RU: не читать внешний файл и не объявлять элементы неиспользуемыми.
    // EN: Real graph builder must retain readable edges, never read outside
    // EN: the boundary, and suppress orphan claims when coverage is incomplete.
    file_put_contents($root.'/core/elements/chunks/safe.tpl','[[$static-fixture]]');
    file_put_contents($root.'/outside/secret.txt','[[$PRIVATE_GRAPH_NEEDLE]]');
    $chunk->file='core/elements/chunks/escape/secret.txt';
    foreach(array(array(),array('format'=>'summary'),
        array('focus'=>'chunk:static-fixture','direction'=>'in')) as $args){
        $graph=\ModxMcp\Tools\DependencyGraphService::build($ctx,$args);
        searchAssert($graph['graph_complete']===false && $graph['skipped_static_count']===1,'graph partial coverage missing');
        searchAssert($graph['stats']['orphans_verified']===false && $graph['stats']['orphans']===0,'unsafe orphan claims');
        searchAssert(empty($graph['orphans']) && !empty($graph['warning']),'graph warning missing');
        searchAssert($graph['stats']['edges']===1,'valid dependency lost');
        searchAssert(strpos(json_encode($graph),'PRIVATE_GRAPH_NEEDLE')===false && strpos(json_encode($graph),$root)===false,'graph leaked external data or path');
        if(isset($graph['nodes']))searchAssert(count($graph['nodes'])===2 && count($graph['edges'])===1,'partial graph lost known relationship');
    }
    searchAssert($chunk->getContentCalls===0 && $safeChunk->getContentCalls===0,'graph unsafe native read');
    $chunk->file='core/elements/chunks/safe.tpl';
    $graph=\ModxMcp\Tools\DependencyGraphService::build($ctx,array('format'=>'summary'));
    searchAssert($graph['graph_complete']===true && $graph['skipped_static_count']===0 && $graph['stats']['orphans_verified']===true,'complete graph regression');
    echo 'DEPENDENCY_GRAPH_PARTIAL_STATIC_OK modes=3'.PHP_EOL;
}finally{
    unlink($root.'/core/elements/chunks/escape');
    unlink($root.'/core/elements/chunks/safe.tpl');
    unlink($root.'/outside/secret.txt');
    rmdir($root.'/core/elements/chunks');
    rmdir($root.'/core/elements');
    rmdir($root.'/core');
    rmdir($root.'/outside');
    rmdir($root);
}
}
