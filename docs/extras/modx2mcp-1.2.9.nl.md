# Pakket voor MODX 2 — MODX MCP 1.2.9

[English](modx2mcp-1.2.9.md) · [Русский](modx2mcp-1.2.9.ru.md) · [Español](modx2mcp-1.2.9.es.md) · [Deutsch](modx2mcp-1.2.9.de.md) · [Français](modx2mcp-1.2.9.fr.md) · [Українська](modx2mcp-1.2.9.uk.md) · [Қазақша](modx2mcp-1.2.9.kk.md) · [Nederlands](modx2mcp-1.2.9.nl.md) · [Polski](modx2mcp-1.2.9.pl.md)

[Installatie](../INSTALL.nl.md) · [Beveiliging](../SECURITY.nl.md) · [Instellingen](../SETTINGS.nl.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.9**

MODX MCP verbindt AI-assistenten met MODX-websites via het Model Context Protocol. De PHP-component biedt een geauthenticeerde HTTP-API en een lokale Node.js-client stelt die beschikbaar aan MCP-toepassingen via stdio. Een aparte orkestratieserver is niet nodig.

## Downloaden

> Stabiele versie: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9).

[`modx2mcp-1.2.9-pl.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS).

## Snel beginnen

1. Meld u aan bij MODX Manager en installeer het juiste ZIP-bestand via Pakketbeheer.
2. Open ‘Componenten → MODX MCP’. Controleer HTTPS, bevoegdheden en het API-token; nieuwe installaties staan standaard uit.
3. Schakel `modxmcp.enabled` pas in nadat u de toegang hebt beveiligd. Bewaar het token in de geheime clientconfiguratie.

Installeer Node.js 18+ op de MCP-host, pin de client op `github:rumata-estor/modx3-mcp#v1.2.9`, stel `MODX_MCP_SITE_URL` in op de volledige HTTPS-API-URL en `MODX_MCP_TOKEN` op het geheime sitetoken. Herstart de client en controleer een geauthenticeerde leesactie voordat u schrijven toestaat.


## Bestaande installaties bijwerken

Normale upgrades van `modx2mcp` en `modx3mcp` behouden de instellingen en het API-token. Heeft een MODX 2-site nog het oude pakket `modxmcp`, dan gaat het om een andere pakketidentiteit: maak eerst een back-up van configuratie en token voordat u dat pakket verwijdert.

## Beveiliging en vertrouwensmodel

**Het API-token is een beheerdersgeheim.** Geauthenticeerde aanvragen worden uitgevoerd als een MODX-servicegebruiker met sudo-rechten. Met een geldig token zijn ingrijpende aanpassingen mogelijk, ook aan uitvoerbare PHP-code.

**Volledige technische naslagwerken:** [API-parameters (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [beveiliging (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [ontwikkeling (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). De gedetailleerde technische tabellen zijn voorlopig in het Engels.


## Wijzigingen

- [#232](https://github.com/rumata-estor/modx3-mcp/issues/232) — Verwerking van native MODX-processorantwoorden, inclusief arrays, gecorrigeerd met behoud van het succesformaat.
- [#233](https://github.com/rumata-estor/modx3-mcp/issues/233) — Uitgebreide resourcevelden: URI, URI-override, contenttype, publicatie- en intrekkingsdatum, linkattributen en kinderen verbergen in de boom. Datums worden genormaliseerd; weggelaten datums blijven bij gedeeltelijke updates behouden. MODX 2 valideert ook de planning van de startresource.
- [#234](https://github.com/rumata-estor/modx3-mcp/issues/234) — Automatische omzetting naar statische elementen behoudt bestaande of expliciete bestandspaden.
- [#236](https://github.com/rumata-estor/modx3-mcp/issues/236) — Mediabestanden maken en bijwerken ondersteunt expliciete Base64-codering met invoervalidatie; platte tekst blijft ongewijzigd.
- [#238](https://github.com/rumata-estor/modx3-mcp/issues/238) — Image- en file-TV’s gebruiken de ingestelde standaardmediabron indien geen bron is opgegeven. Een expliciete bron heeft voorrang; ongeldige bronnen worden vóór aanmaak geweigerd.
- [#239](https://github.com/rumata-estor/modx3-mcp/issues/239) — Bestanden lezen en opvragen accepteert source naast id en name.
- [#240](https://github.com/rumata-estor/modx3-mcp/issues/240) — Een systeeminstelling lezen vereist een niet-lege tekstsleutel; ontbrekende sleutels en instellingen worden onderscheiden.
- [#241](https://github.com/rumata-estor/modx3-mcp/issues/241) — Lijsten van systeeminstellingen ondersteunen query en paginering limit/start, met behoud van antwoordformaat en maskering.
- [#242](https://github.com/rumata-estor/modx3-mcp/issues/242) — Classificatie van twee ClientConfig-leesoperaties in documentatie in negen talen gecorrigeerd.

De [definitieve transportpakketmatrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) slaagde voor 7/7 taken op MODX 2.8.10 (PHP 7.4 en 8.2) en MODX 3.2.5 (PHP 8.2), inclusief nieuwe installaties, upgrades, Property Sets, de categorielevenscyclus en TV-regressie. De modulaire en fallback-runtime delen de implementatie voor het verwijderen van categorieën; de eindtests zijn geslaagd. Kandidaattests bevestigden het behoud van alle 16 instellingen, inclusief het API-token, in vijf upgradescenario’s en 198 TV-/mediabroncontroles. Handmatige acceptatie, providerupdates en native rollback zijn niet afzonderlijk bevestigd. Tests garanderen geen absolute veiligheid.

[Bugfixes en stabiliteit](../RELEASE-1.2.9.nl.md)
