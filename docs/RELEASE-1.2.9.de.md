# MODX MCP 1.2.9 — Fehlerbehebungen und Stabilität

Diese und die nächsten Versionen konzentrieren sich auf Fehlerbehebungen, Sicherheit und Stabilität. Funktionen werden nur bei praktischem Bedarf und unter Berücksichtigung der Wünsche der MODX-Community erweitert.

Neun Korrekturen betreffen Ressourcen, TVs, statische Elemente, Mediendateien, Systemeinstellungen und die ClientConfig-Dokumentation. Es gibt keine neuen Werkzeuge; bestehende Operationen erhalten zusätzliche Parameter.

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

## Validierung

Die [abschließende Transportpaket-Matrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) bestand 7/7 Aufgaben auf MODX 2.8.10 (PHP 7.4 und 8.2) und MODX 3.2.5 (PHP 8.2), einschließlich Neuinstallation, Upgrade, Property Sets, Kategorie-Lebenszyklus und TV-Regression. Die modulare und die Fallback-Laufzeit verwenden beim Löschen von Kategorien eine gemeinsame Implementierung; die abschließenden Tests waren erfolgreich. Kandidatentests bestätigten den Erhalt aller 16 Einstellungen einschließlich API-Token in fünf Upgrade-Szenarien sowie 198 TV-/Medienquellenprüfungen. Manuelle Abnahme, Provider-Upgrades und natives Rollback wurden nicht separat bestätigt. Tests garantieren keine absolute Sicherheit.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## Installation und Upgrade

- MODX 2: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3: `modx3mcp-1.2.9-pl.transport.zip`

[MODX 2](extras/modx2mcp-1.2.9.de.md) · [MODX 3](extras/modx3mcp-1.2.9.de.md) · [API](API.de.md)

## Danksagung

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — für Sicherheitsprüfungen und technische Lösungen früherer Versionen.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — Autor des ursprünglichen modxMCP, für technische Lösungen einschließlich der Property-Set-Validierung.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — für detaillierte Fehlermeldungen und Vorschläge, die in 1.2.9 berücksichtigt wurden.

## Einladung zum Testen

Vielen Dank für alle Rückmeldungen und Vorschläge. Sie wurden bei der weiteren Planung berücksichtigt. Verbesserungen werden schrittweise umgesetzt. Wir laden die Community zum Testen ein und freuen uns über Fehlermeldungen wie auch positive Erfahrungsberichte.

Änderungen an Sicherheit und Datenverarbeitung können zu Kompatibilitätsproblemen führen. [Fehler melden](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Die vorherige stabile Version 1.2.8 bleibt verfügbar.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8)

Bei Verdacht auf eine Sicherheitslücke nutzen Sie die [vertrauliche GitHub-Meldung](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), nicht den öffentlichen Bug Report.

[Feedback geben](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

Absolute Sicherheit wird nicht versprochen; Ziel sind geringere Risiken und vorhersehbares Verhalten.
