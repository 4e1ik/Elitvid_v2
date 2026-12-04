// Известные проблемы сайта, которые эта проверка не считает новыми (спека 014, FR-012).
// Каждая запись — с причиной и ссылкой на вопрос в open-questions.md (или отметкой «подтверждено владельцем»). Починили — запись удалить.
// page — путь страницы или '*'; match — подстрока текста ошибки или RegExp по строке пересечения «блок ↔ блок».
export type KnownIssue = { page: string; match: string | RegExp; reason: string; question: string };

export const knownConsoleErrors: KnownIssue[] = [
];

export const knownOverlaps: KnownIssue[] = [
  {
    page: '*',
    match: /^section\.rd-hero\b.* ↔ div\.rd-wrap$/,
    reason: 'картинка hero нарочно уходит под контент (margin-bottom: -92px / -180px в redesign.css); видно на 1440',
    question: 'подтверждено владельцем 2026-12-04',
  },
];

// Элементы за краем экрана, которые обрезает overflow-x: hidden у main (сейчас — только декор старого дизайна).
export const knownOutOfViewport: KnownIssue[] = [
  {
    page: '*',
    match: /^(img\.background-img|img\.main-page-up|div\.(vertical|horizontal)-line--decor)$/,
    reason: 'декоративный фон и линии страниц старого дизайна выходят за край, main их обрезает — пользователь края не видит',
    question: 'open-questions.md → «Декор старого дизайна за краем экрана»',
  },
];

// Ошибки внешних сервисов (капча, Метрика, шрифты, YouTube-плеер) от вёрстки не зависят.
export const externalDomains = [
  'google.com/recaptcha', 'gstatic.com', 'mc.yandex.ru', 'yandex.ru', 'fonts.googleapis.com', 'fonts.gstatic.com',
  'youtube.com', 'ytimg.com', 'googlevideo.com',
];

export const isKnown = (list: KnownIssue[], path: string, text: string): boolean =>
  list.some((k) => (k.page === '*' || k.page === path)
    && (typeof k.match === 'string' ? text.includes(k.match) : k.match.test(text)));
