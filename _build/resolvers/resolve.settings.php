<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Скрипт сборки или установки «resolve.settings»; изменение только по процедуре релиза.
 * EN: Build/install script «resolve.settings»; run only within the release procedure.
 */
/**
 * Preserve administrator-edited settings on install/upgrade and remove all
 * modxMCP-owned settings/menu/namespace records on explicit uninstall.
 * Shared by MODX 2 and MODX 3.
 */
$modx = null;
foreach (array('modx', 'transport', 'object') as $__v) {
    if (!isset($$__v) || !is_object($$__v)) { continue; }
    $candidate = $$__v;
    if (is_a($candidate, 'modX') || is_a($candidate, 'MODX\\Revolution\\modX')) {
        $modx = $candidate; break;
    }
    if (isset($candidate->xpdo) && is_object($candidate->xpdo)
        && (is_a($candidate->xpdo, 'xPDO') || is_a($candidate->xpdo, 'xPDO\\xPDO'))) {
        $modx = $candidate->xpdo; break;
    }
}
if (!$modx && isset($GLOBALS['modx']) && is_object($GLOBALS['modx'])
    && (is_a($GLOBALS['modx'], 'modX') || is_a($GLOBALS['modx'], 'MODX\\Revolution\\modX'))) {
    $modx = $GLOBALS['modx'];
}
if (!$modx) { return true; }

$transportClass = class_exists('xPDO\\Transport\\xPDOTransport') ? 'xPDO\\Transport\\xPDOTransport' : 'xPDOTransport';
$packageActionKey = constant($transportClass . '::PACKAGE_ACTION');
$actionUninstall = constant($transportClass . '::ACTION_UNINSTALL');
$action = isset($options[$packageActionKey]) ? $options[$packageActionKey] : '';

// RU: Предупреждение в журнале установки, без изменения настроек.
// EN: Installation console notice without changing settings.
if ($action === constant($transportClass . '::ACTION_INSTALL')
    || $action === constant($transportClass . '::ACTION_UPGRADE')) {
    $warnKey = get_class($modx) . '::LOG_LEVEL_WARN';
    $warn = defined($warnKey) ? constant($warnKey) : 2;
    $modx->log($warn, '[MODX MCP 1.2.8 IMPORTANT] If you use the Node MCP bridge, update the MODX MCP client to the matching release and restart your MCP application. Do not update Node.js itself just for this change or rotate the API token. Older clients may still read but writes without fresh CAS preconditions are refused. Direct HTTP users must update their write requests, not install Node.js. https://github.com/rumata-estor/modx3-mcp/releases');
    $modx->log($warn, '[MODX MCP 1.2.8 ВАЖНО] Если вы используете Node-мост, обновите именно клиент MODX MCP до соответствующей версии и перезапустите MCP-приложение. Обновлять сам Node.js или менять API-токен только ради этого не нужно. Старые клиенты могут читать данные, но запись без актуальных CAS-предусловий запрещена. При прямом HTTP-подключении обновите формат запросов записи; Node.js устанавливать не нужно.');
}

if ($action === $actionUninstall) {
    $versionData = method_exists($modx, 'getVersionData') ? $modx->getVersionData() : array();
    $isModx3 = isset($versionData['version']) && (int)$versionData['version'] >= 3;
    $menuClass = $isModx3 ? 'MODX\\Revolution\\modMenu' : 'modMenu';
    $settingClass = $isModx3 ? 'MODX\\Revolution\\modSystemSetting' : 'modSystemSetting';
    $namespaceClass = $isModx3 ? 'MODX\\Revolution\\modNamespace' : 'modNamespace';

    $logClass = get_class($modx);
    $logError = defined($logClass . '::LOG_LEVEL_ERROR') ? constant($logClass . '::LOG_LEVEL_ERROR') : 3;

    foreach (array('modxmcp_graph', 'modxmcp') as $menuText) {
        $menu = $modx->getObject($menuClass, array('text' => $menuText));
        if ($menu && !$menu->remove()) {
            $modx->log($logError, "[modxMCP] Could not remove manager menu {$menuText} during uninstall.");
            return false;
        }
    }

    $removed = $modx->removeCollection($settingClass, array('namespace' => 'modxmcp'));
    if ($removed === false) {
        $modx->log($logError, '[modxMCP] Could not remove modxmcp system settings during uninstall.');
        return false;
    }

    $namespace = $modx->getObject($namespaceClass, array('name' => 'modxmcp'));
    if ($namespace && !$namespace->remove()) {
        $modx->log($logError, '[modxMCP] Could not remove modxmcp namespace during uninstall.');
        return false;
    }

    if ($modx->getCacheManager()) {
        $modx->getCacheManager()->refresh();
    }
}

return true;
