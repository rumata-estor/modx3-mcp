# MODX MCP — invitation to beta testing / Приглашение к бета-тестированию

## English

We invite MODX developers and site administrators to participate in testing the next stable release of MODX MCP. The 1.2.8 development cycle includes substantial security and reliability work. This invitation is not a release announcement: the current stable release is [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7). Only install beta packages explicitly published for community testing in [GitHub Releases](https://github.com/rumata-estor/modx3-mcp/releases); do not install unreleased branches or renamed archives.

Use a separate non-production installation with no real customer data. Before upgrading, make and verify a restorable backup of the database, files, configuration, and current package/client version. Keep the matching stable packages. Test installation, client compatibility, read operations, authorized writes, denied operations, conflicts, backup/restore behavior, and unexpected error handling. Follow the specific beta release's installation and rollback instructions; if they are missing, do not install that beta. If an operation has an uncertain outcome, stop and inspect before attempting any retry or rollback. Restore the verified snapshot if necessary; simply downgrading the package may not undo database changes.

Share non-sensitive results in [Discussions](https://github.com/rumata-estor/modx3-mcp/discussions) or use [bug reporting](COMMUNITY.md#bug-reports). For possible vulnerabilities use [private reporting](../SECURITY.md). Never post credentials or sensitive logs.

There is no mathematical guarantee of security. Our goal is predictable behavior and clear communication of limitations; testing helps establish evidence, not proof of absolute safety.

## Русский

Приглашаем разработчиков и администраторов MODX принять участие в тестировании следующего стабильного релиза MODX MCP. В цикле разработки 1.2.8 ведётся значительная работа по безопасности и надёжности. Это приглашение, а не объявление релиза: текущая стабильная версия — [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7). Устанавливайте только бета-пакеты, явно опубликованные для открытого тестирования в [GitHub Releases](https://github.com/rumata-estor/modx3-mcp/releases). Не устанавливайте непубличные ветки или переименованные архивы.

Используйте отдельную непродуктивную установку без реальных данных клиентов. Перед обновлением сделайте и проверьте восстанавливаемую резервную копию БД, файлов, конфигурации и текущих версий компонента и клиента. Сохраните соответствующие стабильные пакеты. Проверяйте установку, совместимость клиента, чтение, разрешённые записи, отказы в доступе, конфликты, резервирование, восстановление и обработку ошибок. Следуйте инструкции конкретного бета-релиза по установке и откату; если такой инструкции нет, не устанавливайте его. При неопределённом результате операции остановитесь и проверьте состояние до повторной команды или отката. При необходимости восстановите проверенную копию: простое понижение версии пакета может не вернуть изменённые данные.

Несекретные результаты оставляйте в [Discussions](https://github.com/rumata-estor/modx3-mcp/discussions) или через [баг-репорты](COMMUNITY.md#bug-reports). Подозрения на уязвимость направляйте [конфиденциально](../SECURITY.md). Не публикуйте токены и чувствительные журналы.

Математической гарантии безопасности нет. Цель проекта — предсказуемое поведение и честное сообщение об ограничениях; тестирование даёт подтверждения, но не доказывает абсолютную безопасность.
