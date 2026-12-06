# MODX2MCP — MODX Extras release 1.2.8

[English](modx2mcp-1.2.8.md) · [Русский](modx2mcp-1.2.8.ru.md) · [Español](modx2mcp-1.2.8.es.md) · [Deutsch](modx2mcp-1.2.8.de.md) · [Français](modx2mcp-1.2.8.fr.md) · [Українська](modx2mcp-1.2.8.uk.md) · [Қазақша](modx2mcp-1.2.8.kk.md) · [Nederlands](modx2mcp-1.2.8.nl.md) · [Polski](modx2mcp-1.2.8.pl.md)

**English** | [Русский](modx2mcp-1.2.8.ru.md)

- **Extra name:** MODX2MCP
- **Version:** 1.2.8
- **Supported MODX:** Revolution 2.8.x (not MODX 3)
- **Package:** `modx2mcp-1.2.8.transport.zip`
- **License:** MIT
- **Documentation:** [Installation guide](../INSTALL.md) · [Full documentation](../../README.md)
> Stable release: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8).

[`modx2mcp-1.2.8.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx2mcp-1.2.8.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS).

## About MODX2MCP

MODX MCP connects compatible AI assistants to MODX Revolution 2.8.x through a controlled HTTP API and a local Model Context Protocol (MCP) client. The shared MODX 2/3 server contract has **199 server actions, including 198 public MCP tools**: resource, element, TV, system settings and ClientConfig operations; dependency graph analysis; change preconditions; backups and audit features. The client also supports MODX 3, but **this transport ZIP is MODX 2 only**.

## Install or update

1. Use MODX 2.8.x Package Management to install `modx2mcp-1.2.8.transport.zip`. Do not install the MODX 3 package on MODX 2.
2. **Migrating from the older MODX 2 package named `modxmcp`:** fully uninstall that old package first, then install `modx2mcp`. These are separate package identities and must not coexist. A full uninstall removes the previous `modxmcp.*` settings and API token, so back up configuration and update client credentials as needed.
3. **Upgrading an existing `modx2mcp` installation:** use a normal package upgrade. Existing settings and API token are preserved.
4. On a fresh installation, the MCP endpoint is **disabled by default**. Review security settings and enable it deliberately using the component settings. Obtain the token through an authorized Manager account.
5. Install Node.js **18+** on the machine running your MCP-compatible application and configure `npx` to use `github:rumata-estor/modx3-mcp#v1.2.8`.
6. Set `MODX_MCP_SITE_URL=https://your-site.example/assets/components/modxmcp/api.php` and `MODX_MCP_TOKEN` to your **site-specific secret**. Use HTTPS. Restart the MCP client and verify a read-only operation before enabling writes.

See [complete installation instructions](../INSTALL.md), [security guidance](../SECURITY.md) and [release validation](../VALIDATION.md). A public `GET` response from the endpoint is **not** proof of token authentication.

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
