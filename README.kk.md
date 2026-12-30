# MODX MCP 1.2.9 — MODX сайтын ЖИ көмегімен басқару

[![rumata-estor/modx3-mcp MCP server](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp/badges/score.svg)](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp)

[Ресми MCP тізілімі](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest) · [MCPB клиенті](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3-mcp-1.2.9.mcpb)

Шығарылымдағы MCPB 1.2.9 клиентін пайдаланыңыз. HTTP(S) проксиі үшін `NO_PROXY` ішінде нақты хост атауларын немесе IP мекенжайларын көрсетіңіз; Axios CIDR ерекшеліктерін сенімді өңдемейді. Тәуелділіктер аудитінде ескертулер бар; тізілімге тіркелу қауіпсіздік сертификаты емес.

**[Қате туралы хабарлау](docs/COMMUNITY.md#bug-reports) · [Осалдық туралы хабарлау](SECURITY.md) · [Бета-тестілеу](docs/BETA-TESTING.md)**

[English](README.md) · [Русский](README.ru.md) · [Español](README.es.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Українська](README.uk.md) · [Қазақша](README.kk.md) · [Nederlands](README.nl.md) · [Polski](README.pl.md)

**MODX MCP 1.2.9 · MODX Revolution 2.8.x / 3.x · 199 / 198**

> Тұрақты шығарылым: [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9). [Шығарылым сипаттамасы](docs/RELEASE-1.2.9.kk.md).

## MODX MCP 1.2.9 — Қателерді түзету және тұрақтылық

Осы және алдағы бірнеше шығарылым қателерді түзетуге, қауіпсіздік пен тұрақтылықты арттыруға бағытталады. Функционал тек практикалық қажеттілікке қарай, MODX қауымдастығының сұраныстарын ескере отырып кеңейтіледі.

Тоғыз түзету ресурстарға, TV өрістеріне, статикалық элементтерге, медиафайлдарға, жүйелік баптауларға және ClientConfig құжаттамасына қатысты. Жаңа құралдар қосылған жоқ; қолданыстағы операциялардың параметрлері кеңейтілді.

1.2.8 нұсқасынан жаңартудың бес сценарийінде API токенімен қоса барлық 16 баптау сақталды. [Шығарылым сипаттамасы](docs/RELEASE-1.2.9.kk.md).


## Алғыс

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — алдыңғы шығарылымдардағы қауіпсіздік аудиті мен техникалық шешімдер үшін.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — түпнұсқа modxMCP авторына, техникалық шешімдері, соның ішінде Property Sets тексеру тәсілі үшін.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — 1.2.9 нұсқасында ескерілген қателер туралы егжей-тегжейлі хабарлары мен ұсыныстары үшін.

## Сынаққа шақыру

Барлық пікірлер мен ұсыныстар үшін алғыс айтамыз. Олар даму жоспарында ескерілді. Жақсартулар біртіндеп енгізіледі. Қауымдастықты сынаққа шақырамыз; қателер туралы хабарлар мен сәтті қолдану тәжірибесі туралы пікірлерді күтеміз.

Қауіпсіздік пен деректерді өңдеу өзгерістері үйлесімділік мәселелерін тудыруы мүмкін. [Қате туралы хабарлау](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Алдыңғы тұрақты 1.2.8 нұсқасы қолжетімді.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8)

Осалдыққа күдік болса, жария қате есебін емес, [GitHub құпия хабарлау нысанын](https://github.com/rumata-estor/modx3-mcp/security/advisories/new) пайдаланыңыз.

[Пікір қалдыру](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

Абсолютті қауіпсіздікке уәде бермейміз; мақсат — тәуекелдерді азайту және болжамды жұмыс.

MODX MCP ЖИ көмекшілерін Model Context Protocol арқылы MODX сайтына қосады. PHP компоненті токенмен қорғалған HTTP API ұсынады, ал жергілікті Node.js клиенті оны stdio арқылы MCP сервері ретінде қолжетімді етеді. Қосымша оркестрация сервері қажет емес.


## Бұл жоба кімге арналған?

MODX әзірлеушілеріне, веб-студияларға және сайттарын ЖИ арқылы бақылаумен басқарғысы келетін әкімшілерге арналған.


## Мүмкіндіктер мен құралдар

- Ресурстарды, үлгілерді, чанктарды, сниппеттерді, плагиндер мен TV өрістерін іздеу, оқу және өзгерту.
- MODX элемент санаттарын жасау, қайта атау, жылжыту, қауіпсіз жою және элементтерге тағайындау.
- Тәуелділіктер графынан байланыстарды, жарамсыз сілтемелерді және пайдаланылмайтын кодты зерттеу.
- Жүйелік баптаулармен, медиа көздерімен, пакеттермен және қолдау көрсетілетін қосымшалармен жұмыс істеу.
- Өзгерістерді алдын ала шарттар, сынақ режимі және резервтік көшірмелер арқылы қорғау.

## Жылдам бастау

MODX негізгі нұсқасына сәйкес көлік пакетін таңдаңыз. MCP клиентіне Node.js 18 немесе жаңарақ нұсқа қажет.

- **MODX 2.8.x:** [MODX 2 пакеті](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip)
- **MODX 3.x:** [MODX 3 пакеті](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx3mcp-1.2.9-pl.transport.zip)
- [GitHub v1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS)


MODX басқару панеліне кіріп, сәйкес ZIP файлын пакеттер менеджері арқылы орнатыңыз.

«Компоненттер → MODX MCP» бөлімін ашыңыз. HTTPS, рұқсаттар мен API токенін тексеріңіз; жаңа орнатылымда компонент әдепкіде өшірулі.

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

Қатынау қорғалғаннан кейін ғана `modxmcp.enabled` мәнін қосыңыз. Токенді MCP клиентінің құпия конфигурациясында сақтаңыз.

## Қауіпсіздік және сенім моделі

**API токені — әкімшілік құпия дерек.** Расталған сұраулар sudo құқығы бар MODX қызметтік пайдаланушысы арқылы орындалады. Жарамды токен PHP кодын қоса, сайттың маңызды бөліктерін өзгертуге мүмкіндік беруі мүмкін.

**Маңызды:** құрал топтарын өшіру серверлік рұқсаттарды алмастырмайды. Тікелей HTTP клиенттері стандартты Node.js клиентінің қауіпсіздік шараларын автоматты қолданбайды.

## Құжаттама

[Орнату](docs/INSTALL.kk.md) · [Қауіпсіздік](docs/SECURITY.kk.md) · [Баптаулар](docs/SETTINGS.kk.md) · [Мүмкіндіктер](docs/CAPABILITIES.kk.md) · [API](docs/API.kk.md)

**Толық техникалық анықтамалар:** [API параметрлері (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [қауіпсіздік (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [әзірлеуші құжаттамасы (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Техникалық кестелердің толық нұсқасы әзірге ағылшын тілінде.

### Автор және жоба тарихы

**[Alexander Palochkin](https://github.com/rumata-estor)** — MODX MCP жобасының негізін қалаушы, авторы және сүйемелдеушісі.

Жоба бастапқыда modxMCP компонентіне негізделген, оның авторы [dampilov94](https://github.com/dampilov94).

Лицензия: [MIT](LICENSE).
