# MODX MCP — KI-gestützte Verwaltung von MODX

[![rumata-estor/modx3-mcp MCP server](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp/badges/score.svg)](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp)

[Offizielles MCP-Register](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest) · [MCPB-Client 1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx3-mcp-1.2.8.mcpb)

MCPB 1.2.8 ist im offiziellen Register verfügbar. Geben Sie bei Verwendung eines HTTP(S)-Proxys in `NO_PROXY` genaue Hostnamen oder IP-Adressen an; die enthaltene Axios-Version verarbeitet CIDR-Ausnahmen nicht zuverlässig. Die Befunde der Abhängigkeitsprüfung wurden für diese Version bewertet; die Prüfung ist nicht ohne Befunde.

**[Fehler melden](docs/COMMUNITY.md#bug-reports) · [Sicherheitslücke melden](SECURITY.md) · [Beta-Tests](docs/BETA-TESTING.md)**

[English](README.md) · [Русский](README.ru.md) · [Español](README.es.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Українська](README.uk.md) · [Қазақша](README.kk.md) · [Nederlands](README.nl.md) · [Polski](README.pl.md)

**MODX MCP 1.2.8 · MODX Revolution 2.8.x / 3.x · 199 / 198**

> Stabile Version: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). Sicherheit und Stabilität, keine neuen Funktionen. [1.2.8](docs/RELEASE-1.2.8.de.md). [Bug Report](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml) · [Feedback](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

## MODX MCP 1.2.8 — Sicherheit und Stabilität

Diese und die nächsten Versionen konzentrieren sich auf Fehlerbehebungen, Sicherheit und Stabilität. Funktionen werden nur bei praktischem Bedarf und unter Berücksichtigung der Wünsche der MODX-Community erweitert.

Diese Version konzentriert sich auf Sicherheit und Stabilität, ohne neue Funktionen einzuführen.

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

MODX MCP verbindet KI-Assistenten über das Model Context Protocol mit einer MODX-Website. Die PHP-Komponente stellt eine authentifizierte HTTP-API bereit; ein lokaler Node.js-Client stellt diese als MCP-Server über stdio zur Verfügung. Ein zusätzlicher Orchestrierungsserver ist nicht erforderlich.


## Für wen ist das Projekt gedacht?

Für MODX-Entwickler, Webagenturen und Administratoren, die Websites kontrolliert mit KI-Werkzeugen verwalten möchten.


## Funktionen und Werkzeuge

- Ressourcen, Vorlagen, Chunks, Snippets, Plugins und TVs durchsuchen, lesen und ändern.
- MODX-Elementkategorien erstellen, umbenennen, verschieben, sicher löschen und Elementen zuweisen.
- Abhängigkeiten und möglicherweise ungenutzten Code im Manager-Graphen untersuchen.
- Systemeinstellungen, Medienquellen, Pakete und ausgewählte Erweiterungen verwalten.
- Änderungen durch Vorbedingungen, Vorschauläufe und Sicherungen absichern.

## Schnellstart

Wählen Sie zuerst das Transportpaket für Ihre MODX-Hauptversion. Für den MCP-Client wird Node.js 18+ benötigt.

- **MODX 2.8.x:** [Transportpaket MODX 2](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx2mcp-1.2.8.transport.zip)
- **MODX 3.x:** [Transportpaket MODX 3](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx3mcp-1.2.8.transport.zip)
- [GitHub v1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS)


Melden Sie sich im MODX-Manager an und installieren Sie das passende ZIP über die Paketverwaltung.

Öffnen Sie „Komponenten → MODX MCP“. Prüfen Sie HTTPS, Zugriffsrechte und das API-Token; eine Neuinstallation ist zunächst deaktiviert.

```json
{
  "mcpServers": {
    "modx": {
      "command": "npx",
      "args": ["-y", "github:rumata-estor/modx3-mcp#v1.2.8"],
      "env": {
        "MODX_MCP_SITE_URL": "https://example.com/assets/components/modxmcp/api.php",
        "MODX_MCP_TOKEN": "YOUR_SITE_PRIVATE_TOKEN"
      }
    }
  }
}
```

Aktivieren Sie `modxmcp.enabled` erst, wenn der Zugang abgesichert ist. Kopieren Sie das Token in den geheimen Bereich der Clientkonfiguration.

## Sicherheit und Vertrauensmodell

**Das API-Token ist ein Administrationsgeheimnis.** Authentifizierte Aufrufe erfolgen über einen MODX-Servicebenutzer mit sudo-Rechten. Ein gültiges Token kann weitreichende Änderungen bis hin zu ausführbarem PHP ermöglichen.

**Wichtig:** Funktionsschalter ersetzen keine serverseitige Autorisierung. Ein direkter HTTP-Client übernimmt auch nicht automatisch die Schutzmaßnahmen des offiziellen Node.js-Clients.

## Dokumentation

[Installation](docs/INSTALL.de.md) · [Sicherheit](docs/SECURITY.de.md) · [Einstellungen](docs/SETTINGS.de.md) · [Funktionen](docs/CAPABILITIES.de.md) · [API](docs/API.de.md)

**Vollständige technische Referenzen:** [API-Parameter (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [Sicherheit (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [Entwicklerdokumentation (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Die ausführlichen englischen Referenztabellen sind maßgeblich.
