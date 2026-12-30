# MODX MCP 1.2.9 — Bug fixes and stability

This and the next few releases will focus on bug fixes, security and stability. Functionality will be extended only where there is a practical need, taking requests from the MODX community into account.

Nine corrections address community reports on resources, TVs, static elements, media files, system settings and ClientConfig documentation. No new tools were added; existing operations gained additional parameters.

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

## Validation

The [final transport build](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) passed 7/7 jobs on MODX 2.8.10 (PHP 7.4 and 8.2) and MODX 3.2.5 (PHP 8.2), including fresh installations, upgrades, Property Sets, category lifecycle and TV regression. The modular and fallback category deletion handlers now use a shared implementation; the final tests passed. Earlier candidate tests confirmed preservation of all 16 settings, including the API token, in five upgrade scenarios and 198 TV/media-source checks. Manual acceptance, provider upgrades and native rollback were not independently confirmed. Tests do not guarantee absolute security.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## Install and upgrade

- MODX 2: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3: `modx3mcp-1.2.9-pl.transport.zip`

[MODX 2](extras/modx2mcp-1.2.9.md) · [MODX 3](extras/modx3mcp-1.2.9.md) · [API](API.md)

## Acknowledgements

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — for security reviews and technical solutions included in earlier releases.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — original modxMCP author, for technical solutions including the approach to Property Set validation.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — for detailed bug reports and proposals addressed in 1.2.9.

## Invitation to test

Thank you to everyone who sent feedback, findings and suggestions. We have taken them into account in our development plans. Improvements will be introduced gradually.

We invite the community to test the component. Bug reports, suggestions and reports of successful use are all welcome.

Changes to security and data handling may cause compatibility issues in some configurations. If you encounter unexpected behaviour, please submit a [Bug Report](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). The previous stable release [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8) remains available for download.

For suspected vulnerabilities, use [private vulnerability reporting](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), not a public Bug Report.

[Share feedback or suggest an improvement](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

We do not promise absolute security: our goal is to reduce risk and provide predictable behaviour.
