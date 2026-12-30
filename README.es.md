# MODX MCP 1.2.9 — administración de MODX con asistentes de IA

[![rumata-estor/modx3-mcp MCP server](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp/badges/score.svg)](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp)

[Registro oficial de MCP](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest) · [Cliente MCPB 1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3-mcp-1.2.9.mcpb)

Utilice el cliente MCPB 1.2.9 de la versión publicada. Para proxies HTTP(S), indique hosts o IP exactos en `NO_PROXY`; Axios no admite de forma fiable las exclusiones CIDR. La auditoría de dependencias contiene avisos; el registro no certifica la seguridad.

**[Informar de un error](docs/COMMUNITY.md#bug-reports) · [Informar de una vulnerabilidad](SECURITY.md) · [Pruebas beta](docs/BETA-TESTING.md)**

[English](README.md) · [Русский](README.ru.md) · [Español](README.es.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Українська](README.uk.md) · [Қазақша](README.kk.md) · [Nederlands](README.nl.md) · [Polski](README.pl.md)

**MODX MCP 1.2.9 · MODX Revolution 2.8.x / 3.x · 199 / 198**

> Versión estable: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9). [Notas de la versión](docs/RELEASE-1.2.9.es.md).

## MODX MCP 1.2.9 — Correcciones y estabilidad

Esta versión y las próximas se centrarán en corregir errores y mejorar la seguridad y la estabilidad. Las funciones se ampliarán solo cuando exista una necesidad práctica, teniendo en cuenta las peticiones de la comunidad MODX.

Nueve correcciones atienden informes sobre recursos, TVs, elementos estáticos, archivos multimedia, ajustes del sistema y documentación de ClientConfig. No se añaden herramientas; se amplían los parámetros de operaciones existentes.

En cinco escenarios de actualización desde 1.2.8 se conservaron los 16 ajustes, incluido el token de API. [Notas de la versión](docs/RELEASE-1.2.9.es.md).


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

MODX MCP conecta asistentes de IA con sitios MODX mediante Model Context Protocol. El componente PHP expone una API HTTP autenticada y el cliente local Node.js la ofrece a las aplicaciones compatibles a través de stdio. No se necesita un servidor de orquestación adicional.


## ¿A quién va dirigido?

Para desarrolladores, agencias y administradores que necesitan gestionar sitios MODX de forma controlada con IA.


## Funciones y herramientas

- Buscar, leer y modificar recursos, plantillas, chunks, snippets, plugins y TVs.
- Administrar categorías de elementos MODX: crear, renombrar, mover, eliminar con seguridad y asignar a elementos.
- Examinar dependencias, referencias rotas y código posiblemente sin utilizar mediante el grafo.
- Trabajar con ajustes del sistema, fuentes multimedia, paquetes y complementos compatibles.
- Proteger los cambios con condiciones previas, simulaciones y copias de seguridad.

## Inicio rápido

Elija el paquete de transporte correspondiente a la versión principal de MODX. El cliente MCP necesita Node.js 18 o posterior.

- **MODX 2.8.x:** [Paquete para MODX 2](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip)
- **MODX 3.x:** [Paquete para MODX 3](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3mcp-1.2.9-pl.transport.zip)
- [GitHub v1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS)


Acceda al administrador MODX e instale el ZIP adecuado desde el gestor de paquetes.

Abra «Componentes → MODX MCP». Revise HTTPS, permisos y el token de API; las instalaciones nuevas comienzan desactivadas.

```json
{
  "mcpServers": {
    "modx": {
      "command": "npx",
      "args": ["-y", "github:rumata-estor/modx3-mcp#v1.2.9"],
      "env": {
        "MODX_MCP_SITE_URL": "https://example.com/assets/components/modxmcp/api.php",
        "MODX_MCP_TOKEN": "YOUR_SITE_PRIVATE_TOKEN"
      }
    }
  }
}
```

Active `modxmcp.enabled` únicamente cuando haya protegido el acceso. Guarde el token en la configuración privada del cliente MCP.

## Seguridad y modelo de confianza

**El token de API es una credencial administrativa.** Las solicitudes autenticadas se ejecutan con un usuario de servicio MODX dotado de sudo. Un token válido puede permitir cambios amplios, incluido código PHP ejecutable.

**Importante:** desactivar grupos no sustituye la autorización del servidor. Los clientes HTTP personalizados tampoco heredan automáticamente las protecciones del cliente oficial Node.js.

## Documentación

[Instalación](docs/INSTALL.es.md) · [Seguridad](docs/SECURITY.es.md) · [Ajustes](docs/SETTINGS.es.md) · [Funciones](docs/CAPABILITIES.es.md) · [API](docs/API.es.md)

**Referencias técnicas completas:** [parámetros API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [seguridad (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [desarrollo (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Las tablas técnicas detalladas se mantienen en inglés.

### Autor e historia del proyecto

**[Alexander Palochkin](https://github.com/rumata-estor)** — autor y responsable del mantenimiento del proyecto MODX MCP actual.

Basado originalmente en modxMCP de [dampilov94](https://github.com/dampilov94).

Licencia: [MIT](LICENSE).
