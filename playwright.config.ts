import { defineConfig } from '@playwright/test';

// Ссылки и ресурсы сайта абсолютные (APP_URL = http://localhost:8080). Внутри контейнера этот адрес
// недоступен, поэтому Chromium резолвит localhost:8080 в STAND (nginx в Compose); адреса не меняются — нет CORS.
export const SITE = 'http://localhost:8080';
export const STAND = process.env.STAND_URL ?? 'http://web';

export default defineConfig({
  testDir: 'tests/visual',
  testMatch: '*.spec.ts',
  globalSetup: './tests/visual/global-setup.ts',
  outputDir: 'test-results',
  timeout: 60_000,
  fullyParallel: true,
  workers: 4,
  reporter: [['list'], ['html', { outputFolder: 'tests/visual/report', open: 'never' }]],
  use: {
    baseURL: SITE,
    reducedMotion: 'reduce',
    launchOptions: { args: [`--host-resolver-rules=MAP localhost:8080 ${new URL(STAND).host}:${new URL(STAND).port || 80}`] },
  },
  projects: [
    { name: 'mobile-320', use: { viewport: { width: 320, height: 800 } } },
    { name: 'tablet-768', use: { viewport: { width: 768, height: 1024 } } },
    { name: 'desktop-1440', use: { viewport: { width: 1440, height: 900 } } },
  ],
});
