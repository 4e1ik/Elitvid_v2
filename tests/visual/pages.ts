// Ключевые страницы для make test-frontend и make lighthouse (спека 014, research R3).
// path — адрес от корня, отдаёт 200 без редиректа. Страницы с параметром задаются через from + link:
// адрес — первая ссылка со страницы-списка, подходящая под link (слаги в базах разные).
export type KeyPage = {
  name: string;
  path?: string;
  from?: string;
  link?: RegExp;
  lighthouse?: boolean;
  freezeTimers?: boolean; // страница сама уходит по таймеру
};

export const pages: KeyPage[] = [
  { name: 'home', path: '/', lighthouse: true },
  { name: 'directions', path: '/napravleniya', lighthouse: true },
  { name: 'benches', path: '/napravleniya/skami', lighthouse: true },
  { name: 'benches-lines', path: '/napravleniya/skami/lines' },
  { name: 'benches-solo', path: '/napravleniya/skami/solo' },
  { name: 'benches-stones', path: '/napravleniya/skami/stones' },
  { name: 'benches-verona', path: '/napravleniya/skami/verona' },
  { name: 'pots', path: '/napravleniya/kashpo', lighthouse: true },
  { name: 'pots-round', path: '/napravleniya/kashpo/kruglye' },
  { name: 'pots-square', path: '/napravleniya/kashpo/kvadratnye-i-pryamougolnye' },
  { name: 'flowerbeds', path: '/napravleniya/sbornye-klumby', lighthouse: true },
  { name: 'urns', path: '/napravleniya/urny', lighthouse: true },
  { name: 'plants', path: '/napravleniya/rasteniya', lighthouse: true },
  { name: 'flowers', path: '/napravleniya/cvety', lighthouse: true },
  { name: 'bollards', path: '/napravleniya/bollardy-ograzhdeniya' },
  { name: 'decorations', path: '/dekorativnye-elementy-polistouna' },
  { name: 'blog', path: '/blog', lighthouse: true },
  { name: 'cart', path: '/cart', lighthouse: true },
  { name: 'thank-you', path: '/thank_you', freezeTimers: true },
  { name: 'blog-post', from: '/blog', link: /^\/blog\/post\/[^/]+$/ },
  { name: 'urn-card', from: '/napravleniya/urny', link: /^\/napravleniya\/urny\/[^/]+$/ },
  { name: 'pot-card', from: '/napravleniya/kashpo/kruglye', link: /^\/napravleniya\/kashpo\/[^/]+\/[^/]+$/ },
  { name: 'bench-card', from: '/napravleniya/skami/lines', link: /^\/napravleniya\/skami\/(?!street-furniture\/)[^/]+\/[^/]+$/ },
];
