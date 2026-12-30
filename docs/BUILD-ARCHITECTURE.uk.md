# Архітектура складання — MODX MCP

[English](BUILD-ARCHITECTURE.md) · [Русский](BUILD-ARCHITECTURE.ru.md) · [Español](BUILD-ARCHITECTURE.es.md) · [Deutsch](BUILD-ARCHITECTURE.de.md) · [Français](BUILD-ARCHITECTURE.fr.md) · [Українська](BUILD-ARCHITECTURE.uk.md) · [Қазақша](BUILD-ARCHITECTURE.kk.md) · [Nederlands](BUILD-ARCHITECTURE.nl.md) · [Polski](BUILD-ARCHITECTURE.pl.md)

З однієї кодової бази створюються два окремі транспортні пакети для MODX 2.8.x і MODX 3.x. Спільні інструменти, реєстр та API розміщені у `core/components/modxmcp/src/`.

- MODX 2.8.x: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3.x: `modx3mcp-1.2.9-pl.transport.zip`

Версія 1.2.9 зберігає ідентифікатори MODX2MCP / MODX3MCP і 199 дій (198 публічних інструментів). [Остаточна матриця складання](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219): 7/7 завдань успішно.

```bash
python3 _build/prepare-release.py --platform modx2 --output /tmp/modxmcp-modx2
python3 _build/prepare-release.py --platform modx3 --output /tmp/modxmcp-modx3
```

[Complete build reference (English)](BUILD-ARCHITECTURE.md) · [Встановлення](INSTALL.uk.md)
