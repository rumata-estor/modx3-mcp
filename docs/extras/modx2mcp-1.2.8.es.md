# Paquete para MODX 2 — MODX MCP 1.2.8

[English](modx2mcp-1.2.8.md) · [Русский](modx2mcp-1.2.8.ru.md) · [Español](modx2mcp-1.2.8.es.md) · [Deutsch](modx2mcp-1.2.8.de.md) · [Français](modx2mcp-1.2.8.fr.md) · [Українська](modx2mcp-1.2.8.uk.md) · [Қазақша](modx2mcp-1.2.8.kk.md) · [Nederlands](modx2mcp-1.2.8.nl.md) · [Polski](modx2mcp-1.2.8.pl.md)

[Instalación](../INSTALL.es.md) · [Seguridad](../SECURITY.es.md) · [Ajustes](../SETTINGS.es.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.8**

MODX MCP conecta asistentes de IA con sitios MODX mediante Model Context Protocol. El componente PHP expone una API HTTP autenticada y el cliente local Node.js la ofrece a las aplicaciones compatibles a través de stdio. No se necesita un servidor de orquestación adicional.

## Descargar

> Versión estable: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8).

[`modx2mcp-1.2.8.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx2mcp-1.2.8.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS).

## Inicio rápido

1. Acceda al administrador MODX e instale el ZIP adecuado desde el gestor de paquetes.
2. Abra «Componentes → MODX MCP». Revise HTTPS, permisos y el token de API; las instalaciones nuevas comienzan desactivadas.
3. Active `modxmcp.enabled` únicamente cuando haya protegido el acceso. Guarde el token en la configuración privada del cliente MCP.

Instale Node.js 18+ en el host MCP, fije el cliente a `github:rumata-estor/modx3-mcp#v1.2.8`, indique la URL HTTPS completa de la API en `MODX_MCP_SITE_URL` y el token privado del sitio en `MODX_MCP_TOKEN`. Reinicie el cliente y compruebe una lectura autenticada antes de habilitar la escritura.


## Actualización de instalaciones existentes

Las actualizaciones habituales de `modx2mcp` y `modx3mcp` conservan los ajustes y el token de API. Si su instalación MODX 2 todavía utiliza la identidad antigua `modxmcp`, haga primero una copia de seguridad de la configuración y del token antes de eliminar ese paquete.

## Seguridad y modelo de confianza

**El token de API es una credencial administrativa.** Las solicitudes autenticadas se ejecutan con un usuario de servicio MODX dotado de sudo. Un token válido puede permitir cambios amplios, incluido código PHP ejecutable.

**Referencias técnicas completas:** [parámetros API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [seguridad (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [desarrollo (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Las tablas técnicas detalladas se mantienen en inglés.

Esta versión se centra en la seguridad y la estabilidad, sin añadir nuevas funciones.
## Cambios

- Corrección de la invalidación de caché de ClientConfig, incluidos valores por contexto.
- Conservación de los indicadores richtext, searchable y cacheable de recursos.
- Actualización de la caché del contexto afectado.
- Validación previa de valores de contexto de ClientConfig.
- Mayor protección de valores confidenciales de configuración del sistema.
- Enmascaramiento de valores sensibles en contextos y ClientConfig.
- Validación de identificadores de relaciones de productos miniShop2.
- Validación de rutas y nombres de archivos y carpetas de fuentes multimedia.
- Validación de Property Sets sin modificar definiciones válidas.

Las nueve correcciones superaron pruebas automatizadas y de integración en MODX 2 y 3. El ciclo completo de relaciones de productos con miniShop2 instalado se probó solo en MODX 2.

Los cambios de seguridad y tratamiento de datos pueden causar problemas de compatibilidad. [Informar de un error](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [La versión estable anterior 1.2.7 sigue disponible.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

[1.2.8](../RELEASE-1.2.8.es.md)

Si sospecha de una vulnerabilidad, use el [formulario confidencial de GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), no un informe público de errores.

[Enviar comentarios](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).
