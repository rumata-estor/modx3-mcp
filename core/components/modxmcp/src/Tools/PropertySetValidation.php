<?php
/* MODX MCP SOURCE / ИСХОДНИК MODX MCP
 * RU: Проверка определений Property Set без изменения данных.
 * EN: Validate property-set definitions without changing data.
 */
namespace ModxMcp\Tools;

/**
 * Validation approach inspired by dampilov94/mcp-component Kind/Properties.php.
 * Preserve the MCP name-keyed map and accept native MODX readback metadata.
 */
final class PropertySetValidation
{
    private static function reject($reason)
    {
        throw new \ModxMCPClientException('VALIDATION_ERROR: property set properties: '.$reason);
    }

    private static function scalarValue($value)
    {
        return is_scalar($value) && (!is_float($value) || is_finite($value));
    }

    public static function normalize($properties)
    {
        if (!is_array($properties)) self::reject('expected an object of property definitions.');
        foreach ($properties as $name => $definition) {
            if (!is_string($name) || trim($name) === '' || strpos($name, "\0") !== false) {
                self::reject('expected non-empty named keys, not a list.');
            }
            if (!is_array($definition) || !array_key_exists('value', $definition)
                || !self::scalarValue($definition['value'])) {
                self::reject('each definition requires a scalar value (use an empty string to clear it).');
            }
            if (array_key_exists('name', $definition) && $definition['name'] !== $name) {
                self::reject('definition name must match its map key.');
            }
            $type = array_key_exists('type', $definition) ? $definition['type'] : 'textfield';
            if (!is_string($type) || trim($type) === '' || strpos($type, "\0") !== false) {
                self::reject('type must be a non-empty string.');
            }
            foreach (array('desc','area','desc_trans') as $field) {
                if (array_key_exists($field, $definition) && !is_string($definition[$field])) {
                    self::reject($field.' must be a string.');
                }
            }
            if (array_key_exists('lexicon', $definition) && $definition['lexicon'] !== null
                && !is_string($definition['lexicon'])) self::reject('lexicon must be a string or null.');
            if (array_key_exists('options', $definition)) {
                if (!is_array($definition['options'])) self::reject('options must be an array.');
                foreach ($definition['options'] as $option) {
                    if (!is_array($option)
                        || (!array_key_exists('value', $option) && !array_key_exists(0, $option))
                        || (array_key_exists('value', $option) && !self::scalarValue($option['value']))
                        || (array_key_exists(0, $option) && !self::scalarValue($option[0]))) {
                        self::reject('options must contain objects with scalar values.');
                    }
                    foreach (array('text','name') as $field) {
                        if (array_key_exists($field, $option) && !is_string($option[$field])) {
                            self::reject('option labels must be strings.');
                        }
                    }
                }
            }
        }
        // Preserve the original definitions, including types and native metadata.
        return $properties;
    }

    public static function validateData(array $data)
    {
        if (array_key_exists('properties', $data)) {
            $data['properties'] = self::normalize($data['properties']);
        }
        return $data;
    }
}
