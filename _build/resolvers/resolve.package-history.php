<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: После полного удаления снимаем устаревшую отметку установки предыдущих версий.
 * EN: Retire superseded installation markers only after complete component removal.
 *
 * This resolver runs near the end of the reverse-order uninstall, after the
 * assets/settings and core file vehicles. Retain usable rollback packages;
 * remove only verified local orphan records, never archives or unrelated data.
 */
if (!isset($transport) || !is_object($transport) || !isset($transport->xpdo)) {
    return false;
}
$modx = $transport->xpdo;
$transportClass = class_exists('xPDO\\Transport\\xPDOTransport')
    ? 'xPDO\\Transport\\xPDOTransport' : 'xPDOTransport';
$actionKey = constant($transportClass . '::PACKAGE_ACTION');
if (!isset($options[$actionKey]) || (int)$options[$actionKey] !== constant($transportClass . '::ACTION_UNINSTALL')) {
    return true;
}
$modeKey = constant($transportClass . '::PREEXISTING_MODE');
if (isset($options[$modeKey]) && (int)$options[$modeKey] === constant($transportClass . '::RESTORE_PREEXISTING')) {
    return true;
}
$logError = 1;
$version = $modx->getVersionData();
$is3 = isset($version['version']) && (int)$version['version'] >= 3;
$prefix = $is3 ? 'modx3mcp' : 'modx2mcp';
$ns = $is3 ? 'MODX\\Revolution\\' : '';
$packageClass = $is3 ? $ns . 'Transport\\modTransportPackage' : 'transport.modTransportPackage';
$signature = isset($transport->signature) ? $transport->signature : '';
$pattern = '/\A' . $prefix . '-[0-9]+\.[0-9]+\.[0-9]+-(?:pl(?:[0-9]+|-[1-9][0-9]*)?|(?:beta|rc|alpha|dev)[0-9]*)\z/D';
$names = array($prefix, 'modx mcp', ($is3 ? 'modx3 mcp' : 'modx2 mcp'));
if (!is_string($signature) || !preg_match($pattern, $signature)) {
    return false;
}
$current = $modx->getObject($packageClass, array('signature' => $signature), false);
if (!$current || $current->get('signature') !== $signature
    || !in_array(strtolower((string)$current->get('package_name')), $names, true)
    || !$current->get('installed') || $current->get('installed') === '0000-00-00 00:00:00') {
    return false;
}
// Do not infer that uninstall succeeded merely because a resolver was called.
foreach (array(MODX_CORE_PATH, MODX_ASSETS_PATH) as $root) {
    $path = rtrim($root, '/\\') . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'modxmcp';
    clearstatcache(true, $path);
    if (file_exists($path) || is_link($path)) {
        $modx->log($logError, '[modxMCP] Package history unchanged: component files still exist.');
        return false;
    }
}
// xPDO getCount() can return zero on a failed query. Require a successful,
// uncached query before concluding that the component records are absent.
$absent = function ($class, $field, array $criteria) use ($modx) {
    try {
        $query = $modx->newQuery($class, $criteria);
        if (!$query) return false;
        $query->select($modx->escape($field));
        $query->limit(1);
        $stmt = $query->prepare();
        if (!$stmt || !$stmt->execute()) return false;
        $value = $stmt->fetchColumn();
        $ok = $value === false && $stmt->errorCode() === '00000';
        $stmt->closeCursor();
        return $ok;
    } catch (\Throwable $error) {
        return false;
    }
};
if (!$absent($ns . 'modSystemSetting', 'key', array('key:LIKE' => 'modxmcp.%'))
    || !$absent($ns . 'modSystemSetting', 'key', array('namespace' => 'modxmcp'))
    || !$absent($ns . 'modNamespace', 'name', array('name' => 'modxmcp'))
    || !$absent($ns . 'modMenu', 'text', array('text:IN' => array('modxmcp', 'modxmcp_graph')))) {
    $modx->log($logError, '[modxMCP] Package history unchanged: component records still exist or could not be verified.');
    return false;
}
$records = $modx->getCollection($packageClass, array('signature:LIKE' => $prefix . '-%'), false);
if (!is_array($records)) return false;
$retire = array();
$orphans = array();
$packageRoot = rtrim(MODX_CORE_PATH, '/\\') . DIRECTORY_SEPARATOR . 'packages';
$packageRootSafe = is_dir($packageRoot) && !is_link($packageRoot) && is_readable($packageRoot) && is_executable($packageRoot);
$standardWorkspace = function ($record) use ($packageRoot) {
    $workspace = $record->getOne('Workspace');
    if (!$workspace) return false;
    $path = (string)$workspace->get('path');
    return $path !== '' && realpath(rtrim($path, '/\\') . DIRECTORY_SEPARATOR . 'packages') === realpath($packageRoot);
};
$foundCurrent = false;
foreach ($records as $record) {
    $old = $record->get('signature');
    $installed = $record->get('installed');
    if ($old === $signature) { $foundCurrent = true; continue; }
    $active = $installed && $installed !== '0000-00-00 00:00:00';
    $knownOlder = is_string($old) && preg_match($pattern, $old)
        && in_array(strtolower((string)$record->get('package_name')), $names, true)
        && call_user_func(array($transportClass, 'compareSignature'), $old, $signature) === -1;
    if (!$active && !$knownOlder) continue;
    if (!$knownOlder) {
        // A newer or unfamiliar active record makes the ownership ambiguous.
        $modx->log($logError, '[modxMCP] Package history unchanged: unexpected active version.');
        return false;
    }
    if ($active) $retire[] = $record;
    // A provider registration may permit re-download; a local archive or
    // unpacked tree may be needed for rollback. Neither is an orphan.
    if ($packageRootSafe && (int)$record->get('workspace') === 1 && $standardWorkspace($record)
        && (int)$record->get('provider') === 0
        && in_array((string)$record->get('source'), array('', $old . '.transport.zip'), true)) {
        $zip = $packageRoot . DIRECTORY_SEPARATOR . $old . '.transport.zip';
        $tree = $packageRoot . DIRECTORY_SEPARATOR . $old;
        clearstatcache(true, $zip);
        clearstatcache(true, $tree);
        if (!file_exists($zip) && !is_link($zip) && !file_exists($tree) && !is_link($tree)) {
            $orphans[] = array($old, $zip, $tree);
        }
    }
}
if (!$foundCurrent) return false;
foreach ($retire as $record) {
    $record->set('installed', null);
    if (!$record->save()) {
        $modx->log($logError, '[modxMCP] Could not retire a superseded package installation marker.');
        return false;
    }
}
if ($retire) {
    $modx->log(3, '[modxMCP] Retired ' . count($retire) . ' superseded package installation marker(s); archives retained.');
}
foreach ($orphans as $item) {
    list($old, $zip, $tree) = $item;
    $record = $modx->getObject($packageClass, array('signature' => $old), false);
    clearstatcache(true, $zip);
    clearstatcache(true, $tree);
    if (!$record || $record->get('installed') || (int)$record->get('provider') !== 0
        || (int)$record->get('workspace') !== 1 || !$standardWorkspace($record)
        || !in_array((string)$record->get('source'), array('', $old . '.transport.zip'), true)
        || !in_array(strtolower((string)$record->get('package_name')), $names, true)
        || !is_dir($packageRoot) || is_link($packageRoot) || !is_readable($packageRoot) || !is_executable($packageRoot)
        || file_exists($zip) || is_link($zip) || file_exists($tree) || is_link($tree)) continue;
    // Never call obsolete uninstall vehicles again.
    if (!$record->removePackage(false, false)) {
        $modx->log($logError, '[modxMCP] Could not remove an orphaned historical package registration.');
        return false;
    }
}
return true;
