// MODX MCP SOURCE / ИСХОДНИК MODX MCP
// RU: Понятное сообщение и консервативный результат операции во всех MCP-клиентах.
// EN: Client-side diagnostics for old/new PHP servers and transport failures.
"use strict";
const crypto = require("crypto");

const SAFE_CODES = new Set([
  "AUTH_DENIED", "CAS_REQUIRED", "STALE_STATE", "MANUAL_REVIEW_REQUIRED", "MUTATION_OUTCOME_UNCERTAIN",
  "CAS_SNAPSHOT_INVALID", "CAS_SELECTOR_INVALID", "CAS_TARGET_INCOMPLETE", "CAS_LOCK_UNAVAILABLE",
  "CAS_RUNTIME_REQUIRED", "INVALID_INPUT", "NOT_FOUND", "OPERATION_JOURNAL_DENIED", "OPERATION_JOURNAL_UNAVAILABLE", "OPERATION_REPLAY_BLOCKED", "CAPABILITY_DISABLED", "SERVICE_USER_INVALID", "OPTIONAL_ADDON_UNAVAILABLE",
  "SECURE_STATIC_IO_UNAVAILABLE", "STATIC_READ_FAILED", "ACL_INDEX_REQUIRED",
  "PROJECT_BUSY", "BACKUP_FAILED", "HTTPS_REQUIRED", "METHOD_NOT_ALLOWED",
  "MCP_DISABLED", "IP_NOT_ALLOWED", "UNAUTHORIZED", "PAYLOAD_TOO_LARGE",
  "INVALID_REQUEST", "VALIDATION_ERROR", "TV_RENDERING_DISABLED", "INTERNAL_ERROR", "OPERATION_REFUSED", "CONNECTION_FAILED",
  "CLIENT_OPERATION_FAILED", "CLIENT_CONFIG_INVALID", "SAFETY_CONFIRMATION_REQUIRED",
]);
const ALLOWED_OUTCOMES = new Set([
  "not_applied", "rolled_back", "partial", "unknown", "completed",
]);
const ALLOWED_RETRY = new Set([
  "none", "after_authorization", "after_refresh", "after_review",
  "after_admin_check", "after_client_fix", "verify_before_retry",
]);
const FALLBACK = {
  AUTH_DENIED: ["Операция отклонена проверкой доступа.",
    "Не удалось подтвердить разрешение на действие.",
    "Обратитесь к администратору для проверки прав.", "not_applied", "after_authorization"],
  MANUAL_REVIEW_REQUIRED: ["Операция остановлена: необходимо ручное согласование.",
    "Внешнее изменение объекта или ограничения драйвера не позволяют подтвердить безопасную запись.",
    "Проверьте текущий объект в MODX Manager, сравните изменения и согласуйте новый запрос.",
    "not_applied", "after_review"],
  CAS_REQUIRED: ["Для записи требуется актуальная проверка состояния.",
    "Отсутствуют обязательные CAS-предусловия.",
    "Если используется старый Node MCP-клиент, обновите клиент MODX MCP до соответствующей версии и перезапустите MCP-приложение. При прямом HTTP-подключении исправьте формат запроса. Получите актуальное состояние через get_site_state и передайте обязательные CAS-предусловия; не отключайте защиту. https://github.com/rumata-estor/modx3-mcp/releases",
    "not_applied", "after_refresh"],
  CAS_SNAPSHOT_INVALID: ["Не удалось получить снимок состояния.",
    "Список объектов read_set должен быть массивом, содержащим не более 32 элементов.",
    "Агенту нужно исправить формат списка или разбить его на несколько запросов get_site_state.",
    "not_applied", "after_client_fix"],
  CAS_SELECTOR_INVALID: ["Не удалось определить объект для проверки состояния.",
    "В read_set указан неподдерживаемый тип объекта или отсутствует его идентификатор.",
    "Агенту нужно проверить тип объекта и указать его id, name или key согласно схеме get_site_state.",
    "not_applied", "after_client_fix"],
  CAS_TARGET_INCOMPLETE: ["Нельзя проверить только часть изменяемого объекта.",
    "Для защиты от перезаписи чужих изменений нужен полный отпечаток целевого объекта.",
    "Агенту нужно запросить get_site_state с ролью target без ограничения fields до подготовки изменения.",
    "not_applied", "after_client_fix"],
  CAS_LOCK_UNAVAILABLE: ["Не удалось получить общую блокировку сайта.",
    "База данных не подтвердила получение защитной блокировки. Возможно, выполняется другая операция или блокировка недоступна.",
    "Повторите чтение состояния после завершения другой операции. Если ошибка сохраняется, попросите администратора проверить поддержку и доступность блокировок базы данных. Не отключайте защиту.",
    "not_applied", "after_admin_check"],
  CAS_RUNTIME_REQUIRED: ["Запрошенный инструмент недоступен.",
    "Компонент не смог найти защищённый обработчик операции или загрузить внутренний модуль.",
    "Агенту нужно проверить список доступных инструментов. Если нужный инструмент должен быть доступен, попросите администратора проверить установку компонента. Не используйте обходные пути.",
    "not_applied", "after_admin_check"],
  INVALID_INPUT: ["Неверные параметры запроса.",
    "Проверка параметров операции не пройдена.",
    "Агенту нужно сверить обязательные поля, типы и допустимые значения со схемой инструмента.",
    "not_applied", "after_client_fix"],
  NOT_FOUND: ["Запрошенный объект недоступен.",
    "Не удалось найти один из объектов, необходимых для операции.",
    "Агенту нужно перечитать список объектов и проверить идентификаторы. Перед изменением согласуйте актуальную цель.",
    "not_applied", "after_review"],
  OPERATION_JOURNAL_DENIED: ["Повторяемая операция не авторизована.",
    "Для использования идентификатора операции требуется независимая подписанная авторизация.",
    "Попросите администратора проверить разрешённый сценарий. Не удаляйте идентификатор операции для обхода защиты.",
    "not_applied", "after_authorization"],
  OPERATION_JOURNAL_UNAVAILABLE: ["Не удалось зарегистрировать операцию.",
    "Журнал операций выключен, недоступен или не подтвердил резервирование. Запись не запущена.",
    "Попросите администратора проверить конфигурацию и доступность журнала. Не обходите журнал и не повторяйте запрос вслепую.",
    "not_applied", "after_admin_check"],
  OPERATION_REPLAY_BLOCKED: ["Повтор операции заблокирован.",
    "Эта операция уже зарегистрирована. Результат предыдущего выполнения может быть неизвестен.",
    "Проверьте фактическое состояние затронутых объектов. Не повторяйте запись и не меняйте идентификатор для обхода защиты.",
    "unknown", "verify_before_retry"],
  CAPABILITY_DISABLED: ["Эта возможность отключена администратором.",
    "Запрошенная группа инструментов запрещена настройками компонента.",
    "Попросите администратора проверить, разрешена ли эта операция. Не включайте возможности самостоятельно.",
    "not_applied", "after_admin_check"],
  SERVICE_USER_INVALID: ["Компонент не может выбрать служебного пользователя.",
    "Настроенный служебный пользователь отсутствует, неактивен или не соответствует требованиям доступа.",
    "Попросите администратора проверить настройку modxmcp.service_user_id и состояние разрешённой учётной записи.",
    "not_applied", "after_admin_check"],
  OPTIONAL_ADDON_UNAVAILABLE: ["Необходимое дополнение MODX недоступно.",
    "Компонент не нашёл обязательные файлы интеграции для этой операции.",
    "Агенту нужно проверить наличие поддерживаемого дополнения. При необходимости попросите администратора проверить установку и совместимость.",
    "not_applied", "after_admin_check"],
  STALE_STATE: ["Данные изменились после предыдущего чтения.",
    "Сохранённый снимок устарел.",
    "Сравните актуальные данные и согласуйте новую запись; не затирайте чужие изменения.",
    "not_applied", "after_review"],
  MUTATION_OUTCOME_UNCERTAIN: ["Результат изменения не подтверждён.",
    "В процессе записи мог произойти побочный эффект.",
    "Не повторяйте запись. Сначала прочитайте объект и проверьте сохранённое состояние.",
    "unknown", "verify_before_retry"],
  SECURE_STATIC_IO_UNAVAILABLE: ["Безопасная файловая операция недоступна.",
    "Не выполнены требования файлового режима или разрешений.",
    "Попросите администратора проверить права и режим static I/O. Не отключайте защиту.",
    "unknown", "after_admin_check"],
  STATIC_READ_FAILED: ["Не удалось прочитать файл.",
    "Операция чтения остановлена.",
    "Проверьте существование файла и права доступа.", "not_applied", "after_admin_check"],
  PROJECT_BUSY: ["Проект занят другой операцией.",
    "Невозможно получить защитную блокировку.",
    "Завершите текущую операцию, затем получите актуальное состояние.", "not_applied", "after_refresh"],
  BACKUP_FAILED: ["Не удалось создать защитную копию.",
    "Обязательная подготовка к изменению не выполнена.",
    "Проверьте права каталога резервных копий, затем подготовьте копию заново.",
    "not_applied", "after_admin_check"],
  UNAUTHORIZED: ["Подключение не авторизовано.",
    "Сервер не принял данные доступа.",
    "Проверьте токен и настройки подключения у администратора.",
    "not_applied", "after_admin_check"],
  CONNECTION_FAILED: ["Не удалось получить ответ от MODX MCP.",
    "Соединение прервано или сервер недоступен. Результат записи не подтверждён.",
    "Проверьте доступность сервера. Если выполнялась запись, проверьте объект перед повтором.",
    "unknown", "verify_before_retry"],
  INTERNAL_ERROR: ["На сервере произошла внутренняя ошибка.",
    "Техническая причина доступна по номеру диагностики, если сервер успел её записать.",
    "Передайте номер ошибки администратору. Перед повторной записью проверьте состояние объекта.",
    "unknown", "verify_before_retry"],
  INVALID_REQUEST: ["Сервер отклонил некорректный запрос.",
    "Не удалось проверить параметры запроса.",
    "Проверьте формат и переданные поля; затем отправьте исправленный запрос.",
    "not_applied", "after_client_fix"],
  ACL_INDEX_REQUIRED: ["Изменение прав доступа остановлено.", "Необходим индекс ACL.", "Попросите администратора проверить миграцию индекса.", "not_applied", "after_admin_check"],
  HTTPS_REQUIRED: ["Требуется HTTPS.", "Защищённое соединение не подтверждено.", "Проверьте адрес и настройки прокси.", "not_applied", "after_admin_check"],
  METHOD_NOT_ALLOWED: ["HTTP-метод не поддерживается.", "Запрос отклонён.", "Проверьте конфигурацию клиента.", "not_applied", "after_client_fix"],
  MCP_DISABLED: ["MODX MCP отключён.", "Администратор отключил компонент.", "Обратитесь к администратору.", "not_applied", "after_admin_check"],
  IP_NOT_ALLOWED: ["IP-адрес не разрешён.", "Запрос отклонён проверкой доступа.", "Обратитесь к администратору.", "not_applied", "after_admin_check"],
  PAYLOAD_TOO_LARGE: ["Запрос слишком большой.", "Превышен лимит запроса.", "Уменьшите объём данных.", "not_applied", "after_client_fix"],
  TV_RENDERING_DISABLED: ["Штатный рендеринг TV недоступен.",
    "Рендеринг может запускать PHP; требуется разрешение администратора в обычном режиме.",
    "Используйте value_mode=raw. Не отключайте защищённый режим ради рендеринга.",
    "not_applied", "after_admin_check"],
  VALIDATION_ERROR: ["Некорректные параметры операции.",
    "Проверка структуры переданных данных не пройдена до записи.",
    "Проверьте схему инструмента и исправьте поля. Не повторяйте тот же запрос.",
    "not_applied", "after_client_fix"],
  CLIENT_CONFIG_INVALID: ["Подключение к MODX MCP не настроено.",
    "Не задан HTTPS-адрес сайта, токен подключения или адрес имеет неверный формат.",
    "Проверьте MODX_MCP_SITE_URL и MODX_MCP_TOKEN в настройках MCP-клиента. Не передавайте токен в чат.",
    "not_applied", "after_client_fix"],
  CLIENT_OPERATION_FAILED: ["Клиент MODX MCP не смог выполнить команду.",
    "На стороне клиента возникла ошибка подготовки или обработки.",
    "Передайте номер диагностики разработчику. Перед повтором записи проверьте объект.",
    "unknown", "verify_before_retry"],
  SAFETY_CONFIRMATION_REQUIRED: ["Операция требует безопасного подтверждения.",
    "Клиент остановил действие до обязательного подтверждения.",
    "Используйте предусмотренный безопасный сценарий после согласования.",
    "not_applied", "after_review"],
  OPERATION_REFUSED: ["MODX MCP не смог выполнить операцию.",
    "Для определения причины нужна запись по номеру диагностики.",
    "Передайте номер ошибки разработчику. Перед повторной записью проверьте объект.",
    "unknown", "verify_before_retry"],
};
// RU: Только фиксированные подсказки; не выводим значения переменных среды.
// EN: Fixed guidance only; never expose environment values or user input.
const SAFETY_GATES = Object.freeze({
  element_create: ["Создание элемента", "modx_list_elements: проверьте отсутствие элемента. Согласуйте создание и резервную копию с администратором."],
  plugin_create: ["Создание плагина", "modx_list_elements: проверьте существующие плагины. Согласуйте код и события; администратор должен подтвердить создание."],
  tv_delete: ["Удаление TV", "modx_delete_element с dry_run:true: проверьте зависимости; modx_list_tv_values: проверьте сохранённые значения. Администратор согласует резервную копию и удаление."],
  element_delete: ["Удаление элемента", "modx_delete_element с dry_run:true: проверьте зависимости и согласуйте удаление с администратором."],
  resource_delete: ["Удаление ресурса", "modx_delete_element с dry_run:true: проверьте дочерние ресурсы и согласуйте удаление с администратором."],
  plugin_delete: ["Удаление плагина", "modx_delete_element с dry_run:true: проверьте зависимости и события. Администратор должен согласовать удаление."],
  bulk_delete: ["Массовое удаление ресурсов", "modx_bulk_resources с dry_run:true: проверьте список целей. Администратор согласует резервную копию и удаление."],
  bulk_change: ["Массовое изменение ресурсов", "modx_bulk_resources с dry_run:true: проверьте список целей и согласуйте изменение с администратором."],
  recycle_purge: ["Очистка корзины", "modx_list_resources с deleted:true: проверьте удалённые ресурсы; окончательную очистку согласуйте с администратором и резервной копией."],
  package_change: ["Установка или удаление пакета", "modx_search_packages: проверьте целевой пакет; установленные версии уточните в Manager. Администратор согласует резервную копию файлов и БД и работу в Manager."],
  system_setting: ["Изменение системной настройки", "modx_get_system_setting: прочитайте текущее значение. Администратор согласует изменение в Manager; защищённые настройки MCP нельзя изменять этим инструментом."],
  plugin_events: ["Изменение событий плагина", "modx_get_element с type:plugin: проверьте текущие события и согласуйте их изменение с администратором."],
  media_source: ["Изменение источника файлов", "modx_list_media_sources: проверьте источник и его назначение; администратор согласует изменения в Manager."],
  contexts: ["Изменение контекста или его настроек", "modx_list_contexts и modx_list_context_settings: проверьте текущие данные; администратор согласует изменение в Manager."],
  clientconfig: ["Изменение ClientConfig", "modx_clientconfig_list_settings: проверьте текущие настройки; администратор согласует изменение в ClientConfig."],
  property_set: ["Изменение набора свойств", "modx_list_property_sets и modx_get_property_set: проверьте свойства и назначения; администратор согласует изменение в Manager."],
  migx: ["Изменение конфигурации MIGX", "modx_migx_list_configs: проверьте конфигурацию; администратор согласует изменение в Manager."],
  namespace_lexicon: ["Изменение namespace или лексикона", "modx_list_namespaces и modx_list_lexicon_entries: проверьте текущие данные; администратор согласует изменение в Manager."],
  access: ["Изменение прав доступа", "modx_list_users и modx_list_access_policies: проверьте текущие права; уполномоченный администратор согласует изменение и независимую авторизацию."],
  provider: ["Изменение провайдера пакетов", "modx_list_providers: проверьте текущих провайдеров; администратор согласует изменение в Manager."],
});

function safetyRefusal(gate, operation) {
  const entry = Object.prototype.hasOwnProperty.call(SAFETY_GATES, gate) ? SAFETY_GATES[gate] : null;
  const result = record("SAFETY_CONFIRMATION_REQUIRED", operation, { stage: "client" });
  if (entry) {
    result.reason_ru = entry[0] + ": локальная защитная политика клиента не разрешает прямую запись.";
    result.next_action_ru = entry[1] + " Не меняйте защитные настройки клиента самостоятельно; повтор возможен только через разрешённый администратором сценарий с актуальным CAS.";
  }
  return result;
}

const RESULT = {
  not_applied: "Изменения не внесены.",
  rolled_back: "Выполненные изменения отменены; откат подтверждён.",
  partial: "Часть изменений могла сохраниться. Требуется проверка.",
  unknown: "Не подтверждено, были ли внесены изменения.",
  completed: "Сервер подтвердил завершение операции.",
};
const RETRY = {
  none: "Не повторяйте без устранения причины.",
  after_authorization: "Повтор возможен после проверки разрешения.",
  after_refresh: "Повтор возможен после чтения актуального состояния.",
  after_review: "Повтор возможен после проверки и согласования изменений.",
  after_admin_check: "Повтор возможен после проверки администратором.",
  after_client_fix: "Повтор возможен после исправления параметров.",
  verify_before_retry: "Автоматический повтор запрещён до проверки результата.",
};

function newId() {
  return "mcpnode_" + crypto.randomBytes(12).toString("hex");
}
function safeCode(raw) {
  return typeof raw === "string" && SAFE_CODES.has(raw) ? raw : null;
}
function legacyCode(text) {
  if (typeof text !== "string") return null;
  if (/^STALE_STATE(?: |$)/.test(text)) return "STALE_STATE";
  const match = /^([A-Z][A-Z0-9_]{2,63}):/.exec(text);
  if (match) {
    if (match[1] === "CAS_CONFLICT" || match[1] === "STALE_REVISION") return "STALE_STATE";
    return safeCode(match[1]);
  }
  return null;
}
function safeId(id) {
  return typeof id === "string" && /^(?:modxmcp|mcpnode)_[a-f0-9]{16,64}$/.test(id)
    ? id : newId();
}
function safeOperation(operation) {
  return typeof operation === "string" && /^[a-z][a-z0-9_]{0,79}$/.test(operation)
    ? operation : "unknown";
}
function record(code, operation, options = {}) {
  code = safeCode(code) || "OPERATION_REFUSED";
  const base = FALLBACK[code] || FALLBACK.OPERATION_REFUSED;
  // RU: Свободный текст чужого ответа может содержать секреты.
  // EN: Only local fixed text and code-derived outcomes; never trust arbitrary prose.
  const outcome = base[3];
  const retry = base[4];
  return {
    code, error_id: safeId(options.error_id),
    operation: safeOperation(operation),
    message_ru: base[0],
    reason_ru: base[1],
    next_action_ru: base[2],
    outcome, retry_policy: retry,
    stage: options.stage === "network" ? "network" :
      options.stage === "client" ? "client" : "http",
    http_status: Number.isInteger(options.http_status) && options.http_status >= 100
      && options.http_status <= 599 ? options.http_status : null,
    network_code: /^[A-Z0-9_]{2,32}$/.test(String(options.network_code || ""))
      ? options.network_code : null,
  };
}
function fromHttp(body, status, operation, isReadOnly = false) {
  const payload = body && typeof body === "object" && !Array.isArray(body) ? body : {};
  const code = safeCode(payload.code) || legacyCode(payload.error)
    || (status >= 500 ? "INTERNAL_ERROR" : "OPERATION_REFUSED");
  const result = record(code, operation, {
    ...payload, structured: safeCode(payload.code) !== null,
    http_status: status, stage: "http",
  });
  if (code === "MUTATION_OUTCOME_UNCERTAIN" && (
      payload.detail_code === "MEDIA_TPL_WRITE_REFUSED" ||
      (typeof payload.error === "string" && payload.error.startsWith("MUTATION_OUTCOME_UNCERTAIN: MEDIA_TPL_WRITE_REFUSED:")))) {
    result.reason_ru = "Возможная причина отказа .tpl — allowedFileTypes источника или upload_files; причина не установлена.";
    result.next_action_ru = "Проверьте фактическое состояние файла. Попросите администратора проверить разрешённые расширения. Не отключайте защиту ради повтора.";
    result.outcome = "unknown";
    result.retry_policy = "verify_before_retry";
    result.detail_code = "MEDIA_TPL_WRITE_REFUSED";
  }
  if (code === "MUTATION_OUTCOME_UNCERTAIN" && payload.detail_code === "POST_COMMIT_STEP_FAILED") {
    result.detail_code = "POST_COMMIT_STEP_FAILED";
    result.message_ru = "Операция завершилась не полностью.";
    result.reason_ru = "Коммит базы данных подтверждён, но обязательный последующий шаг не завершился.";
    result.next_action_ru = "Проверьте сохранённые объекты и состояние кэша. Согласуйте дальнейшее действие; не повторяйте запись автоматически.";
    result.outcome = "partial";
    result.retry_policy = "verify_before_retry";
  }
  if (isReadOnly && result.outcome === "unknown" && code !== "OPERATION_REPLAY_BLOCKED") {
    // RU: Запрос чтения не мог сам внести запись.
    // EN: Read-only HTTP calls must not suggest that this call wrote data.
    result.outcome = "not_applied";
    result.retry_policy = "after_admin_check";
    result.next_action_ru = "Проверьте доступность сайта и повторите чтение после устранения причины.";
  }
  return result;
}
function fromNetwork(error, operation, isReadOnly) {
  const result = record("CONNECTION_FAILED", operation, {
    stage: "network", network_code: error && error.code,
  });
  if (isReadOnly) {
    result.outcome = "not_applied";
    result.reason_ru = "Не удалось получить ответ сервера. Запись не выполнялась, поскольку это операция чтения.";
    result.next_action_ru = "Проверьте доступность сайта и повторите чтение после восстановления соединения.";
    result.retry_policy = "after_admin_check";
  }
  return result;
}
function fromLocal(error, operation, isReadOnly) {
  const message = String(error && error.message || "");
  let code = legacyCode(message);
  if (!code && /^PROJECT BUSY:/.test(message)) code = "PROJECT_BUSY";
  if (!code && /^Safety backup failed:/.test(message)) code = "BACKUP_FAILED";
  if (!code && /^Safety:/.test(message)) code = "SAFETY_CONFIRMATION_REQUIRED";
  const result = record(code || "CLIENT_OPERATION_FAILED", operation, { stage: "client" });
  if (isReadOnly && result.outcome === "unknown") result.outcome = "not_applied";
  return result;
}
function display(result) {
  return [
    result.message_ru,
    "Операция: " + result.operation + ".",
    "Причина: " + result.reason_ru,
    "Результат: " + RESULT[result.outcome],
    "Что делать: " + result.next_action_ru,
    "Повтор: " + RETRY[result.retry_policy],
    "Код: " + result.code + (["MEDIA_TPL_WRITE_REFUSED", "POST_COMMIT_STEP_FAILED"].includes(result.detail_code) ? " / " + result.detail_code : ""),
    "Номер диагностики: " + result.error_id,
  ].join("\n");
}
function debugLine(result) {
  // Do not log raw exception messages, request payload, credentials or URLs.
  return "[" + result.error_id + "] modxMCP error code=" + result.code
    + " operation=" + result.operation + " stage=" + result.stage
    + " http_status=" + (result.http_status || "-")
    + " network_code=" + (result.network_code || "-")
    + " outcome=" + result.outcome;
}

module.exports = { fromHttp, fromNetwork, fromLocal, display, debugLine, newId, safetyRefusal };
