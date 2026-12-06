# MODX MCP — zarządzanie MODX z pomocą AI

[![rumata-estor/modx3-mcp MCP server](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp/badges/score.svg)](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp)

[Oficjalny rejestr MCP](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest) · [Klient MCPB 1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx3-mcp-1.2.8.mcpb)

MCPB 1.2.8 jest dostępny w oficjalnym rejestrze. Jeśli używasz proxy HTTP(S), wpisz w `NO_PROXY` dokładne nazwy hostów lub adresy IP; dołączona wersja Axios nie obsługuje niezawodnie wykluczeń CIDR. Wyniki audytu zależności przeanalizowano dla tego wydania; audyt nadal zawiera ostrzeżenia.

**[Zgłoś błąd](docs/COMMUNITY.md#bug-reports) · [Zgłoś podatność](SECURITY.md) · [Testy beta](docs/BETA-TESTING.md)**

[English](README.md) · [Русский](README.ru.md) · [Español](README.es.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Українська](README.uk.md) · [Қазақша](README.kk.md) · [Nederlands](README.nl.md) · [Polski](README.pl.md)

**MODX MCP 1.2.8 · MODX Revolution 2.8.x / 3.x · 199 / 198**

> Wersja stabilna: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). Bezpieczeństwo i stabilność, bez nowych funkcji. [1.2.8](docs/RELEASE-1.2.8.pl.md). [Bug Report](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml) · [Feedback](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

## MODX MCP 1.2.8 — Bezpieczeństwo i stabilność

To i najbliższe wydania będą poświęcone poprawkom błędów, bezpieczeństwu i stabilności. Funkcjonalność będzie rozszerzana tylko w razie praktycznej potrzeby, z uwzględnieniem próśb społeczności MODX.

Wydanie koncentruje się na bezpieczeństwie i stabilności, bez dodawania nowych funkcji.

## Podziękowania

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — za audyt bezpieczeństwa, wykryte problemy i rozwiązania częściowo uwzględnione w wydaniu.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — autorowi oryginalnego modxMCP, za rozwiązania techniczne, w tym podejście do walidacji Property Sets.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — za merytoryczne propozycje dotyczące architektury i rozwoju projektu.

## Zaproszenie do testowania

Dziękujemy za wszystkie uwagi i propozycje, które uwzględniliśmy w planach rozwoju. Ulepszenia będziemy wdrażać stopniowo. Zapraszamy społeczność do testów; czekamy zarówno na zgłoszenia błędów, jak i pozytywne doświadczenia.

Zmiany zabezpieczeń i przetwarzania danych mogą powodować problemy ze zgodnością. [Zgłoś błąd](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Poprzednia stabilna wersja 1.2.7 pozostaje dostępna.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

W razie podejrzenia luki skorzystaj z [poufnego formularza GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), a nie z publicznego zgłoszenia błędu.

[Przekaż opinię](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

Nie obiecujemy absolutnego bezpieczeństwa; celem jest ograniczenie ryzyka i przewidywalne działanie.

MODX MCP łączy asystentów AI z witrynami MODX za pomocą Model Context Protocol. Komponent PHP udostępnia uwierzytelniane API HTTP, a lokalny klient Node.js przekazuje je aplikacjom obsługującym MCP przez stdio. Osobny serwer orkiestracji nie jest wymagany.


## Dla kogo jest ten projekt?

Dla programistów MODX, agencji internetowych i administratorów, którzy chcą bezpiecznie zarządzać witrynami z pomocą AI.

## Możliwości i narzędzia

- Wyszukiwanie, odczytywanie i edytowanie zasobów, szablonów, chunków, snippetów, pluginów i TV.
- Zarządzać kategoriami elementów MODX: tworzyć, zmieniać nazwy, przenosić, bezpiecznie usuwać i przypisywać.
- Analizowanie zależności, uszkodzonych odwołań oraz potencjalnie nieużywanego kodu w grafie.
- Obsługa ustawień systemowych, źródeł mediów, pakietów i wspieranych dodatków.
- Zabezpieczanie zmian przez warunki wstępne, podgląd i kopie zapasowe.

## Szybki start

Wybierz pakiet transportowy zgodny z główną wersją MODX. Klient MCP wymaga Node.js 18 lub nowszego.

- **MODX 2.8.x:** [Pakiet dla MODX 2](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx2mcp-1.2.8.transport.zip)
- **MODX 3.x:** [Pakiet dla MODX 3](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx3mcp-1.2.8.transport.zip)
- [GitHub v1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS)


Zaloguj się do panelu MODX i zainstaluj odpowiedni ZIP przez Menedżer pakietów.

Otwórz „Komponenty → MODX MCP”. Sprawdź HTTPS, uprawnienia i token API; nowe instalacje są domyślnie wyłączone.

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

Włącz `modxmcp.enabled` dopiero po zabezpieczeniu dostępu. Zapisz token w prywatnej konfiguracji klienta MCP.

## Bezpieczeństwo i model zaufania

**Token API jest tajnym kluczem administracyjnym.** Uwierzytelniane żądania działają jako użytkownik usługowy MODX z uprawnieniami sudo. Posiadacz tokenu może zmieniać nawet wykonywalny kod PHP.

**Ważne:** wyłączenie grup funkcji nie zastępuje autoryzacji po stronie serwera. Bezpośredni klient HTTP nie dziedziczy automatycznie zabezpieczeń oficjalnego klienta Node.js.

## Dokumentacja

[Instalacja](docs/INSTALL.pl.md) · [Bezpieczeństwo](docs/SECURITY.pl.md) · [Ustawienia](docs/SETTINGS.pl.md) · [Możliwości](docs/CAPABILITIES.pl.md) · [API](docs/API.pl.md)

**Pełne dokumenty techniczne:** [parametry API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [bezpieczeństwo (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [dla programistów (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Szczegółowe tabele techniczne są obecnie dostępne po angielsku.
