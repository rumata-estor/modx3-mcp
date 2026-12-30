# MODX MCP 1.2.9 — Перевірка

[Остаточна матриця транспортних пакетів](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219): 7/7 завдань на MODX 2.8.10 (PHP 7.4 і 8.2) та MODX 3.2.5 (PHP 8.2). Перевірено чисте встановлення, оновлення, Property Sets, життєвий цикл категорій та регресію TV. Модульне й резервне середовища виконання використовують спільну реалізацію видалення категорій; підсумкові випробування успішні. Випробування кандидата підтвердили збереження всіх 16 налаштувань, зокрема токена API, у п’яти сценаріях оновлення та 198 перевірок TV і медіаджерел. Ручне приймання, оновлення через провайдерів і штатний відкат окремо не підтверджено. Випробування не гарантують абсолютної безпеки.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## 1.2.8

Стабільний випуск: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). [Property Sets CI 4/4](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952693) · [Regression CI 6/6](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952778). Безпека та стабільність, без нових функцій.


[Остаточна матриця пакетів](https://github.com/rumata-estor/modx3-mcp/actions/runs/47635833802): 7/7 завдань пройдено на MODX 2.8.9 (PHP 7.4/8.2) і 3.2.4 (PHP 8.2). Перевірено чисте встановлення, оновлення з 1.2.7 і 1.2.7-pl, збереження токена та штатне виявлення пакета. Попередні пакети зібрано з тегу, а не з оригінальних архівів постачальників. Ручне приймання та штатний відкат окремо не перевірялися. Маскування залежить від розпізнаних назв налаштувань; нестандартні медіаджерела й файлові гонки залишаються неперевіреними. Тести не гарантують абсолютної безпеки.


Повний цикл роботи зі зв’язками товарів у встановленому miniShop2 перевірено лише на MODX 2. [CI](https://github.com/rumata-estor/modx3-mcp/actions/runs/47620217407).


## Стабільна версія 1.2.7 (20 листопада 2026 року)

[Реліз](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) · [Успішна ізольована матриця CI](https://github.com/rumata-estor/modx3-mcp/actions/runs/44759645674). Обидва пакети перевірено на MODX 2.8.9 (PHP 7.4/8.2) та MODX 3.2.4 (PHP 8.2), зокрема оновлення з 1.2.3, збереження токена та узгодженість метаданих CAS. Оновлення з 1.2.4 окремо не перевірялося. 199 серверних дій (83 читання, 116 запису), 198 публічних інструментів MCP; покриття реєстру не доводить повного тестування кожної операції або конкурентних записів.

## Історична валідація

### 1.2.5 — Перевірка вихідного коду

Перевірки коду 1.2.5 охоплюють PHP, сумісність MODX 2/3 та шість команд modCategory. Транспортні ZIP 1.2.5 ще не перевірені реальною установкою.

[English](VALIDATION.md) · [Русский](VALIDATION.ru.md) · [Español](VALIDATION.es.md) · [Deutsch](VALIDATION.de.md) · [Français](VALIDATION.fr.md) · [Українська](VALIDATION.uk.md) · [Қазақша](VALIDATION.kk.md) · [Nederlands](VALIDATION.nl.md) · [Polski](VALIDATION.pl.md)

Усі дев’ять лексиконів перевірено через API MODX на стендах 2.8.9-pl та 3.2.4-pl. Усі 16 налаштувань, включно з токеном, збережено. Для MODX 3 виконано повний цикл установлення, перевстановлення та видалення.

- [CI — version 1.2.4](https://github.com/rumata-estor/modx3-mcp/actions/runs/39596932405)
- [GitHub v1.2.4](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.4)
- [Complete historical test report (English)](VALIDATION.md)

**Повні технічні довідники:** [параметри API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [безпека (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [розробка (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Детальні технічні таблиці поки доступні англійською.
