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

const rolesGen06Payload = {
  items: [
    {
      id: 10,
      codigo: 'ROL_TEST',
      nombre: 'RolTest',
      accesoTotal: false,
      activo: true,
    },
  ],
};

const atributosGen06Payload = {
  accesoTotal: false,
  items: [
    {
      menuId: 10110,
      permisoAlta: false,
      permisoBaja: false,
      permisoModi: true,
      permisoRepo: true,
    },
  ],
  arbol: [{ menuId: 10110, padreId: null, titulo: 'Stock', esProceso: true }],
};

async function mockRolesGen06Api(page: import('@playwright/test').Page) {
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
        },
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

  await page.route('**/api/v1/users/me/preferences', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { locale: 'es', theme: 'generic.light', openInNewTab: false },
      }),
    });
  });

  await page.route('**/api/v1/admin/roles', async (route) => {
    if (route.request().method() === 'GET') {
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: rolesGen06Payload }),
      });
      return;
    }

    if (route.request().method() === 'POST') {
      const body = route.request().postDataJSON() as { codigo?: string; nombre?: string };
      await route.fulfill({
        status: 201,
        contentType: 'application/json',
        body: JSON.stringify({
          error: 0,
          respuesta: 'ok',
          resultado: {
            item: {
              id: 99,
              codigo: body.codigo ?? 'NEW',
              nombre: body.nombre ?? 'Nuevo',
              accesoTotal: false,
              activo: true,
            },
          },
        }),
      });
      return;
    }

    await route.continue();
  });

  await page.route('**/api/v1/admin/roles/*/atributos', async (route) => {
    if (route.request().method() === 'GET' || route.request().method() === 'PUT') {
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: atributosGen06Payload }),
      });
      return;
    }

    await route.continue();
  });
}

async function login(page: import('@playwright/test').Page) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('supervisor.mvp');
  await page.locator('input[name="password"]').fill('secret');
  await page.getByTestId('login-submit').click();
}

test('roles admin GEN-06 muestra grilla y alta', async ({ page }) => {
  await mockRolesGen06Api(page);
  await login(page);
  await page.goto('/admin/roles');

  await expect(page.getByTestId('adminRolesPage')).toBeVisible();
  await expect(page.getByTestId('admin.roles.grid')).toBeVisible();
  await expect(page.getByTestId('admin.roles.create')).toBeVisible();
});

test('atributos rol GEN-06 muestra árbol de menú', async ({ page }) => {
  await mockRolesGen06Api(page);
  await login(page);
  await page.goto('/admin/roles/10/atributos');

  await expect(page.getByTestId('adminRoleAtributosPage')).toBeVisible();
  await expect(page.getByTestId('admin.roles.atributos')).toBeVisible();
  await expect(page.getByRole('treeitem', { name: /Stock/ })).toBeVisible();
  await expect(page.getByText('Modificar', { exact: true })).toBeVisible();
});