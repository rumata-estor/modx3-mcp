# MODX2MCP — 1.2.8-pl (unpublished release candidate)

[Русский](modx2mcp-1.2.8.ru.md)

For MODX Revolution 2.8.x. Package: `modx2mcp-1.2.8-pl.transport.zip`. MIT license.

MODX MCP connects compatible AI agents to MODX through a controlled HTTP API and a local MCP client. The existing contract of 199 server actions / 198 public tools is unchanged.

This maintenance release improves ClientConfig and context cache invalidation, resource flag preservation, validation of ClientConfig and miniShop2 arguments, secret masking in setting responses, and media path handling. See [the complete changelog](../../CHANGELOG.md#128-release-candidate--not-published).

Before upgrading, back up files and database. Install only the transport matching your MODX major version. Use normal Package Management upgrade from the same package identity, not full uninstall. Fresh installations are disabled by default; review settings before enabling. Verify an authenticated read and a small reversible write. The existing MCP client needs no new dependency or configuration for these fixes.

The changes passed combined disposable MODX regression. Native miniShop2 lifecycle, custom media sources and manual acceptance remain pending. No new security guarantee is claimed. If problems occur, preserve logs with secrets removed and restore the pre-upgrade backup if needed.

[Installation](../INSTALL.md) · [Security](../SECURITY.md) · [Report a bug or share feedback](https://github.com/rumata-estor/modx3-mcp/issues).

Publication withheld until manual acceptance. No 1.2.8 release tag or download link is asserted.
