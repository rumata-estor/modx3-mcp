<?php
namespace ModxMcp\Tools;

class MediaSourceMutationSupport
{
    public static function resolveForFileOperation($context, array $data)
    {
        $selector = array();
        if (isset($data['source']) && $data['source'] !== '') {
            if (is_numeric($data['source'])) {
                $selector['id'] = (int)$data['source'];
            } else {
                $selector['name'] = (string)$data['source'];
            }
        } elseif (!empty($data['id'])) {
            $selector['id'] = (int)$data['id'];
        } elseif (!empty($data['name'])) {
            $selector['name'] = (string)$data['name'];
        }

        $source = MediaSourceSupport::resolve($context, $selector);
        if (!$source) {
            throw new \ModxMCPClientException(
                'Media source not found (provide "source" = id or name).'
            );
        }
        $source->initialize();
        return $source;
    }

    /**
     * Reject traversal and absolute OS paths before passing them to MODX
     * media-source methods. A leading slash alone means the media-source
     * root, not a host filesystem root.
     */
    public static function relativePath($path, $allowSourceRoot = false)
    {
        if (!is_string($path)) {
            throw new \ModxMCPClientException('Unsafe media path: expected a string.');
        }
        $raw = $path;
        if (preg_match('/[\\x00-\\x1F]/', $raw)
            || preg_match('#^[A-Za-z]:[\\\\/]#', $raw)
            || strpos($raw, '\\\\') === 0) {
            throw new \ModxMCPClientException('Unsafe media path.');
        }
        $normalized = FilesystemSupport::normalizeRelativePath($raw);
        if (!$allowSourceRoot && $normalized === '') {
            throw new \ModxMCPClientException('Media path must identify a file or folder.');
        }
        return $normalized;
    }

    public static function leafName($name)
    {
        if (!is_string($name)) {
            throw new \ModxMCPClientException('Unsafe media name: expected a string.');
        }
        $raw = $name;
        if ($raw === '' || $raw === '.' || $raw === '..'
            || strpos($raw, '/') !== false
            || strpos($raw, '\\') !== false
            || strpos($raw, "\0") !== false
            || preg_match('/[\\x00-\\x1F]/', $raw)) {
            throw new \ModxMCPClientException(
                'Unsafe media name: expected one file or folder name.'
            );
        }
        return $raw;
    }

    /** Assign the configured default source when creating an image or file TV. */
    public static function prepareTvCreate($modx, $sourceClass, array $data)
    {
        if (!isset($data['type']) || !in_array($data['type'], array('image', 'file'), true)) {
            return $data;
        }
        $id = isset($data['media_source']) ? $data['media_source'] : $modx->getOption('default_media_source', null, 1);
        if ((!is_int($id) && !(is_string($id) && ctype_digit($id)))
            || (int)$id <= 0 || !$modx->getObject($sourceClass, (int)$id)) {
            throw new \ModxMCPClientException('Invalid TV media_source: specify an existing media source or configure default_media_source.');
        }
        $data['media_source'] = (int)$id;
        return $data;
    }

    /** Decode only the explicitly requested wire encoding, before any file write. */
    public static function decodeContent(array $data)
    {
        $encoding = array_key_exists('encoding', $data) ? $data['encoding'] : 'utf-8';
        if ($encoding === 'utf-8') {
            // Preserve the established text-write contract.
            return isset($data['content']) ? (string)$data['content'] : '';
        }
        if ($encoding !== 'base64') {
            throw new \ModxMCPClientException('Unsupported media content encoding. Use utf-8 or base64.');
        }
        if (!isset($data['content']) || !is_string($data['content'])) {
            throw new \ModxMCPClientException('Base64 media content must be a string.');
        }
        $decoded = base64_decode($data['content'], true);
        if ($decoded === false) {
            throw new \ModxMCPClientException('Invalid base64 media content.');
        }
        return $decoded;
    }

    public static function error($source, $fallback)
    {
        $errors = method_exists($source, 'getErrors')
            ? $source->getErrors()
            : array();
        if (is_array($errors) && !empty($errors)) {
            $parts = array();
            foreach ($errors as $key => $value) {
                $parts[] = is_string($key)
                    ? $key . ': ' . $value
                    : (string)$value;
            }
            return implode('; ', $parts);
        }
        return $fallback;
    }

    public static function mergeProperties($context, $id, array $map)
    {
        $class = $context->platform()->className('media_source');
        $source = $context->modx()->getObject($class, (int)$id);
        if (!$source) {
            throw new \ModxMCPClientException(
                'media source ' . (int)$id . ' not found for properties update.'
            );
        }

        $current = $source->getProperties();
        if (!is_array($current)) { $current = array(); }
        foreach ($map as $key => $value) {
            if (isset($current[$key]) && is_array($current[$key])) {
                $current[$key]['value'] = $value;
            } else {
                $current[$key] = array(
                    'name' => $key,
                    'desc' => '',
                    'type' => 'textfield',
                    'options' => array(),
                    'value' => $value,
                    'area' => '',
                );
            }
        }
        $source->setProperties($current);
        if (!$source->save()) {
            throw new \ModxMCPClientException(
                'Could not save media source ' . (int)$id . ' properties.'
            );
        }
    }

    public static function refresh($context)
    {
        $manager = $context->modx()->getCacheManager();
        if ($manager) { $manager->refresh(); }
    }
}
