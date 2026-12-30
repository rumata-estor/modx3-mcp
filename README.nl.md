# MODX MCP 1.2.9 — MODX beheren met AI-assistenten

[![rumata-estor/modx3-mcp MCP server](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp/badges/score.svg)](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp)

[Officieel MCP-register](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest) · [MCPB-client](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3-mcp-1.2.9.mcpb)

Gebruik de MCPB-client 1.2.9 uit de release. Geef bij HTTP(S)-proxy’s exacte hosts of IP-adressen op in `NO_PROXY`; Axios verwerkt CIDR-uitzonderingen niet betrouwbaar. De afhankelijkheidsaudit bevat meldingen; registratie is geen veiligheidscertificering.

**[Een fout melden](docs/COMMUNITY.md#bug-reports) · [Een kwetsbaarheid melden](SECURITY.md) · [Bètatesten](docs/BETA-TESTING.md)**

[English](README.md) · [Русский](README.ru.md) · [Español](README.es.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Українська](README.uk.md) · [Қазақша](README.kk.md) · [Nederlands](README.nl.md) · [Polski](README.pl.md)

**MODX MCP 1.2.9 · MODX Revolution 2.8.x / 3.x · 199 / 198**

> Stabiele versie: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9). [Releaseopmerkingen](docs/RELEASE-1.2.9.nl.md).

## MODX MCP 1.2.9 — Bugfixes en stabiliteit

Deze en de komende releases richten zich op het oplossen van bugs, beveiliging en stabiliteit. Functionaliteit wordt alleen uitgebreid wanneer daar een praktische behoefte aan is, rekening houdend met verzoeken van de MODX-community.

Negen correcties betreffen resources, tv’s, statische elementen, mediabestanden, systeeminstellingen en ClientConfig-documentatie. Er zijn geen nieuwe tools; bestaande bewerkingen krijgen extra parameters.

Bij vijf upgradescenario’s vanaf 1.2.8 bleven alle 16 instellingen, inclusief het API-token, behouden. [Releaseopmerkingen](docs/RELEASE-1.2.9.nl.md).


## Dankwoord

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — voor beveiligingsreviews en technische oplossingen in eerdere releases.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — auteur van de oorspronkelijke modxMCP, voor technische oplossingen waaronder Property Set-validatie.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — voor gedetailleerde bugmeldingen en voorstellen die in 1.2.9 zijn verwerkt.

## Uitnodiging om te testen

Bedankt voor alle feedback en voorstellen. Deze zijn meegenomen in onze ontwikkelplannen. Verbeteringen worden geleidelijk ingevoerd. We nodigen de community uit om te testen; zowel foutmeldingen als positieve ervaringen zijn welkom.

Wijzigingen in beveiliging en gegevensverwerking kunnen compatibiliteitsproblemen veroorzaken. [Een fout melden](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [De vorige stabiele versie 1.2.8 blijft beschikbaar.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8)

Gebruik bij een vermoeden van een kwetsbaarheid het [vertrouwelijke GitHub-meldformulier](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), niet een openbare bugmelding.

[Feedback geven](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

We beloven geen absolute veiligheid; ons doel is minder risico en voorspelbaar gedrag.

MODX MCP verbindt AI-assistenten met MODX-websites via het Model Context Protocol. De PHP-component biedt een geauthenticeerde HTTP-API en een lokale Node.js-client stelt die beschikbaar aan MCP-toepassingen via stdio. Een aparte orkestratieserver is niet nodig.


## Voor wie is dit project?

Voor MODX-ontwikkelaars, webbureaus en beheerders die websites gecontroleerd met AI willen onderhouden.

## Mogelijkheden en hulpmiddelen

- Resources, templates, chunks, snippets, plugins en TV-velden zoeken, lezen en wijzigen.
- MODX-elementcategorieën maken, hernoemen, verplaatsen, veilig verwijderen en toewijzen.
- Afhankelijkheden, verbroken verwijzingen en mogelijk ongebruikte code onderzoeken met de grafiek.
- Werken met systeeminstellingen, mediabronnen, pakketten en ondersteunde uitbreidingen.
- Wijzigingen beveiligen met voorwaarden, proefruns en back-ups.

## Snel beginnen

Kies het transportpakket voor uw MODX-hoofdversie. De MCP-client vereist Node.js 18 of hoger.

- **MODX 2.8.x:** [Pakket voor MODX 2](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip)
- **MODX 3.x:** [Pakket voor MODX 3](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3mcp-1.2.9-pl.transport.zip)
- [GitHub v1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS)


Meld u aan bij MODX Manager en installeer het juiste ZIP-bestand via Pakketbeheer.

Open ‘Componenten → MODX MCP’. Controleer HTTPS, bevoegdheden en het API-token; nieuwe installaties staan standaard uit.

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

Schakel `modxmcp.enabled` pas in nadat u de toegang hebt beveiligd. Bewaar het token in de geheime clientconfiguratie.

## Beveiliging en vertrouwensmodel

**Het API-token is een beheerdersgeheim.** Geauthenticeerde aanvragen worden uitgevoerd als een MODX-servicegebruiker met sudo-rechten. Met een geldig token zijn ingrijpende aanpassingen mogelijk, ook aan uitvoerbare PHP-code.

**Belangrijk:** functiegroepen uitschakelen vervangt geen autorisatie op de server. Rechtstreekse HTTP-clients nemen de veiligheidsmaatregelen van de officiële Node.js-client niet automatisch over.

## Documentatie

[Installatie](docs/INSTALL.nl.md) · [Beveiliging](docs/SECURITY.nl.md) · [Instellingen](docs/SETTINGS.nl.md) · [Mogelijkheden](docs/CAPABILITIES.nl.md) · [API](docs/API.nl.md)

**Volledige technische naslagwerken:** [API-parameters (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [beveiliging (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [ontwikkeling (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). De gedetailleerde technische tabellen zijn voorlopig in het Engels.

### Auteur en projectgeschiedenis

**[Alexander Palochkin](https://github.com/rumata-estor)** — auteur en maintainer van het huidige MODX MCP-project.

Oorspronkelijk gebaseerd op modxMCP van [dampilov94](https://github.com/dampilov94).

Licentie: [MIT](LICENSE).
