# Пакет для MODX 2 — MODX MCP 1.2.7

[English](modx2mcp-1.2.7.md) · [Русский](modx2mcp-1.2.7.ru.md) · [Español](modx2mcp-1.2.7.es.md) · [Deutsch](modx2mcp-1.2.7.de.md) · [Français](modx2mcp-1.2.7.fr.md) · [Українська](modx2mcp-1.2.7.uk.md) · [Қазақша](modx2mcp-1.2.7.kk.md) · [Nederlands](modx2mcp-1.2.7.nl.md) · [Polski](modx2mcp-1.2.7.pl.md)

[Встановлення](../INSTALL.uk.md) · [Безпека](../SECURITY.uk.md) · [Налаштування](../SETTINGS.uk.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.7-pl**

MODX MCP підключає ШІ-асистентів до сайтів MODX через Model Context Protocol. PHP-компонент надає захищений HTTP API, а локальний клієнт Node.js передає його сумісним MCP-застосункам через stdio. Окремий сервер оркестрації не потрібен.

## Завантажити

**1.2.7:** [GitHub Release](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.7/SHA256SUMS).

## Швидкий початок

1. Увійдіть до менеджера MODX та встановіть відповідний ZIP через менеджер пакетів.
2. Відкрийте «Компоненти → MODX MCP». Перевірте HTTPS, дозволи й API-токен; після нової інсталяції компонент вимкнений.
3. Увімкніть `modxmcp.enabled` лише після захисту доступу. Зберігайте токен у приватній конфігурації MCP-клієнта.

## Оновлення наявної інсталяції

Звичайне оновлення `modx2mcp` або `modx3mcp` зберігає налаштування та токен. Якщо на MODX 2 досі є старий пакет `modxmcp`, це інша ідентичність пакета: перш ніж видаляти його, збережіть конфігурацію та токен.

## Безпека та модель довіри

**API-токен є секретом адміністратора.** Автентифіковані запити виконуються від імені сервісного користувача MODX із правами sudo. Доступ до токена може дозволити змінювати навіть виконуваний PHP-код.

**Повні технічні довідники:** [параметри API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [безпека (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [розробка (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Детальні технічні таблиці поки доступні англійською.

## Нове у версії 1.2.7-pl

Додано шість інструментів MCP для категорій елементів MODX (modCategory): перелік, перегляд, створення, перейменування або переміщення, безпечне видалення та призначення категорій чанкам, сніпетам, шаблонам, TV і плагінам.

Перед видаленням перевіряються дочірні категорії, елементи та набори властивостей. Дерево ресурсів і miniShop2 не змінюються.

**199 серверних дій / 198 публічних інструментів MCP**. MODX Revolution 2.8.x / 3.x. Звичайне оновлення зберігає налаштування й API-токен.
