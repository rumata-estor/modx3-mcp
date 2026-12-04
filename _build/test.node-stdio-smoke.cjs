// MODX MCP SOURCE / ИСХОДНИК MODX MCP
// RU: Реальный MCP stdio handshake без обращения к сайту.
// EN: Real MCP stdio handshake with no site access.
const assert = require("node:assert/strict");
const path = require("node:path");
const fs = require("node:fs");
const { Client } = require("@modelcontextprotocol/sdk/client/index.js");
const { StdioClientTransport } = require("@modelcontextprotocol/sdk/client/stdio.js");
async function main() {
  const pkg = JSON.parse(fs.readFileSync(path.resolve(__dirname, "../node_modules/cross-spawn/package.json"), "utf8"));
  assert.equal(pkg.version, "7.1.2");
  const transport = new StdioClientTransport({
    command: process.execPath,
    args: [path.resolve(__dirname, "../client/index.js")],
    env: { MODX_MCP_SITE_URL: "invalid-test-url", MODX_MCP_TOKEN: "disposable-fixture" },
    stderr: "pipe",
  });
  const client = new Client({ name: "disposable-node-security-smoke", version: "1.0.0" });
  try {
    await client.connect(transport);
    const result = await client.listTools();
    const tools = result.tools;
    assert.ok(tools.some(t => t.name === "modx_get_site_state"));
    const mutation = tools.find(t => t.name === "modx_create_element");
    assert.ok(mutation);
    assert.ok(mutation.inputSchema.required.includes("_runtime_preconditions"));
    console.log("NODE_STDIO_SMOKE_OK platform=" + process.platform + " tools=" + tools.length);
  } finally { await client.close(); }
}
main().catch(e => { console.error(e); process.exitCode = 1; });
