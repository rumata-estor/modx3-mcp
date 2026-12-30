# Arquitectura de compilación — MODX MCP

[English](BUILD-ARCHITECTURE.md) · [Русский](BUILD-ARCHITECTURE.ru.md) · [Español](BUILD-ARCHITECTURE.es.md) · [Deutsch](BUILD-ARCHITECTURE.de.md) · [Français](BUILD-ARCHITECTURE.fr.md) · [Українська](BUILD-ARCHITECTURE.uk.md) · [Қазақша](BUILD-ARCHITECTURE.kk.md) · [Nederlands](BUILD-ARCHITECTURE.nl.md) · [Polski](BUILD-ARCHITECTURE.pl.md)

Un único código fuente genera dos paquetes de transporte, uno para MODX 2.8.x y otro para MODX 3.x. Las herramientas y la API compartidas residen en `core/components/modxmcp/src/`.

- MODX 2.8.x: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3.x: `modx3mcp-1.2.9-pl.transport.zip`

La versión 1.2.9 conserva las identidades MODX2MCP / MODX3MCP y 199 acciones (198 herramientas públicas). La [matriz final de compilación](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) superó 7/7 tareas.

```bash
python3 _build/prepare-release.py --platform modx2 --output /tmp/modxmcp-modx2
python3 _build/prepare-release.py --platform modx3 --output /tmp/modxmcp-modx3
```

[Complete build reference (English)](BUILD-ARCHITECTURE.md) · [Instalación](INSTALL.es.md)
