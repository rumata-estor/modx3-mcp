# Validación de 1.2.8 — MODX MCP

## 1.2.8

Versión estable: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). [Property Sets CI 4/4](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952693) · [Regression CI 6/6](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952778). Seguridad y estabilidad, sin nuevas funciones.


## Versión estable 1.2.7 (20 de noviembre de 2026)

[Publicación](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) · [Matriz de CI aislada superada](https://github.com/rumata-estor/modx3-mcp/actions/runs/44759645674). Ambos paquetes se verificaron en MODX 2.8.9 (PHP 7.4/8.2) y MODX 3.2.4 (PHP 8.2), incluida la actualización desde 1.2.3, la conservación del token y la coherencia de los metadatos CAS. La actualización desde 1.2.4 no se verificó por separado. 199 acciones del servidor (83 de lectura, 116 de escritura), 198 herramientas MCP públicas; la cobertura del registro no demuestra pruebas exhaustivas por operación o de concurrencia.

## Validación histórica

### 1.2.5 — source validation

Las comprobaciones de código de 1.2.5 cubren PHP, compatibilidad MODX 2/3 y seis herramientas modCategory. Los paquetes ZIP 1.2.5 todavía no se han validado mediante instalación real.

[English](VALIDATION.md) · [Русский](VALIDATION.ru.md) · [Español](VALIDATION.es.md) · [Deutsch](VALIDATION.de.md) · [Français](VALIDATION.fr.md) · [Українська](VALIDATION.uk.md) · [Қазақша](VALIDATION.kk.md) · [Nederlands](VALIDATION.nl.md) · [Polski](VALIDATION.pl.md)

Se comprobaron los nueve léxicos desde la API de MODX en las instalaciones 2.8.9-pl y 3.2.4-pl. Las 16 configuraciones, incluido el token, se conservaron. En MODX 3 se probó además el ciclo completo de instalación, reinstalación y desinstalación.

- [CI — version 1.2.4](https://github.com/rumata-estor/modx3-mcp/actions/runs/39596932405)
- [GitHub v1.2.4](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.4)
- [Complete historical test report (English)](VALIDATION.md)

**Referencias técnicas completas:** [parámetros API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [seguridad (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [desarrollo (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Las tablas técnicas detalladas se mantienen en inglés.
