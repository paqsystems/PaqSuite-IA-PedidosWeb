import { test, expect } from '@playwright/test';

const MONO_EMPRESA_ID = 8;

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

async function mockPermisosGen06Api(page: import('@playwright/test').Page) {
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

  await page.route('**/api/v1/admin/permisos', async (route) => {
    if (route.request().method() === 'GET') {
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: { items: [] } }),
      });
      return;
    }

    await route.continue();
  });

  await page.route('**/api/v1/admin/roles', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          items: [{ id: 2, nombreRol: 'Cliente', descripcionRol: 'Cliente', accesoTotal: false, enUso: true }],
        },
      }),
    });
  });

  await page.route('**/api/v1/admin/empresas', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          items: [{ id: MONO_EMPRESA_ID, nombreEmpresa: 'Empresa MONO', habilitada: true, theme: 'paqsuite.orange.light' }],
        },
      }),
    });
  });

  await page.route('**/api/v1/admin/usuarios**', async (route) => {
    const url = route.request().url();
    if (url.includes('search=') || url.includes('page=')) {
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify({
          error: 0,
          respuesta: 'ok',
          resultado: {
            items: [{ id: 5, codigo: 'vendedor.acotado.mvp', nameUser: 'Vendedor Acotado MVP' }],
            page: 1,
            page_size: 20,
            total: 1,
            total_pages: 1,
          },
        }),
      });
      return;
    }

    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          items: [
            {
              id: 5,
              usuario: 'vendedor.acotado.mvp',
              name: 'Vendedor Acotado MVP',
              email: 'vendedor@test',
              activo: true,
              inhabilitado: false,
            },
          ],
        },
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
        resultado: { locale: 'es', theme: 'generic.light', openInNewTab: false },
      }),
    });
  });
}

async function login(page: import('@playwright/test').Page) {
  await page.goto('/login?cliente=demo');
  await page.locator('input[name="codigo"]').fill('supervisor.mvp');
  await page.locator('input[name="password"]').fill('secret');
  await page.getByTestId('login-submit').click();
  await expect(page).not.toHaveURL(/\/login/);
}

test.describe('PermisosAdminPage GEN-06 (CC #3 ST)', () => {
  test('monta shell SDK en /admin/permisos', async ({ page }) => {
    await mockPermisosGen06Api(page);
    await login(page);
    await page.goto('/admin/permisos');

    await expect(page.getByTestId('adminPermisosPage')).toBeVisible();
    await expect(page.getByTestId('admin.permisos.grid')).toBeVisible();
    await expect(page.getByTestId('permisos.bulk.byUser')).toBeVisible();
    await expect(page.getByTestId('permisos.bulk.byRole')).toBeVisible();
  });

  test('bulk por usuario muestra estado vacio y deshabilita confirmar', async ({ page }) => {
    await mockPermisosGen06Api(page);
    await login(page);
    await page.goto('/admin/permisos');

    await page.getByTestId('permisos.bulk.byUser').click();
    await expect(page.getByTestId('permisos.bulk.popup')).toBeVisible();
    await expect(page.getByTestId('permisos.bulk.empty')).toContainText('Seleccione el origen');
    await expect(page.getByTestId('permisos.bulk.confirm')).toBeDisabled();
  });

  test('alta individual valida usuario obligatorio en el popup', async ({ page }) => {
    await mockPermisosGen06Api(page);
    await login(page);
    await page.goto('/admin/permisos');

    await page.getByTestId('admin.permisos.create').click();
    await page.getByTestId('admin.permisos.create.save').click();
    await expect(page.getByTestId('adminPermisosFormError')).toContainText('El usuario es obligatorio');
  });

  test('bulk por usuario envia POST items[] con userId rolId empresaId', async ({ page }) => {
    let batchBody: { items?: Array<{ userId: number; empresaId: number; rolId: number }> } | null = null;

    await mockPermisosGen06Api(page);

    await page.route('**/api/v1/admin/permisos/batch', async (route) => {
      if (route.request().method() === 'POST') {
        batchBody = route.request().postDataJSON() as typeof batchBody;
        await route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({
            error: 0,
            respuesta: 'admin.permisos.bulk.successMessage',
            resultado: { creados: 1, omitidos: 0 },
          }),
        });
        return;
      }
      await route.continue();
    });

    await login(page);
    await page.goto('/admin/permisos');
    await page.getByTestId('permisos.bulk.byUser').click();

    await page.getByRole('combobox', { name: 'Usuario' }).click();
    await page.locator('.dx-popup-wrapper .dx-list-item').first().click();

    await page
      .locator('[data-testid="permisos.bulk.grid.roles"] .dx-datagrid-rowsview .dx-select-checkbox')
      .first()
      .click();

    await expect(page.getByTestId('permisos.bulk.confirm')).toBeEnabled();
    await page.getByTestId('permisos.bulk.confirm').click();

    await expect.poll(() => batchBody).not.toBeNull();
    expect(batchBody?.items).toHaveLength(1);
    expect(batchBody?.items?.[0]).toMatchObject({
      userId: 5,
      rolId: 2,
      empresaId: MONO_EMPRESA_ID,
    });
    await expect(page.getByTestId('permisos.bulk.result.creados')).toBeVisible();
  });
});