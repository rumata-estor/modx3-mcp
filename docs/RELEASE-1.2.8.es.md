# MODX MCP 1.2.8 — Seguridad y estabilidad

Esta versión y las próximas se centrarán en corregir errores y mejorar la seguridad y la estabilidad. Las funciones se ampliarán solo cuando exista una necesidad práctica, teniendo en cuenta las peticiones de la comunidad MODX.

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

## Agradecimientos

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — por la revisión de seguridad, los hallazgos y las soluciones incorporadas en parte a esta versión.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — autor de modxMCP original, por sus soluciones técnicas, incluida la validación de Property Sets.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — por sus propuestas de arquitectura y desarrollo del proyecto.

## Invitación a probar

Gracias por todos los comentarios y propuestas, que hemos tenido en cuenta en nuestros planes. Introduciremos las mejoras gradualmente. Invitamos a la comunidad a probar el componente y compartir tanto problemas como experiencias satisfactorias.

Los cambios de seguridad y tratamiento de datos pueden causar problemas de compatibilidad. [Informar de un error](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [La versión estable anterior 1.2.7 sigue disponible.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

Si sospecha de una vulnerabilidad, use el [formulario confidencial de GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), no un informe público de errores.

[Enviar comentarios](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

No prometemos seguridad absoluta; buscamos reducir riesgos y lograr un comportamiento predecible.
