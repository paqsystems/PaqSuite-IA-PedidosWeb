import { test, expect } from '@playwright/test';

const sessionPayload = {
  token: 'test-token',
  user: { id: 1, displayName: 'Supervisor MVP', login: 'supervisor.mvp' },
  functionalProfile: 'supervisor',
  codCliente: null,
  codVendedor: null,
  locale: 'es-AR',
  theme: 'light',
  firstLogin: false,
  inactivityTimeoutMinutes: 10,
  security: { roles: ['Supervisor'], accesoTotal: true },
};

const designReportsPayload = {
  items: [{ id: 1, name: '<Original>', code: 'pw_consultastock', isPrincipal: true }],
  designer: 'dx',
};

async function mockDiseniadorApi(page: import('@playwright/test').Page) {
  await page.route('**/api/v1/**', async (route) => {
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
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: sessionPayload }),
    });
  });

  await page.route('**/api/v1/auth/me', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: sessionPayload }),
    });
  });

  await page.route('**/api/v1/config/public', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          gridLayoutsEnabled: false,
          pivotsEnabled: false,
          pivotLayoutsEnabled: false,
          excelImportEnabled: false,
          securityAdminEnabled: true,
          emissionDxReportingMode: 'fake',
        },
      }),
    });
  });

  await page.route('**/api/v1/emissions/processes', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          items: [{ processCode: 'pw_consultastock', name: 'Consulta stock', active: true }],
        },
      }),
    });
  });

  await page.route('**/api/v1/emissions/design/processes/*/reports', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: designReportsPayload }),
    });
  });

  await page.route('**/api/v1/emissions/design/field-schema**', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { fields: [] },
      }),
    });
  });

  await page.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: [] }),
    });
  });
}

async function login(page: import('@playwright/test').Page) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('supervisor.mvp');
  await page.locator('input[name="password"]').fill('secret');
  await page.getByTestId('login-submit').click();
}

test('diseñador GEN-15 confirma proceso y muestra panel piloto sin clave cruda', async ({ page }) => {
  await mockDiseniadorApi(page);
  await login(page);
  await page.goto('/general/diseniador-reportes');

  await expect(page.getByTestId('page-diseniador-reportes')).toBeVisible();
  await page.getByTestId('emission.design.process').click();
  await page.getByText('Consulta stock').click();
  await page.getByTestId('emission.design.confirmProcess').click();

  await expect(page.getByTestId('emissions.designer.stubPanel')).toBeVisible({ timeout: 15000 });
  await expect(page.getByText('emission.design.notConfigured')).toHaveCount(0);
});