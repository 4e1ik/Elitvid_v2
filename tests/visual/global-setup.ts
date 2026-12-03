import { STAND } from '../../playwright.config';

// Стенд не отвечает — одна понятная строка вместо десятков упавших страниц.
export default async function globalSetup(): Promise<void> {
  try {
    const res = await fetch(STAND, { signal: AbortSignal.timeout(10_000) });
    if (res.status >= 500) throw new Error(`HTTP ${res.status}`);
  } catch (e) {
    throw new Error(`Стенд http://localhost:8080 не отвечает (${(e as Error).message}). Запусти: docker compose up -d`);
  }
}
