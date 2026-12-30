# MODX MCP 1.2.9 — Validierung

Die [abschließende Transportpaket-Matrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) bestand 7/7 Aufgaben auf MODX 2.8.10 (PHP 7.4 und 8.2) und MODX 3.2.5 (PHP 8.2), einschließlich Neuinstallation, Upgrade, Property Sets, Kategorie-Lebenszyklus und TV-Regression. Die modulare und die Fallback-Laufzeit verwenden beim Löschen von Kategorien eine gemeinsame Implementierung; die abschließenden Tests waren erfolgreich. Kandidatentests bestätigten den Erhalt aller 16 Einstellungen einschließlich API-Token in fünf Upgrade-Szenarien sowie 198 TV-/Medienquellenprüfungen. Manuelle Abnahme, Provider-Upgrades und natives Rollback wurden nicht separat bestätigt. Tests garantieren keine absolute Sicherheit.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## 1.2.8

Stabile Version: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). [Property Sets CI 4/4](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952693) · [Regression CI 6/6](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952778). Sicherheit und Stabilität, keine neuen Funktionen.


[Abschließende Paketmatrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/47635833802): 7/7 Aufgaben auf MODX 2.8.9 (PHP 7.4/8.2) und 3.2.4 (PHP 8.2) bestanden. Neuinstallation, Upgrade von 1.2.7 und 1.2.7-pl, Token-Erhalt und native Paketerkennung wurden geprüft. Die Vorgängerpakete wurden aus dem Tag gebaut, nicht aus Originalarchiven der Anbieter. Manuelle Abnahme und natives Rollback wurden nicht separat geprüft. Die Maskierung hängt von erkannten Einstellungsnamen ab; benutzerdefinierte Medienquellen und Dateisystem-Rennen bleiben ungeprüft. Die Tests garantieren keine absolute Sicherheit.


Der vollständige Lebenszyklus der Produktbeziehungen mit installiertem miniShop2 wurde nur auf MODX 2 getestet. [CI](https://github.com/rumata-estor/modx3-mcp/actions/runs/47620217407).


## Stabile Version 1.2.7 (20. November 2026)

[Release](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) · [Erfolgreiche isolierte CI-Matrix](https://github.com/rumata-estor/modx3-mcp/actions/runs/44759645674). Beide Pakete wurden auf MODX 2.8.9 (PHP 7.4/8.2) und MODX 3.2.4 (PHP 8.2) geprüft, einschließlich Upgrade von 1.2.3, Token-Erhalt und konsistenter CAS-Metadaten. Das Upgrade von 1.2.4 wurde nicht separat geprüft. 199 Serveraktionen (83 lesend, 116 schreibend), 198 öffentliche MCP-Werkzeuge; Registry-Abdeckung ist kein Nachweis vollständiger Einzel- oder Konkurrenztests.

## Historische Validierung

### 1.2.5 — Quellcode-Validierung

Die Quellcodeprüfungen für 1.2.5 umfassen PHP, MODX-2/3-Kompatibilität und sechs modCategory-Werkzeuge. Eine Installation der 1.2.5-Transport-ZIPs wurde noch nicht verifiziert.

[English](VALIDATION.md) · [Русский](VALIDATION.ru.md) · [Español](VALIDATION.es.md) · [Deutsch](VALIDATION.de.md) · [Français](VALIDATION.fr.md) · [Українська](VALIDATION.uk.md) · [Қазақша](VALIDATION.kk.md) · [Nederlands](VALIDATION.nl.md) · [Polski](VALIDATION.pl.md)

Alle neun Lexika wurden auf MODX 2.8.9-pl und 3.2.4-pl über die MODX-Lexikon-API geprüft. Die 16 Systemeinstellungen einschließlich Token blieben beim Upgrade unverändert. Die vollständige Installation, Neuinstallation und Deinstallation wurden auf MODX 3 getestet.

- [CI — version 1.2.4](https://github.com/rumata-estor/modx3-mcp/actions/runs/39596932405)
- [GitHub v1.2.4](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.4)
- [Complete historical test report (English)](VALIDATION.md)

**Vollständige technische Referenzen:** [API-Parameter (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [Sicherheit (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [Entwicklerdokumentation (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Die ausführlichen englischen Referenztabellen sind maßgeblich.
