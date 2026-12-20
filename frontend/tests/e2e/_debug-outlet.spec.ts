import { test, expect } from '@playwright/test';

test('client navigate actualiza Outlet (regresión RR)', async ({ page }) => {
  const session = {
    token: 't',
    user: { id: 21, displayName: 'U', login: 'u' },
    functionalProfile: 'v',
    codCliente: null,
    codVendedor: 'V',
    locale: 'es',
    theme: 'light',
    firstLogin: false,
    inactivityTimeoutMinutes: 10,
    security: { roles: ['VendedorAcotado'], accesoTotal: false },
  };

  await page.route('**/api/v1/**', async (route) => {
    const url = route.request().url();
    if (url.includes('/auth/login')) {
      return route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: session }),
      });
    }
    if (url.includes('/auth/me')) {
      return route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: session }),
      });
    }
    return route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: [] }),
    });
  });

  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('u');
  await page.locator('input[name="password"]').fill('secret');
  await page.getByTestId('login-submit').click();
  await expect(page).toHaveURL(/\/dashboard$/);

  await page.getByTestId('nav-pedidos-ingresados').click();

  await expect(page).toHaveURL(/\/pedidos\/ingresados$/);
  await expect(page.getByTestId('page-dashboard')).toHaveCount(0);
  await expect(page.getByTestId('page-pedidos-ingresados')).toBeVisible({ timeout: 20_000 });
});