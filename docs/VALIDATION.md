# MODX MCP 1.2.9 — Validation

The [final transport build](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) passed 7/7 jobs on MODX 2.8.10 (PHP 7.4 and 8.2) and MODX 3.2.5 (PHP 8.2), including fresh installations, upgrades, Property Sets, category lifecycle and TV regression. The modular and fallback category deletion handlers now use a shared implementation; the final tests passed. Earlier candidate tests confirmed preservation of all 16 settings, including the API token, in five upgrade scenarios and 198 TV/media-source checks. Manual acceptance, provider upgrades and native rollback were not independently confirmed. Tests do not guarantee absolute security.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

# Connector validation status


## 1.2.8 — validation results

- [Combined regression](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952778): 6/6 jobs, 594 checks per platform including unit tests, MODX 2.8.9 and 3.2.4.
- [Property Sets](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952693): 4/4 jobs, 36 native candidate checks per platform and 94 unit checks. Valid definitions, rejection before persistence and both dispatchers verified.
- Earlier eight-fix candidate: [native tests](https://github.com/rumata-estor/modx3-mcp/actions/runs/47620217407) of miniShop2 2.9.3-pl on MODX 2 (31 checks) and relative paths in native file media sources (22 checks per platform). [Stock MCP client](https://github.com/rumata-estor/modx3-mcp/actions/runs/47620753767): connection and read calls verified on both platforms.
- [No-suffix transport matrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/47635833802): 7/7 jobs. Fresh installation and upgrades from both 1.2.7 signature forms, token preservation and native package discovery passed on disposable MODX. Prior packages were built from the tag; original provider archives, manual site acceptance and native rollback were not verified.
- These tests do not guarantee absolute security. Masking depends on recognized setting names; custom media-source drivers and filesystem races remain unverified.


## 1.2.5 source / CI validation (31 October 2026)

Version 1.2.5 includes six new modCategory tools and 199 server actions (198 public MCP tools). The source checks cover PHP syntax, MODX 2 compatibility, MODX 3 core-processor compatibility, category lifecycle/assignment regression, both platform staging trees, and nine-language documentation. **These checks do not establish that either v1.2.5 transport ZIP has been built, installed, or tested on a live MODX site.** See the corresponding GitHub pull request and Actions run for current CI status. Previously verified v1.2.4 deployments are described below.

## Production integration addendum (2026-10-13–14)

The statements below about production being unchanged on **2026-10-12** are accurate for that release-test date; production sites were upgraded **later**.

- Two authorized MODX 3.2.4 production sites, `pontonnye-sistemy-pskov` and `lukigo`, were verified with MODX MCP server 1.2.3 and the matching 1.2.3 Site Agent MCP client. Both reported `atomic_preconditions=true` and `precondition_version=2`.
- LokiGo's transport upgrade preserved the exact 16 MCP settings and API token, and its homepage check returned HTTP 200. Its TV read and Runtime dry-run checks passed; **no live TV mutation is claimed on LokiGo**.
- The Pskov Telegram agent performed a real CAS-guarded TV update on page resource #31, then reversed it; the public FAQ returned to its original five questions. The operation was issued through the Site Agent Runtime wrapper, not an unguarded direct MCP call.
- These were scoped operational checks, **not** a new release, a full mutation-regression suite on production, or proof of a cross-Runtime concurrent write test. Release version and public action counts remain unchanged.

## Stable 1.2.3 release validation (2026-10-12)

The **[v1.2.3](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.3)** patch retains 193 server actions (81 reads / 112 mutations), of which 192 are public MCP tools. The only package behavior change is resolving relative README and CHANGELOG links in transport metadata to version-pinned GitHub URLs. Both ZIPs passed integrity checks and manifest verification for English/Russian docs, cross-language links and images. The transport-documentation PHP test and responsive manager/graph tests are included in GitHub Actions; the full four-job CI run succeeded.

**Live transport upgrade (test sites only):** installed `modx2mcp-1.2.3-pl.transport.zip` on MODX 2.8.9-pl and `modx3mcp-1.2.3-pl.transport.zip` on MODX 3.2.4-pl, starting from 1.2.2. Prior to installation, each component's files and all 16 settings were backed up. Both package installations succeeded; all **16/16 settings, including the existing API token, matched their pre-upgrade snapshots**, and health GET returned `version=1.2.3` with the appropriate platform variant. Authenticated `list_actions` yielded 193 server actions, `system_info` succeeded, the read-only smoke completed, and both front pages returned HTTP 200. **Neither production sites nor credentials were changed**; no destructive regression cycle or manager-button E2E is claimed. The smoke checker was corrected from a stale 192-server-action expectation to 193; 192 still correctly denotes the public MCP tools. Prior 1.2.2 checks are retained below.

## Published release 1.2.2 — validation (2026-10-12)

**Stable release:** [v1.2.2](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.2), for MODX 2.8.x and 3.x. The published contract contains **193 server actions** (81 reads and 112 mutations), of which **192 are public MCP tools**. This release includes transactional resource-TV CAS v2, element-property CAS, and the redesigned manager dashboard and dependency graph.

Both platform transport ZIPs were built with PHP 8.2.32 and passed ZIP integrity checks. Each archive includes the dashboard/graph templates, CSS and JavaScript, plus its platform-compatible manager controllers and processors. Both packages were installed on authorized MODX **2.8.9-pl** and **3.2.4-pl** test sites: MCP authentication and read calls continued working, all 16 component settings matched their pre-install digests, and both front pages returned HTTP 200. No production sites were changed. Responsive graph layouts were browser-tested at widths of 1500, 900 and 480 pixels; dashboard scrolling and a graph summary response were also verified.

**Scope limit:** the user's visual review covered the MODX 3 dashboard and graph; automated clicks for every manager action and a dedicated live element-property CAS write cycle have **not** been claimed as completed. These checks should not be confused with the successful transport installations.

## Historical pre-release source verification (2026-10-12)

Before publishing v1.2.2, the source tree already integrated element-property CAS and resource-TV CAS v2 on MODX 2 and MODX 3 (193 server actions). The checks below describe **that earlier source-staging phase**. The functionality was subsequently included in the published v1.2.2 packages.

### Post-merge validation (2026-10-12, authorized test sites)

- PHP 8.2.32 syntax validation: 253 PHP source/test files, no syntax errors.
- `test.modular-core.php`: 193 registered actions; `test.resource-tv-cas.php`, `test.security-hardening.php`, and platform mapping pass.
- MODX 2.8.9-pl and MODX 3.2.4-pl: live HTTPS MCP `get_site_state` returns `precondition_version=2` and `atomic_preconditions=true`.
- On **both** installations, isolated unpublished TV fixtures passed authorized CAS write, rejection of stale site revision, rejection of mismatched expected TV value, readback, CAS-guarded restoration and fixture cleanup.
- Seven element types (chunk, snippet, template, resource, TV, category, plugin) passed create/update/dry-run/delete parity between modular and legacy paths on each installation. No leftover temporary TV/resource fixtures or orphaned TV links/values were found.
- At this stage, development source was staged directly on test installations; **the transport packages had not yet been built**. They were subsequently published as v1.2.2 (see above). `update_element_property` passed source-contract validation, but a dedicated live property-CAS test was **not** run. Client-side credential synchronization was outside this phase.


> User documentation: [installation](INSTALL.md), [capabilities](CAPABILITIES.md), [API reference](API.md), [security](SECURITY.md).

Stable-release 1.2.0 validation: 2026-10-07. Static, processor-compatibility, Runtime-CAS and platform transport checks were repeated for the 192-action release contract.

## Release 1.2.1 security validation

Patch release 1.2.1 contains the seven security fixes merged in PR #22. Release 1.2.1: PHP lint 252 files, modular contract 192/192, architecture / staging / portability / PHP security fixture passed. MODX 2.8.9-pl: transport installation and endpoint CRUD passed, then HTTPS smoke, same-package reinstall, clean uninstall, final install and 16/16 setting restoration passed. MODX 3.2.4-pl: full transport release-smoke completed with RELEASE_SMOKE_OK, 16/16 setting restoration, and 192-action endpoint availability. The MODX 2 script was resumed after a test-harness HTTP URL failed the HTTPS enforcement check; it subsequently passed over HTTPS. Existing deployed production sites were not changed. This release did not rerun the prior full 14-suite MODX 3 mutation matrix. Previous 1.2.0 results remain historical.


## Shared architecture

One source tree contains a shared modular core plus platform adapters:

- `Platform/Modx2Platform.php`
- `Platform/Modx3Platform.php`
- `Registry/ToolRegistry.php`
- `Legacy/LegacyActionAdapter.php`
- modular `Tools/`
- shared endpoint `endpoint/api.common.php`

In the **1.2.2 baseline (also unchanged in released 1.2.3)**, the modular registry contains **193/193 server actions** (81 reads and 112 mutations), including the internal `get_capabilities` action; the MCP client publicly exposes 192 tools. The legacy dispatcher remains only as a compatibility/reference layer; normal requests are handled by the modular runtime.

## Historical 1.2.0 release readiness

For the **historical 1.2.0 release**, both MODX 2.8.9-pl and MODX 3.2.4-pl completed dedicated transport release-smoke cycles and the 81-action live read-parity matrix. MODX 3.2.4-pl additionally completed the complete 14-suite live regression. On MODX 2 the positive MIGX lifecycle is not runnable because MIGX is absent; its positive 3/3 lifecycle passed on MODX 3 and the MODX 2 absence/static contracts remain covered.

## 1.2.0 modular read-only coverage

The 1.2.0 registry contains all 81 read-only actions. Compared with the 74 read-only actions in v1.1.0, version 1.2.0 adds `get_site_state`, two ClientConfig reads, and four access-policy/resource-group read helpers.

<!-- READONLY_MIGRATION_COVERAGE: 83/83 -->

The 1.2.0 read-only migration is complete: all 81 read-only server actions are registered in the modular runtime. The coverage marker above is checked by `_build/test.migration-coverage.py` so the documented current-source count cannot silently drift from the code.

Migrated actions:

- `get_capabilities`
- `get_site_state`
- `system_info`
- `project_overview`
- `list_resources`
- `check_integrations`
- `list_system_settings`
- `get_system_setting`
- `list_tv_input_types`
- `suggest_tv_type`
- `list_installed_components`
- `list_elements`
- `get_element`
- `list_media_sources`
- `get_media_source`
- `list_media_source_files`
- `read_media_source_file`
- `get_resource_tvs`
- `list_tv_values`
- `get_component_files`
- `read_component_file`
- `list_contexts`
- `get_context`
- `list_context_settings`
- `get_context_setting`
- `list_namespaces`
- `list_lexicon_entries`
- `list_lexicon_topics`
- `list_property_sets`
- `get_property_set`
- `list_providers`
- `search_packages`
- `list_users`
- `get_user`
- `list_user_groups`
- `get_user_group`
- `list_user_group_members`
- `list_roles`
- `get_role`
- `list_access_policies`
- `list_access_policy_templates`
- `list_access_permissions`
- `list_resource_groups`
- `list_context_access`
- `list_resourcegroup_access`
- `help`
- `list_actions`
- `read_error_log`
- `read_audit_log`
- `describe_object`
- `search_code`
- `find_usages`
- `view_element`
- `dependency_graph`
- `versionx_list_versions`
- `versionx_get_version`
- `migx_list_configs`
- `migx_get_config`
- `virtualpage_list_events`
- `virtualpage_get_event`
- `virtualpage_list_handlers`
- `virtualpage_get_handler`
- `virtualpage_list_routes`
- `virtualpage_get_route`
- `virtualpage_resolve_route`
- `ms2_list_link_types`
- `ms2_get_link_type`
- `ms2_list_product_links`
- `ms2_list_categories`
- `ms2_list_orders`
- `ms2_get_order`
- `ms2_list_option_types`
- `ms2_list_options`
- `ms2_get_option`
- `ms2_get_product_options`

## Historical modular mutation coverage (1.2.2)

The modular runtime now owns all **112** mutation actions.

<!-- MUTATION_MIGRATION_COVERAGE: 116/116 -->

The first mutation block is the direct MODX-processor layer: Access/ACL, Context,
Namespace and Lexicon writes. These actions now execute through
`ProcessorMutationTool` + `MutationProcessorCatalog` instead of the legacy
dispatcher. The mutation migration is complete: all **112** mutation actions
are registered in the modular Runtime, so all **193** server actions have a modular
implementation.

On 2026-10-02 the then-current v1.1.0 modular registry was re-audited on the live MODX 3.2.4-pl sandbox with `_build/test.live-modular-parity.php`. That full live matrix covered the 182-action release contract, including all 74 read-only actions available at that time.

On 2026-10-06 the new `get_site_state` action and Runtime-CAS path first received a dedicated live smoke on both MODX 3.2.4-pl and MODX 2.8.9-pl sandboxes. Each sandbox confirmed `atomic_preconditions=true`; stale create/update attempts were rejected with `STALE_STATE`; intervening content was preserved; revision state persisted; and test data was cleaned up. On 2026-10-07 the 1.2.0 release validation then reran the full 81-action read parity on both platforms, the complete 14-suite live regression on MODX 3, and the MODX 2 core/runtime suites supported by the installed extras.

Filesystem media-source reads remain disabled on the sandbox by `modxmcp.allow_root_filesystem_read=0`; parity therefore verifies the same security denial on both paths rather than weakening the setting for a test. Capability groups that are disabled in persistent settings are enabled only in the parity process memory, so the live audit does not leave the sandbox with broader permissions.

## Historical regression test results (up to 1.2.0)

- Architecture: PASS.
- Build architecture: PASS.
- v1.2.0 client/server contract: PASS, 192 actions (static).
- Endpoint architecture: PASS.
- MODX2 PHP compatibility: PASS.
- Platform mapping: PASS.
- Modular core: PASS.
- MODX3 processor compatibility: PASS, 113 processor files on the live MODX3 sandbox.
- Release portability: PASS.
- Release staging: PASS.
- v1.2.0 migration coverage consistency: PASS, read 81/81; mutations 111/111 (static).
- v1.2.0 live modular-vs-legacy read parity: PASS for all 81 read-only actions on MODX 3.2.4-pl and MODX 2.8.9-pl; CAS-only capability flags are validated explicitly rather than treated as legacy-equivalent fields.
- Live mutation parity: PASS, 46 transactional checks across 39 generic processor mutations plus the dedicated `set_lexicon_entry` tool; all writes rolled back and CAS revision metadata is validated separately from the domain payload.
- Live system/TV/ops mutation parity: PASS, 8/8 actions.
- Live Property-set mutation parity: PASS, 5/5 actions with transactional rollback.
- Live media mutation parity: PASS, 9/9 actions in an isolated temporary media source; all artifacts removed.
- Live resource/ops mutation parity: PASS, 6/6 safe-live actions; empty_recycle_bin skipped because the sandbox had a pre-existing deleted resource, regenerate_token skipped to preserve the active API token.
- Live VersionX mutation parity: PASS for the safe confirm=true + missing-version contract; no live content was reverted.
- Live miniShop2 mutation parity: PASS, 12/12 actions; positive create paths were transactionally rolled back and real orders/products were not modified.
- Live final mutation parity: PASS, bulk_resources and replace_across both match legacy for dry-run and real writes on temporary test objects.
- v1.2.0 Runtime-CAS smoke on MODX 3.2.4-pl and MODX 2.8.9-pl: PASS for `get_site_state`, stale update rejection (`target_changed`), stale create rejection (`target_now_exists`), unchanged revision on rejected writes, preservation of the intervening external content, revision persistence, and cleanup.
- v1.2.0 full MODX 3 live regression: PASS, all 14 live parity suites completed with exit code 0 on the release Runtime.
- Two globally destructive actions were not invoked live: empty_recycle_bin (the sandbox had a pre-existing deleted resource) and regenerate_token (to preserve the active API token); both remain covered by modular registration, static contract checks, and legacy-equivalent implementation review.
- Live Package-management mutation parity: PASS, 5/5 actions; package install/uninstall tested only on non-destructive paths.
- Live MIGX mutation parity: PASS, 3/3 actions with transactional rollback.
- Live VirtualPage mutation absence parity: PASS, 10/10 actions match legacy when VirtualPage is not installed; positive lifecycle remains to be verified on a VirtualPage-enabled test site.
- Live element mutation parity: PASS for create/update/dry-run delete/delete across all 7 element types.
- Live element file mutation parity: PASS for make_static + DB/static line editing across chunk/snippet/template/plugin, with test files removed afterwards.
- Element list/get live parity matrix: PASS for all 7 supported element types.
- Element view live parity matrix: PASS for all 4 supported viewable element types.
- Filesystem media-source disabled-security contract: PASS through the full parity run.

## MODX 3

Live-tested with v1.2.0 on a dedicated MODX 3.2.4-pl sandbox. The full transport release-smoke passed, all 14 live parity suites completed with exit code 0, and the original 16 configurable `modxmcp.*` settings were restored after the destructive install/reinstall/uninstall cycle. The CAS `modxmcp.site_revision` value is treated as runtime state rather than a 17th administrator setting.

Status: LIVE-VALIDATED.

## MODX 2

Live-tested on a clean MODX 2.8.9-pl sandbox.

- transport release-smoke: PASS for build, fresh install, endpoint CRUD, same-package reinstall with settings preserved, clean uninstall, and final installation;
- v1.2.0 modular read parity: PASS for all 81 read-only actions; absent element fixtures are skipped by the read-only matrix and covered separately by element lifecycle tests;
- mutation parity: PASS, 46 checks across 39 generic processor mutations plus `set_lexicon_entry`;
- element lifecycle parity: PASS for all 7 supported element types;
- property sets: 5/5; resource/ops: 6/6 safe-live actions; system/TV/ops: 8/8; media: 9/9; package management: 5/5;
- final bulk/replace suite: 4 checks across 2/2 actions; element DB/static-file suite: all 4 supported file-backed element types;
- `empty_recycle_bin` and `regenerate_token` remain intentionally skipped live for the same safety reasons as on MODX 3;
- positive MIGX lifecycle is skipped because MIGX is not installed on this MODX 2 sandbox; the same MIGX mutation lifecycle passes 3/3 on MODX 3. miniShop2 mutation parity passes 12/12 here, VersionX passes its safe not-found contract, and VirtualPage absence parity passes 10/10.

Status: LIVE-VALIDATED FOR CORE/RUNTIME AND RELEASE-SMOKE.


## Historical development note (2026-10-11; released in 1.2.2)

On 2026-10-11, the then-unreleased source extended the contract to 193 actions
(81 reads / 112 mutations). The `update_element_property` operation changes a
single existing default property of a snippet/chunk/plugin/template using an
expected previous value (CAS), without replacing element code or unrelated
property definitions. It was **subsequently included in v1.2.2**. The dedicated
live element-property CAS write test remains outstanding.
