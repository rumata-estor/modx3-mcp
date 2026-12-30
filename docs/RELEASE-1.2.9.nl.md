# MODX MCP 1.2.9 — Bugfixes en stabiliteit

Deze en de komende releases richten zich op het oplossen van bugs, beveiliging en stabiliteit. Functionaliteit wordt alleen uitgebreid wanneer daar een praktische behoefte aan is, rekening houdend met verzoeken van de MODX-community.

Negen correcties betreffen resources, tv’s, statische elementen, mediabestanden, systeeminstellingen en ClientConfig-documentatie. Er zijn geen nieuwe tools; bestaande bewerkingen krijgen extra parameters.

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

## Validatie

De [definitieve transportpakketmatrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) slaagde voor 7/7 taken op MODX 2.8.10 (PHP 7.4 en 8.2) en MODX 3.2.5 (PHP 8.2), inclusief nieuwe installaties, upgrades, Property Sets, de categorielevenscyclus en TV-regressie. De modulaire en fallback-runtime delen de implementatie voor het verwijderen van categorieën; de eindtests zijn geslaagd. Kandidaattests bevestigden het behoud van alle 16 instellingen, inclusief het API-token, in vijf upgradescenario’s en 198 TV-/mediabroncontroles. Handmatige acceptatie, providerupdates en native rollback zijn niet afzonderlijk bevestigd. Tests garanderen geen absolute veiligheid.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## Installatie en upgrade

- MODX 2: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3: `modx3mcp-1.2.9-pl.transport.zip`

[MODX 2](extras/modx2mcp-1.2.9.nl.md) · [MODX 3](extras/modx3mcp-1.2.9.nl.md) · [API](API.nl.md)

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
