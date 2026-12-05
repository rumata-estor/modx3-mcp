<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Поля диагностики, безопасные тексты и политика повторов.
 * EN: Error catalog safety, stable codes and conservative retry outcomes.
 */
class ModxMCPClientException extends RuntimeException {}
require dirname(__DIR__) . '/core/components/modxmcp/src/Security/MutationOutcomeGuard.php';
require dirname(__DIR__) . '/core/components/modxmcp/src/Diagnostics/ErrorCatalog.php';
use ModxMcp\Diagnostics\ErrorCatalog;
function checkError($value, $label) {
    if (!$value) throw new RuntimeException('ERROR_CATALOG_FAIL ' . $label);
}
$cases = array(
    array('CAS_SNAPSHOT_INVALID: password=SUPER_SECRET', 'CAS_SNAPSHOT_INVALID', 'not_applied', 'after_client_fix'),
    array('CAS_SELECTOR_INVALID: password=SUPER_SECRET', 'CAS_SELECTOR_INVALID', 'not_applied', 'after_client_fix'),
    array('CAS_TARGET_INCOMPLETE: password=SUPER_SECRET', 'CAS_TARGET_INCOMPLETE', 'not_applied', 'after_client_fix'),
    array('CAS_LOCK_UNAVAILABLE: password=SUPER_SECRET', 'CAS_LOCK_UNAVAILABLE', 'not_applied', 'after_admin_check'),
    array('CAS_RUNTIME_REQUIRED: password=SUPER_SECRET', 'CAS_RUNTIME_REQUIRED', 'not_applied', 'after_admin_check'),
    array('INVALID_INPUT: password=SUPER_SECRET', 'INVALID_INPUT', 'not_applied', 'after_client_fix'),
    array('NOT_FOUND: password=SUPER_SECRET', 'NOT_FOUND', 'not_applied', 'after_review'),
    array('OPERATION_JOURNAL_DENIED: password=SUPER_SECRET', 'OPERATION_JOURNAL_DENIED', 'not_applied', 'after_authorization'),
    array('OPERATION_JOURNAL_UNAVAILABLE: password=SUPER_SECRET', 'OPERATION_JOURNAL_UNAVAILABLE', 'not_applied', 'after_admin_check'),
    array('OPERATION_REPLAY_BLOCKED: password=SUPER_SECRET', 'OPERATION_REPLAY_BLOCKED', 'unknown', 'verify_before_retry'),
    array('CAPABILITY_DISABLED: password=SUPER_SECRET', 'CAPABILITY_DISABLED', 'not_applied', 'after_admin_check'),
    array('SERVICE_USER_INVALID: password=SUPER_SECRET', 'SERVICE_USER_INVALID', 'not_applied', 'after_admin_check'),
    array('OPTIONAL_ADDON_UNAVAILABLE: password=SUPER_SECRET', 'OPTIONAL_ADDON_UNAVAILABLE', 'not_applied', 'after_admin_check'),
    array(\ModxMcp\Security\MutationOutcomeGuard::POST_COMMIT_MESSAGE,
        'MUTATION_OUTCOME_UNCERTAIN', 'unknown', 'verify_before_retry'),
    array('TV_RENDERING_DISABLED: raw only', 'TV_RENDERING_DISABLED', 'not_applied', 'after_admin_check'),
    array('MUTATION_OUTCOME_UNCERTAIN: MEDIA_TPL_WRITE_REFUSED: unknown cause', 'MUTATION_OUTCOME_UNCERTAIN', 'unknown', 'verify_before_retry'),
    array('VALIDATION_ERROR: invalid password=SUPER_SECRET', 'VALIDATION_ERROR', 'not_applied', 'after_client_fix'),
    array('MANUAL_REVIEW_REQUIRED: conflict unknown', 'MANUAL_REVIEW_REQUIRED', 'not_applied', 'after_review'),
    array('CAS_REQUIRED: revision required', 'CAS_REQUIRED', 'not_applied', 'after_refresh'),
    array('AUTH_DENIED: no permission', 'AUTH_DENIED', 'not_applied', 'after_authorization'),
    array('STALE_STATE {"status":"STALE_STATE","reason":"target_changed"}', 'STALE_STATE', 'not_applied', 'after_review'),
    array('STALE_STATE group disappeared.', 'STALE_STATE', 'not_applied', 'after_review'),
    array('STALE_STATE: changed', 'STALE_STATE', 'not_applied', 'after_review'),
    array('MUTATION_OUTCOME_UNCERTAIN: failure', 'MUTATION_OUTCOME_UNCERTAIN', 'unknown', 'verify_before_retry'),
    array('SECURE_STATIC_IO_UNAVAILABLE: refuse', 'SECURE_STATIC_IO_UNAVAILABLE', 'unknown', 'after_admin_check'),
    array('Unexpected processor failed password=SUPER_SECRET', 'OPERATION_REFUSED', 'unknown', 'verify_before_retry'),
);
foreach ($cases as $row) {
    $fields = ErrorCatalog::fields($row[0]);
    checkError($fields['code'] === $row[1], $row[1] . ' code');
    checkError($fields['outcome'] === $row[2], $row[1] . ' outcome');
    checkError($fields['retry_policy'] === $row[3], $row[1] . ' retry');
    checkError((bool)preg_match('/^modxmcp_[a-f0-9]{24}$/', $fields['error_id']),
        $row[1] . ' identifier');
    checkError(strlen($fields['message_ru']) > 20
        && strlen($fields['reason_ru']) > 20
        && strlen($fields['next_action_ru']) > 20, $row[1] . ' explanation');
    checkError(strpos(json_encode($fields), 'SUPER_SECRET') === false,
        'raw exception must not leak into catalog');
}
$post=\ModxMcp\Security\MutationOutcomeGuard::postCommitFailure();
$fields=ErrorCatalog::fields($post->getMessage(),null,null,$post);
checkError($fields['outcome']==='partial' && $fields['detail_code']==='POST_COMMIT_STEP_FAILED','typed commit evidence');
$tpl=ErrorCatalog::fields('MUTATION_OUTCOME_UNCERTAIN: MEDIA_TPL_WRITE_REFUSED: unknown');
checkError($tpl['detail_code']==='MEDIA_TPL_WRITE_REFUSED' && strpos($tpl['reason_ru'],'upload_files')!==false,'fixed tpl detail survives');
checkError(ErrorCatalog::codeFromLegacy('CAS_CONFLICT: stale') === 'STALE_STATE',
    'CAS alias');
checkError(ErrorCatalog::codeFromLegacy('AUTH_DENIED: failed') === 'AUTH_DENIED',
    'auth alias');
checkError(ErrorCatalog::fields('anything', 'INTERNAL_ERROR', 'modxmcp_test')['outcome']
    === 'unknown', 'internal outcome');
// RU: Сбой журнала не должен скрывать исходную ошибку и рвать ответ.
class ThrowingDiagnosticLog {
    public function log($level, $line) { throw new RuntimeException('disk unavailable'); }
}
ErrorCatalog::safeLog(new ThrowingDiagnosticLog(), 3, 'MCP safe log');
echo 'ERROR_CATALOG_SAFE_RU_OK cases=' . count($cases) . PHP_EOL;

$upgrade=ErrorCatalog::fields('CAS_REQUIRED: missing preconditions');
checkError(strpos($upgrade['next_action_ru'],'обновите клиент MODX MCP')!==false,'client upgrade guidance');
checkError(strpos($upgrade['next_action_ru'],'get_site_state')!==false,'fresh state guidance');
checkError($upgrade['outcome']==='not_applied','unchanged CAS refusal outcome');

// RU: Проверить реальные запреты до обращения к базе и внешним процессорам.
// EN: Exercise first-party denial paths before any DB or processor dispatch.
$src = dirname(__DIR__).'/core/components/modxmcp/src/';
require_once $src.'Tools/ToolInterface.php';
require_once $src.'Tools/PackageInstallTool.php';
require_once $src.'Tools/PackageUninstallTool.php';
require_once $src.'Tools/StateSupport.php';
require_once $src.'Security/MutationOperationGate.php';
class DiagnosticMissingAddonContext {
    public function modx() {return $this;}
    public function getOption($key,$options=null,$default=null) {
        return $key === 'core_path' ? sys_get_temp_dir().'/modxmcp-no-addon-'.str_repeat('f',32).'/' : $default;
    }
}
$executed = 0;
$realDenials = array(
    array('INVALID_INPUT', function() { \ModxMcp\Tools\PackageInstallTool::validateInput(array()); }),
    array('INVALID_INPUT', function() { \ModxMcp\Tools\PackageUninstallTool::validateInput(array()); }),
    array('OPTIONAL_ADDON_UNAVAILABLE', function() {
        \ModxMcp\Tools\StateSupport::requireOptionalAddonPath(new DiagnosticMissingAddonContext(), 'migx_create_config');
    }),
    array('OPERATION_JOURNAL_DENIED', function() use (&$executed) {
        \ModxMcp\Security\MutationOperationGate::dispatch(null,'update_element','chunk',array(),'fixture',false,
            function() use (&$executed) { $executed++; });
    }),
);
foreach ($realDenials as $case) {
    $caught = false;
    try {$case[1]();}
    catch (ModxMCPClientException $e) {
        $fields = ErrorCatalog::fields($e->getMessage());
        checkError($fields['code'] === $case[0] && $fields['outcome'] === 'not_applied', $case[0].' actual guard');
        $caught = true;
    }
    checkError($caught, $case[0].' actual guard did not refuse');
}
checkError($executed === 0, 'journal denial executed callback');
echo 'KNOWN_REFUSAL_ACTUAL_GUARDS_OK cases='.count($realDenials).PHP_EOL;
