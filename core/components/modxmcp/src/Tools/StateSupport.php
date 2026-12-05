<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: CAS: ревизии, блокировки, транзакции и проверка состояния перед записью.
 * EN: CAS revisions, locks, transactions and pre-mutation state checks.
 */
namespace ModxMcp\Tools;

class StateSupport
{
    const REVISION_KEY = 'modxmcp.site_revision';

    // PHP-request-local. Never stored in MODX system settings or client input.
    // Callbacks do not fire when the database transaction is rolled back.
    private static $transactionCallbacks = array();
    private static $transactionEffectsStarted = array();
    private static $lockedGroupSnapshots = array();

    public static function inRevisionTransaction($context)
    {
        return isset(self::$transactionCallbacks[spl_object_hash($context->modx())]);
    }

    // RU: После входа в потенциально изменяющий код текст ошибки не доказывает отказ до записи.
    // EN: Once effectful code starts, error text cannot establish a pre-write denial.
    public static function markRevisionEffectsStarted($context)
    {
        $key = spl_object_hash($context->modx());
        if (isset(self::$transactionCallbacks[$key])) {
            self::$transactionEffectsStarted[$key] = true;
        }
    }

    public static function afterRevisionCommit($context, $callback)
    {
        $key = spl_object_hash($context->modx());
        if (isset(self::$transactionCallbacks[$key])) {
            self::$transactionCallbacks[$key][] = $callback;
        } else {
            call_user_func($callback);
        }
    }

    /**
     * RU: Проверка отсутствующего необязательного компонента ДО CAS-резерва.
     * RU: Это только отрицательный preflight: наличие папки не означает, что
     * RU: компонент установлен и готов к работе. Права проверяются отдельно.
     * EN: Read-only missing-addon preflight before any CAS revision reservation.
     * EN: Folder presence is not proof of a valid installation or authorization.
     */
    public static function requireOptionalAddonPath($context, $action)
    {
        $modx = $context->modx();
        $core = rtrim((string)$modx->getOption('core_path'), '/\\') . '/';
        $pathOption = null;
        $default = null;
        $message = null;
        if (strpos($action, 'migx_') === 0) {
            $pathOption = 'migx.core_path';
            $default = $core . 'components/migx/';
            $message = 'MIGX is not installed (migxConfig class not found).';
        } elseif (strpos($action, 'ms2_') === 0) {
            $pathOption = 'minishop2.core_path';
            $default = $core . 'components/minishop2/';
            $message = 'Could not load miniShop2 service. Is miniShop2 installed on this MODX site?';
        } elseif (strpos($action, 'virtualpage_') === 0) {
            $pathOption = 'virtualpage_core_path';
            $default = $core . 'components/virtualpage/';
            $message = 'Could not find VirtualPage component core path.';
        } elseif (strpos($action, 'versionx_') === 0) {
            $pathOption = 'versionx.core_path';
            $default = $core . 'components/versionx/';
            $message = 'Could not load VersionX service. Is VersionX installed on this MODX site?';
        }
        if ($pathOption === null) {
            return;
        }
        $path = $modx->getOption($pathOption, null, $default);
        if (!is_string($path) || $path === '' || !is_dir($path)) {
            throw new \ModxMCPClientException('OPTIONAL_ADDON_UNAVAILABLE: ' . $message);
        }
    }

    /**
     * Database-backed mutations only. No SQL transaction can roll back a
     * media file, package install, emitted event, or external I/O.
     */
    public static function supportsAtomicRevision($context, $action, array $data)
    {
        if (in_array($action, array(
            'update_resource_tvs',
            'create_category', 'update_category', 'delete_category',
            'assign_element_category',
            'create_system_setting', 'update_system_setting',
            'delete_system_setting', 'update_element_property',
            'update_user_group', 'delete_user_group',
            'add_user_to_group', 'update_group_member', 'remove_user_from_group',
        ), true)) {
            return true;
        }
        // Some element processors can write static files or fire plugins.
        // Scope the first-stage atomic guarantee to regular resources only.
        if (in_array($action, array('create_element', 'update_element', 'delete_element'), true)) {
            return isset($data['type']) && $data['type'] === 'resource'
                && empty($data['static']) && empty($data['static_file']);
        }
        return false;
    }

    public static function siteState($context)
    {
        return array(
            'site_revision' => self::revision($context),
            'atomic_preconditions' => true,
            'precondition_version' => 2,
            // All persisted columns of the base modResource row, not TVs
            // or addon-specific child tables, participate in full target CAS.
            'resource_fingerprint_version' => 2,
            'cas_required' => true,
        );
    }

    /**
     * Read the actual persisted CAS ledger, bypassing any xPDO object cache.
     * A single PHP process may perform many mutations; cached setting models
     * must not report stale revisions after a successful write.
     */
    /**
     * Read a consistent observed revision and target/dependency fingerprints
     * through MODX MCP. This is the only authoritative source for a CAS
     * read_set; clients must not guess or reconstruct hashes.
     */
    public static function observedState($context, array $arguments)
    {
        if (!array_key_exists('read_set', $arguments)) {
            return self::siteState($context);
        }
        $requested = $arguments['read_set'];
        if (!is_array($requested) || count($requested) > 32) {
            throw new \ModxMCPClientException(
                'CAS_SNAPSHOT_INVALID: Invalid CAS read_set snapshot request (max 32).'
            );
        }
        return self::withMutationLock($context, function () use ($context, $requested) {
            $state = self::siteState($context);
            $items = array();
            foreach ($requested as $item) {
                if (!is_array($item)
                    || !isset($item['type'])
                    || !in_array($item['type'], array(
                        'resource','template','chunk','snippet','plugin','tv',
                        'category','system_setting','user','user_group','role',
                        'access_policy','access_policy_template'
                    ), true)
                    || (empty($item['id']) && empty($item['name']) && empty($item['key']))) {
                    throw new \ModxMCPClientException(
                        'CAS_SELECTOR_INVALID: Invalid CAS fingerprint request selector.'
                    );
                }
                $role = isset($item['role']) && $item['role'] === 'dependency'
                    ? 'dependency' : 'target';
                // Field-scoped fingerprints are optional for dependency
                // tracking but NEVER valid for a write target.
                if ($role === 'target' && !empty($item['fields'])) {
                    throw new \ModxMCPClientException(
                        'CAS_TARGET_INCOMPLETE: CAS target fingerprint must cover complete state.'
                    );
                }
                $selector = array(
                    'role' => $role,
                    'type' => $item['type'],
                );
                foreach (array('id','name','key','fields') as $key) {
                    if (array_key_exists($key,$item)) {
                        $selector[$key] = $item[$key];
                    }
                }
                $selector['fingerprint'] = self::fingerprintReadItem(
                    $context, $selector
                );
                $items[] = $selector;
            }
            $state['read_set'] = $items;
            return $state;
        });
    }

    public static function revision($context)
    {
        $modx = $context->modx();
        $table = $modx->getTableName(
            $context->platform()->className('system_setting')
        );
        $statement = $modx->prepare(
            'SELECT `value` FROM ' . $table
            . ' WHERE `key` = ? LIMIT 1'
        );
        if (!$statement || !$statement->execute(array(self::REVISION_KEY))) {
            throw new \RuntimeException('Unable to read MODX MCP site revision.');
        }
        $value = $statement->fetchColumn();
        return $value === false ? 0 : max(0, (int)$value);
    }

    /**
     * Atomically increment the internal CAS ledger using the SAME xPDO
     * connection as any outer revision transaction. Unlike loading and
     * saving a cached modSystemSetting, this also works for repeated writes
     * inside a long-lived PHP process and keeps the first increment atomic.
     *
     * No site content or MODX business data is manipulated by this query:
     * it changes only the connector's own modxmcp.site_revision setting.
     */
    public static function incrementRevision($context)
    {
        $modx = $context->modx();
        $table = $modx->getTableName(
            $context->platform()->className('system_setting')
        );
        $sql = 'INSERT INTO ' . $table
            . ' (`key`, `value`, `xtype`, `namespace`, `area`)'
            . ' VALUES (?, ?, ?, ?, ?)'
            . ' ON DUPLICATE KEY UPDATE'
            . ' `value` = CAST(GREATEST(0, CAST(`value` AS SIGNED)) + 1 AS CHAR)';
        try {
            $statement = $modx->prepare($sql);
            if (!$statement || !$statement->execute(array(
                self::REVISION_KEY, '1', 'textfield', 'modxmcp', 'modxmcp:runtime'
            ))) {
                throw new \RuntimeException('Revision ledger write did not complete.');
            }
        } catch (\Throwable $e) {
            throw new \RuntimeException(
                'Failed to persist MODX MCP site revision.',
                0,
                $e
            );
        }
        return self::revision($context);
    }

    public static function withMutationLock($context, $callback)
    {
        $modx = $context->modx();
        $cachePath = (string)$modx->getOption(
            'cache_path',
            null,
            rtrim((string)$modx->getOption('core_path'), '/\\')
                . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR
        );
        $directory = rtrim($cachePath, '/\\')
            . DIRECTORY_SEPARATOR . 'modxmcp' . DIRECTORY_SEPARATOR;
        if (!is_dir($directory) && !@mkdir($directory, 0770, true) && !is_dir($directory)) {
            throw new \RuntimeException('Cannot create MODX MCP mutation lock directory.');
        }
        $path = $directory . 'runtime-cas.lock';
        $handle = @fopen($path, 'c+');
        if (!$handle) {
            throw new \RuntimeException('Cannot open MODX MCP mutation lock.');
        }
        try {
            if (!flock($handle, LOCK_EX)) {
                throw new \RuntimeException('Cannot acquire MODX MCP mutation lock.');
            }
            // RU: flock локален; общая БД сериализует независимые web-узлы.
            // EN: flock is host-local; a session-scoped DB mutex spans PHP hosts.
            // No new table, daemon, distributed state or Site Agent dependency.
            // Works only when every MCP node uses the SAME MySQL/MariaDB writer.
            try {
                $databaseResult = $modx->query('SELECT DATABASE()');
                $database = $databaseResult ? $databaseResult->fetchColumn() : false;
                $table = $modx->getTableName(
                    $context->platform()->className('system_setting')
                );
                if (!is_string($database) || $database === ''
                    || !is_string($table) || $table === '') {
                    throw new \RuntimeException('Unable to identify mutation lock scope.');
                }
                // Stable across hosts sharing a schema and MODX table prefix.
                $lockName = 'modxmcp:'.substr(
                    hash('sha256', $database."\0".$table), 0, 56
                );
                $acquire = $modx->prepare('SELECT GET_LOCK(?, 5)');
                if (!$acquire || !$acquire->execute(array($lockName))
                    || (string)$acquire->fetchColumn() !== '1') {
                    throw new \RuntimeException('Shared mutation lock busy.');
                }
            } catch (\Throwable $e) {
                // No business effect begins without the shared DB mutex.
                throw new \ModxMCPClientException(
                    'CAS_LOCK_UNAVAILABLE: shared MODX mutation lock not acquired.'
                );
            }
            try {
                return call_user_func($callback);
            } finally {
                // MySQL automatically frees GET_LOCK on disconnect / SIGKILL.
                // If RELEASE_LOCK is unconfirmed, never report a definite
                // outcome after potentially successful business effects.
                try {
                    $release = $modx->prepare('SELECT RELEASE_LOCK(?)');
                    if (!$release || !$release->execute(array($lockName))
                        || (string)$release->fetchColumn() !== '1') {
                        throw new \RuntimeException('Shared lock release not confirmed.');
                    }
                } catch (\Throwable $e) {
                    throw \ModxMcp\Security\MutationOutcomeGuard::uncertain();
                }
            }
        } finally {
            @flock($handle, LOCK_UN);
            @fclose($handle);
        }
    }

    /**
     * Lock the existing resource row BEFORE taking the CAS snapshot in an
     * outer InnoDB transaction. MODX Manager does not honor MCP's flock;
     * FOR UPDATE forces a racing Manager write to finish first. The actual
     * business mutation remains delegated to MODX processors via MCP.
     *
     * Must be called from withRevisionTransaction(); never independently.
     */
    public static function lockResourceRowForCas($context, $id)
    {
        if ((!is_int($id) && !(is_string($id)
                && preg_match('/\A[1-9][0-9]*\z/D',$id)))
            || (int)$id < 1
            || (string)(int)$id !== (string)$id) {
            throw new \ModxMCPClientException(
                'CAS_REQUIRED: resource row lock requires numeric ID.'
            );
        }
        $modx=$context->modx();
        $table=$modx->getTableName(
            $context->platform()->className('resource')
        );
        $statement=$modx->prepare(
            'SELECT `id` FROM '.$table.' WHERE `id`=? FOR UPDATE'
        );
        if (!$statement || !$statement->execute(array((int)$id))
            || $statement->fetchColumn()===false) {
            throw new \ModxMCPClientException(
                'STALE_STATE: target resource disappeared before write.'
            );
        }
        return true;
    }

    /**
     * RU: Защита от внешней вставки членства (phantom) в границе InnoDB.
     * EN: Lock the group parent and its indexed membership range BEFORE
     * EN: CAS evaluation, under the same REPEATABLE READ transaction.
     * EN: This must run in withRevisionTransaction(), never standalone.
     */
    public static function lockGroupMembershipForCas($context, $id)
    {
        if (!self::inRevisionTransaction($context) || !is_int($id) || $id < 1) {
            throw new \ModxMCPClientException(
                'CAS_REQUIRED: group membership lock requires active transaction and numeric group id.'
            );
        }
        $modx = $context->modx();
        // MariaDB CI uses tx_isolation; do not claim next-key protection
        // at READ COMMITTED where locking reads allow phantom inserts.
        $level = '';
        foreach (array('SELECT @@transaction_isolation', 'SELECT @@tx_isolation') as $sql) {
            try {
                $isolation = $modx->query($sql);
                if ($isolation) {
                    $level = strtoupper(str_replace('-', ' ', (string)$isolation->fetchColumn()));
                    if ($level !== '') { break; }
                }
            } catch (\Throwable $e) {
                // MySQL and MariaDB expose different variable aliases.
            }
        }
        if (str_replace(' ', '', $level) !== 'REPEATABLEREAD') {
            throw new \ModxMCPClientException(
                'CAS_REQUIRED: membership range locking needs REPEATABLE READ.'
            );
        }
        $groupTable = $modx->getTableName(
            $context->platform()->className('user_group')
        );
        $memberTable = $modx->getTableName(
            $context->platform()->className('user_group_member')
        );
        // Locking reads require transactional tables; never silently downgrade.
        foreach (array($groupTable, $memberTable) as $table) {
            $engineCheck = $modx->prepare(
                'SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?'
            );
            if (!$engineCheck || !$engineCheck->execute(array(str_replace('`','',$table)))
                || strtoupper((string)$engineCheck->fetchColumn()) !== 'INNODB') {
                throw new \ModxMCPClientException(
                    'CAS_REQUIRED: ACL membership locking requires InnoDB tables.'
                );
            }
        }
        // A predictable indexed range is essential when no member exists.
        $indexStatement = $modx->query('SHOW INDEX FROM '.$memberTable);
        if (!$indexStatement) {
            throw new \ModxMCPClientException('CAS_REQUIRED: cannot validate member index.');
        }
        $hasIndex = false;
        foreach ($indexStatement->fetchAll(\PDO::FETCH_ASSOC) as $index) {
            if (isset($index['Column_name'],$index['Seq_in_index'])
                && $index['Column_name']==='user_group'
                && (int)$index['Seq_in_index']===1) {
                $hasIndex=true;
            }
        }
        if (!$hasIndex) {
            throw new \ModxMCPClientException(
                'CAS_REQUIRED: user_group_member needs leading user_group index.'
            );
        }
        $parent = $modx->prepare(
            'SELECT `id`,`name`,`description`,`parent`,`rank` FROM '
            .$groupTable.' WHERE `id`=? FOR UPDATE'
        );
        if (!$parent || !$parent->execute(array($id))) {
            throw new \ModxMCPClientException('CAS_REQUIRED: group row lock failed.');
        }
        $group = $parent->fetch(\PDO::FETCH_ASSOC);
        if (!is_array($group)) {
            throw new \ModxMCPClientException('STALE_STATE group disappeared.');
        }
        $members = $modx->prepare(
            'SELECT `id`,`member`,`user_group`,`role` FROM '
            .$memberTable.' WHERE `user_group`=? FOR UPDATE'
        );
        if (!$members || !$members->execute(array($id))) {
            throw new \ModxMCPClientException('CAS_REQUIRED: membership range lock failed.');
        }
        $rows = array();
        foreach ($members->fetchAll(\PDO::FETCH_ASSOC) as $record) {
            $rows[] = array('id'=>(int)$record['id'],
                'member'=>(int)$record['member'],
                'user_group'=>(int)$record['user_group'],
                'role'=>(int)$record['role']);
        }
        usort($rows, function ($a,$b) {return $a['id'] <=> $b['id'];});
        self::$lockedGroupSnapshots[spl_object_hash($modx).':'.$id] = array(
            'group'=>$group,'members'=>$rows
        );
    }

    /**
     * Database-only atomic mutation boundary for guarded writes. The caller
     * must hold the shared mutation lock. Never use this for operations with
     * external effects that cannot be rolled back by MariaDB.
     */
    public static function withRevisionTransaction($context, $callback)
    {
        $modx = $context->modx();
        $key = spl_object_hash($modx);
        if (isset(self::$transactionCallbacks[$key])) {
            throw new \RuntimeException('Nested CAS revision boundary not allowed.');
        }
        if ($modx->beginTransaction() === false) {
            throw new \RuntimeException('Cannot start CAS revision transaction.');
        }
        self::$transactionCallbacks[$key] = array();
        $commitAttempted = false;
        self::$transactionEffectsStarted[$key] = false;
        try {
            $result = call_user_func($callback);
            // RU: COMMIT мог записать данные до потери ответа.
            // EN: COMMIT may persist data before its response is lost.
            $commitAttempted = true;
            if ($modx->commit() === false) {
                throw new \RuntimeException('CAS revision transaction commit not confirmed.');
            }
            $callbacks = self::$transactionCallbacks[$key];
            unset(self::$transactionCallbacks[$key], self::$transactionEffectsStarted[$key]);
            foreach (array_keys(self::$lockedGroupSnapshots) as $lockedKey) {
                if (strpos($lockedKey,$key.':')===0)unset(self::$lockedGroupSnapshots[$lockedKey]);
            }
        } catch (\Throwable $e) {
            $effectsStarted = !empty(self::$transactionEffectsStarted[$key]);
            unset(self::$transactionCallbacks[$key], self::$transactionEffectsStarted[$key]);
            foreach (array_keys(self::$lockedGroupSnapshots) as $lockedKey) {
                if (strpos($lockedKey,$key.':')===0)unset(self::$lockedGroupSnapshots[$lockedKey]);
            }
            $rollbackConfirmed = false;
            try {
                $rollbackConfirmed = $modx->rollback() !== false;
            } catch (\Throwable $rollbackFailure) {
                // A failed rollback does not prove that the write was undone.
            }
            // RU: Известный отказ CAS/авторизации до эффектов можно вернуть.
            // RU: Любой другой сбой внутри транзакции, включая PDO deadlock
            // RU: или silent execute()=false у xPDO, не доказывает отмену
            // RU: побочных эффектов PHP-плагинов, файлов и сторонних сервисов.
            // EN: Preserve only explicit pre-effect guard denials. A rollback
            // EN: cannot undo plugin/filesystem effects or prove no side effect.
            $guardDenied = $e instanceof \ModxMCPClientException
                && preg_match(
                    '/\A(?:CAS_REQUIRED|STALE_STATE|AUTH_DENIED|NOT_FOUND|VALIDATION_ERROR)(?:[: ]|$)/D',
                    $e->getMessage()
                ) === 1;
            if ($effectsStarted || $commitAttempted || !$rollbackConfirmed || !$guardDenied) {
                throw \ModxMcp\Security\MutationOutcomeGuard::uncertain();
            }
            throw $e;
        }
        // RU: Коммит подтверждён, но сбой обязательного post-commit шага
        // не является ни успехом всей операции, ни доказанным откатом.
        // EN: Commit is confirmed; a failed required callback is neither
        // complete success nor rollback. Run remaining cleanup once.
        $postCommitFailed = false;
        foreach ($callbacks as $afterCommit) {
            try {
                if (call_user_func($afterCommit) === false) {
                    throw new \RuntimeException("Required post-commit step returned false.");
                }
            } catch (\Throwable $e) {
                $postCommitFailed = true;
                try { $modx->log(3, '[modxmcp] after-commit callback failed.'); }
                catch (\Throwable $ignored) {}
            }
        }
        if ($postCommitFailed) {
            throw \ModxMcp\Security\MutationOutcomeGuard::postCommitFailure();
        }
        return $result;
    }

    private static function isListArray(array $value)
    {
        if (empty($value)) {
            return true;
        }
        return array_keys($value) === range(0, count($value) - 1);
    }

    private static function canonicalize($value)
    {
        if (!is_array($value)) {
            return $value;
        }
        if (self::isListArray($value)) {
            $out = array();
            foreach ($value as $item) {
                $out[] = self::canonicalize($item);
            }
            return $out;
        }
        ksort($value, SORT_STRING);
        $out = array();
        foreach ($value as $key => $item) {
            $out[(string)$key] = self::canonicalize($item);
        }
        return $out;
    }

    public static function canonicalHash($value)
    {
        $json = json_encode(
            self::canonicalize($value),
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_PRESERVE_ZERO_FRACTION
        );
        if ($json === false) {
            throw new \RuntimeException('Cannot encode state fingerprint payload.');
        }
        return hash('sha256', $json);
    }

    private static function elementState($type, array $raw)
    {
        $state = array('exists' => true);
        if (array_key_exists('id', $raw) && $raw['id'] !== null) {
            $state['id'] = is_numeric($raw['id']) ? (int)$raw['id'] : $raw['id'];
        }

        if ($type === 'resource') {
            $state['name'] = (string)(
                isset($raw['pagetitle']) ? $raw['pagetitle'] : (
                    isset($raw['name']) ? $raw['name'] : ''
                )
            );
        } elseif ($type === 'template') {
            $state['name'] = (string)(
                isset($raw['templatename']) ? $raw['templatename'] : (
                    isset($raw['name']) ? $raw['name'] : ''
                )
            );
        } elseif ($type === 'category') {
            $state['name'] = (string)(
                isset($raw['category']) ? $raw['category'] : (
                    isset($raw['name']) ? $raw['name'] : ''
                )
            );
        } else {
            $state['name'] = isset($raw['name']) ? (string)$raw['name'] : '';
        }

        $safeFields = array(
            'chunk' => array(
                'description', 'category', 'static', 'static_file',
                'source', 'property_preprocess',
            ),
            'snippet' => array(
                'description', 'category', 'static', 'static_file',
                'source', 'property_preprocess',
            ),
            'template' => array(
                'description', 'category', 'static', 'static_file', 'source',
            ),
            'resource' => array(
                'longtitle', 'description', 'alias', 'parent', 'template',
                'published', 'context_key', 'class_key', 'isfolder',
                'hidemenu', 'introtext', 'menutitle', 'menuindex',
                'searchable', 'deleted', 'richtext', 'cacheable',
                'pub_date', 'unpub_date', 'content_type', 'content_dispo',
                'uri', 'uri_override', 'properties', 'publishedon',
                'privateweb', 'privatemgr', 'link_attributes', 'donthit',
                'createdon', 'createdby', 'editedon', 'editedby',
                'deletedon', 'deletedby', 'publishedby',
                'hide_children_in_tree', 'show_in_tree',
            ),
            'tv' => array(
                'caption', 'description', 'category', 'type', 'elements',
                'display', 'default_text', 'rank', 'field_type', 'templates',
                'media_source', 'input_properties',
            ),
            'category' => array('parent', 'rank'),
            'plugin' => array(
                'description', 'category', 'disabled', 'static',
                'static_file', 'source', 'property_preprocess', 'events',
            ),
        );
        if (isset($safeFields[$type])) {
            foreach ($safeFields[$type] as $field) {
                if (array_key_exists($field, $raw)) {
                    $state[$field] = $raw[$field];
                }
            }
        }

        if ($type === 'resource') {
            // Unlike a hand-maintained allowlist, this binds every persisted
            // column of the base modResource row. Hash each scalar first so
            // invalid UTF-8 content never breaks canonical JSON encoding.
            // No raw column values are returned to MCP clients.
            $persisted = array();
            foreach ($raw as $column => $value) {
                if (!is_string($column)
                    || ($value !== null && !is_scalar($value))) {
                    throw new \RuntimeException('Invalid persisted resource field.');
                }
                $persisted[$column] = $value === null
                    ? null : hash('sha256', (string)$value);
            }
            $state['persisted_modresource_sha256'] = self::canonicalHash($persisted);
        }

        foreach (array('content', 'snippet', 'plugincode') as $field) {
            if (array_key_exists($field, $raw)) {
                $state['content_sha256'] = hash(
                    'sha256',
                    (string)$raw[$field]
                );
                break;
            }
        }
        return $state;
    }

    // RU: ACL CAS считает хеш наблюдаемого через штатный MCP чтения.
    // RU: Хеш пароля пользователя добавляется только ВНУТРИ fingerprint,
    // RU: но в get_site_state никакие значения/хеши паролей не возвращаются.
    // EN: Bind ACL fingerprints to MCP-readable models, including a private
    // EN: password digest for users without exposing credentials to clients.
    private static function aclTargetState($context, $type, array $item)
    {
        if (!isset($item['id']) || !is_int($item['id']) || $item['id'] < 1) {
            throw new \ModxMCPClientException(
                'STALE_STATE ACL target fingerprint requires numeric id.'
            );
        }
        $id = $item['id'];
        if ($type === 'user') {
            $raw = (new UserGetTool())->execute($context, array('id'=>$id));
        } elseif ($type === 'user_group') {
            $raw = (new UserGroupGetTool())->execute($context, array('id'=>$id));
        } else {
            $raw = (new RoleGetTool())->execute($context, array('id'=>$id));
        }
        if (!is_array($raw) || !isset($raw['id']) || (int)$raw['id'] !== $id) {
            throw new \ModxMCPClientException('STALE_STATE ACL target read failed.');
        }
        // Sensitive, derivative, and unstable processor fields are excluded.
        $safeFields = array(
            'user' => array('id','username','active','sudo','primary_group',
                'remote_key','remote_data','blocked','blockeduntil',
                'blockedafter','lastlogin','logincount','sessionid'),
            'user_group' => array('id','name','description','parent','rank'),
            'role' => array('id','name','description','authority'),
        );
        $state = array('exists'=>true, 'id'=>$id);
        $snapshotKey = spl_object_hash($context->modx()).':'.$id;
        $lockedGroup = ($type === 'user_group' && self::inRevisionTransaction($context)
            && isset(self::$lockedGroupSnapshots[$snapshotKey]))
            ? self::$lockedGroupSnapshots[$snapshotKey] : null;
        foreach ($safeFields[$type] as $field) {
            if ($lockedGroup !== null && array_key_exists($field,$lockedGroup['group'])) {
                $state[$field] = $lockedGroup['group'][$field];
            } elseif (array_key_exists($field, $raw)) {
                $state[$field] = $raw[$field];
            }
        }
        if ($type === 'user_group') {
            if ($lockedGroup !== null) {
                $state['membership']=$lockedGroup['members'];
            } else {
            // RU: Внешняя выдача членства меняет права, даже если сама группа
            // RU: не редактировалась. Снимок включает связанные членства.
            // EN: Include group membership rows so out-of-band Manager grants
            // EN: invalidate a protected group target snapshot.
            $members = $context->modx()->getCollection(
                $context->platform()->className('user_group_member'),
                array('user_group'=>$id)
            );
            if (!is_array($members)) {
                throw new \ModxMCPClientException(
                    'STALE_STATE unable to observe group membership.'
                );
            }
            $rows = array();
            foreach ($members as $member) {
                $row = $member->toArray();
                $rows[] = array(
                    'id'=>(int)$row['id'],
                    'member'=>(int)$row['member'],
                    'user_group'=>(int)$row['user_group'],
                    'role'=>(int)$row['role'],
                );
            }
            usort($rows,function($a,$b){return $a['id'] <=> $b['id'];});
            $state['membership'] = $rows;
            }
        }
        if ($type === 'user') {
            // User profile may be joined by processors; include relevant
            // persisted profile fields, but never return them individually.
            $profile = $context->modx()->getObject(
                $context->platform()->className('user_profile'),
                array('internalKey'=>$id)
            );
            if ($profile) {
                $profileData = $profile->toArray();
                foreach (array('fullname','email','phone','mobilephone',
                    'address','city','state','zip','country','gender',
                    'dob','extended') as $field) {
                    if (array_key_exists($field,$profileData)) {
                        $state['profile_'.$field] = $profileData[$field];
                    }
                }
            }
            $model = $context->modx()->getObject(
                $context->platform()->className('user'), $id
            );
            if (!$model) {
                throw new \ModxMCPClientException('STALE_STATE user model missing.');
            }
            foreach (array('password','salt','cachepwd') as $secret) {
                $state['secret_'.$secret.'_sha256'] = hash(
                    'sha256', (string)$model->get($secret)
                );
            }
        }
        return $state;
    }

    /**
     * RU: Полный наблюдаемый снимок политики и её шаблона средствами MODX.
     * RU: Если разрешения шаблона не читаются, изменение запрещено.
     * EN: Native MODX objects only; no direct database access or locks.
     * EN: Fail closed if related policy-template permissions cannot be read.
     */
    private static function policyTargetState($context, $type, array $item)
    {
        if (!isset($item['id']) || !is_int($item['id']) || $item['id'] < 1) {
            throw new \ModxMCPClientException(
                'CAS_REQUIRED: policy fingerprint requires a positive numeric id.'
            );
        }
        $id = $item['id'];
        $obj = $context->modx()->getObject(
            $context->platform()->className($type), $id
        );
        if (!$obj) {
            throw new \ModxMCPClientException(
                'STALE_STATE: access policy object disappeared.'
            );
        }
        $raw = $obj->toArray();
        if (!is_array($raw) || !isset($raw['id']) || (int)$raw['id'] !== $id) {
            throw new \ModxMCPClientException(
                'MANUAL_REVIEW_REQUIRED: access policy state cannot be verified.'
            );
        }
        $state = array(
            'exists' => true, 'id' => $id,
            'name' => isset($raw['name']) ? (string)$raw['name'] : '',
            'persisted_sha256' => self::canonicalHash($raw),
        );
        if ($type === 'access_policy_template') {
            // A template can change through its related permission rows while
            // the template's own fields remain identical. Always include them.
            try {
                $permissions = $obj->getMany('Permissions');
            } catch (\Throwable $e) {
                $permissions = null;
            }
            if (!is_array($permissions)) {
                throw new \ModxMCPClientException(
                    'MANUAL_REVIEW_REQUIRED: policy template permissions unreadable.'
                );
            }
            $rows = array();
            foreach ($permissions as $permission) {
                if (!is_object($permission) || !method_exists($permission, 'toArray')) {
                    throw new \ModxMCPClientException(
                        'MANUAL_REVIEW_REQUIRED: policy permission unreadable.'
                    );
                }
                $entry = $permission->toArray();
                if (!is_array($entry)) {
                    throw new \ModxMCPClientException(
                        'MANUAL_REVIEW_REQUIRED: policy permission invalid.'
                    );
                }
                $rows[] = self::canonicalHash($entry);
            }
            sort($rows, SORT_STRING);
            $state['permissions_sha256'] = self::canonicalHash($rows);
        }
        return $state;
    }

    private static function systemSettingState($context, array $item)
    {
        $key = isset($item['key']) ? trim((string)$item['key']) : '';
        if ($key === '' && isset($item['name'])) {
            $key = trim((string)$item['name']);
        }
        if ($key === '') {
            throw new \ModxMCPClientException(
                'STALE_STATE system_setting precondition requires key.'
            );
        }
        $class = $context->platform()->className('system_setting');
        $setting = $context->modx()->getObject($class, array('key' => $key));
        if (!$setting) {
            return array('exists' => false, 'key' => $key);
        }
        $raw = $setting->toArray();
        $state = array(
            'exists' => true,
            'id' => isset($raw['id']) ? (int)$raw['id'] : null,
            'name' => $key,
        );
        foreach (array('key', 'namespace', 'area', 'xtype') as $field) {
            if (array_key_exists($field, $raw)) {
                $state[$field] = $raw[$field];
            }
        }
        if (array_key_exists('value', $raw)) {
            $state['value_sha256'] = hash(
                'sha256',
                (string)$raw['value']
            );
        }
        return $state;
    }

    public static function fingerprintReadItem($context, array $item)
    {
        $type = strtolower(trim((string)(
            isset($item['type']) ? $item['type'] : (
                isset($item['kind']) ? $item['kind'] : ''
            )
        )));
        if ($type === 'system_setting') {
            $state = self::systemSettingState($context, $item);
        } elseif (in_array($type, array('access_policy','access_policy_template'), true)) {
            $state = self::policyTargetState($context, $type, $item);
        } elseif (in_array($type,array('user','user_group','role'),true)) {
            $state = self::aclTargetState($context, $type, $item);
        } elseif (in_array(
            $type,
            array('resource', 'template', 'chunk', 'snippet', 'plugin', 'tv', 'category'),
            true
        )) {
            $args = array('type' => $type);
            if (isset($item['id']) && $item['id'] !== null) {
                $args['id'] = (int)$item['id'];
            } elseif (!empty($item['name'])) {
                $args['name'] = (string)$item['name'];
            } else {
                throw new \ModxMCPClientException(
                    'STALE_STATE element precondition requires id or name.'
                );
            }
            $raw = (new ElementGetTool())->execute($context, $args);
            if (!is_array($raw)) {
                throw new \ModxMCPClientException(
                    'STALE_STATE element precondition could not be read.'
                );
            }
            if ($type === 'resource') {
                // RU: После авторизованного get_element считываем свежую
                // RU: строку БД целиком, минуя форматированные даты и xPDO cache.
                // EN: An authorized get_element runs first; then read the full
                // EN: persisted base modResource row directly. A cached xPDO
                // EN: model or Manager-formatted dates must not hide edits.
                $resourceId = isset($raw['id']) ? (int)$raw['id'] : 0;
                if ($resourceId < 1) {
                    throw new \ModxMCPClientException(
                        'STALE_STATE resource id missing after authorized read.'
                    );
                }
                $table = $context->modx()->getTableName(
                    $context->platform()->className('resource')
                );
                $statement = $context->modx()->prepare(
                    'SELECT * FROM ' . $table . ' WHERE `id` = ? LIMIT 1'
                );
                if (!$statement || !$statement->execute(array($resourceId))) {
                    throw new \ModxMCPClientException(
                        'STALE_STATE resource persisted read failed.'
                    );
                }
                $stored = $statement->fetch(\PDO::FETCH_ASSOC);
                if (!is_array($stored) || !isset($stored['id'])
                    || (int)$stored['id'] !== $resourceId) {
                    throw new \ModxMCPClientException(
                        'STALE_STATE resource persisted row missing.'
                    );
                }
                $raw = $stored;
            }
            $state = self::elementState($type, $raw);
        } else {
            throw new \ModxMCPClientException(
                'STALE_STATE unsupported read-set type: ' . $type
            );
        }

        $fields = isset($item['fields']) && is_array($item['fields'])
            ? $item['fields']
            : array();
        if (!empty($fields)) {
            $selected = array();
            foreach ($fields as $field) {
                $field = (string)$field;
                $selected[$field] = array_key_exists($field, $state)
                    ? $state[$field]
                    : null;
            }
            $state = $selected;
        }
        return self::canonicalHash($state);
    }

    private static function identity(array $item)
    {
        $out = array();
        foreach (array('role', 'type', 'id', 'name', 'key', 'path') as $key) {
            if (isset($item[$key]) && $item[$key] !== '') {
                $out[$key] = $item[$key];
            }
        }
        return $out;
    }

    /**
     * Require explicit, strict CAS preconditions for every mutating call.
     * This validates the contract only: assertPreconditions() must still
     * execute UNDER the site mutation lock immediately before writes.
     *
     * Deliberately no legacy/default/opt-out mode: installing this staged
     * 1.2.8 version is an explicit opt-in to mandatory CAS.
     */
    public static function requireMutationPreconditions($action, $raw)
    {
        if (!is_array($raw)
            || !array_key_exists('observed_site_revision', $raw)
            || !array_key_exists('strict_site_revision', $raw)
            || $raw['strict_site_revision'] !== true
            || !array_key_exists('read_set', $raw)
            || !is_array($raw['read_set'])) {
            throw new \ModxMCPClientException(
                'CAS_REQUIRED: mutation ' . $action
                . ' requires observed_site_revision, strict_site_revision=true'
                . ' and read_set from a prior MCP state read.'
                . ' No changes made. If using an older Node MCP bridge, update the MODX MCP client to the matching release and restart your MCP application. Direct HTTP clients must send fresh CAS preconditions. Do not disable protection. https://github.com/rumata-estor/modx3-mcp/releases'
            );
        }
        $observed = $raw['observed_site_revision'];
        if ((!is_int($observed)
                && !(is_string($observed) && preg_match('/^(0|[1-9][0-9]*)$/D', $observed)))
            || (string)$observed !== (string)(int)$observed
            || (int)$observed < 0) {
            throw new \ModxMCPClientException(
                'CAS_REQUIRED: observed_site_revision must be a valid nonnegative integer.'
            );
        }
        foreach ($raw['read_set'] as $item) {
            if (!is_array($item)
                || !isset($item['type'])
                || !in_array($item['type'], array(
                    'resource','template','chunk','snippet','plugin','tv',
                    'category','system_setting','user','user_group','role',
                    'access_policy','access_policy_template'
                ), true)
                || !isset($item['fingerprint'])
                || !is_string($item['fingerprint'])
                || !preg_match('/^[a-fA-F0-9]{64}$/D', $item['fingerprint'])
                || (empty($item['id']) && empty($item['name']) && empty($item['key']))) {
                throw new \ModxMCPClientException(
                    'CAS_REQUIRED: malformed read_set entry.'
                );
            }
        }
        if ($action === 'update_resource_tvs') {
            if (!array_key_exists('expected_tvs', $raw)
                || !is_array($raw['expected_tvs'])) {
                throw new \ModxMCPClientException(
                    'CAS_REQUIRED: update_resource_tvs requires raw expected_tvs.'
                );
            }
        }
        return $raw;
    }

    /**
     * Protected-mode element updates/deletes cannot rely only on MCP site
     * revision: an administrator in MODX Manager may have edited the target
     * without incrementing that revision. Require a full server-issued
     * fingerprint of the EXACT element by numeric id, not a different
     * resource or an attacker-chosen subset of fields.
     */
    public static function requireProtectedTargetReadSet(
        $action, array $data, array $preconditions
    ) {
        $protectedTargets = array(
            'update_user' => 'user', 'delete_user' => 'user',
            'update_user_group' => 'user_group',
            'delete_user_group' => 'user_group',
            'update_role' => 'role', 'delete_role' => 'role',
            'update_access_policy' => 'access_policy',
            'delete_access_policy' => 'access_policy',
            'update_access_policy_template' => 'access_policy_template',
            'delete_access_policy_template' => 'access_policy_template',
            'add_user_to_group' => 'user_group',
            'update_group_member' => 'user_group',
            'remove_user_from_group' => 'user_group',
        );
        if (isset($protectedTargets[$action])) {
            $type = $protectedTargets[$action];
        } elseif (in_array($action, array('update_element','delete_element'), true)) {
            $type = isset($data['type']) ? (string)$data['type'] : '';
        } else {
            return $preconditions;
        }
        $id = isset($data['id']) ? $data['id'] : null;
        if (in_array($action,array(
            'add_user_to_group','update_group_member','remove_user_from_group'
        ),true)) {
            // RU: Для записи членства нужна снимок именно целевой группы.
            // EN: Membership mutations require their exact affected group.
            $id = isset($data['usergroup']) ? $data['usergroup'] : null;
        }
        if (!in_array($type, array(
                'resource','template','chunk','snippet','plugin','tv','category',
                'user','user_group','role',
                'access_policy','access_policy_template'
            ), true)
            || !is_int($id) || $id < 1) {
            throw new \ModxMCPClientException(
                'CAS_REQUIRED: protected element write requires numeric id and type.'
            );
        }
        $readSet = isset($preconditions['read_set'])
            && is_array($preconditions['read_set'])
            ? $preconditions['read_set'] : array();
        foreach ($readSet as $item) {
            if (!is_array($item))continue;
            if (isset($item['role']) && $item['role']==='target'
                && isset($item['type'],$item['id'],$item['fingerprint'])
                && $item['type']===$type && $item['id']===$id
                && (!isset($item['fields']) || $item['fields']===array())
                && preg_match('/^[a-fA-F0-9]{64}$/D',(string)$item['fingerprint'])) {
                return $preconditions;
            }
        }
        throw new \ModxMCPClientException(
            'CAS_REQUIRED: protected element write requires complete target '
            . 'fingerprint from get_site_state.read_set for this id.'
        );
    }

    public static function assertPreconditions($context, array $preconditions)
    {
        $expectedRevision = isset($preconditions['observed_site_revision'])
            ? $preconditions['observed_site_revision']
            : null;
        $actualRevision = self::revision($context);
        $revisionChanged = (
            $expectedRevision !== null
            && (string)$expectedRevision !== (string)$actualRevision
        );

        $changedTargets = array();
        $changedDependencies = array();
        $readSet = isset($preconditions['read_set'])
            && is_array($preconditions['read_set'])
            ? $preconditions['read_set']
            : array();

        foreach ($readSet as $item) {
            if (!is_array($item)) {
                continue;
            }
            $expected = strtolower(trim((string)(
                isset($item['fingerprint']) ? $item['fingerprint'] : ''
            )));
            try {
                $actual = self::fingerprintReadItem($context, $item);
                $matches = ($expected !== '' && hash_equals($expected, $actual));
            } catch (\Throwable $e) {
                $matches = false;
            }
            if ($matches) {
                continue;
            }
            $identity = self::identity($item);
            if (isset($item['role']) && $item['role'] === 'target') {
                $changedTargets[] = $identity;
            } else {
                $changedDependencies[] = $identity;
            }
        }

        if (
            isset($preconditions['target_absent'])
            && is_array($preconditions['target_absent'])
        ) {
            $target = $preconditions['target_absent'];
            $targetType = strtolower(trim((string)(
                isset($target['type']) ? $target['type'] : ''
            )));
            if ($targetType !== '') {
                $selector = array('type' => $targetType);
                if (
                    isset($target['id'])
                    && $target['id'] !== null
                    && $target['id'] !== ''
                ) {
                    $selector['id'] = (int)$target['id'];
                } elseif (!empty($target['name'])) {
                    $selector['name'] = (string)$target['name'];
                }
                try {
                    $existingId = ElementSupport::resolveId(
                        $context,
                        $targetType,
                        $selector
                    );
                } catch (\Throwable $e) {
                    $existingId = 0;
                    $changedTargets[] = array(
                        'role' => 'target',
                        'type' => $targetType,
                        'name' => isset($target['name'])
                            ? (string)$target['name']
                            : null,
                        'reason' => 'target_absence_unverifiable',
                    );
                }
                if ($existingId > 0) {
                    $changedTargets[] = array(
                        'role' => 'target',
                        'type' => $targetType,
                        'id' => (int)$existingId,
                        'name' => isset($target['name'])
                            ? (string)$target['name']
                            : null,
                        'reason' => 'target_now_exists',
                    );
                }
            }
        }

        $strictRevision = !empty($preconditions['strict_site_revision']);
        if (
            !empty($changedTargets)
            || !empty($changedDependencies)
            || ($strictRevision && $revisionChanged)
        ) {
            $reason = !empty($changedTargets)
                ? 'target_changed'
                : (!empty($changedDependencies)
                    ? 'dependency_changed'
                    : 'site_revision_changed');
            $diagnostic = array(
                'status' => 'STALE_STATE',
                'reason' => $reason,
                'expected_site_revision' => $expectedRevision,
                'actual_site_revision' => $actualRevision,
                'site_revision_changed' => $revisionChanged,
                'changed_targets' => $changedTargets,
                'changed_dependencies' => $changedDependencies,
            );
            throw new \ModxMCPClientException(
                'STALE_STATE ' . json_encode(
                    $diagnostic,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                )
            );
        }

        return array(
            'expected_site_revision' => $expectedRevision,
            'actual_site_revision' => $actualRevision,
            'site_revision_changed' => $revisionChanged,
            'read_set_count' => count($readSet),
        );
    }
}
