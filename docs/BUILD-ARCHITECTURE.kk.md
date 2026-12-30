# Құрастыру архитектурасы — MODX MCP

[English](BUILD-ARCHITECTURE.md) · [Русский](BUILD-ARCHITECTURE.ru.md) · [Español](BUILD-ARCHITECTURE.es.md) · [Deutsch](BUILD-ARCHITECTURE.de.md) · [Français](BUILD-ARCHITECTURE.fr.md) · [Українська](BUILD-ARCHITECTURE.uk.md) · [Қазақша](BUILD-ARCHITECTURE.kk.md) · [Nederlands](BUILD-ARCHITECTURE.nl.md) · [Polski](BUILD-ARCHITECTURE.pl.md)

Бір бастапқы кодтан MODX 2.8.x және MODX 3.x үшін екі жеке көлік пакеті жасалады. Ортақ құралдар, реестр және API орналасқан жер: `core/components/modxmcp/src/`.

- MODX 2.8.x: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3.x: `modx3mcp-1.2.9-pl.transport.zip`

1.2.9 нұсқасында MODX2MCP / MODX3MCP пакет сәйкестендіргіштері және 199 әрекет (198 ашық құрал) сақталды. [Қорытынды жинақтау матрицасы](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219): 7/7 тапсырма сәтті аяқталды.

```bash
python3 _build/prepare-release.py --platform modx2 --output /tmp/modxmcp-modx2
python3 _build/prepare-release.py --platform modx3 --output /tmp/modxmcp-modx3
```

[Complete build reference (English)](BUILD-ARCHITECTURE.md) · [Орнату](INSTALL.kk.md)
