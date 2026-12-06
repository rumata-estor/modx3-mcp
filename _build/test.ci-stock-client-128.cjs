const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {Client}=require('@modelcontextprotocol/sdk/client/index.js');
const {StdioClientTransport}=require('@modelcontextprotocol/sdk/client/stdio.js');
const axios=require('axios');
const t=process.env.RUNNER_TEMP;
if(process.env.MODXMCP_DISPOSABLE_CI!=='1'||!t.startsWith('/home/runner/'))process.exit(3);
const fixture=JSON.parse(fs.readFileSync(path.join(t,'client-fixture.json'),'utf8'));
const endpoint='https://127.0.0.1:18443/assets/components/modxmcp/api.php';
async function main(){
  const health=(await axios.get(endpoint)).data;
  assert.equal(health.version,'1.2.8');assert.equal(health.enabled,true);
  console.log('INSTALLED_HTTPS_HEALTH_OK');
  const transport=new StdioClientTransport({command:process.execPath,args:[path.resolve('client/index.js')],
    env:{...process.env,MODX_MCP_SITE_URL:endpoint,MODX_MCP_TOKEN:fixture.token},stderr:'pipe'});
  const client=new Client({name:'ci-acceptance',version:'1.0.0'});
  try {
    await client.connect(transport);
    assert.equal(client.getServerVersion().version,'1.2.8');
    const tools=(await client.listTools()).tools;
    for(const name of ['modx_get_site_state','modx_list_resources','modx_get_property_set','modx_list_property_sets'])assert(tools.some(x=>x.name===name),name);
    console.log('STOCK_CLIENT_HANDSHAKE_OK tools='+tools.length);
    async function call(name,args){
      const result=await client.callTool({name,arguments:args});
      if(result.isError)throw new Error('MCP tool failed: '+name);
      return JSON.parse(result.content[0].text);
    }
    const state=await call('modx_get_site_state',{});
    assert.equal(state.precondition_version,2);assert.equal(state.atomic_preconditions,true);
    const resources=await call('modx_list_resources',{limit:5});assert(resources&&typeof resources==='object');
    console.log('STOCK_CLIENT_AUTHORIZED_READ_OK');
    const list=await call('modx_list_property_sets',{query:'CI stock client property set'});
    assert(list.results.some(x=>x.id===fixture.id));
    const ps=await call('modx_get_property_set',{id:fixture.id});
    assert.equal(Number(ps.id),fixture.id);assert.equal(ps.description,'fixture description');
    assert.equal(ps.properties.foo.value,'bar');
    console.log('STOCK_CLIENT_PROPERTY_SET_READ_OK');
    const bad=await axios.post(endpoint,{action:'get_site_state',data:{}},{headers:{'X-MCP-Token':'invalid-ci-token'},validateStatus:()=>true});
    assert.equal(bad.status,401);
    console.log('STOCK_CLIENT_AUTH_REJECTION_OK');
  } finally {await client.close();}
}
main().catch(e=>{console.error(e.message);process.exitCode=1;});
