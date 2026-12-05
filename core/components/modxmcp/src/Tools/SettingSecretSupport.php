<?php
namespace ModxMcp\Tools;

final class SettingSecretSupport
{
    public static function isSensitiveKey($key)
    {
        return preg_match(
            '/(?:\A|[._-])(?:token|secret|password|passwd|private_key|api_key|access_key|credentials)(?:\z|[._-])/iD',
            $key
        ) === 1;
    }

    public static function row(array $row)
    {
        if (!self::isSensitiveKey((isset($row['key']) ? (string)$row['key'] : ''))) { return $row; }
        foreach (array('value', 'default', 'default_value') as $field) {
            if (array_key_exists($field, $row)) { $row[$field] = '[REDACTED]'; }
        }
        if (isset($row['context_values']) && is_array($row['context_values'])) {
            foreach ($row['context_values'] as $context => $value) {
                $row['context_values'][$context] = '[REDACTED]';
            }
        }
        return $row;
    }

    public static function contextResponse($result)
    {
        if (!is_array($result)) { return $result; }
        if (isset($result['results']) && is_array($result['results'])) {
            foreach ($result['results'] as $index => $row) {
                if (is_array($row)) { $result['results'][$index] = self::row($row); }
            }
        }
        if (isset($result['object']) && is_array($result['object'])) {
            $result['object'] = self::row($result['object']);
        }
        return self::row($result);
    }
}
