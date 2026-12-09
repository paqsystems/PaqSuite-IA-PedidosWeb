import { test, expect } from '@playwright/test';

const seedPassword = 'TestSeedPassword123';

type AppearanceCase = {
  sessionTheme: string;
  expectedPsTheme: string;
  expectedPsDensity: string;
};

const appearanceCases: AppearanceCase[] = [
  {
    sessionTheme: 'generic.light',
    expectedPsTheme: 'azul',
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'carmine.compact',
    expectedPsTheme: 'carmin',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'material.orange.light',
    expectedPsTheme: 'naranja',
    expectedPsDensity: 'amplio',
  },
];

async function mockSessionWithTheme(
  page: import('@playwright/test').Page,
  theme: string,
) {
  const sessionPayload = {
    token: 'token-ui-prof',
    user: {
      id: 71,
      displayName: 'UI Prof Smoke',
      login: 'ui.prof.smoke',
    },
    functionalProfile: 'cliente',
    codCliente: 'UIPROF001',
    codVendedor: null,
    locale: 'es-AR',
    theme,
    firstLogin: false,
    inactivityTimeoutMinutes: 10,
    installationName: 'PedidosWeb Demo',
    security: {
      roles: ['Cliente'],
      accesoTotal: false,
    },
  };

  await page.route('**/api/v1/auth/login', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: sessionPayload,
      }),
    });
  });

  await page.route('**/api/v1/auth/me', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: sessionPayload,
      }),
    });
  });

  await page.route('**/api/v1/auth/logout', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: {} }),
    });
  });

  await page.route('**/api/v1/config/public', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { securityAdminEnabled: false },
      }),
    });
  });

  await page.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: { items: [] } }),
    });
  });

  await page.route('**/api/v1/users/me/preferences', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          locale: 'es',
          theme,
          openInNewTab: false,
        },
      }),
    });
  });
}

async function loginAs(page: import('@playwright/test').Page) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('ui.prof.smoke');
  await page.locator('input[name="password"]').fill(seedPassword);
  await page.getByTestId('login-submit').click();
  await expect(page).toHaveURL(/\/dashboard$/);
}

async function expectProfessionalAppearance(
  page: import('@playwright/test').Page,
  expectedPsTheme: string,
  expectedPsDensity: string,
) {
  const root = page.locator('html');
  await expect(root).toHaveAttribute('data-ps-theme', expectedPsTheme);
  await expect(root).toHaveAttribute('data-ps-density', expectedPsDensity);
  await expect(root).toHaveAttribute('data-theme', /paqsuite\./);

  const pageBg = await page.evaluate(() => {
    return getComputedStyle(document.documentElement)
      .getPropertyValue('--ps-page-bg')
      .trim();
  });
  expect(pageBg.length).toBeGreaterThan(0);
}

for (const appearanceCase of appearanceCases) {
  test(`UI profesional — sesión ${appearanceCase.sessionTheme}`, async ({ page }) => {
    await mockSessionWithTheme(page, appearanceCase.sessionTheme);
    await loginAs(page);
    await expectProfessionalAppearance(
      page,
      appearanceCase.expectedPsTheme,
      appearanceCase.expectedPsDensity,
    );
  });
}

test('UI profesional — persiste ejes tras recargar', async ({ page }) => {
  await mockSessionWithTheme(page, 'carmine.compact');
  await loginAs(page);
  await expectProfessionalAppearance(page, 'carmin', 'compacto');
  await page.reload();
  await expect(page).toHaveURL(/\/dashboard$/);
  await expectProfessionalAppearance(page, 'carmin', 'compacto');
});