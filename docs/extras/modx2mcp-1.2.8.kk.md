# MODX 2 пакеті — MODX MCP 1.2.8

[English](modx2mcp-1.2.8.md) · [Русский](modx2mcp-1.2.8.ru.md) · [Español](modx2mcp-1.2.8.es.md) · [Deutsch](modx2mcp-1.2.8.de.md) · [Français](modx2mcp-1.2.8.fr.md) · [Українська](modx2mcp-1.2.8.uk.md) · [Қазақша](modx2mcp-1.2.8.kk.md) · [Nederlands](modx2mcp-1.2.8.nl.md) · [Polski](modx2mcp-1.2.8.pl.md)

[Орнату](../INSTALL.kk.md) · [Қауіпсіздік](../SECURITY.kk.md) · [Баптаулар](../SETTINGS.kk.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.8**

MODX MCP ЖИ көмекшілерін Model Context Protocol арқылы MODX сайтына қосады. PHP компоненті токенмен қорғалған HTTP API ұсынады, ал жергілікті Node.js клиенті оны stdio арқылы MCP сервері ретінде қолжетімді етеді. Қосымша оркестрация сервері қажет емес.

## Жүктеп алу

> Тұрақты шығарылым: [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8).

[`modx2mcp-1.2.8.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx2mcp-1.2.8.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS).

## Жылдам бастау

1. MODX басқару панеліне кіріп, сәйкес ZIP файлын пакеттер менеджері арқылы орнатыңыз.
2. «Компоненттер → MODX MCP» бөлімін ашыңыз. HTTPS, рұқсаттар мен API токенін тексеріңіз; жаңа орнатылымда компонент әдепкіде өшірулі.
3. Қатынау қорғалғаннан кейін ғана `modxmcp.enabled` мәнін қосыңыз. Токенді MCP клиентінің құпия конфигурациясында сақтаңыз.

MCP хостына Node.js 18+ орнатыңыз, клиентті `github:rumata-estor/modx3-mcp#v1.2.8` тегіне бекітіңіз, `MODX_MCP_SITE_URL` мәніне толық HTTPS API мекенжайын, `MODX_MCP_TOKEN` мәніне сайттың құпия токенін енгізіңіз. Клиентті қайта іске қосып, жазуға рұқсат бермес бұрын авторизацияланған оқуды тексеріңіз.


## Бар орнатылымды жаңарту

`modx2mcp` және `modx3mcp` пакеттерінің қалыпты жаңаруы баптаулар мен токенді сақтайды. MODX 2 сайтында бұрынғы `modxmcp` пакеті болса, ол басқа пакет идентификаторы: жоймас бұрын баптаулар мен токеннің сақтық көшірмесін жасаңыз.

## Қауіпсіздік және сенім моделі

**API токені — әкімшілік құпия дерек.** Расталған сұраулар sudo құқығы бар MODX қызметтік пайдаланушысы арқылы орындалады. Жарамды токен PHP кодын қоса, сайттың маңызды бөліктерін өзгертуге мүмкіндік беруі мүмкін.

**Толық техникалық анықтамалар:** [API параметрлері (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [қауіпсіздік (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [әзірлеуші құжаттамасы (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Техникалық кестелердің толық нұсқасы әзірге ағылшын тілінде.

Бұл шығарылым қауіпсіздік пен тұрақтылыққа арналған. Жаңа мүмкіндіктер қосылмаған.
## Өзгерістер

- ClientConfig кэші, соның ішінде контекстік мәндер, дұрыс жаңартылады.
- Басқа өрістер өзгергенде ресурстың richtext, searchable, cacheable жалаушалары сақталады.
- Өзгертілген контекст баптауларының кэші жаңартылады.
- ClientConfig контекстік мәндері сақтауға дейін тексеріледі.
- Құпия жүйелік баптаулардың қорғанысы күшейтілді.
- Контекстік баптаулар мен ClientConfig құпия мәндерін бүркемелеу кеңейтілді.
- miniShop2 тауар байланыстарының идентификаторлары тексеріледі.
- Медиа көздеріндегі файлдар мен қалталардың жолдары және атаулары тексеріледі.
- Property Sets дұрыс анықтамаларды өзгертпей тексеріледі.

Тоғыз түзету де MODX 2 және 3 жүйелерінде автоматтандырылған және интеграциялық сынақтардан өтті. Орнатылған miniShop2 жүйесіндегі тауар байланыстарының толық циклі тек MODX 2 жүйесінде тексерілді.

Қауіпсіздік пен деректерді өңдеу өзгерістері үйлесімділік мәселелерін тудыруы мүмкін. [Қате туралы хабарлау](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [Алдыңғы тұрақты 1.2.7 нұсқасы қолжетімді.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

[1.2.8](../RELEASE-1.2.8.kk.md)

Осалдыққа күдік болса, жария қате есебін емес, [GitHub құпия хабарлау нысанын](https://github.com/rumata-estor/modx3-mcp/security/advisories/new) пайдаланыңыз.

[Пікір қалдыру](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).
