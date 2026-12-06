# Пакет для MODX 2 — MODX MCP 1.2.8

[English](modx2mcp-1.2.8.md) · [Русский](modx2mcp-1.2.8.ru.md) · [Español](modx2mcp-1.2.8.es.md) · [Deutsch](modx2mcp-1.2.8.de.md) · [Français](modx2mcp-1.2.8.fr.md) · [Українська](modx2mcp-1.2.8.uk.md) · [Қазақша](modx2mcp-1.2.8.kk.md) · [Nederlands](modx2mcp-1.2.8.nl.md) · [Polski](modx2mcp-1.2.8.pl.md)

[Встановлення](../INSTALL.uk.md) · [Безпека](../SECURITY.uk.md) · [Налаштування](../SETTINGS.uk.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.8**

MODX MCP підключає ШІ-асистентів до сайтів MODX через Model Context Protocol. PHP-компонент надає захищений HTTP API, а локальний клієнт Node.js передає його сумісним MCP-застосункам через stdio. Окремий сервер оркестрації не потрібен.

## Завантажити

> Стабільний випуск: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8).

[`modx2mcp-1.2.8.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx2mcp-1.2.8.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS).

## Швидкий початок

1. Увійдіть до менеджера MODX та встановіть відповідний ZIP через менеджер пакетів.
2. Відкрийте «Компоненти → MODX MCP». Перевірте HTTPS, дозволи й API-токен; після нової інсталяції компонент вимкнений.
3. Увімкніть `modxmcp.enabled` лише після захисту доступу. Зберігайте токен у приватній конфігурації MCP-клієнта.

Установіть Node.js 18+ на хості MCP, зафіксуйте клієнт на `github:rumata-estor/modx3-mcp#v1.2.8`, укажіть повну HTTPS-адресу API в `MODX_MCP_SITE_URL` і приватний токен сайту в `MODX_MCP_TOKEN`. Перезапустіть клієнт і перевірте авторизоване читання перед дозволом запису.


## Оновлення наявної інсталяції

Звичайне оновлення `modx2mcp` або `modx3mcp` зберігає налаштування та токен. Якщо на MODX 2 досі є старий пакет `modxmcp`, це інша ідентичність пакета: перш ніж видаляти його, збережіть конфігурацію та токен.

## Безпека та модель довіри

**API-токен є секретом адміністратора.** Автентифіковані запити виконуються від імені сервісного користувача MODX із правами sudo. Доступ до токена може дозволити змінювати навіть виконуваний PHP-код.

**Повні технічні довідники:** [параметри API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [безпека (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [розробка (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Детальні технічні таблиці поки доступні англійською.

Випуск присвячений безпеці та стабільності, без нових функцій.
## Зміни

- Виправлено оновлення кешу ClientConfig, зокрема значень за контекстами.
- Збережено прапорці ресурсів richtext, searchable, cacheable під час інших змін.
- Оновлюється кеш налаштувань відповідного контексту.
- Додано попередню перевірку контекстних значень ClientConfig.
- Посилено захист конфіденційних системних налаштувань.
- Розширено маскування чутливих даних у контекстах і ClientConfig.
- Перевіряються ідентифікатори зв’язків товарів miniShop2.
- Покращено перевірку шляхів та імен файлів і папок медіаджерел.
- Додано валідацію Property Sets зі збереженням коректних визначень.

Усі дев’ять виправлень пройшли автоматизовані та інтеграційні тести на MODX 2 і 3. Повний цикл роботи зі зв’язками товарів у встановленому miniShop2 перевірено лише на MODX 2.

Зміни механізмів безпеки й обробки даних можуть спричинити проблеми сумісності. [Повідомити про помилку](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Попередня стабільна версія 1.2.7 залишається доступною.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

[1.2.8](../RELEASE-1.2.8.uk.md)

Якщо підозрюєте вразливість, скористайтеся [конфіденційною формою GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), а не публічним звітом про помилку.

[Залишити відгук](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).
