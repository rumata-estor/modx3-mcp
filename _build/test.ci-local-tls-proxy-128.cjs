const https = require('node:https');
const http = require('node:http');
const fs = require('node:fs');
const path = require('node:path');
const t = process.env.RUNNER_TEMP;
if(process.env.MODXMCP_DISPOSABLE_CI!=='1'||!t.startsWith('/home/runner/'))process.exit(3);
https.createServer({key:fs.readFileSync(path.join(t,'tls.key')),cert:fs.readFileSync(path.join(t,'tls.crt'))},(req,res)=>{
  if(req.url!=='/assets/components/modxmcp/api.php'){res.writeHead(404);res.end();return;}
  const upstream=http.request({hostname:'127.0.0.1',port:18080,path:req.url,method:req.method,
    headers:{...req.headers,'x-forwarded-proto':'https'}},r=>{res.writeHead(r.statusCode,r.headers);r.pipe(res);});
  upstream.on('error',()=>{res.writeHead(502);res.end();});
  req.pipe(upstream);
}).listen(18443,'127.0.0.1');
