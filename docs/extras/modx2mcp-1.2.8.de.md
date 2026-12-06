# Transportpaket MODX 2 — MODX MCP 1.2.8

[English](modx2mcp-1.2.8.md) · [Русский](modx2mcp-1.2.8.ru.md) · [Español](modx2mcp-1.2.8.es.md) · [Deutsch](modx2mcp-1.2.8.de.md) · [Français](modx2mcp-1.2.8.fr.md) · [Українська](modx2mcp-1.2.8.uk.md) · [Қазақша](modx2mcp-1.2.8.kk.md) · [Nederlands](modx2mcp-1.2.8.nl.md) · [Polski](modx2mcp-1.2.8.pl.md)

[Installation](../INSTALL.de.md) · [Sicherheit](../SECURITY.de.md) · [Einstellungen](../SETTINGS.de.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.8-pl**

MODX MCP verbindet KI-Assistenten über das Model Context Protocol mit einer MODX-Website. Die PHP-Komponente stellt eine authentifizierte HTTP-API bereit; ein lokaler Node.js-Client stellt diese als MCP-Server über stdio zur Verfügung. Ein zusätzlicher Orchestrierungsserver ist nicht erforderlich.

## Herunterladen

> Version 1.2.8 wird vorbereitet; die zuletzt veröffentlichte stabile Version ist [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7).

## Schnellstart

1. Melden Sie sich im MODX-Manager an und installieren Sie das passende ZIP über die Paketverwaltung.
2. Öffnen Sie „Komponenten → MODX MCP“. Prüfen Sie HTTPS, Zugriffsrechte und das API-Token; eine Neuinstallation ist zunächst deaktiviert.
3. Aktivieren Sie `modxmcp.enabled` erst, wenn der Zugang abgesichert ist. Kopieren Sie das Token in den geheimen Bereich der Clientkonfiguration.

## Upgrade bestehender Installationen

Normale Updates von `modx2mcp` und `modx3mcp` erhalten die Einstellungen und das API-Token. Bei einer älteren MODX-2-Installation mit dem Paketnamen `modxmcp` handelt es sich um eine andere Paketidentität: vor einer Deinstallation zuerst Konfiguration und Token sichern.

## Sicherheit und Vertrauensmodell

**Das API-Token ist ein Administrationsgeheimnis.** Authentifizierte Aufrufe erfolgen über einen MODX-Servicebenutzer mit sudo-Rechten. Ein gültiges Token kann weitreichende Änderungen bis hin zu ausführbarem PHP ermöglichen.

**Vollständige technische Referenzen:** [API-Parameter (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [Sicherheit (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [Entwicklerdokumentation (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Die ausführlichen englischen Referenztabellen sind maßgeblich.

Diese Version konzentriert sich auf Sicherheit und Stabilität, ohne neue Funktionen einzuführen.
## Änderungen

- Korrektur der ClientConfig-Cache-Invalidierung einschließlich kontextspezifischer Werte.
- Erhalt der Ressourcenflags richtext, searchable und cacheable bei anderen Änderungen.
- Aktualisierung des Caches des betroffenen Kontexts.
- Validierung der ClientConfig-Kontextwerte vor dem Speichern.
- Verbesserter Schutz vertraulicher Systemeinstellungen.
- Maskierung sensibler Werte in Kontexteinstellungen und ClientConfig.
- Validierung der Kennungen von miniShop2-Produktbeziehungen.
- Validierung von Pfaden und Namen in Medienquellen.
- Validierung von Property Sets unter Erhalt gültiger Definitionen.

Alle neun Korrekturen haben automatisierte Tests und Integrationstests auf MODX 2 und 3 bestanden.

Änderungen an Sicherheit und Datenverarbeitung können zu Kompatibilitätsproblemen führen. [Fehler melden](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Die vorherige stabile Version 1.2.7 bleibt verfügbar.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

[1.2.8](../RELEASE-1.2.8.de.md)
