<?php
namespace ModxMcp\Tools;

class SystemSettingListTool implements ToolInterface
{
    public function name() { return 'list_system_settings'; }
    public function group() { return 'system'; }
    public function isMutation() { return false; }

    public function supports($context)
    {
        return $context && $context->modx() && $context->platform();
    }

    public function execute($context, array $data)
    {
        $modx = $context->modx();
        $class = $context->platform()->className('system_setting');
        $result = array();
        foreach (self::collection($modx, $class, $data) as $setting) {
            $result[] = self::normalize($setting);
        }
        return $result;
    }

    public static function collection($modx, $class, array $data)
    {
        $criteria = array();
        if (!empty($data['namespace'])) { $criteria['namespace'] = $data['namespace']; }
        if (!empty($data['area'])) { $criteria['area'] = $data['area']; }
        if (!isset($data['query']) && !isset($data['limit']) && !isset($data['start'])) {
            return $modx->getCollection($class, $criteria);
        }
        $query = $modx->newQuery($class);
        if ($criteria) { $query->where($criteria); }
        if (isset($data['query'])) {
            if (!is_string($data['query'])) {
                throw new \ModxMCPClientException('list_system_settings: query must be a string.');
            }
            if (trim($data['query']) !== '') {
                $query->where(array('key:LIKE' => '%' . trim($data['query']) . '%'));
            }
        }
        $query->sortby('`key`', 'ASC');
        if (isset($data['limit']) || isset($data['start'])) {
            $limit = isset($data['limit']) ? max(1, min((int)$data['limit'], 500)) : 100;
            $start = isset($data['start']) ? max(0, (int)$data['start']) : 0;
            $query->limit($limit, $start);
        }
        return $modx->getCollection($class, $query);
    }

    public static function normalize($setting)
    {
        // Mask credential values in setting responses, not in storage.
        $key = (string)$setting->get('key');
        $isSecret = preg_match(
            '/(?:\A|[._-])(?:token|secret|password|passwd|private_key|api_key|access_key|credentials)(?:\z|[._-])/iD',
            $key
        ) === 1;
        return array(
            'id' => $setting->get('id'),
            'key' => $key,
            'value' => $isSecret ? '[REDACTED]' : $setting->get('value'),
            'xtype' => $setting->get('xtype'),
            'namespace' => $setting->get('namespace'),
            'area' => $setting->get('area'),
        );
    }
}
