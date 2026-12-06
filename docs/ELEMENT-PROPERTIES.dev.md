# Element default properties: stable capability (since 1.2.2)

Purpose: update a **single existing default property** of a MODX snippet,
chunk, plugin or template, without rewriting its source code.

MCP command: modx_update_element_property

Required payload: type, id (or name), property_name, expected_value, value.
Expected value is compared with the current property under the site mutation
lock. Mismatches fail with STALE_STATE. Existing property definitions, all
other properties and PHP code are retained. Standard MODX update processors
execute form-save events and permissions, and the result is read back before
the operation returns success.

Client backs up the full element before mutations. An optional, separate Site Agent Runtime adds
modx-safe update-element-property, which first creates its own backup,
verifies the expected previous value, calls the MCP and reads the new value.
Use its --expected-value-file and --value-file arguments; do not include
secrets in command-line arguments. Restore only the changed property from
the snapshot with the same CAS operation in the opposite direction.

This operation edits element *default* properties, not named Property Sets
or parameters supplied in individual snippet calls.

This operation was published in 1.2.2 and remains part of the stable 1.2.8 contract. Test your own element and CAS workflow on a disposable MODX instance before using it in production. The separate Site Agent wrapper is not required by MODX MCP.
