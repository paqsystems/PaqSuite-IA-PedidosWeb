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
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'generic.light.compact',
    expectedPsTheme: 'azul',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'material.blue.light',
    expectedPsTheme: 'azul',
    expectedPsDensity: 'amplio',
  },
  {
    sessionTheme: 'paqsuite.orange.generic',
    expectedPsTheme: 'naranja',
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'generic.softblue',
    expectedPsTheme: 'celeste',
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'generic.greenmist',
    expectedPsTheme: 'verde',
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'generic.carmine',
    expectedPsTheme: 'carmin',
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'generic.dark',
    expectedPsTheme: 'oscuro',
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'generic.darkmoon',
    expectedPsTheme: 'luna',
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'generic.darkviolet',
    expectedPsTheme: 'violeta',
    expectedPsDensity: 'estandar',
  },
  {
    sessionTheme: 'paqsuite.orange.compact',
    expectedPsTheme: 'naranja',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'paqsuite.orange.material',
    expectedPsTheme: 'naranja',
    expectedPsDensity: 'amplio',
  },
  {
    sessionTheme: 'paqsuite.rose.compact',
    expectedPsTheme: 'celeste',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'paqsuite.rose.material',
    expectedPsTheme: 'celeste',
    expectedPsDensity: 'amplio',
  },
  {
    sessionTheme: 'paqsuite.greenmist.compact',
    expectedPsTheme: 'verde',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'paqsuite.greenmist.material',
    expectedPsTheme: 'verde',
    expectedPsDensity: 'amplio',
  },
  {
    sessionTheme: 'paqsuite.burgundy.compact',
    expectedPsTheme: 'carmin',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'paqsuite.burgundy.material',
    expectedPsTheme: 'carmin',
    expectedPsDensity: 'amplio',
  },
  {
    sessionTheme: 'paqsuite.dark.compact',
    expectedPsTheme: 'oscuro',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'paqsuite.dark.material',
    expectedPsTheme: 'oscuro',
    expectedPsDensity: 'amplio',
  },
  {
    sessionTheme: 'paqsuite.blue.compact',
    expectedPsTheme: 'luna',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'paqsuite.blue.material',
    expectedPsTheme: 'luna',
    expectedPsDensity: 'amplio',
  },
  {
    sessionTheme: 'paqsuite.violet.compact',
    expectedPsTheme: 'violeta',
    expectedPsDensity: 'compacto',
  },
  {
    sessionTheme: 'paqsuite.violet.material',
    expectedPsTheme: 'violeta',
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