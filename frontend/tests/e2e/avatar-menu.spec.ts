import { test, expect } from '@playwright/test';
import { clickAvatarMenuItem, openAvatarMenu } from './helpers/avatarMenu';

const sessionPayload = {
  token: 'test-token',
  user: {
    id: 1,
    displayName: 'Cliente MVP',
    login: 'cliente.mvp',
  },
  functionalProfile: 'cliente',
  codCliente: 'CLIMVP001',
  codVendedor: null,
  locale: 'es-AR',
  theme: 'light',
  firstLogin: false,
  inactivityTimeoutMinutes: 10,
  security: {
    roles: ['Cliente'],
    accesoTotal: false,
  },
};

async function mockAvatarApi(
  page: import('@playwright/test').Page,
  options: {
    openInNewTab?: boolean;
  } = {},
) {
  let openInNewTab = options.openInNewTab ?? false;

  const preferencesBody = () => ({
    error: 0,
    respuesta: 'ok',
    resultado: {
      locale: 'es',
      theme: 'generic.light',
      openInNewTab,
    },
  });

  await page.route('**/api/v1/auth/login', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { ...sessionPayload, token: 'test-token' },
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
      body: JSON.stringify({
        error: 0,
        respuesta: 'auth.logoutOk',
        resultado: {},
      }),
    });
  });

  await page.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { items: [] },
      }),
    });
  });

  await page.route('**/api/v1/users/me/preferences**', async (route) => {
    if (route.request().method() === 'GET') {
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(preferencesBody()),
      });
      return;
    }

    if (route.request().method() === 'PATCH') {
      const body = route.request().postDataJSON() as { openInNewTab?: boolean };
      if (typeof body.openInNewTab === 'boolean') {
        openInNewTab = body.openInNewTab;
      }
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify({
          error: 0,
          respuesta: 'preferences.updated',
          resultado: { openInNewTab },
        }),
      });
      return;
    }

    await route.continue();
  });
}

async function loginAs(page: import('@playwright/test').Page) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('cliente.mvp');
  await page.locator('input[name="password"]').fill('secret');
  await page.getByTestId('login-submit').click();
  await expect(page).toHaveURL(/\/dashboard$/);
}

test('abre y cierra el menu avatar', async ({ page }) => {
  await mockAvatarApi(page);
  await loginAs(page);

  await openAvatarMenu(page);
  await expect(page.getByTestId('userMenu.chatAssistant')).toBeVisible();
  await expect(page.getByTestId('userMenu.changePassword')).toBeVisible();
  await expect(page.getByTestId('userMenu.logout')).toBeVisible();
  await expect(page.getByTestId('userMenu.openInNewTab')).toBeVisible();
});

test('toggle abrir en nueva pestana permanece encendido tras PATCH', async ({ page }) => {
  await mockAvatarApi(page, { openInNewTab: false });
  await loginAs(page);

  await openAvatarMenu(page);
  const toggle = page.getByTestId('userMenu.openInNewTab').getByRole('switch');
  const patchDone = page.waitForResponse(
    (response) =>
      response.url().includes('/api/v1/users/me/preferences')
      && response.request().method() === 'PATCH'
      && response.ok(),
  );
  await toggle.click();
  await patchDone;
  await expect(toggle).toHaveAttribute('aria-checked', 'true');

  await openAvatarMenu(page);
  await expect(toggle).toHaveAttribute('aria-checked', 'true');
});

test('persiste toggle abrir en nueva pestana tras recargar', async ({ page }) => {
  await mockAvatarApi(page, { openInNewTab: false });
  await loginAs(page);

  await openAvatarMenu(page);
  const toggle = page.getByTestId('userMenu.openInNewTab').getByRole('switch');
  const patchDone = page.waitForResponse(
    (response) =>
      response.url().includes('/api/v1/users/me/preferences')
      && response.request().method() === 'PATCH'
      && response.ok(),
  );
  await toggle.click();
  await patchDone;

  await page.reload();
  await expect(page).toHaveURL(/\/dashboard$/);

  await openAvatarMenu(page);
  await expect(page.getByTestId('userMenu.openInNewTab').getByRole('switch')).toHaveAttribute('aria-checked', 'true');
});

test('cierra sesion desde el menu avatar', async ({ page }) => {
  await mockAvatarApi(page);
  await loginAs(page);

  await clickAvatarMenuItem(page, 'userMenu.logout');
  await expect(page).toHaveURL(/\/login$/);
});

test('navega a cambiar contraseña desde el menu avatar', async ({ page }) => {
  await mockAvatarApi(page);
  await loginAs(page);

  await clickAvatarMenuItem(page, 'userMenu.changePassword');
  await expect(page).toHaveURL(/\/change-password$/);
});