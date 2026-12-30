<?php
namespace ModxMcp\Tools;

class ElementUpdateTool implements ToolInterface
{
    public function name() { return 'update_element'; }
    public function group() { return 'elements'; }
    public function isMutation() { return true; }
    public function supports($context) { return $context && $context->modx() && $context->platform(); }

    public function execute($context, array $data)
    {
        $type = ElementSupport::type($data);
        ElementMutationSupport::loadLexicons($context);
        $runtimePreconditions = (
            isset($data['_runtime_preconditions'])
            && is_array($data['_runtime_preconditions'])
        ) ? $data['_runtime_preconditions'] : null;
        unset($data['_runtime_preconditions']);
        $prepared = ElementMutationSupport::prepare($context, $type, $data, $this->name());

        if (empty($prepared['id'])) {
            throw new \ModxMCPClientException(
                $type . ' not found by name or ID is missing.'
            );
        }

        if ($type === 'category') {
            CategorySupport::validateParent(
                $context,
                isset($prepared['parent']) ? $prepared['parent'] : (int)CategorySupport::find($context, $prepared['id'])->get('parent'),
                (int)$prepared['id']
            );
        } elseif (in_array($type, array('chunk', 'snippet', 'template', 'tv', 'plugin'), true)
            && array_key_exists('category', $prepared)) {
            $prepared['category'] = CategorySupport::validateElementCategory(
                $context, $type, $prepared['category']
            );
        }

        $current = $context->platform()->runProcessor(
            $context->modx(),
            ElementSupport::processorBase($type) . 'get',
            array('id' => $prepared['id'])
        );
        if (!$current) {
            throw new \ModxMCPClientException('No processor response.');
        }
        if ($current->isError()) {
            throw new \ModxMCPClientException(ProcessorSupport::error($current));
        }

        $currentData = $current->getObject();
        if ($type === 'resource' && $context->platform()->majorVersion() === 2) {
            ElementMutationSupport::assertResourceScheduleForModx2($context->modx(), $currentData, $prepared);
        }
        $updateData = array_merge($currentData, $prepared);
        // The native Get processor formats dates for the manager. Do not replay
        // omitted schedule fields or round their stored timestamps on an update.
        if ($type === 'resource') {
            foreach (array('publishedon', 'pub_date', 'unpub_date') as $field) {
                if (!array_key_exists($field, $prepared)) { unset($updateData[$field]); }
            }
        }
        unset(
            $updateData['events'],
            $updateData['templates'],
            $updateData['input_properties'],
            $updateData['media_source'],
            $updateData['field_type']
        );
        $updateData = ElementMutationSupport::filterData($type, $updateData);

        return ElementMutationSupport::transaction(
            $context,
            function () use (
                $context,
                $type,
                $prepared,
                $updateData,
                $runtimePreconditions
            ) {
                if (is_array($runtimePreconditions)) {
                    StateSupport::assertPreconditions(
                        $context,
                        $runtimePreconditions
                    );
                }
                $response = $context->platform()->runProcessor(
                    $context->modx(),
                    ElementSupport::processorBase($type) . 'update',
                    $updateData
                );
                if (!$response) {
                    throw new \ModxMCPClientException('Update failed: no processor response.');
                }
                if ($response->isError()) {
                    throw new \ModxMCPClientException(
                        'Update failed: ' . ProcessorSupport::error($response)
                    );
                }

                $id = (int)$prepared['id'];
                if ($type === 'tv') {
                    ElementMutationSupport::handleTvRelations(
                        $context,
                        $id,
                        $prepared
                    );
                }
                if ($type === 'plugin') {
                    ElementMutationSupport::handlePluginEvents(
                        $context,
                        $id,
                        $prepared
                    );
                }
                if (ElementMutationSupport::shouldAutoStatic($context, $type)) {
                    ElementMutationSupport::makeStatic($context, $type, $id, true);
                }

                ElementMutationSupport::refreshCache($context);
                AuditSupport::log(
                    $context,
                    'update_element',
                    $type,
                    array('id' => $id)
                );
                return 'Successfully updated ' . $type . ' (ID: ' . $id . ').';
            }
        );
    }
}
