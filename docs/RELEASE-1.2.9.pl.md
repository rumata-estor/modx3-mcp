# MODX MCP 1.2.9 — Poprawki i stabilność

To i najbliższe wydania będą poświęcone poprawkom błędów, bezpieczeństwu i stabilności. Funkcjonalność będzie rozszerzana tylko w razie praktycznej potrzeby, z uwzględnieniem próśb społeczności MODX.

Dziewięć poprawek dotyczy zasobów, TV, elementów statycznych, plików multimedialnych, ustawień systemowych i dokumentacji ClientConfig. Nie dodano nowych narzędzi; rozszerzono parametry istniejących operacji.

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

## Walidacja

[Końcowa macierz pakietów transportowych](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) zakończyła się wynikiem 7/7 na MODX 2.8.10 (PHP 7.4 i 8.2) oraz MODX 3.2.5 (PHP 8.2), obejmując czyste instalacje, aktualizacje, Property Sets, cykl życia kategorii i regresję TV. Środowiska modułowe i zapasowe korzystają ze wspólnej implementacji usuwania kategorii; testy końcowe zakończyły się sukcesem. Testy kandydata potwierdziły zachowanie wszystkich 16 ustawień, w tym tokena API, w pięciu scenariuszach aktualizacji oraz 198 kontroli TV i źródeł mediów. Odbioru ręcznego, aktualizacji przez dostawców i natywnego wycofania nie potwierdzono osobno. Testy nie gwarantują absolutnego bezpieczeństwa.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## Instalacja i aktualizacja

- MODX 2: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3: `modx3mcp-1.2.9-pl.transport.zip`

[MODX 2](extras/modx2mcp-1.2.9.pl.md) · [MODX 3](extras/modx3mcp-1.2.9.pl.md) · [API](API.pl.md)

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
