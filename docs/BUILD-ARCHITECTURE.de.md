# Build-Architektur — MODX MCP

[English](BUILD-ARCHITECTURE.md) · [Русский](BUILD-ARCHITECTURE.ru.md) · [Español](BUILD-ARCHITECTURE.es.md) · [Deutsch](BUILD-ARCHITECTURE.de.md) · [Français](BUILD-ARCHITECTURE.fr.md) · [Українська](BUILD-ARCHITECTURE.uk.md) · [Қазақша](BUILD-ARCHITECTURE.kk.md) · [Nederlands](BUILD-ARCHITECTURE.nl.md) · [Polski](BUILD-ARCHITECTURE.pl.md)

Ein Quellbaum erstellt zwei unterschiedliche Transportpakete für MODX 2.8.x und 3.x. Gemeinsame Werkzeuge, Registry und API liegen unter `core/components/modxmcp/src/`.

- MODX 2.8.x: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3.x: `modx3mcp-1.2.9-pl.transport.zip`

Version 1.2.9 behält die Paketidentitäten MODX2MCP / MODX3MCP und 199 Aktionen (198 öffentliche Werkzeuge) bei. Die [abschließende Build-Matrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) bestand 7/7 Aufgaben.

```bash
python3 _build/prepare-release.py --platform modx2 --output /tmp/modxmcp-modx2
python3 _build/prepare-release.py --platform modx3 --output /tmp/modxmcp-modx3
```

[Complete build reference (English)](BUILD-ARCHITECTURE.md) · [Installation](INSTALL.de.md)
