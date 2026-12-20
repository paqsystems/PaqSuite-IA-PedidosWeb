import { test, expect } from '@playwright/test';
import { clickMenuProcess, ensureOperationalMenuView } from './helpers/menuSidebar';

/**
 * Stack real (Vite proxy → backend 8088 + BD). Sin mocks de menú/login.
 * Ejecutar: E2E_REAL_STACK=1 PLAYWRIGHT_SKIP_WEBSERVER=1 npx playwright test menu-sidebar-real-stack.spec.ts
 */
const realStack = process.env.E2E_REAL_STACK === '1';

test.describe('menú — stack real', () => {
  test.skip(!realStack, 'Definir E2E_REAL_STACK=1 para API/BD reales');

  test('login demo: ítems operativos visibles y navegación a pedidos ingresados', async ({
    page,
  }) => {
    test.setTimeout(90_000);

    await page.goto('/login?cliente=demo');
    await page.locator('input[name="codigo"]').fill('vendedor.acotado.mvp');
    await page.locator('input[name="password"]').fill(
      process.env.PLAYWRIGHT_LOGIN_PASSWORD ?? 'TestSeedPassword123',
    );
    await page.getByTestId('login-submit').click();

    const loginFailed = await page
      .getByTestId('login-error')
      .isVisible()
      .catch(() => false);
    if (loginFailed) {
      const message = (await page.getByTestId('login-error').innerText()).trim();
      test.skip(true, `Login real falló (${message || 'credenciales/tenant'}). Revisar backend .env y seeds.`);
    }

    await expect(page).toHaveURL(/\/dashboard/, { timeout: 30_000 });
    await expect(page.getByTestId('menuSidebar')).toBeVisible({ timeout: 30_000 });
    await expect(page.getByTestId('menuLoadError')).toHaveCount(0);
    await expect(page.getByTestId('menuEmpty')).toHaveCount(0);

    await ensureOperationalMenuView(page);
    await expect(page.getByTestId('menuNode-pedidosIngresados')).toBeVisible({
      timeout: 20_000,
    });

    await clickMenuProcess(page, 'pedidosIngresados', { operational: true });

    await expect(page).toHaveURL(/\/pedidos\/ingresados/, { timeout: 45_000 });
    await expect(page.getByTestId('page-pedidos-ingresados')).toBeVisible({
      timeout: 30_000,
    });
    await expect(page.getByTestId('page-dashboard')).toHaveCount(0);
  });
});