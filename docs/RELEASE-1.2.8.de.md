# MODX MCP 1.2.8 — Sicherheit und Stabilität

Diese und die nächsten Versionen konzentrieren sich auf Fehlerbehebungen, Sicherheit und Stabilität. Funktionen werden nur bei praktischem Bedarf und unter Berücksichtigung der Wünsche der MODX-Community erweitert.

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

Alle neun Korrekturen haben automatisierte Tests und Integrationstests auf MODX 2 und 3 bestanden. Der vollständige Lebenszyklus der Produktbeziehungen mit installiertem miniShop2 wurde nur auf MODX 2 getestet.

## Danksagung

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — für Sicherheitsprüfung, Befunde und Lösungsvorschläge, die teilweise in diese Version eingeflossen sind.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — Autor des ursprünglichen modxMCP, für technische Lösungen einschließlich der Property-Set-Validierung.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — für fundierte Vorschläge zur Architektur und Weiterentwicklung.

## Einladung zum Testen

Vielen Dank für alle Rückmeldungen und Vorschläge. Sie wurden bei der weiteren Planung berücksichtigt. Verbesserungen werden schrittweise umgesetzt. Wir laden die Community zum Testen ein und freuen uns über Fehlermeldungen wie auch positive Erfahrungsberichte.

Änderungen an Sicherheit und Datenverarbeitung können zu Kompatibilitätsproblemen führen. [Fehler melden](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Die vorherige stabile Version 1.2.7 bleibt verfügbar.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

Bei Verdacht auf eine Sicherheitslücke nutzen Sie die [vertrauliche GitHub-Meldung](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), nicht den öffentlichen Bug Report.

[Feedback geben](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

Absolute Sicherheit wird nicht versprochen; Ziel sind geringere Risiken und vorhersehbares Verhalten.
