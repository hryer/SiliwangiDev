// E2E suite for SiliwangiDev. See README "End-to-end tests".
//   BASE_URL     app served at the root (default http://127.0.0.1:19140/)
//   PREFIX_URL   same app served under /demo/siliwangi_dev/ through the
//                prefix-stripping proxy (optional; prefix.spec is skipped without it)
//   RESET_CMD    shell command that restores the seed data before the run
import { defineConfig } from '@playwright/test';

const PREFIX_UPSTREAM = process.env.PREFIX_UPSTREAM; // e.g. http://127.0.0.1:19142
const PREFIX_PORT = process.env.PREFIX_PORT || '19143';

export default defineConfig({
  testDir: './specs',
  fullyParallel: false,
  workers: 1,
  retries: 0,
  timeout: 60_000,
  expect: { timeout: 10_000 },
  reporter: [['list'], ['html', { open: 'never' }]],
  globalSetup: './global-setup.mjs',
  use: {
    baseURL: (process.env.BASE_URL || 'http://127.0.0.1:19140/').replace(/\/?$/, '/'),
    headless: true,
    actionTimeout: 15_000,
    navigationTimeout: 30_000,
    trace: 'retain-on-failure',
    screenshot: 'only-on-failure',
  },
  projects: [
    { name: 'desktop', testIgnore: /mobile\.spec/, use: { viewport: { width: 1440, height: 900 } } },
    { name: 'mobile', testMatch: /mobile\.spec/, use: { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 } },
  ],
  webServer: PREFIX_UPSTREAM ? {
    command: `node prefix-proxy.mjs ${PREFIX_PORT} ${PREFIX_UPSTREAM} /demo/siliwangi_dev`,
    url: `http://127.0.0.1:${PREFIX_PORT}/demo/siliwangi_dev/healthz`,
    reuseExistingServer: false,
    timeout: 30_000,
  } : undefined,
});
