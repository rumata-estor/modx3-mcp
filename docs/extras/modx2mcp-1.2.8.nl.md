# Pakket voor MODX 2 — MODX MCP 1.2.8

[English](modx2mcp-1.2.8.md) · [Русский](modx2mcp-1.2.8.ru.md) · [Español](modx2mcp-1.2.8.es.md) · [Deutsch](modx2mcp-1.2.8.de.md) · [Français](modx2mcp-1.2.8.fr.md) · [Українська](modx2mcp-1.2.8.uk.md) · [Қазақша](modx2mcp-1.2.8.kk.md) · [Nederlands](modx2mcp-1.2.8.nl.md) · [Polski](modx2mcp-1.2.8.pl.md)

[Installatie](../INSTALL.nl.md) · [Beveiliging](../SECURITY.nl.md) · [Instellingen](../SETTINGS.nl.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.8-pl**

MODX MCP verbindt AI-assistenten met MODX-websites via het Model Context Protocol. De PHP-component biedt een geauthenticeerde HTTP-API en een lokale Node.js-client stelt die beschikbaar aan MCP-toepassingen via stdio. Een aparte orkestratieserver is niet nodig.

## Downloaden

> Versie 1.2.8 wordt voorbereid; de laatst gepubliceerde stabiele versie is [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7).

## Snel beginnen

1. Meld u aan bij MODX Manager en installeer het juiste ZIP-bestand via Pakketbeheer.
2. Open ‘Componenten → MODX MCP’. Controleer HTTPS, bevoegdheden en het API-token; nieuwe installaties staan standaard uit.
3. Schakel `modxmcp.enabled` pas in nadat u de toegang hebt beveiligd. Bewaar het token in de geheime clientconfiguratie.

## Bestaande installaties bijwerken

Normale upgrades van `modx2mcp` en `modx3mcp` behouden de instellingen en het API-token. Heeft een MODX 2-site nog het oude pakket `modxmcp`, dan gaat het om een andere pakketidentiteit: maak eerst een back-up van configuratie en token voordat u dat pakket verwijdert.

## Beveiliging en vertrouwensmodel

**Het API-token is een beheerdersgeheim.** Geauthenticeerde aanvragen worden uitgevoerd als een MODX-servicegebruiker met sudo-rechten. Met een geldig token zijn ingrijpende aanpassingen mogelijk, ook aan uitvoerbare PHP-code.

**Volledige technische naslagwerken:** [API-parameters (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [beveiliging (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [ontwikkeling (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). De gedetailleerde technische tabellen zijn voorlopig in het Engels.

Deze versie richt zich op beveiliging en stabiliteit, zonder nieuwe functionaliteit.
## Wijzigingen

- Correcte cache-invalidatie voor ClientConfig, inclusief contextspecifieke waarden.
- Behoud van resourcevlaggen richtext, searchable en cacheable bij andere wijzigingen.
- Vernieuwing van de cache van de betrokken contextinstellingen.
- Validatie van ClientConfig-contextwaarden vóór opslag.
- Betere bescherming van vertrouwelijke systeeminstellingen.
- Maskering van gevoelige waarden in contextinstellingen en ClientConfig.
- Validatie van identificatoren van miniShop2-productrelaties.
- Validatie van paden en namen van bestanden en mappen in mediabronnen.
- Validatie van Property Sets met behoud van geldige definities.

Alle negen correcties hebben geautomatiseerde tests en integratietests op MODX 2 en 3 doorstaan.

Wijzigingen in beveiliging en gegevensverwerking kunnen compatibiliteitsproblemen veroorzaken. [Een fout melden](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [De vorige stabiele versie 1.2.7 blijft beschikbaar.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

[1.2.8](../RELEASE-1.2.8.nl.md)
