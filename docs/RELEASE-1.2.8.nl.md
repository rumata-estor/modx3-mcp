# MODX MCP 1.2.8 — Beveiliging en stabiliteit

Deze en de komende releases richten zich op het oplossen van bugs, beveiliging en stabiliteit. Functionaliteit wordt alleen uitgebreid wanneer daar een praktische behoefte aan is, rekening houdend met verzoeken van de MODX-community.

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

Alle negen correcties hebben geautomatiseerde tests en integratietests op MODX 2 en 3 doorstaan. De volledige cyclus van productrelaties met geïnstalleerde miniShop2 is alleen op MODX 2 getest.

## Dankwoord

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — voor de beveiligingsreview, bevindingen en voorgestelde oplossingen, waarvan een deel is opgenomen.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — auteur van de oorspronkelijke modxMCP, voor technische oplossingen waaronder Property Set-validatie.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — voor inhoudelijke voorstellen voor architectuur en verdere ontwikkeling.

## Uitnodiging om te testen

Bedankt voor alle feedback en voorstellen. Deze zijn meegenomen in onze ontwikkelplannen. Verbeteringen worden geleidelijk ingevoerd. We nodigen de community uit om te testen; zowel foutmeldingen als positieve ervaringen zijn welkom.

Wijzigingen in beveiliging en gegevensverwerking kunnen compatibiliteitsproblemen veroorzaken. [Een fout melden](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [De vorige stabiele versie 1.2.7 blijft beschikbaar.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

Gebruik bij een vermoeden van een kwetsbaarheid het [vertrouwelijke GitHub-meldformulier](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), niet een openbare bugmelding.

[Feedback geven](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

We beloven geen absolute veiligheid; ons doel is minder risico en voorspelbaar gedrag.
