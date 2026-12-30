# MODX MCP 1.2.9 — керування MODX за допомогою ШІ

[![rumata-estor/modx3-mcp MCP server](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp/badges/score.svg)](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp)

[Офіційний реєстр MCP](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest) · [Клієнт MCPB 1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3-mcp-1.2.9.mcpb)

Використовуйте клієнт MCPB 1.2.9 із випуску. Для HTTP(S)-проксі вказуйте в `NO_PROXY` точні імена хостів або IP-адреси; Axios ненадійно обробляє винятки CIDR. Аудит залежностей містить зауваження; реєстрація не є сертифікацією безпеки.

**[Повідомити про помилку](docs/COMMUNITY.md#bug-reports) · [Повідомити про вразливість](SECURITY.md) · [Бета-тестування](docs/BETA-TESTING.md)**

[English](README.md) · [Русский](README.ru.md) · [Español](README.es.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Українська](README.uk.md) · [Қазақша](README.kk.md) · [Nederlands](README.nl.md) · [Polski](README.pl.md)

**MODX MCP 1.2.9 · MODX Revolution 2.8.x / 3.x · 199 / 198**

> Стабільний випуск: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9). [Опис випуску](docs/RELEASE-1.2.9.uk.md).

## MODX MCP 1.2.9 — Виправлення та стабільність

Цей і найближчі випуски будуть присвячені виправленню помилок, безпеці та стабільності. Функціональність розширюватиметься лише за практичної потреби, з урахуванням запитів спільноти MODX.

Дев’ять виправлень стосуються ресурсів, TV, статичних елементів, медіафайлів, системних налаштувань і документації ClientConfig. Нових інструментів не додано; розширено параметри наявних операцій.

У п’яти сценаріях оновлення з 1.2.8 збережено всі 16 налаштувань, зокрема токен API. [Опис випуску](docs/RELEASE-1.2.9.uk.md).


## Подяки

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — за аудит безпеки й технічні рішення попередніх випусків.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — автору оригінального modxMCP, за технічні рішення, зокрема валідацію Property Sets.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — за докладні повідомлення про помилки та пропозиції, враховані у версії 1.2.9.

## Запрошення до тестування

Дякуємо за всі відгуки та пропозиції, враховані в планах розробки. Покращення впроваджуватимемо поступово. Запрошуємо спільноту до тестування та будемо вдячні за повідомлення про помилки й успішне використання.

Зміни механізмів безпеки й обробки даних можуть спричинити проблеми сумісності. [Повідомити про помилку](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Попередня стабільна версія 1.2.8 залишається доступною.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8)

Якщо підозрюєте вразливість, скористайтеся [конфіденційною формою GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), а не публічним звітом про помилку.

[Залишити відгук](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

Абсолютної безпеки не обіцяємо; мета — зменшення ризиків і передбачувана поведінка.

MODX MCP підключає ШІ-асистентів до сайтів MODX через Model Context Protocol. PHP-компонент надає захищений HTTP API, а локальний клієнт Node.js передає його сумісним MCP-застосункам через stdio. Окремий сервер оркестрації не потрібен.


## Для кого призначений проєкт?

Для розробників MODX, вебстудій і адміністраторів, які хочуть безпечно керувати сайтами за допомогою ШІ.


## Можливості та інструменти

- Шукати, переглядати й змінювати ресурси, шаблони, чанки, сніпети, плагіни та TV.
- Керувати категоріями елементів MODX: створювати, перейменовувати, переміщати, безпечно видаляти та призначати елементам.
- Аналізувати залежності, пошкоджені посилання й потенційно невикористаний код на графі.
- Працювати із системними налаштуваннями, медіаджерелами, пакетами й підтримуваними доповненнями.
- Захищати зміни перевіркою передумов, попереднім переглядом і резервними копіями.

## Швидкий початок

Оберіть транспортний пакет відповідно до версії MODX. Для MCP-клієнта потрібен Node.js 18 або новіший.

- **MODX 2.8.x:** [Пакет для MODX 2](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip)
- **MODX 3.x:** [Пакет для MODX 3](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3mcp-1.2.9-pl.transport.zip)
- [GitHub v1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS)


Увійдіть до менеджера MODX та встановіть відповідний ZIP через менеджер пакетів.

Відкрийте «Компоненти → MODX MCP». Перевірте HTTPS, дозволи й API-токен; після нової інсталяції компонент вимкнений.

```json
{
  "mcpServers": {
    "modx": {
      "command": "npx",
      "args": ["-y", "github:rumata-estor/modx3-mcp#v1.2.9"],
      "env": {
        "MODX_MCP_SITE_URL": "https://example.com/assets/components/modxmcp/api.php",
        "MODX_MCP_TOKEN": "YOUR_SITE_PRIVATE_TOKEN"
      }
    }
  }
}
```

Увімкніть `modxmcp.enabled` лише після захисту доступу. Зберігайте токен у приватній конфігурації MCP-клієнта.

## Безпека та модель довіри

**API-токен є секретом адміністратора.** Автентифіковані запити виконуються від імені сервісного користувача MODX із правами sudo. Доступ до токена може дозволити змінювати навіть виконуваний PHP-код.

**Важливо:** вимкнення груп функцій не замінює серверну авторизацію. Прямі HTTP-клієнти не успадковують автоматично захист стандартного Node.js-клієнта.

## Документація

[Встановлення](docs/INSTALL.uk.md) · [Безпека](docs/SECURITY.uk.md) · [Налаштування](docs/SETTINGS.uk.md) · [Можливості](docs/CAPABILITIES.uk.md) · [API](docs/API.uk.md)

**Повні технічні довідники:** [параметри API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [безпека (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [розробка (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Детальні технічні таблиці поки доступні англійською.

### Авторство та історія проєкту

**[Alexander Palochkin](https://github.com/rumata-estor)** — автор і супровідник сучасного проєкту MODX MCP.

В основі проєкту — початковий компонент modxMCP, автор [dampilov94](https://github.com/dampilov94).

Ліцензія: [MIT](LICENSE).
