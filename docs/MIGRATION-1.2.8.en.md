# Migrating MODX MCP 1.2.7 to 1.2.8 Beta

**English** · [Русский](MIGRATION-1.2.8.ru.md)

This guide covers a test candidate, not an announced stable release. Original migration proposal: [@AgelxNash, PR #195](https://github.com/rumata-estor/modx3-mcp/pull/195); this edition is updated for the current candidate.

## Write contract changes

The current inventory contains 116 mutations, 199 public MCP tools and 200 server actions. Writes require fresh CAS preconditions: obtain state through `get_site_state` (MCP: `modx_get_site_state`), then forward the server-issued target fingerprints, observed revision and strict revision check in `_runtime_preconditions` as required by the operation. Do not invent fingerprints. Missing required preconditions cause `CAS_REQUIRED`. Older clients without CAS cannot perform those writes; reads do not require these preconditions.

Update the Node client together with the component if you use it. Direct HTTP integrations need no Node.js, but must honor the same server-side contract.

## Additional constraints

- Media overwrite needs `expected_sha256` from a complete verified read; an unsupported source may refuse writes.
- ACL operations may require InnoDB, REPEATABLE READ and an explicit administrative index migration; do not bypass refusals.
- `modxmcp.*` settings are protected; sensitive values are masked using known patterns, not a guarantee of recognizing arbitrary secrets.
- External signed authorization is optional, but a missing or invalid mode setting fails closed. Do not disable it to recover write access; review configuration with the administrator.
- Default portable mode needs neither Python nor proc_open. Experimental strict is opt-in. Residual filesystem races remain possible.
- Not every addon, driver or external writer is covered by testing. See [security limitations](SECURITY-LIMITATIONS-1.2.8.md).

## Upgrade and recovery

1. Use a disposable site and verify restorable database, file and configuration backups.
2. Install the matching MODX 2 or 3 package from one verified candidate set; check SHA256 and SOURCE_COMMIT. Do not rename an old ZIP.
3. Verify token and settings preservation, version and read access. Never disclose tokens in reports.
4. Update the client if needed. Test a CAS write to your own unpublished object, independently read back the result, and verify stale-snapshot refusal.
5. On `MUTATION_OUTCOME_UNCERTAIN`, stop, inspect actual state and do not retry or compensate automatically. To return to 1.2.7 restore verified file and database backups; installing an old ZIP over Beta is not a proven rollback.

See the [community test plan](BETA-1.2.8-TESTING.md). Report ordinary defects in [Issues](https://github.com/rumata-estor/modx3-mcp/issues); report suspected vulnerabilities [privately](https://github.com/rumata-estor/modx3-mcp/security/advisories/new). Never publish secrets.

### Package history and rollback
- Known provider and local ZIP identities for the same MCP platform are reconciled into one Manager group during upgrade. Usable rollback history is retained. Full uninstall retires superseded installation markers and removes verified local orphan records without an archive or unpacked tree.
- Do not uninstall a historical package separately while the new version uses shared files. Full uninstall and fresh installation generate a new token; use verified backups to restore original configuration.
- If Manager selects an inactive local `1.2.7-pl` over installed provider `1.2.7-pl-2`, MODX has tied their version ordering. Verify the exact signature and installation state, retain the inactive ZIP and unpacked tree outside `core/packages`, and remove only the confirmed inactive registration using native Package Management. Never uninstall the working version or bulk-delete package records.
- When testing revised builds with the same signature, preserve both old ZIP and old unpacked tree outside the scanned directory, and verify the new archive and deployed code hashes. This is not required for normal upgrades to a different signature.
