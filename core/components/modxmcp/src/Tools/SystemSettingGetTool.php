<?php
namespace ModxMcp\Tools;

class SystemSettingGetTool implements ToolInterface
{
    public function name() { return 'get_system_setting'; }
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

        if (!isset($data['key']) || !is_string($data['key']) || trim($data['key']) === '') {
            throw new \ModxMCPClientException('get_system_setting: key is required.');
        }
        $setting = $modx->getObject($class, array('key' => $data['key']));

        if (!$setting) {
            throw new \ModxMCPClientException('System setting not found.');
        }
        return SystemSettingListTool::normalize($setting);
    }
}
