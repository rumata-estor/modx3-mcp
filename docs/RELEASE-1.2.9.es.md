# MODX MCP 1.2.9 — Correcciones y estabilidad

Esta versión y las próximas se centrarán en corregir errores y mejorar la seguridad y la estabilidad. Las funciones se ampliarán solo cuando exista una necesidad práctica, teniendo en cuenta las peticiones de la comunidad MODX.

Nueve correcciones atienden informes sobre recursos, TVs, elementos estáticos, archivos multimedia, ajustes del sistema y documentación de ClientConfig. No se añaden herramientas; se amplían los parámetros de operaciones existentes.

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

## Validación

La [matriz final de paquetes de transporte](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) superó 7/7 tareas en MODX 2.8.10 (PHP 7.4 y 8.2) y MODX 3.2.5 (PHP 8.2), incluidas instalación limpia, actualización, Property Sets, ciclo de vida de categorías y regresión de TV. Los entornos modular y de reserva comparten la implementación de eliminación de categorías; las pruebas finales fueron satisfactorias. Las pruebas del candidato confirmaron la conservación de los 16 ajustes, incluido el token API, en cinco escenarios de actualización y 198 comprobaciones de TV y fuentes multimedia. La aceptación manual, las actualizaciones mediante proveedores y la reversión nativa no se confirmaron por separado. Las pruebas no garantizan la seguridad absoluta.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## Instalación y actualización

- MODX 2: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3: `modx3mcp-1.2.9-pl.transport.zip`

[MODX 2](extras/modx2mcp-1.2.9.es.md) · [MODX 3](extras/modx3mcp-1.2.9.es.md) · [API](API.es.md)

## Agradecimientos

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — por las revisiones de seguridad y soluciones de versiones anteriores.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — autor de modxMCP original, por sus soluciones técnicas, incluida la validación de Property Sets.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — por los informes detallados y propuestas atendidos en 1.2.9.

## Invitación a probar

Gracias por todos los comentarios y propuestas, que hemos tenido en cuenta en nuestros planes. Introduciremos las mejoras gradualmente. Invitamos a la comunidad a probar el componente y compartir tanto problemas como experiencias satisfactorias.

Los cambios de seguridad y tratamiento de datos pueden causar problemas de compatibilidad. [Informar de un error](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [La versión estable anterior 1.2.8 sigue disponible.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8)

Si sospecha de una vulnerabilidad, use el [formulario confidencial de GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), no un informe público de errores.

[Enviar comentarios](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

No prometemos seguridad absoluta; buscamos reducir riesgos y lograr un comportamiento predecible.
