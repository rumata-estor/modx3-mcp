# MODX MCP (MODX 3) — MODX Extras release 1.2.9

[English](modx3mcp-1.2.9.md) · [Русский](modx3mcp-1.2.9.ru.md) · [Español](modx3mcp-1.2.9.es.md) · [Deutsch](modx3mcp-1.2.9.de.md) · [Français](modx3mcp-1.2.9.fr.md) · [Українська](modx3mcp-1.2.9.uk.md) · [Қазақша](modx3mcp-1.2.9.kk.md) · [Nederlands](modx3mcp-1.2.9.nl.md) · [Polski](modx3mcp-1.2.9.pl.md)

**English** | [Русский](modx3mcp-1.2.9.ru.md)

- **Extra name:** MODX MCP
- **Package identity:** MODX3MCP
- **Version:** 1.2.9
- **Supported MODX:** Revolution 3.x (not MODX 2)
- **Package:** `modx3mcp-1.2.9-pl.transport.zip`
- **License:** MIT
- **Documentation:** [Installation guide](../INSTALL.md) · [Full documentation](../../README.md)
> Stable release: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9).

[`modx3mcp-1.2.9-pl.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3mcp-1.2.9-pl.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS).

## About MODX MCP

MODX MCP connects compatible AI assistants to MODX Revolution 3.x through a controlled HTTP API and a local Model Context Protocol (MCP) client. The shared server contract provides **199 server actions, including 198 public MCP tools**: resources, chunks, snippets, templates, TV values, system settings, ClientConfig, dependency graph analysis, change preconditions, backups and audit capabilities. This transport ZIP is **for MODX 3 only**; MODX 2 uses the separate MODX2MCP package.

## Install or update

1. Install `modx3mcp-1.2.9-pl.transport.zip` from MODX 3 Package Management, or upgrade the installed `modx3mcp` package through the same mechanism. Normal upgrades preserve the existing `modxmcp.*` settings and API token.
2. Fresh installations start **disabled by default**. Review security settings, then enable the endpoint in the component settings. Obtain the token through an authorized Manager account.
3. Install Node.js **18+** on the machine running your MCP-compatible application. Configure its MCP client to launch `npx` with `github:rumata-estor/modx3-mcp#v1.2.9`.
4. Set `MODX_MCP_SITE_URL=https://your-site.example/assets/components/modxmcp/api.php` and `MODX_MCP_TOKEN` to your **site-specific secret**. Use HTTPS.
5. Restart the MCP client and confirm an authenticated read-only request before enabling any write operations.

See [complete installation instructions](../INSTALL.md), [security guidance](../SECURITY.md) and [release validation](../VALIDATION.md). `GET` returning the component version does **not** prove MCP token authentication.


## Changes

- [#232](https://github.com/rumata-estor/modx3-mcp/issues/232) — Normalize native MODX processor responses, including arrays, while preserving the success response format.
- [#233](https://github.com/rumata-estor/modx3-mcp/issues/233) — Extend supported resource fields: URI, URI override, content type, publication and unpublication dates, link attributes and hiding children in the tree. Normalize dates and preserve omitted dates on partial updates. MODX 2 additionally validates scheduling for the site start resource.
- [#234](https://github.com/rumata-estor/modx3-mcp/issues/234) — Automatic static conversion preserves an existing or explicitly supplied static file path.
- [#236](https://github.com/rumata-estor/modx3-mcp/issues/236) — Media file creation and updates support explicit Base64 encoding with input validation; plain text behaviour is unchanged.
- [#238](https://github.com/rumata-estor/modx3-mcp/issues/238) — Image and file TVs use the configured default media source when none is specified. Explicit sources take precedence; invalid sources are rejected before creation.
- [#239](https://github.com/rumata-estor/modx3-mcp/issues/239) — Media file reads and listings accept source in addition to id and name.
- [#240](https://github.com/rumata-estor/modx3-mcp/issues/240) — Reading a system setting requires a non-empty string key; missing keys and missing settings have distinct diagnostics.
- [#241](https://github.com/rumata-estor/modx3-mcp/issues/241) — System setting lists support query and limit/start pagination, retaining the response format and sensitive-value masking.
- [#242](https://github.com/rumata-estor/modx3-mcp/issues/242) — Correct the classification of two ClientConfig read operations in documentation in nine languages.

The [final transport build](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) passed 7/7 jobs on MODX 2.8.10 (PHP 7.4 and 8.2) and MODX 3.2.5 (PHP 8.2), including fresh installations, upgrades, Property Sets, category lifecycle and TV regression. The modular and fallback category deletion handlers now use a shared implementation; the final tests passed. Earlier candidate tests confirmed preservation of all 16 settings, including the API token, in five upgrade scenarios and 198 TV/media-source checks. Manual acceptance, provider upgrades and native rollback were not independently confirmed. Tests do not guarantee absolute security.

[Bug fixes and stability](../RELEASE-1.2.9.md)
