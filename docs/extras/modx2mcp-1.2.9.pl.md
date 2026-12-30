# Pakiet dla MODX 2 — MODX MCP 1.2.9

[English](modx2mcp-1.2.9.md) · [Русский](modx2mcp-1.2.9.ru.md) · [Español](modx2mcp-1.2.9.es.md) · [Deutsch](modx2mcp-1.2.9.de.md) · [Français](modx2mcp-1.2.9.fr.md) · [Українська](modx2mcp-1.2.9.uk.md) · [Қазақша](modx2mcp-1.2.9.kk.md) · [Nederlands](modx2mcp-1.2.9.nl.md) · [Polski](modx2mcp-1.2.9.pl.md)

[Instalacja](../INSTALL.pl.md) · [Bezpieczeństwo](../SECURITY.pl.md) · [Ustawienia](../SETTINGS.pl.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.9**

MODX MCP łączy asystentów AI z witrynami MODX za pomocą Model Context Protocol. Komponent PHP udostępnia uwierzytelniane API HTTP, a lokalny klient Node.js przekazuje je aplikacjom obsługującym MCP przez stdio. Osobny serwer orkiestracji nie jest wymagany.

## Pobierz

> Wersja stabilna: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9).

[`modx2mcp-1.2.9-pl.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS).

## Szybki start

1. Zaloguj się do panelu MODX i zainstaluj odpowiedni ZIP przez Menedżer pakietów.
2. Otwórz „Komponenty → MODX MCP”. Sprawdź HTTPS, uprawnienia i token API; nowe instalacje są domyślnie wyłączone.
3. Włącz `modxmcp.enabled` dopiero po zabezpieczeniu dostępu. Zapisz token w prywatnej konfiguracji klienta MCP.

Zainstaluj Node.js 18+ na hoście MCP, przypnij klienta do `github:rumata-estor/modx3-mcp#v1.2.9`, ustaw `MODX_MCP_SITE_URL` na pełny adres HTTPS API i `MODX_MCP_TOKEN` na prywatny token witryny. Uruchom ponownie klienta i sprawdź uwierzytelniony odczyt przed włączeniem zapisu.


## Aktualizacja istniejącej instalacji

Standardowa aktualizacja `modx2mcp` lub `modx3mcp` zachowuje ustawienia i token API. Jeśli MODX 2 nadal ma stary pakiet `modxmcp`, jest to inna tożsamość pakietu: przed odinstalowaniem wykonaj kopię konfiguracji i tokenu.

## Bezpieczeństwo i model zaufania

**Token API jest tajnym kluczem administracyjnym.** Uwierzytelniane żądania działają jako użytkownik usługowy MODX z uprawnieniami sudo. Posiadacz tokenu może zmieniać nawet wykonywalny kod PHP.

**Pełne dokumenty techniczne:** [parametry API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [bezpieczeństwo (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [dla programistów (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Szczegółowe tabele techniczne są obecnie dostępne po angielsku.


## Zmiany

- [#232](https://github.com/rumata-estor/modx3-mcp/issues/232) — Poprawiono obsługę odpowiedzi natywnych procesorów MODX, w tym tablic, zachowując format sukcesu.
- [#233](https://github.com/rumata-estor/modx3-mcp/issues/233) — Rozszerzono pola zasobów: URI, nadpisanie URI, typ treści, daty publikacji i wycofania, atrybuty odnośnika oraz ukrywanie zasobów potomnych w drzewie. Daty są normalizowane, pominięte daty pozostają bez zmian przy aktualizacji częściowej. MODX 2 dodatkowo sprawdza harmonogram zasobu startowego.
- [#234](https://github.com/rumata-estor/modx3-mcp/issues/234) — Automatyczna konwersja na element statyczny zachowuje istniejącą lub jawnie podaną ścieżkę pliku.
- [#236](https://github.com/rumata-estor/modx3-mcp/issues/236) — Tworzenie i aktualizacja plików multimedialnych obsługuje jawne kodowanie Base64 z walidacją; zwykły tekst bez zmian.
- [#238](https://github.com/rumata-estor/modx3-mcp/issues/238) — TV typu image i file bez jawnego źródła korzystają z domyślnego źródła mediów. Jawne źródło ma pierwszeństwo; nieprawidłowe jest odrzucane przed utworzeniem TV.
- [#239](https://github.com/rumata-estor/modx3-mcp/issues/239) — Odczyt i listowanie plików przyjmują source obok id i name.
- [#240](https://github.com/rumata-estor/modx3-mcp/issues/240) — Odczyt ustawienia systemowego wymaga niepustego klucza tekstowego; rozróżnia brak klucza i brak ustawienia.
- [#241](https://github.com/rumata-estor/modx3-mcp/issues/241) — Lista ustawień obsługuje query i paginację limit/start, zachowując format odpowiedzi i maskowanie poufnych wartości.
- [#242](https://github.com/rumata-estor/modx3-mcp/issues/242) — Poprawiono klasyfikację dwóch operacji odczytu ClientConfig w dokumentacji w dziewięciu językach.

[Końcowa macierz pakietów transportowych](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) zakończyła się wynikiem 7/7 na MODX 2.8.10 (PHP 7.4 i 8.2) oraz MODX 3.2.5 (PHP 8.2), obejmując czyste instalacje, aktualizacje, Property Sets, cykl życia kategorii i regresję TV. Środowiska modułowe i zapasowe korzystają ze wspólnej implementacji usuwania kategorii; testy końcowe zakończyły się sukcesem. Testy kandydata potwierdziły zachowanie wszystkich 16 ustawień, w tym tokena API, w pięciu scenariuszach aktualizacji oraz 198 kontroli TV i źródeł mediów. Odbioru ręcznego, aktualizacji przez dostawców i natywnego wycofania nie potwierdzono osobno. Testy nie gwarantują absolutnego bezpieczeństwa.

[Poprawki i stabilność](../RELEASE-1.2.9.pl.md)
