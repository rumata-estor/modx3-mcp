# MODX MCP 1.2.9 — Тексеру

[Тасымалдау пакеттерінің қорытынды сынақтары](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219): MODX 2.8.10 (PHP 7.4 және 8.2) және MODX 3.2.5 (PHP 8.2) жүйелерінде 7/7 тапсырма сәтті аяқталды. Таза орнату, жаңарту, Property Sets, санаттардың өмірлік циклі және TV регрессиясы тексерілді. Модульдік және резервтік орындау орталары санаттарды жоюдың ортақ іске асырылуын пайдаланады; қорытынды сынақтар сәтті өтті. Кандидат сынақтары бес жаңарту сценарийінде API токенімен қоса барлық 16 баптаудың сақталуын және TV мен медиа көздері бойынша 198 тексеруді растады. Қолмен қабылдау, провайдер арқылы жаңарту және штаттық кері қайтару бөлек расталмаған. Сынақтар абсолютті қауіпсіздікке кепілдік бермейді.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## 1.2.8

Тұрақты шығарылым: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). [Property Sets CI 4/4](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952693) · [Regression CI 6/6](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952778). Қауіпсіздік пен тұрақтылық, жаңа мүмкіндіктер қосылмаған.


[Пакеттердің соңғы сынақ матрицасы](https://github.com/rumata-estor/modx3-mcp/actions/runs/47635833802): MODX 2.8.9 (PHP 7.4/8.2) және 3.2.4 (PHP 8.2) жүйелерінде 7/7 тапсырма өтті. Таза орнату, 1.2.7 және 1.2.7-pl нұсқаларынан жаңарту, токеннің сақталуы және пакеттің штаттық анықталуы тексерілді. Алдыңғы пакеттер провайдерлердің түпнұсқа архивтерінен емес, тегтен жиналды. Қолмен қабылдау мен штаттық кері қайтару бөлек тексерілген жоқ. Бүркемелеу танылған атауларға тәуелді; арнайы медиа көздері мен файлдық жүйедегі жарысу жағдайлары тексерілмеген. Сынақтар абсолютті қауіпсіздікке кепілдік бермейді.


Орнатылған miniShop2 жүйесіндегі тауар байланыстарының толық циклі тек MODX 2 жүйесінде тексерілді. [CI](https://github.com/rumata-estor/modx3-mcp/actions/runs/47620217407).


## 1.2.7 тұрақты нұсқасы (2026 жылғы 20 қараша)

[Релиз](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) · [Сәтті оқшауланған CI матрицасы](https://github.com/rumata-estor/modx3-mcp/actions/runs/44759645674). Екі пакет MODX 2.8.9 (PHP 7.4/8.2) және MODX 3.2.4 (PHP 8.2) жүйелерінде тексерілді: 1.2.3 нұсқасынан жаңарту, токеннің сақталуы және CAS метадеректерінің сәйкестігі. 1.2.4 нұсқасынан жаңарту бөлек тексерілмеді. 199 серверлік әрекет (83 оқу, 116 өзгерту), 198 ашық MCP құралы; тізілімнің қамтылуы әр әрекеттің немесе қатар орындалатын жазулардың толық тексерілгенін білдірмейді.

## Бұрынғы тексерулер

### 1.2.5 — Бастапқы кодты тексеру

1.2.5 кодының тексерулері PHP, MODX 2/3 үйлесімділігі және алты modCategory құралын қамтиды. 1.2.5 transport ZIP пакеттері нақты орнатумен әлі расталмаған.

[English](VALIDATION.md) · [Русский](VALIDATION.ru.md) · [Español](VALIDATION.es.md) · [Deutsch](VALIDATION.de.md) · [Français](VALIDATION.fr.md) · [Українська](VALIDATION.uk.md) · [Қазақша](VALIDATION.kk.md) · [Nederlands](VALIDATION.nl.md) · [Polski](VALIDATION.pl.md)

Тоғыз лексиконның барлығы MODX 2.8.9-pl және 3.2.4-pl жүйелерінде MODX API арқылы тексерілді. Токенді қоса алғанда барлық 16 баптау сақталды. MODX 3 үшін орнату, қайта орнату және жою сынақтарының толық циклі өтті.

- [CI — version 1.2.4](https://github.com/rumata-estor/modx3-mcp/actions/runs/39596932405)
- [GitHub v1.2.4](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.4)
- [Complete historical test report (English)](VALIDATION.md)

**Толық техникалық анықтамалар:** [API параметрлері (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [қауіпсіздік (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [әзірлеуші құжаттамасы (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Техникалық кестелердің толық нұсқасы әзірге ағылшын тілінде.
