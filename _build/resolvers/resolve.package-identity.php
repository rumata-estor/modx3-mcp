<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Согласование идентификаторов transport-пакетов одной платформы.
 * EN: Reconcile provider/local transport grouping without modifying MODX core.
 *
 * Native MODX determines INSTALL/UPGRADE before resolvers execute. This late
 * install resolver only reconciles the package list for future operations.
 * Install and upgrade both retain existing settings (UPDATE_OBJECT=false).
 */
if (!isset($transport) || !is_object($transport) || !isset($transport->xpdo)) {
    return false;
}
$modx = $transport->xpdo;
$transportClass = class_exists('xPDO\\Transport\\xPDOTransport')
    ? 'xPDO\\Transport\\xPDOTransport' : 'xPDOTransport';
$actionKey = constant($transportClass . '::PACKAGE_ACTION');
$action = isset($options[$actionKey]) ? (int)$options[$actionKey] : -1;
if (!in_array($action, array(constant($transportClass . '::ACTION_INSTALL'),
    constant($transportClass . '::ACTION_UPGRADE')), true)) {
    return true;
}
$version = $modx->getVersionData();
$is3 = isset($version['version']) && (int)$version['version'] >= 3;
$prefix = $is3 ? 'modx3mcp' : 'modx2mcp';
$packageClass = $is3 ? 'MODX\\Revolution\\Transport\\modTransportPackage' : 'transport.modTransportPackage';
$names = array($prefix, 'modx mcp', ($is3 ? 'modx3 mcp' : 'modx2 mcp'));
$pattern = '/\A' . $prefix . '-[0-9]+\.[0-9]+\.[0-9]+-(?:pl(?:[0-9]+|-[1-9][0-9]*)?|(?:beta|rc|alpha|dev)[0-9]*)\z/D';
$signature = isset($transport->signature) ? $transport->signature : '';
if (!is_string($signature) || !preg_match($pattern, $signature)) {
    return false;
}
$records = $modx->getCollection($packageClass, array('signature:LIKE' => $prefix . '-%'), false);
if (!is_array($records)) return false;
$changes = array();
$foundCurrent = false;
foreach ($records as $record) {
    $old = $record->get('signature');
    $name = $record->get('package_name');
    if (!is_string($old) || !preg_match($pattern, $old)
        || !in_array(strtolower((string)$name), $names, true)) {
        // Do not guess ownership of an unfamiliar active package.
        if ($old === $signature || $record->get('installed')) {
            $modx->log(3, '[modxMCP] Package identity unchanged: ambiguous package record.');
            return false;
        }
        continue;
    }
    if ($old === $signature) {
        $foundCurrent = true;
    } elseif ($record->get('installed') &&
        call_user_func(array($transportClass, 'compareSignature'), $old, $signature) !== -1) {
        $modx->log(3, '[modxMCP] Package identity unchanged: unexpected active version.');
        return false;
    }
    // Preserve all signatures, sources, providers, metadata and installation markers.
    // Canonical technical name also matches native previousVersionInstalled().
    if ($name !== $prefix) $changes[] = $record;
}
if (!$foundCurrent) return false;
foreach ($changes as $record) {
    if (!$record->set('package_name', $prefix) || !$record->save()) {
        $modx->log(3, '[modxMCP] Could not reconcile transport package name.');
        return false;
    }
}
if ($changes) {
    $modx->log(1, '[modxMCP] Reconciled ' . count($changes) . ' transport package name(s); signatures and providers retained.');
}
return true;
