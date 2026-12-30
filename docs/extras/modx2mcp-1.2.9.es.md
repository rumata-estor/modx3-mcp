# Paquete para MODX 2 — MODX MCP 1.2.9

[English](modx2mcp-1.2.9.md) · [Русский](modx2mcp-1.2.9.ru.md) · [Español](modx2mcp-1.2.9.es.md) · [Deutsch](modx2mcp-1.2.9.de.md) · [Français](modx2mcp-1.2.9.fr.md) · [Українська](modx2mcp-1.2.9.uk.md) · [Қазақша](modx2mcp-1.2.9.kk.md) · [Nederlands](modx2mcp-1.2.9.nl.md) · [Polski](modx2mcp-1.2.9.pl.md)

[Instalación](../INSTALL.es.md) · [Seguridad](../SECURITY.es.md) · [Ajustes](../SETTINGS.es.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.9**

MODX MCP conecta asistentes de IA con sitios MODX mediante Model Context Protocol. El componente PHP expone una API HTTP autenticada y el cliente local Node.js la ofrece a las aplicaciones compatibles a través de stdio. No se necesita un servidor de orquestación adicional.

## Descargar

> Versión estable: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9).

[`modx2mcp-1.2.9-pl.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS).

## Inicio rápido

1. Acceda al administrador MODX e instale el ZIP adecuado desde el gestor de paquetes.
2. Abra «Componentes → MODX MCP». Revise HTTPS, permisos y el token de API; las instalaciones nuevas comienzan desactivadas.
3. Active `modxmcp.enabled` únicamente cuando haya protegido el acceso. Guarde el token en la configuración privada del cliente MCP.

Instale Node.js 18+ en el host MCP, fije el cliente a `github:rumata-estor/modx3-mcp#v1.2.9`, indique la URL HTTPS completa de la API en `MODX_MCP_SITE_URL` y el token privado del sitio en `MODX_MCP_TOKEN`. Reinicie el cliente y compruebe una lectura autenticada antes de habilitar la escritura.


## Actualización de instalaciones existentes

Las actualizaciones habituales de `modx2mcp` y `modx3mcp` conservan los ajustes y el token de API. Si su instalación MODX 2 todavía utiliza la identidad antigua `modxmcp`, haga primero una copia de seguridad de la configuración y del token antes de eliminar ese paquete.

## Seguridad y modelo de confianza

**El token de API es una credencial administrativa.** Las solicitudes autenticadas se ejecutan con un usuario de servicio MODX dotado de sudo. Un token válido puede permitir cambios amplios, incluido código PHP ejecutable.

**Referencias técnicas completas:** [parámetros API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [seguridad (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [desarrollo (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Las tablas técnicas detalladas se mantienen en inglés.


## Cambios

- [#232](https://github.com/rumata-estor/modx3-mcp/issues/232) — Se corrige el tratamiento de respuestas de procesadores nativos MODX, incluidos arrays, conservando el formato de éxito.
- [#233](https://github.com/rumata-estor/modx3-mcp/issues/233) — Se amplían los campos de recursos: URI, URI fija, tipo de contenido, fechas de publicación y retirada, atributos de enlace y ocultación de hijos en el árbol. Se normalizan las fechas y se conservan las omitidas en actualizaciones parciales. MODX 2 comprueba además la programación del recurso inicial.
- [#234](https://github.com/rumata-estor/modx3-mcp/issues/234) — La conversión automática a estático conserva la ruta de archivo existente o especificada.
- [#236](https://github.com/rumata-estor/modx3-mcp/issues/236) — La creación y actualización de archivos multimedia admiten codificación Base64 explícita con validación; el texto plano no cambia.
- [#238](https://github.com/rumata-estor/modx3-mcp/issues/238) — Los TV image y file usan la fuente multimedia predeterminada si no se indica otra. La fuente explícita tiene prioridad; se rechazan fuentes inválidas antes de crear el TV.
- [#239](https://github.com/rumata-estor/modx3-mcp/issues/239) — La lectura y el listado de archivos admiten source además de id y name.
- [#240](https://github.com/rumata-estor/modx3-mcp/issues/240) — La lectura de ajustes requiere una clave de texto no vacía; se distinguen claves ausentes y ajustes inexistentes.
- [#241](https://github.com/rumata-estor/modx3-mcp/issues/241) — El listado de ajustes admite query y paginación limit/start, conservando formato y ocultación de datos sensibles.
- [#242](https://github.com/rumata-estor/modx3-mcp/issues/242) — Se corrige la clasificación de dos operaciones de lectura ClientConfig en la documentación de nueve idiomas.

La [matriz final de paquetes de transporte](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) superó 7/7 tareas en MODX 2.8.10 (PHP 7.4 y 8.2) y MODX 3.2.5 (PHP 8.2), incluidas instalación limpia, actualización, Property Sets, ciclo de vida de categorías y regresión de TV. Los entornos modular y de reserva comparten la implementación de eliminación de categorías; las pruebas finales fueron satisfactorias. Las pruebas del candidato confirmaron la conservación de los 16 ajustes, incluido el token API, en cinco escenarios de actualización y 198 comprobaciones de TV y fuentes multimedia. La aceptación manual, las actualizaciones mediante proveedores y la reversión nativa no se confirmaron por separado. Las pruebas no garantizan la seguridad absoluta.

[Correcciones y estabilidad](../RELEASE-1.2.9.es.md)
