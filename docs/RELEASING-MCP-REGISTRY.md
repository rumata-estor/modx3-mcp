# Official MCP Registry release checklist

Server identity: `io.github.rumata-estor/modx3-mcp`. [Public registry record](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest).

The first stable publication, 1.2.7, succeeded on 2026-12-03 ([workflow run](https://github.com/rumata-estor/modx3-mcp/actions/runs/47183912773)). The MCPB is a distribution of the Node.js stdio client, not the MODX transport package. It does not contain site credentials. Registration is not a security certification.

Stable 1.2.8 was published on 2026-12-06 ([workflow](https://github.com/rumata-estor/modx3-mcp/actions/runs/47640477303)). The exact reviewed bundle from run 47638340765 was published with maintainer approval after a dependency applicability review; the audit retained findings. The transport assets and stable tag were unchanged. Version-specific 1.2.8 metadata is in [.github/mcp-registry/1.2.8](../.github/mcp-registry/1.2.8), and the [publication workflow](../.github/workflows/publish-mcp-registry-128.yml) records the approved archive digest. Earlier registry metadata remains for the historical 1.2.7 workflow.

The [stable 1.2.9 GitHub release](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9) contains the rebuilt, validated MCPB 1.2.9. The official registry record was still at 1.2.8 when checked on 2026-12-30; the GitHub asset is the current 1.2.9 download. [Version-specific metadata](../.github/mcp-registry/1.2.9) is prepared; registry publication is separate.

## Required gate for each subsequent stable release

1. Obtain explicit release approval. Verify the public GitHub release is neither a draft nor a prerelease, uses a strict stable tag `vMAJOR.MINOR.PATCH`, and includes validated matching MODX 2 and MODX 3 transport packages and checksums. Never publish beta, RC, test or development branches to the stable registry entry.
2. Pin the exact released commit SHA; ensure package version matches the stable tag. Build only the released client and lockfile-resolved dependencies, not development files. Review the dependency audit and release validation results. If the stable runtime has changed, adapt the bundle layout to the actual release.
3. Use [the validated 1.2.7 workflow](../.github/workflows/publish-mcp-registry-127.yml) as the reference for a new version-specific publication PR. Update the version, commit SHA, manifest, archive name, checksum, release and registry metadata, expected tool count, configuration and documentation. Do not rerun or overwrite the 1.2.7 release. Use pinned actions and a checksum-verified publisher. Review the actual tool registry; do not assume future versions expose 198 tools.
4. Require the bundle build, manifest validation, stdio initialization, unique-tool-count smoke test and normal CI checks to pass before merging. Test using a disposable or loopback endpoint and dummy credentials only; never use production tokens.
5. Publish the exact validated bundle as a new release asset without clobbering existing files. Verify the publicly downloaded archive and SHA-256. Authenticate with GitHub Actions OIDC; no persistent personal tokens. The publication job must run only from an approved main branch workflow, with minimum permissions.
6. Confirm the official registry API returns the same server identity and version, active status, latest flag, archive URL and checksum. Verify the original MODX transport checksums are unchanged. Record the workflow run and registry result.
7. Update all nine README files, matching stable documentation and external listings; keep historical versions and explain compatibility, limitations, bug-reporting and rollback instructions. Do not represent registry listing or passing tests as a mathematical safety guarantee.

The existing workflow is deliberately version-specific; this checklist is a release gate, not a generic automatic publisher for arbitrary tags. A future stable release must receive its own reviewed publication configuration before publishing.
