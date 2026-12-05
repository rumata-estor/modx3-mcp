<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Вспомогательная логика «Element Mutation» для инструментов MODX MCP.
 * EN: Shared «Element Mutation» implementation used by MODX MCP tools.
 */
namespace ModxMcp\Tools;

class ElementMutationSupport
{
    public static function prepare($context, $type, array $data, $action)
    {
        self::validateAutoStaticOverride($type, $data);
        if ($type === 'tv') {
            $data = self::validateTvFields($context, $data);
        }
        if (empty($data['id']) && !empty($data['name'])) {
            $resolved = ElementSupport::resolveId($context, $type, $data);
            if ($resolved > 0) { $data['id'] = $resolved; }
        }

        if (isset($data['type']) && $data['type'] === $type) {
            unset($data['type']);
        }
        if ($type === 'tv' && !empty($data['field_type'])) {
            $data['type'] = $data['field_type'];
        }

        if (in_array($action, array('create_element', 'update_element'), true)
            && isset($data['static_file'])
            // RU: По предложению @AgelxNash, PR #55, проверяем static_file TV.
            // EN: Validate TV static_file using the existing safe-path guard
            // EN: (reported by @AgelxNash in PR #55).
            && in_array($type, array('chunk', 'snippet', 'template', 'plugin', 'tv'), true)) {
            $data['static_file'] = self::validateStaticFile($context, $data['static_file']);
        }

        if (isset($data['name'])) {
            if ($type === 'template' && !isset($data['templatename'])) {
                $data['templatename'] = $data['name'];
            }
            if ($type === 'resource' && !isset($data['pagetitle'])) {
                $data['pagetitle'] = $data['name'];
            }
            if ($type === 'category' && !isset($data['category'])) {
                $data['category'] = $data['name'];
            }
        }

        if ($type === 'resource' && $action === 'create_element') {
            if (!isset($data['context_key'])) { $data['context_key'] = 'web'; }
            if (!isset($data['parent'])) { $data['parent'] = 0; }
            if (!isset($data['published'])) { $data['published'] = 1; }
        }

        if (isset($data['content'])) {
            if ($type === 'chunk' || $type === 'snippet') {
                $data['snippet'] = $data['content'];
            }
            if ($type === 'plugin') {
                $data['plugincode'] = $data['content'];
            }
        }
        return $data;
    }

    /**
     * RU: Проверяем типы и существование шаблонов до изменения TV.
     * EN: Validate field types and template existence before TV mutation.
     */
    public static function validateTvFields($context, array $data)
    {
        foreach (array('caption', 'description', 'elements', 'default_text', 'display', 'field_type') as $field) {
            if (array_key_exists($field, $data) && !is_string($data[$field])) {
                throw new \ModxMCPClientException('VALIDATION_ERROR: TV '.$field.' must be a string.');
            }
        }
        if (isset($data['field_type']) && trim($data['field_type']) === '') {
            throw new \ModxMCPClientException('VALIDATION_ERROR: TV field_type must not be empty.');
        }
        if (array_key_exists('rank', $data)) {
            $rank = $data['rank'];
            if (!(is_int($rank) || (is_string($rank) && preg_match('/^[0-9]+$/D', $rank)))
                || (float)$rank < 0 || (float)$rank > 2147483647) {
                throw new \ModxMCPClientException('VALIDATION_ERROR: TV rank must be a nonnegative integer.');
            }
            $data['rank'] = (int)$rank;
        }
        if (array_key_exists('input_properties', $data) && !is_array($data['input_properties'])) {
            throw new \ModxMCPClientException('VALIDATION_ERROR: TV input_properties must be an object.');
        }
        if (array_key_exists('templates', $data)) {
            $ids = array();
            if (!is_array($data['templates'])) {
                throw new \ModxMCPClientException('VALIDATION_ERROR: TV templates must be a list of existing template IDs.');
            }
            foreach ($data['templates'] as $index => $id) {
                if ($index !== count($ids)
                    || !(is_int($id) || (is_string($id) && preg_match('/^[0-9]+$/D', $id)))
                    || (float)$id < 1 || (float)$id > PHP_INT_MAX
                    || in_array((int)$id, $ids, true)) {
                    throw new \ModxMCPClientException('VALIDATION_ERROR: TV templates must contain unique positive integer IDs.');
                }
                $ids[] = (int)$id;
            }
            foreach ($ids as $id) {
                if (!$context->modx()->getObject($context->platform()->className('template'), $id)) {
                    throw new \ModxMCPClientException('VALIDATION_ERROR: TV template ID does not exist.');
                }
            }
            $data['templates'] = $ids;
        }
        return $data;
    }

    public static function filterData($type, array $data)
    {
        $allowed = array(
            'chunk' => array('id', 'name', 'description', 'snippet', 'category', 'static', 'static_file', 'source', 'property_preprocess'),
            'snippet' => array('id', 'name', 'description', 'snippet', 'category', 'static', 'static_file', 'source', 'property_preprocess'),
            'template' => array('id', 'templatename', 'description', 'content', 'category', 'static', 'static_file', 'source'),
            // RU: Поля, не указанные клиентом, должны сохраняться при частичном
            // RU: обновлении. Особенно важны richtext/searchable/cacheable.
            // EN: Preserve existing fields on partial updates, especially
            // EN: richtext/searchable/cacheable and editing/publishing flags.
            'resource' => array('id', 'pagetitle', 'longtitle', 'description', 'alias', 'parent', 'template', 'content', 'published', 'context_key', 'class_key', 'isfolder', 'hidemenu', 'introtext', 'menutitle', 'menuindex', 'richtext', 'searchable', 'cacheable', 'article', 'price', 'old_price', 'weight', 'remains', 'vendor', 'made_in', 'new', 'popular', 'favorite', 'tags', 'color', 'size'),
            'tv' => array('id', 'name', 'caption', 'description', 'category', 'type', 'elements', 'display', 'default_text', 'rank', 'static', 'static_file', 'source'),
            'category' => array('id', 'category', 'parent', 'rank'),
            'plugin' => array('id', 'name', 'description', 'plugincode', 'category', 'disabled', 'static', 'static_file', 'source', 'property_preprocess'),
        );
        if (!isset($allowed[$type])) { return $data; }
        return array_intersect_key($data, array_flip($allowed[$type]));
    }

    // Client-supplied static_file must resolve (the way MODX reads/writes static
    // element files) inside the static elements root: core_path + elements/.
    // Absolute paths are not accepted from API input.
    public static function validateStaticFile($context, $value)
    {
        $value = trim((string)$value);
        if ($value === '') { return ''; }
        if (FilesystemSupport::isAbsolutePath($value)) {
            throw new \ModxMCPClientException('static_file must stay inside the static elements directory.');
        }
        $normalized = FilesystemSupport::normalizeRelativePath($value);
        if ($normalized === '') { return ''; }
        $modx = $context->modx();
        $resolved = strtr($normalized, array(
            '{base_path}' => $modx->getOption('base_path'),
            '{core_path}' => $modx->getOption('core_path'),
            '{assets_path}' => $modx->getOption('assets_path'),
            '[[++base_path]]' => $modx->getOption('base_path'),
            '[[++core_path]]' => $modx->getOption('core_path'),
            '[[++assets_path]]' => $modx->getOption('assets_path'),
        ));
        $root = FilesystemSupport::normalizePath($modx->getOption('core_path')) . DIRECTORY_SEPARATOR . 'elements';
        $absolute = FilesystemSupport::isAbsolutePath($resolved)
            ? FilesystemSupport::normalizePath($resolved)
            : FilesystemSupport::normalizePath(rtrim($modx->getOption('base_path'), '/\\') . '/' . ltrim($resolved, '/\\'));
        if (strpos($absolute, $root . DIRECTORY_SEPARATOR) !== 0) {
            throw new \ModxMCPClientException('static_file must stay inside the static elements directory.');
        }
        // A lexical path check alone misses symbolic links into other directories.
        // Resolve the closest existing path (or the target itself) before trusting it.
        $rootReal = realpath($root);
        if ($rootReal === false) {
            throw new \ModxMCPClientException('Static elements directory is missing.');
        }
        $probe = $absolute;
        while (!file_exists($probe) && !is_link($probe)) {
            $parent = dirname($probe);
            if ($parent === $probe) {
                throw new \ModxMCPClientException('Cannot resolve static file path.');
            }
            $probe = $parent;
        }
        $resolvedReal = realpath($probe);
        if ($resolvedReal === false
            || ($resolvedReal !== $rootReal
                && strpos($resolvedReal, $rootReal . DIRECTORY_SEPARATOR) !== 0)) {
            throw new \ModxMCPClientException('static_file resolves outside the static elements directory.');
        }
        return $normalized;
    }

    public static function loadLexicons($context)
    {
        call_user_func_array(
            array($context->modx()->lexicon, 'load'),
            array('core:default', 'core:resource', 'core:element', 'core:tv', 'core:category', 'core:plugin')
        );
    }

    public static function transaction($context, $callback)
    {
        $modx = $context->modx();
        // When the dispatcher owns the DB transaction, the nested element
        // transaction must not commit before site_revision is saved.
        if (StateSupport::inRevisionTransaction($context)) {
            return call_user_func($callback);
        }
        $modx->beginTransaction();
        try {
            $result = call_user_func($callback);
            $modx->commit();
            return $result;
        } catch (\Throwable $e) {
            $modx->rollback();
            throw $e;
        }
    }

    public static function handlePluginEvents($context, $pluginId, array $data)
    {
        if (!array_key_exists('events', $data)) { return; }

        if (is_string($data['events'])) {
            $raw = trim($data['events']);
            $events = $raw === '' ? array() : array_map('trim', explode(',', $raw));
        } else {
            $events = $data['events'];
        }
        if (!is_array($events)) {
            throw new \ModxMCPClientException('plugin events must be an array or comma-separated string.');
        }

        $normalized = array();
        foreach ($events as $eventName) {
            $eventName = trim((string)$eventName);
            if ($eventName === '') { continue; }
            if (!in_array($eventName, $normalized, true)) {
                $normalized[] = $eventName;
            }
        }

        $modx = $context->modx();
        $pluginEventClass = $context->platform()->className('plugin_event');
        $eventClass = $context->platform()->className('event');
        $pluginId = (int)$pluginId;

        // Validate the complete requested set before changing any relation.
        $missing = array();
        foreach ($normalized as $eventName) {
            if (!$modx->getObject($eventClass, array('name' => $eventName))) {
                $missing[] = $eventName;
            }
        }
        if (!empty($missing)) {
            throw new \ModxMCPClientException(
                'Unknown MODX event(s): ' . implode(', ', $missing)
            );
        }

        // Explicit [] means clear all subscriptions. Absence of the field was
        // handled above and leaves the current subscriptions unchanged.
        $modx->removeCollection($pluginEventClass, array('pluginid' => $pluginId));

        foreach ($normalized as $eventName) {
            $link = $modx->newObject($pluginEventClass);
            $link->fromArray(
                array(
                    'pluginid' => $pluginId,
                    'event' => $eventName,
                    'priority' => 0,
                    'propertyset' => 0,
                ),
                '',
                true,
                true
            );
            if (!$link->save()) {
                throw new \ModxMCPClientException(
                    'Failed to attach plugin event: ' . $eventName
                );
            }
        }
    }

    public static function handleTvRelations($context, $tvId, array $data)
    {
        $modx = $context->modx();
        $tvClass = $context->platform()->className('tv');
        $linkClass = $context->platform()->className('template_var_template');
        $sourceElementClass = $context->platform()->className('media_source_element');
        $tv = $modx->getObject($tvClass, (int)$tvId);
        if (!$tv) {
            throw \ModxMcp\Security\MutationOutcomeGuard::uncertain();
        }

        if (isset($data['templates']) && is_array($data['templates'])) {
            if ($modx->removeCollection($linkClass, array('tmplvarid' => (int)$tvId)) === false) {
                throw \ModxMcp\Security\MutationOutcomeGuard::uncertain();
            }
            foreach ($data['templates'] as $templateId) {
                if (empty($templateId)) { continue; }
                $link = $modx->newObject($linkClass);
                $link->fromArray(
                    array('tmplvarid' => (int)$tvId, 'templateid' => $templateId),
                    '',
                    true,
                    true
                );
                if (!$link->save()) {
                    throw \ModxMcp\Security\MutationOutcomeGuard::uncertain();
                }
            }
        }

        if (isset($data['input_properties']) && is_array($data['input_properties'])) {
            $tv->set('input_properties', $data['input_properties']);
            if (!$tv->save()) {
                throw \ModxMcp\Security\MutationOutcomeGuard::uncertain();
            }
        }

        if (isset($data['media_source'])) {
            $source = $modx->getObject(
                $sourceElementClass,
                array(
                    'object' => (int)$tvId,
                    'object_class' => $tvClass,
                    'context_key' => 'web',
                )
            );
            if (!$source) {
                $source = $modx->newObject($sourceElementClass);
                $source->fromArray(
                    array(
                        'object' => (int)$tvId,
                        'object_class' => $tvClass,
                        'context_key' => 'web',
                    ),
                    '',
                    true,
                    true
                );
            }
            $source->set('source', (int)$data['media_source']);
            if (!$source->save()) {
                throw \ModxMcp\Security\MutationOutcomeGuard::uncertain();
            }
        }
    }

    public static function validateAutoStaticOverride($type, array $data)
    {
        if (!array_key_exists('skip_auto_static', $data)) return;
        if (!in_array($type, array('chunk', 'snippet', 'template', 'plugin'), true)
            || !is_bool($data['skip_auto_static'])) {
            throw new \ModxMCPClientException(
                'VALIDATION_ERROR: skip_auto_static is a boolean for chunk, snippet, template or plugin only.'
            );
        }
    }

    public static function shouldAutoStatic($context, $type, array $data = array())
    {
        self::validateAutoStaticOverride($type, $data);
        if (isset($data['skip_auto_static']) && $data['skip_auto_static'] === true) {
            return false;
        }
        if (!in_array($type, array('chunk', 'snippet', 'template', 'plugin'), true)) {
            return false;
        }
        return (bool)$context->modx()->getOption('modxmcp.auto_static', null, false);
    }

    /**
     * RU: По подходу dampilov94/mcp-component, StaticFiles::withoutNativeCleanup
     * (task/37-file-boundaries): не позволяем штатному save удалять прежний файл.
     * EN: Adapted from Nikolai's task 37; suppress native old-file unlink
     * for the current save only. Never persist the MODX setting.
     */
    public static function withoutNativeCleanup($context, $type, callable $save)
    {
        $names = array('chunk'=>'chunks', 'snippet'=>'snippets', 'template'=>'templates',
            'plugin'=>'plugins', 'tv'=>'tvs');
        if (!isset($names[$type])) return $save();
        $modx = $context->modx();
        $key = 'static_elements_automate_' . $names[$type];
        $previous = $modx->getOption($key, null, false);
        if (!$previous) return $save();
        $modx->setOption($key, false);
        try { return $save(); }
        finally { $modx->setOption($key, $previous); }
    }

    // RU: Снимок ссылки на файл, без чтения его содержимого и без запуска парсера.
    // EN: Snapshot file reference, without reading contents or invoking parser.
    public static function staticReference($context, $type, $id)
    {
        if (!in_array($type, array('chunk','snippet','template','plugin','tv'), true)) return null;
        $object = $context->modx()->getObject($context->platform()->className($type), (int)$id, false);
        if (!$object) {
            throw new \ModxMCPClientException('Cannot verify static element metadata.');
        }
        return array('static'=>(bool)$object->get('static'),
            'static_file'=>(string)$object->get('static_file'),
            'source'=>(int)$object->get('source'),
            'name'=>(string)$object->get($type === 'template' ? 'templatename' : 'name'));
    }

    // RU: Это кандидат в сироты, а не доказательство отсутствия других ссылок.
    // EN: Report a former reference, never claim the file has no other users.
    public static function staticReferenceWarning($context, $before, $after)
    {
        if (!$before || !$after || !$before['static'] || $before['static_file'] === '') return '';
        $same = $after['static'] && $before['static_file'] === $after['static_file']
            && $before['source'] === $after['source'];
        if ($same && $before['name'] === $after['name']) return '';
        // Only display a path that passes the existing static root guard.
        // An untrusted stored path or source is not a filesystem read instruction.
        $label = '';
        try {
            $safe = self::validateStaticFile($context, $before['static_file']);
            if ($safe !== '' && !preg_match('/[\x00-\x1f\x7f]/', $safe)) $label = ' (' . $safe . ')';
        } catch (\Throwable $ignored) {}
        if ($same) {
            return ' Static file reference' . $label . ' retained after rename; no file rename or removal was requested.';
        }
        return ' WARNING: former static file reference' . $label
            . ' (Media Source ID ' . $before['source'] . ') may be orphaned; '
            . 'MCP suppressed native old-file cleanup. Verify file existence and other references separately. '
            . 'No automatic move or deletion was requested.';
    }

    public static function staticMap($context)
    {
        return array(
            'chunk' => array('class' => $context->platform()->className('chunk'), 'field' => 'snippet', 'dir' => 'chunks', 'ext' => 'tpl'),
            'snippet' => array('class' => $context->platform()->className('snippet'), 'field' => 'snippet', 'dir' => 'snippets', 'ext' => 'php'),
            'template' => array('class' => $context->platform()->className('template'), 'field' => 'content', 'dir' => 'templates', 'ext' => 'tpl'),
            'plugin' => array('class' => $context->platform()->className('plugin'), 'field' => 'plugincode', 'dir' => 'plugins', 'ext' => 'php'),
            // RU: По предложению @AgelxNash, PR #55 — TV static_file.
            // EN: Static TV file mapping, proposed by @AgelxNash (PR #55).
            'tv' => array('class' => $context->platform()->className('tv'), 'field' => 'default_text', 'dir' => 'tvs', 'ext' => 'tpl'),
        );
    }

    /** Resolve static output path without creating directories or writing files. */
    public static function describeStaticTarget($context, $type, $id)
    {
        $map = self::staticMap($context);
        if (!isset($map[$type])) {
            throw new \ModxMCPClientException("make_static: unsupported type '{$type}'.");
        }
        $item = $map[$type];
        $modx = $context->modx();
        $element = $modx->getObject($item['class'], (int)$id);
        if (!$element) {
            throw new \ModxMCPClientException("make_static: {$type} {$id} not found.");
        }

        $nameField = $type === 'template' ? 'templatename' : 'name';
        $name = (string)$element->get($nameField);
        $slug = preg_replace('/[^A-Za-z0-9._-]+/', '-', $name);
        $slug = trim($slug, '-._');
        if (strlen(preg_replace('/[^A-Za-z0-9]/', '', $slug)) < 3) {
            $slug = $type . '-' . $id;
        }

        $relative = 'core/elements/' . $item['dir'] . '/' . $slug . '.' . $item['ext'];
        $base = rtrim($modx->getOption('base_path'), '/') . '/';
        $absolute = $base . $relative;
        if ((file_exists($absolute) || is_link($absolute)) && !(bool)$element->get('static')) {
            $relative = 'core/elements/' . $item['dir'] . '/' . $slug . '-' . $id . '.' . $item['ext'];
            $absolute = $base . $relative;
        }

        return array(
            'item'=>$item,
            'element'=>$element,
            'relative'=>$relative,
            'absolute'=>$absolute,
        );
    }

    public static function preflightMakeStatic($context, $type, $id)
    {
        $target = self::describeStaticTarget($context, $type, $id);
        if ($type === 'tv' && (bool)$target['element']->get('static')) {
            throw new \ModxMCPClientException('make_static: TV target already exists or is already static; refusing overwrite.');
        }
        if (!(bool)$target['element']->get('static')
            && (file_exists($target['absolute']) || is_link($target['absolute']))) {
            throw new \ModxMCPClientException('make_static: target already exists; refusing overwrite.');
        }
    }

    public static function makeStatic($context, $type, $id)
    {
        $target = self::describeStaticTarget($context, $type, $id);
        $item = $target['item'];
        $element = $target['element'];
        $relative = $target['relative'];
        $absolute = $target['absolute'];
        $modx = $context->modx();
        $name = (string)$element->get($type === 'template' ? 'templatename' : 'name');
        if ((bool)$element->get('static')) {
            if ($type === 'tv') {
                throw new \ModxMCPClientException('make_static: TV target already exists or is already static; refusing overwrite.');
            }
            $stored = self::validateStaticFile($context, (string)$element->get('static_file'));
            return array('type'=>$type, 'id'=>(int)$id, 'name'=>$name,
                'static_file'=>$stored, 'status'=>'already_static');
        }

        // RU: Проверка корня и пути обязательна для ВСЕХ static-элементов.
        // RU: Чистая установка MODX может ещё не иметь core/elements.
        // EN: Validate the actual target for ALL static elements; MODX may
        // EN: initially have no core/elements directory.
        $rootPath = rtrim((string)$modx->getOption('core_path'), '/\\')
            . DIRECTORY_SEPARATOR . 'elements';
        if (is_link($rootPath)) {
            throw new \ModxMCPClientException('make_static: unsafe symlink root.');
        }
        if (!is_dir($rootPath)) {
            // RU: strict не создаёт core/elements по непроверенному PHP пути.
            // EN: Never create the static root via PHP before strict dirfd I/O.
            if (StaticFileWriteSupport::usesStrict($context)
                || !@mkdir($rootPath, 0755, false)) {
                throw new \ModxMCPClientException(
                    'make_static: static root missing or cannot be created safely.'
                );
            }
        }
        ElementContentSupport::assertSafeStaticPath($context, $absolute);
        if (file_exists($absolute) || is_link($absolute)) {
            throw new \ModxMCPClientException('make_static: target already exists; refusing overwrite.');
        }
        // RU: Вложенный каталог создаёт backend; strict — только через dirfd.
        // EN: Backend owns subdirectory creation, strict via anchored dirfd.
        $fileBody = (string)$element->get($item['field']);
        // RU: Одна файловая граница для TV, chunks, plugins и остальных
        // RU: элементов. TV создаётся эксклюзивно без частичного xb/fwrite.
        // EN: Shared backend with atomic exclusive publish for static TVs.
        $written = StaticFileWriteSupport::replace(
            $context, $absolute, $fileBody, true
        );
        if ($written === false || $written !== strlen($fileBody)) {
            // RU: Даже при отказе записи файл мог быть создан или усечён.
            // EN: Failed or short writes may leave partial filesystem changes.
            throw new \ModxMCPClientException(
                'MUTATION_OUTCOME_UNCERTAIN: make_static file write incomplete; '
                . 'inspect filesystem and MODX state before retry.'
            );
        }

        $element->set('static', true);
        $element->set('static_file', $relative);
        $element->set('source', 1);
        if (!self::withoutNativeCleanup($context, $type, function () use ($element) { return $element->save(); })) {
            // RU: Файл уже мог быть записан, а DB-транзакция откатиться.
            // RU: Повтор без независимого MCP-readback недопустим.
            // EN: The file may already exist even if DB metadata rolled back.
            // EN: Mark outcome uncertain, do not invite automatic retries.
            throw new \ModxMCPClientException(
                'MUTATION_OUTCOME_UNCERTAIN: make_static file was written '
                . 'but element save failed; inspect file and MODX state before retry.'
            );
        }
        return array(
            'type' => $type,
            'id' => (int)$id,
            'name' => $name,
            'static_file' => $relative,
        );
    }

    public static function previewDelete($context, $type, $id)
    {
        $modx = $context->modx();
        if ($type === 'resource') {
            $class = $context->platform()->className('resource');
            $resource = $modx->getObject($class, (int)$id);
            if (!$resource) {
                throw new \ModxMCPClientException("resource {$id} not found.");
            }
            $children = (int)$modx->getCount($class, array('parent' => (int)$id));
            return array(
                'dry_run' => true,
                'would_delete' => array(
                    'type' => 'resource',
                    'id' => (int)$id,
                    'pagetitle' => $resource->get('pagetitle'),
                    'uri' => $resource->get('uri'),
                ),
                'child_resources' => $children,
                'warning' => $children > 0
                    ? "Has {$children} child resource(s) that would be affected."
                    : null,
            );
        }

        if (!in_array($type, array('chunk', 'snippet', 'template', 'tv', 'category', 'plugin'), true)) {
            throw new \ModxMCPClientException("Cannot preview delete for type {$type}.");
        }
        $class = $context->platform()->className($type);
        $nameField = ElementSupport::nameField($type);
        $object = $modx->getObject($class, (int)$id);
        if (!$object) {
            throw new \ModxMCPClientException("{$type} {$id} not found.");
        }
        $name = (string)$object->get($nameField);
        $usages = $type === 'category'
            ? CategorySupport::usages($context, $id)
            : (new FindUsagesTool())->execute(
                $context,
                array('name' => $name, 'limit' => 100)
            );

        if (isset($usages['content_matches'])) {
            $usages['content_matches'] = array_values(array_filter(
                $usages['content_matches'],
                function ($hit) use ($id, $type) {
                    return !(
                        (int)$hit['id'] === (int)$id
                        && $hit['type'] === $type
                    );
                }
            ));
        }
        $count = isset($usages['content_matches'])
            ? count($usages['content_matches'])
            : 0;
        $warning = $count > 0
            ? "Name '{$name}' is referenced in {$count} place(s) (and possibly more) — deleting may break them."
            : null;
        if (isset($usages['search_complete']) && !$usages['search_complete']) {
            $incomplete = 'Dependency search is incomplete: some static content could not be inspected or the result limit was reached. Do not treat this preview as proof that deletion is safe.';
            $warning = $warning === null ? $incomplete : $warning . ' ' . $incomplete;
        }
        return array(
            'dry_run' => true,
            'would_delete' => array(
                'type' => $type,
                'id' => (int)$id,
                'name' => $name,
            ),
            'usages' => $usages,
            'warning' => $warning,
        );
    }

    public static function refreshCache($context)
    {
        if (StateSupport::inRevisionTransaction($context)) {
            StateSupport::afterRevisionCommit($context, function () use ($context) {
                return self::refreshCache($context);
            });
            return;
        }
        $manager = $context->modx()->getCacheManager();
        // RU: Общий refresh() MODX может вернуть false при пропуске уже
        // очищенного раздела. Это не доказательство ошибки обязательного шага.
        // EN: The aggregate native refresh() may return false for an already
        // cleared partition. Do not infer a failed required step from it.
        if ($manager) { $manager->refresh(); }
    }
}
