# MODX MCP 1.2.9 — Walidacja

[Końcowa macierz pakietów transportowych](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) zakończyła się wynikiem 7/7 na MODX 2.8.10 (PHP 7.4 i 8.2) oraz MODX 3.2.5 (PHP 8.2), obejmując czyste instalacje, aktualizacje, Property Sets, cykl życia kategorii i regresję TV. Środowiska modułowe i zapasowe korzystają ze wspólnej implementacji usuwania kategorii; testy końcowe zakończyły się sukcesem. Testy kandydata potwierdziły zachowanie wszystkich 16 ustawień, w tym tokena API, w pięciu scenariuszach aktualizacji oraz 198 kontroli TV i źródeł mediów. Odbioru ręcznego, aktualizacji przez dostawców i natywnego wycofania nie potwierdzono osobno. Testy nie gwarantują absolutnego bezpieczeństwa.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## 1.2.8

Wersja stabilna: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). [Property Sets CI 4/4](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952693) · [Regression CI 6/6](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952778). Bezpieczeństwo i stabilność, bez nowych funkcji.


[Końcowa macierz pakietów](https://github.com/rumata-estor/modx3-mcp/actions/runs/47635833802): 7/7 zadań zakończonych powodzeniem na MODX 2.8.9 (PHP 7.4/8.2) i 3.2.4 (PHP 8.2). Zweryfikowano czystą instalację, aktualizacje z 1.2.7 i 1.2.7-pl, zachowanie tokenu oraz natywne wykrywanie pakietu. Poprzednie pakiety zbudowano z tagu, a nie z oryginalnych archiwów dostawców. Odbiór ręczny i natywne wycofanie nie zostały osobno zweryfikowane. Maskowanie zależy od rozpoznanych nazw; niestandardowe źródła mediów i wyścigi systemu plików pozostają niesprawdzone. Testy nie gwarantują absolutnego bezpieczeństwa.


Pełny cykl powiązań produktów w zainstalowanym miniShop2 przetestowano wyłącznie na MODX 2. [CI](https://github.com/rumata-estor/modx3-mcp/actions/runs/47620217407).


## Stabilna wersja 1.2.7 (20 listopada 2026 r.)

[Wydanie](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) · [Pomyślna izolowana macierz CI](https://github.com/rumata-estor/modx3-mcp/actions/runs/44759645674). Oba pakiety sprawdzono na MODX 2.8.9 (PHP 7.4/8.2) oraz MODX 3.2.4 (PHP 8.2), w tym aktualizację z 1.2.3, zachowanie tokena i spójność metadanych CAS. Aktualizacji z 1.2.4 nie sprawdzano oddzielnie. 199 akcji serwera (83 odczytu, 116 zapisu), 198 publicznych narzędzi MCP; pokrycie rejestru nie dowodzi pełnych testów poszczególnych operacji ani współbieżnych zapisów.

## Walidacja historyczna

### 1.2.5 — Weryfikacja kodu źródłowego

Kontrole kodu 1.2.5 obejmują PHP, zgodność z MODX 2/3 i sześć narzędzi modCategory. Pakiety ZIP 1.2.5 nie zostały jeszcze zweryfikowane przez rzeczywistą instalację.

[English](VALIDATION.md) · [Русский](VALIDATION.ru.md) · [Español](VALIDATION.es.md) · [Deutsch](VALIDATION.de.md) · [Français](VALIDATION.fr.md) · [Українська](VALIDATION.uk.md) · [Қазақша](VALIDATION.kk.md) · [Nederlands](VALIDATION.nl.md) · [Polski](VALIDATION.pl.md)

Wszystkie dziewięć leksykonów zweryfikowano przez API MODX na instalacjach 2.8.9-pl i 3.2.4-pl. Wszystkie 16 ustawień, w tym token, zostało zachowanych. Na MODX 3 przeszedł pełny cykl instalacji, ponownej instalacji i usunięcia.

- [CI — version 1.2.4](https://github.com/rumata-estor/modx3-mcp/actions/runs/39596932405)
- [GitHub v1.2.4](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.4)
- [Complete historical test report (English)](VALIDATION.md)

**Pełne dokumenty techniczne:** [parametry API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [bezpieczeństwo (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [dla programistów (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Szczegółowe tabele techniczne są obecnie dostępne po angielsku.
