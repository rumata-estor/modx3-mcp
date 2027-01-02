/* Verify reviewed metadata without a live MODX connection. */
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const vm = require("node:vm");
const root = path.resolve(__dirname, "..");
const read = file => fs.readFileSync(path.join(root, file), "utf8");

function definitions(source) {
  const match = source.match(/const ELEMENT_TYPES = \[[\s\S]*?const toolDefinitions = \[[\s\S]*?\n\];/);
  assert.ok(match, "Cannot locate public tool definitions");
  return JSON.parse(vm.runInNewContext(match[0] + "\nJSON.stringify(toolDefinitions)"));
}

const reviewed = {
  update_user: ["modx_get_user", "active=0"],
  create_role: ["authority", "does not assign"],
  update_role: ["modx_get_role", "both name and authority"],
  delete_role: ["assignments", "native restrictions"],
  create_access_policy: ["template", "enabled by default", "does not override"],
  update_access_policy: ["Omit permissions", "entire map", "empty array"],
  update_access_policy_template: ["permission catalogue", "Omit permissions"],
  clientconfig_create_setting: ["Duplicate keys", "null removes"],
  clientconfig_update_setting: ["ID takes precedence", "omitted contexts", "null removes"],
  clientconfig_delete_setting: ["not just one context override", "null context value"],
  create_property_set: ["scalar value", "modx_assign_property_set"],
  update_property_set: ["Omitted fields", "entire", "empty object"],
};
const source = read("client/index.js");
const tools = definitions(source);
assert.equal(tools.length, 198);
const byName = new Map(tools.map(tool => [tool.name, tool]));
assert.equal(byName.size, tools.length);
const locales = ["en", "ru", "de", "es", "fr", "uk", "kk", "nl", "pl"];
for (const [name, terms] of Object.entries(reviewed)) {
  const id = "modx_" + name;
  const tool = byName.get(id);
  assert.ok(tool, id);
  for (const term of terms) assert.ok(tool.description.includes(term), id + ": " + term);
  for (const [field, schema] of Object.entries(tool.inputSchema.properties)) {
    assert.ok(typeof schema.description === "string" && schema.description.length > 10, id + "." + field);
  }
  for (const locale of locales) {
    const suffix = locale === "en" ? "" : "." + locale;
    const cap = read("docs/CAPABILITIES" + suffix + ".md").split("\n").find(line => line.startsWith("| `" + id + "` | "));
    assert.ok(cap, id + " " + locale);
    const desc = cap.split(" | ")[1];
    assert.ok(desc.length > 80, id + " " + locale + " missing detailed description");
    const api = read("docs/API" + suffix + ".md");
    if (locale === "en") assert.equal(desc, tool.description);
    if (locale === "en" || locale === "ru") {
      const section = api.split(new RegExp("^#{3,4} `" + id + "`$", "m"))[1];
      assert.ok(section && section.split(/^#{2,5} /m)[0].includes(desc), id + " API " + locale);
    } else {
      const row = api.split("\n").find(line => line.startsWith("| [" + id + "](API.md#" + id + ") | "));
      assert.ok(row && row.split(" | ")[1] === desc, id + " API directory " + locale);
    }
  }
}
// Optional local comparison against a known baseline: descriptions are the
// only allowed metadata change, including nested parameter descriptions.
if (process.argv[2]) {
  const oldSource = fs.readFileSync(process.argv[2], "utf8");
  const strip = value => JSON.parse(JSON.stringify(value, (key, v) =>
    key === "description" && typeof v === "string" ? undefined : v));
  assert.deepEqual(strip(tools), strip(definitions(oldSource)));
  const before = text => text.slice(0, text.indexOf("const toolDefinitions = ["));
  const after = text => text.slice(text.indexOf("\nasync function fetchCapabilities()"));
  assert.equal(before(source), before(oldSource));
  assert.equal(after(source), after(oldSource));
  console.log("TOOL_SCHEMA_AND_EXECUTION_UNCHANGED", tools.length);
}
console.log("TOOL_DESCRIPTIONS_OK", Object.keys(reviewed).length, "tools;", locales.length, "locales");
