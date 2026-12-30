# Transportpaket MODX 2 — MODX MCP 1.2.9

[English](modx2mcp-1.2.9.md) · [Русский](modx2mcp-1.2.9.ru.md) · [Español](modx2mcp-1.2.9.es.md) · [Deutsch](modx2mcp-1.2.9.de.md) · [Français](modx2mcp-1.2.9.fr.md) · [Українська](modx2mcp-1.2.9.uk.md) · [Қазақша](modx2mcp-1.2.9.kk.md) · [Nederlands](modx2mcp-1.2.9.nl.md) · [Polski](modx2mcp-1.2.9.pl.md)

[Installation](../INSTALL.de.md) · [Sicherheit](../SECURITY.de.md) · [Einstellungen](../SETTINGS.de.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.9**

MODX MCP verbindet KI-Assistenten über das Model Context Protocol mit einer MODX-Website. Die PHP-Komponente stellt eine authentifizierte HTTP-API bereit; ein lokaler Node.js-Client stellt diese als MCP-Server über stdio zur Verfügung. Ein zusätzlicher Orchestrierungsserver ist nicht erforderlich.

## Herunterladen

> Stabile Version: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9).

[`modx2mcp-1.2.9-pl.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS).

## Schnellstart

1. Melden Sie sich im MODX-Manager an und installieren Sie das passende ZIP über die Paketverwaltung.
2. Öffnen Sie „Komponenten → MODX MCP“. Prüfen Sie HTTPS, Zugriffsrechte und das API-Token; eine Neuinstallation ist zunächst deaktiviert.
3. Aktivieren Sie `modxmcp.enabled` erst, wenn der Zugang abgesichert ist. Kopieren Sie das Token in den geheimen Bereich der Clientkonfiguration.

Installieren Sie Node.js 18+ auf dem MCP-Host, fixieren Sie den Client auf `github:rumata-estor/modx3-mcp#v1.2.9`, setzen Sie `MODX_MCP_SITE_URL` auf die vollständige HTTPS-API-Adresse und `MODX_MCP_TOKEN` auf das private Site-Token. Starten Sie den Client neu und prüfen Sie einen authentifizierten Lesezugriff vor Schreibfreigabe.


## Upgrade bestehender Installationen

Normale Updates von `modx2mcp` und `modx3mcp` erhalten die Einstellungen und das API-Token. Bei einer älteren MODX-2-Installation mit dem Paketnamen `modxmcp` handelt es sich um eine andere Paketidentität: vor einer Deinstallation zuerst Konfiguration und Token sichern.

## Sicherheit und Vertrauensmodell

**Das API-Token ist ein Administrationsgeheimnis.** Authentifizierte Aufrufe erfolgen über einen MODX-Servicebenutzer mit sudo-Rechten. Ein gültiges Token kann weitreichende Änderungen bis hin zu ausführbarem PHP ermöglichen.

**Vollständige technische Referenzen:** [API-Parameter (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [Sicherheit (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [Entwicklerdokumentation (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Die ausführlichen englischen Referenztabellen sind maßgeblich.


## Änderungen

- [#232](https://github.com/rumata-estor/modx3-mcp/issues/232) — Native MODX-Prozessorantworten einschließlich Arrays werden korrekt verarbeitet; das Erfolgsformat bleibt erhalten.
- [#233](https://github.com/rumata-estor/modx3-mcp/issues/233) — Erweiterte Ressourcenfelder: URI, URI-Override, Inhaltstyp, Veröffentlichungs- und Rücknahmedatum, Linkattribute und Ausblenden von Kindelementen im Baum. Datumswerte werden normalisiert; nicht angegebene Daten bleiben bei Teilupdates erhalten. MODX 2 prüft zusätzlich die Zeitplanung der Startressource.
- [#234](https://github.com/rumata-estor/modx3-mcp/issues/234) — Automatische statische Umwandlung erhält bestehende oder explizit angegebene Dateipfade.
- [#236](https://github.com/rumata-estor/modx3-mcp/issues/236) — Erstellen und Aktualisieren von Mediendateien unterstützt explizite Base64-Kodierung mit Eingabeprüfung; Klartext bleibt unverändert.
- [#238](https://github.com/rumata-estor/modx3-mcp/issues/238) — Image- und File-TVs verwenden ohne explizite Quelle die konfigurierte Standardmedienquelle. Explizite Quellen haben Vorrang; ungültige Quellen werden vor dem Erstellen abgelehnt.
- [#239](https://github.com/rumata-estor/modx3-mcp/issues/239) — Dateilesen und -auflistung akzeptieren source zusätzlich zu id und name.
- [#240](https://github.com/rumata-estor/modx3-mcp/issues/240) — Das Lesen einer Systemeinstellung erfordert einen nichtleeren Zeichenkettenschlüssel; fehlende Schlüssel und Einstellungen werden unterschieden.
- [#241](https://github.com/rumata-estor/modx3-mcp/issues/241) — Systemeinstellungslisten unterstützen query und Paginierung mit limit/start; Antwortformat und Maskierung bleiben erhalten.
- [#242](https://github.com/rumata-estor/modx3-mcp/issues/242) — Klassifizierung zweier ClientConfig-Leseoperationen in der Dokumentation aller neun Sprachen korrigiert.

Die [abschließende Transportpaket-Matrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) bestand 7/7 Aufgaben auf MODX 2.8.10 (PHP 7.4 und 8.2) und MODX 3.2.5 (PHP 8.2), einschließlich Neuinstallation, Upgrade, Property Sets, Kategorie-Lebenszyklus und TV-Regression. Die modulare und die Fallback-Laufzeit verwenden beim Löschen von Kategorien eine gemeinsame Implementierung; die abschließenden Tests waren erfolgreich. Kandidatentests bestätigten den Erhalt aller 16 Einstellungen einschließlich API-Token in fünf Upgrade-Szenarien sowie 198 TV-/Medienquellenprüfungen. Manuelle Abnahme, Provider-Upgrades und natives Rollback wurden nicht separat bestätigt. Tests garantieren keine absolute Sicherheit.

[Fehlerbehebungen und Stabilität](../RELEASE-1.2.9.de.md)
