import { defineConfig, devices } from '@playwright/test';

const devPort = Number(process.env.PLAYWRIGHT_DEV_PORT ?? 3010);
const devBaseUrl = `http://127.0.0.1:${devPort}`;

export default defineConfig({
  testDir: './tests/e2e',
  fullyParallel: true,
  forbidOnly: !!process.env.CI,
  retries: process.env.CI ? 2 : 0,
  workers: 1,
  reporter: 'list',
  use: {
    baseURL: devBaseUrl,
    trace: 'on-first-retry',
  },
  projects: [
    {
      name: 'chromium',
      use: { ...devices['Desktop Chrome'] },
    },
  ],
  webServer: process.env.PLAYWRIGHT_SKIP_WEBSERVER
    ? undefined
    : {
        command: `npm run dev -- --port ${devPort} --host 127.0.0.1`,
        url: devBaseUrl,
        reuseExistingServer: !process.env.CI,
        env: {
          ...process.env,
          VITE_E2E_FORCE_NATIVE: process.env.VITE_E2E_FORCE_NATIVE ?? '',
          VITE_API_BASE_URL: process.env.VITE_API_BASE_URL ?? process.env.VITE_MOBILE_API_BASE_URL ?? '',
          VITE_MOBILE_API_BASE_URL: process.env.VITE_MOBILE_API_BASE_URL ?? process.env.VITE_API_BASE_URL ?? '',
        },
      },
});
