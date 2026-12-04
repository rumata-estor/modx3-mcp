# Security policy / Политика безопасности

## Reporting a vulnerability privately

If you suspect an authentication or authorization bypass, secret disclosure, unintended privileged execution, unsafe write or other security vulnerability in MODX MCP, **do not create a public issue, discussion or pull request containing the details**.

Use GitHub's [private vulnerability reporting](https://github.com/rumata-estor/modx3-mcp/security/advisories/new). If the form is not available, ask for a private reporting channel in [Discussions](https://github.com/rumata-estor/modx3-mcp/discussions) without describing the vulnerability or sharing technical evidence. Do not send sensitive information through a public channel.

Include the affected component and client versions, MODX and PHP versions, a concise description, impact, prerequisites, and minimal reproduction on an installation you own or are authorized to test. Include sanitized evidence and suggested mitigation if available. Never submit live tokens, passwords, private keys, database dumps or customer data. Test only with explicit authorization and avoid disruption, persistence, or access to other users' data.

Reports will be assessed as maintainer availability permits. Coordinate disclosure through the private report; no fixed response or fix deadline, bounty, or blanket security guarantee is promised. A public advisory and CVE may be considered where appropriate.

The current stable release is [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7). Reports about older releases or unreleased versions are welcome, but fixes may target a later release. The API token is an administrative credential. See the [security and trust model](docs/SECURITY.md) for limitations. Passing tests and registry publication do not prove absolute security.

## Конфиденциальное сообщение об уязвимости

При подозрении на обход авторизации, раскрытие секретов, непредусмотренное привилегированное выполнение, небезопасную запись или иную уязвимость **не публикуйте технические подробности в Issues, Discussions или PR**.

Используйте [конфиденциальную форму GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new). Если форма недоступна, попросите предоставить закрытый канал в [Discussions](https://github.com/rumata-estor/modx3-mcp/discussions), не раскрывая характер уязвимости и доказательства.

Укажите версии компонента, клиента, MODX и PHP, краткое описание, последствия, условия и минимальные шаги воспроизведения на собственной или явно разрешённой тестовой установке. Удалите токены, пароли, закрытые ключи, дампы и персональные данные. Не нарушайте работу сайтов и не тестируйте чужие системы без разрешения.

Отчёты рассматриваются по мере возможностей сопровождающих. Согласуйте раскрытие в закрытом отчёте. Фиксированные сроки, вознаграждение и абсолютная безопасность не гарантируются. При необходимости возможно оформление публичного advisory и CVE.

Текущая стабильная версия — [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7). Отчёты о других версиях также принимаются; исправления могут выпускаться в последующих версиях. Токен API является административным секретом. Подробнее: [модель безопасности и ограничения](docs/SECURITY.ru.md).
