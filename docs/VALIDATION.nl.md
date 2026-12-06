# Validatie van 1.2.8 — MODX MCP

## 1.2.8

Stabiele versie: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). [Property Sets CI 4/4](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952693) · [Regression CI 6/6](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952778). Beveiliging en stabiliteit, geen nieuwe functionaliteit.


## Stabiele versie 1.2.7 (20 november 2026)

[Release](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) · [Geslaagde geïsoleerde CI-matrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/44759645674). Beide pakketten zijn getest op MODX 2.8.9 (PHP 7.4/8.2) en MODX 3.2.4 (PHP 8.2), inclusief upgrade vanaf 1.2.3, behoud van het token en consistente CAS-metadata. Upgrade vanaf 1.2.4 is niet afzonderlijk getest. 199 serveracties (83 leesacties, 116 schrijfacties), 198 openbare MCP-tools; dekking van het register bewijst geen volledige tests per actie of gelijktijdige schrijfbewerkingen.

## Historische validatie

### 1.2.5 — source validation

De broncodecontroles voor 1.2.5 omvatten PHP, MODX 2/3 en zes modCategory-tools. De 1.2.5-transport-ZIPs zijn nog niet via een echte installatie gevalideerd.

[English](VALIDATION.md) · [Русский](VALIDATION.ru.md) · [Español](VALIDATION.es.md) · [Deutsch](VALIDATION.de.md) · [Français](VALIDATION.fr.md) · [Українська](VALIDATION.uk.md) · [Қазақша](VALIDATION.kk.md) · [Nederlands](VALIDATION.nl.md) · [Polski](VALIDATION.pl.md)

Alle negen lexicons zijn via de MODX-API geladen op MODX 2.8.9-pl en 3.2.4-pl. Alle 16 instellingen, inclusief token, bleven behouden. Op MODX 3 is ook de volledige installatie-, herinstallatie- en verwijdercyclus geslaagd.

- [CI — version 1.2.4](https://github.com/rumata-estor/modx3-mcp/actions/runs/39596932405)
- [GitHub v1.2.4](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.4)
- [Complete historical test report (English)](VALIDATION.md)

**Volledige technische naslagwerken:** [API-parameters (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [beveiliging (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [ontwikkeling (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). De gedetailleerde technische tabellen zijn voorlopig in het Engels.
