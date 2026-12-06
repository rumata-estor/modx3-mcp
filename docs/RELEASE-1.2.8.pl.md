# MODX MCP 1.2.8 — Bezpieczeństwo i stabilność

To i najbliższe wydania będą poświęcone poprawkom błędów, bezpieczeństwu i stabilności. Funkcjonalność będzie rozszerzana tylko w razie praktycznej potrzeby, z uwzględnieniem próśb społeczności MODX.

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

Wszystkie dziewięć poprawek przeszło testy automatyczne i integracyjne na MODX 2 i 3. Pełny cykl powiązań produktów w zainstalowanym miniShop2 przetestowano wyłącznie na MODX 2.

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
