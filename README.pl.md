# MODX MCP 1.2.9 — zarządzanie MODX z pomocą AI

[![rumata-estor/modx3-mcp MCP server](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp/badges/score.svg)](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp)

[Oficjalny rejestr MCP](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest) · [Klient MCPB 1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3-mcp-1.2.9.mcpb)

Użyj klienta MCPB 1.2.9 z wydania. W przypadku proxy HTTP(S) podaj dokładne hosty lub adresy IP w `NO_PROXY`; Axios nie obsługuje niezawodnie wykluczeń CIDR. Audyt zależności zawiera ostrzeżenia; rejestracja nie stanowi certyfikacji bezpieczeństwa.

**[Zgłoś błąd](docs/COMMUNITY.md#bug-reports) · [Zgłoś podatność](SECURITY.md) · [Testy beta](docs/BETA-TESTING.md)**

[English](README.md) · [Русский](README.ru.md) · [Español](README.es.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Українська](README.uk.md) · [Қазақша](README.kk.md) · [Nederlands](README.nl.md) · [Polski](README.pl.md)

**MODX MCP 1.2.9 · MODX Revolution 2.8.x / 3.x · 199 / 198**

> Wersja stabilna: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9). [Informacje o wydaniu](docs/RELEASE-1.2.9.pl.md).

## MODX MCP 1.2.9 — Poprawki i stabilność

To i najbliższe wydania będą poświęcone poprawkom błędów, bezpieczeństwu i stabilności. Funkcjonalność będzie rozszerzana tylko w razie praktycznej potrzeby, z uwzględnieniem próśb społeczności MODX.

Dziewięć poprawek dotyczy zasobów, TV, elementów statycznych, plików multimedialnych, ustawień systemowych i dokumentacji ClientConfig. Nie dodano nowych narzędzi; rozszerzono parametry istniejących operacji.

W pięciu scenariuszach aktualizacji z 1.2.8 zachowano wszystkie 16 ustawień, w tym token API. [Informacje o wydaniu](docs/RELEASE-1.2.9.pl.md).


## Podziękowania

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — za audyty bezpieczeństwa i rozwiązania techniczne wcześniejszych wydań.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — autorowi oryginalnego modxMCP, za rozwiązania techniczne, w tym podejście do walidacji Property Sets.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — za szczegółowe zgłoszenia błędów i propozycje uwzględnione w 1.2.9.

## Zaproszenie do testowania

Dziękujemy za wszystkie uwagi i propozycje, które uwzględniliśmy w planach rozwoju. Ulepszenia będziemy wdrażać stopniowo. Zapraszamy społeczność do testów; czekamy zarówno na zgłoszenia błędów, jak i pozytywne doświadczenia.

Zmiany zabezpieczeń i przetwarzania danych mogą powodować problemy ze zgodnością. [Zgłoś błąd](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Poprzednia stabilna wersja 1.2.8 pozostaje dostępna.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8)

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

- **MODX 2.8.x:** [Pakiet dla MODX 2](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip)
- **MODX 3.x:** [Pakiet dla MODX 3](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3mcp-1.2.9-pl.transport.zip)
- [GitHub v1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS)


Zaloguj się do panelu MODX i zainstaluj odpowiedni ZIP przez Menedżer pakietów.

Otwórz „Komponenty → MODX MCP”. Sprawdź HTTPS, uprawnienia i token API; nowe instalacje są domyślnie wyłączone.

```json
{
  "mcpServers": {
    "modx": {
      "command": "npx",
      "args": ["-y", "github:rumata-estor/modx3-mcp#v1.2.9"],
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

### Autor i historia projektu

**[Alexander Palochkin](https://github.com/rumata-estor)** — autor i opiekun obecnego projektu MODX MCP.

Projekt pierwotnie oparty na modxMCP autorstwa [dampilov94](https://github.com/dampilov94).

Licencja: [MIT](LICENSE).
