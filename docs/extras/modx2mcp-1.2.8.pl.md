# Pakiet dla MODX 2 — MODX MCP 1.2.8

[English](modx2mcp-1.2.8.md) · [Русский](modx2mcp-1.2.8.ru.md) · [Español](modx2mcp-1.2.8.es.md) · [Deutsch](modx2mcp-1.2.8.de.md) · [Français](modx2mcp-1.2.8.fr.md) · [Українська](modx2mcp-1.2.8.uk.md) · [Қазақша](modx2mcp-1.2.8.kk.md) · [Nederlands](modx2mcp-1.2.8.nl.md) · [Polski](modx2mcp-1.2.8.pl.md)

[Instalacja](../INSTALL.pl.md) · [Bezpieczeństwo](../SECURITY.pl.md) · [Ustawienia](../SETTINGS.pl.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.8-pl**

MODX MCP łączy asystentów AI z witrynami MODX za pomocą Model Context Protocol. Komponent PHP udostępnia uwierzytelniane API HTTP, a lokalny klient Node.js przekazuje je aplikacjom obsługującym MCP przez stdio. Osobny serwer orkiestracji nie jest wymagany.

## Pobierz

> Wersja 1.2.8 jest przygotowywana; ostatnia opublikowana stabilna wersja to [1.2.7](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7).

## Szybki start

1. Zaloguj się do panelu MODX i zainstaluj odpowiedni ZIP przez Menedżer pakietów.
2. Otwórz „Komponenty → MODX MCP”. Sprawdź HTTPS, uprawnienia i token API; nowe instalacje są domyślnie wyłączone.
3. Włącz `modxmcp.enabled` dopiero po zabezpieczeniu dostępu. Zapisz token w prywatnej konfiguracji klienta MCP.

## Aktualizacja istniejącej instalacji

Standardowa aktualizacja `modx2mcp` lub `modx3mcp` zachowuje ustawienia i token API. Jeśli MODX 2 nadal ma stary pakiet `modxmcp`, jest to inna tożsamość pakietu: przed odinstalowaniem wykonaj kopię konfiguracji i tokenu.

## Bezpieczeństwo i model zaufania

**Token API jest tajnym kluczem administracyjnym.** Uwierzytelniane żądania działają jako użytkownik usługowy MODX z uprawnieniami sudo. Posiadacz tokenu może zmieniać nawet wykonywalny kod PHP.

**Pełne dokumenty techniczne:** [parametry API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [bezpieczeństwo (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [dla programistów (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Szczegółowe tabele techniczne są obecnie dostępne po angielsku.

Wydanie koncentruje się na bezpieczeństwie i stabilności, bez dodawania nowych funkcji.
## Zmiany

- Poprawiono unieważnianie pamięci podręcznej ClientConfig, w tym wartości kontekstowych.
- Zachowano flagi zasobów richtext, searchable i cacheable przy innych zmianach.
- Odświeżanie pamięci podręcznej ustawień odpowiedniego kontekstu.
- Wstępna walidacja wartości kontekstowych ClientConfig.
- Lepsza ochrona poufnych ustawień systemowych.
- Maskowanie wrażliwych wartości w ustawieniach kontekstów i ClientConfig.
- Walidacja identyfikatorów powiązań produktów miniShop2.
- Walidacja ścieżek i nazw plików oraz katalogów źródeł mediów.
- Walidacja Property Sets z zachowaniem poprawnych definicji.

Wszystkie dziewięć poprawek przeszło testy automatyczne i integracyjne na MODX 2 i 3.

Zmiany zabezpieczeń i przetwarzania danych mogą powodować problemy ze zgodnością. [Zgłoś błąd](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Poprzednia stabilna wersja 1.2.7 pozostaje dostępna.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

[1.2.8](../RELEASE-1.2.8.pl.md)
