# MODX MCP 1.2.8 — security and stability

This and the next few releases will focus on bug fixes, security and stability. Functionality will be extended only where there is a practical need, taking requests from the MODX community into account.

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

## Acknowledgements

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — for security review, findings and proposed solutions, some of which are included in this release.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — original modxMCP author, for technical solutions including the approach to Property Set validation.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — for substantive architecture and project-development proposals.

## Invitation to test

Thank you to everyone who sent feedback, findings and suggestions. We have taken them into account in our development plans. Improvements will be introduced gradually.

We invite the community to test the component. Bug reports, suggestions and reports of successful use are all welcome.

Changes to security and data handling may cause compatibility issues in some configurations. If you encounter unexpected behaviour, please submit a [Bug Report](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). The previous stable release [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) remains available for download.

For suspected vulnerabilities, use [private vulnerability reporting](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), not a public Bug Report.

[Share feedback or suggest an improvement](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

We do not promise absolute security: our goal is to reduce risk and provide predictable behaviour.
