# MODX MCP (MODX 3) — MODX Extras release 1.2.8

[English](modx3mcp-1.2.8.md) · [Русский](modx3mcp-1.2.8.ru.md) · [Español](modx3mcp-1.2.8.es.md) · [Deutsch](modx3mcp-1.2.8.de.md) · [Français](modx3mcp-1.2.8.fr.md) · [Українська](modx3mcp-1.2.8.uk.md) · [Қазақша](modx3mcp-1.2.8.kk.md) · [Nederlands](modx3mcp-1.2.8.nl.md) · [Polski](modx3mcp-1.2.8.pl.md)

**English** | [Русский](modx3mcp-1.2.8.ru.md)

- **Extra name:** MODX MCP
- **Package identity:** MODX3MCP
- **Version:** 1.2.8
- **Supported MODX:** Revolution 3.x (not MODX 2)
- **Package:** `modx3mcp-1.2.8.transport.zip`
- **License:** MIT
- **Documentation:** [Installation guide](../INSTALL.md) · [Full documentation](../../README.md)
> Stable release: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8).

[`modx3mcp-1.2.8.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx3mcp-1.2.8.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS).

## About MODX MCP

MODX MCP connects compatible AI assistants to MODX Revolution 3.x through a controlled HTTP API and a local Model Context Protocol (MCP) client. The shared server contract provides **199 server actions, including 198 public MCP tools**: resources, chunks, snippets, templates, TV values, system settings, ClientConfig, dependency graph analysis, change preconditions, backups and audit capabilities. This transport ZIP is **for MODX 3 only**; MODX 2 uses the separate MODX2MCP package.

## Install or update

1. Install `modx3mcp-1.2.8.transport.zip` from MODX 3 Package Management, or upgrade the installed `modx3mcp` package through the same mechanism. Normal upgrades preserve the existing `modxmcp.*` settings and API token.
2. Fresh installations start **disabled by default**. Review security settings, then enable the endpoint in the component settings. Obtain the token through an authorized Manager account.
3. Install Node.js **18+** on the machine running your MCP-compatible application. Configure its MCP client to launch `npx` with `github:rumata-estor/modx3-mcp#v1.2.8`.
4. Set `MODX_MCP_SITE_URL=https://your-site.example/assets/components/modxmcp/api.php` and `MODX_MCP_TOKEN` to your **site-specific secret**. Use HTTPS.
5. Restart the MCP client and confirm an authenticated read-only request before enabling any write operations.

See [complete installation instructions](../INSTALL.md), [security guidance](../SECURITY.md) and [release validation](../VALIDATION.md). `GET` returning the component version does **not** prove MCP token authentication.

This release focuses on security and operational stability. No new functionality has been added.

## Changes

- Correct ClientConfig cache invalidation after mutations, including context-specific values.
- Preserve resource flags `richtext`, `searchable` and `cacheable` on unrelated updates.
- Improve cache invalidation for affected context settings.
- Validate ClientConfig context values before persistence.
- Improve protection of confidential system setting values.
- Extend sensitive-value masking to context settings and ClientConfig responses.
- Validate miniShop2 product-link identifiers.
- Improve validation of media-source file and folder paths and names.
- Validate Property Sets while preserving valid original definitions.

All nine fixes passed automated and integration tests on MODX 2 and MODX 3. The native miniShop2 product-link lifecycle was tested on MODX 2 only.

Changes to security and data handling may cause compatibility issues in some configurations. If you encounter unexpected behaviour, please submit a [Bug Report](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). The previous stable release [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) remains available for download.

[1.2.8](../RELEASE-1.2.8.md)

For suspected vulnerabilities, use [private vulnerability reporting](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), not a public Bug Report.

[Share feedback](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).
