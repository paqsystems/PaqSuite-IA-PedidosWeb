import { expect, test } from '@playwright/test';
import {
  clearMobileTenantPreferences,
  expectLastTenantPreference,
  fillNativeLogin,
  gotoNativeLogin,
  logoutFromNativeShell,
  readLoginTenantValue,
  submitLogin,
} from './helpers/mobileLoginTenantE2e';

const forceNativeEnabled = process.env.VITE_E2E_FORCE_NATIVE === 'true';
const liveEnabled = process.env.PLAYWRIGHT_LIVE_BACKEND === '1';
const tenantTarget = (process.env.PLAYWRIGHT_MOBILE_TENANT ?? 'quento').toLowerCase();
const loginCodigo = process.env.PLAYWRIGHT_LOGIN_CODIGO ?? 'VPQ';
const loginPassword = process.env.PLAYWRIGHT_LOGIN_PASSWORD ?? '';

const sessionPayload = {
  token: 'e2e-cc42-token',
  user: { id: 1, displayName: 'E2E CC42', login: 'e2e' },
  functionalProfile: 'vendedor',
  codCliente: null,
  codVendedor: 'VPQ',
  locale: 'es-AR',
  theme: 'paqsuite.light.professional',
  firstLogin: false,
  inactivityTimeoutMinutes: 60,
  security: { roles: ['Vendedor'], accesoTotal: false },
};

async function mockNativeShellApi(page: import('@playwright/test').Page): Promise<void> {
  await page.route('**/api/v1/config/public', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: {} }),
    });
  });

  await page.route('**/api/v1/auth/login', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { ...sessionPayload, token: 'e2e-cc42-token' },
      }),
    });
  });

  await page.route('**/api/v1/auth/me', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: sessionPayload }),
    });
  });

  await page.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: [
          {
            id: 10000,
            menuKey: 'dashboard',
            labelKey: 'menu.dashboard',
            text: 'Dashboard',
            routePath: '/dashboard',
            procedimiento: 'pw_dashboard',
            tipoProceso: 'P',
            order: 10,
            nodeType: 'process',
            children: [],
          },
        ],
      }),
    });
  });

  await page.route('**/api/v1/users/me/preferences', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { locale: 'es', theme: 'paqsuite.light.professional', openInNewTab: false },
      }),
    });
  });

  await page.route('**/api/v1/auth/logout', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'auth.logoutOk', resultado: {} }),
    });
  });
}

/**
 * CC PQ #42-01 — Parte E.
 * Native simulado: `VITE_E2E_FORCE_NATIVE=true` al arrancar Vite (`npm run test:e2e:cc42-01`).
 * Live Forge: `PLAYWRIGHT_LIVE_BACKEND=1` + `PLAYWRIGHT_LOGIN_PASSWORD`.
 */
test.describe('CC42-01 — login mobile último tenant', () => {
  test.beforeEach(async ({ page }) => {
    test.skip(!forceNativeEnabled, 'Definir VITE_E2E_FORCE_NATIVE=true al arrancar Vite (test:e2e:cc42-01)');
    await clearMobileTenantPreferences(page);
  });

  test('mock: demo inicial → login quento → logout → precarga quento', async ({ page }) => {
    test.setTimeout(90_000);
    await mockNativeShellApi(page);

    await gotoNativeLogin(page);
    await expect(await readLoginTenantValue(page)).toMatch(/^demo$/i);

    await fillNativeLogin(page, {
      tenant: tenantTarget,
      codigo: 'usuario.e2e',
      password: 'secret',
    });
    await submitLogin(page);
    await expect(page).toHaveURL(/\/dashboard/, { timeout: 30_000 });
    await expectLastTenantPreference(page, tenantTarget);

    await logoutFromNativeShell(page);
    expect((await readLoginTenantValue(page)).toLowerCase()).toBe(tenantTarget);
  });

  test('live: demo → quento → logout → precarga quento', async ({ page }) => {
    test.skip(!liveEnabled, 'Definir PLAYWRIGHT_LIVE_BACKEND=1');
    test.skip(loginPassword.length === 0, 'Definir PLAYWRIGHT_LOGIN_PASSWORD');
    test.setTimeout(180_000);

    await gotoNativeLogin(page);
    await expect(await readLoginTenantValue(page)).toMatch(/^demo$/i);

    await fillNativeLogin(page, {
      tenant: tenantTarget,
      codigo: loginCodigo,
      password: loginPassword,
    });
    await submitLogin(page);
    await expect(page).toHaveURL(/\/(dashboard|change-password)/, { timeout: 90_000 });

    if (page.url().includes('/change-password')) {
      test.info().annotations.push({
        type: 'note',
        description: 'Usuario con firstLogin; se valida precarga de tenant igual tras logout.',
      });
    }

    await expectLastTenantPreference(page, tenantTarget);

    await logoutFromNativeShell(page);
    const tenantAfterLogout = await readLoginTenantValue(page);
    expect(tenantAfterLogout.toLowerCase()).toBe(tenantTarget);
  });
});