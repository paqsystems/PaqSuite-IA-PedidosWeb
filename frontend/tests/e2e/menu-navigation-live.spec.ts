import { test, expect } from '@playwright/test';
import { clickMenuProcess, ensureOperationalMenuView } from './helpers/menuSidebar';

const liveEnabled = process.env.PLAYWRIGHT_LIVE_BACKEND === '1';

const loginCodigo = process.env.PLAYWRIGHT_LOGIN_CODIGO ?? 'supervisor.mvp';
const loginPassword = process.env.PLAYWRIGHT_LOGIN_PASSWORD ?? 'TestSeedPassword123';
const tenantQuery = process.env.PLAYWRIGHT_CLIENTE_QUERY ?? 'demo';

test.describe('Menú — smoke API real (local/RDS)', () => {
  test.skip(!liveEnabled, 'Definir PLAYWRIGHT_LIVE_BACKEND=1 para ejecutar contra backend real');

  test('login carga menú y abre Carga de Pedidos desde vista operativa', async ({ page }) => {
    test.setTimeout(120_000);
    await page.goto(`/login?cliente=${encodeURIComponent(tenantQuery)}`);
    await page.locator('input[name="codigo"]').fill(loginCodigo);
    await page.locator('input[name="password"]').fill(loginPassword);
    await page.getByTestId('login-submit').click();
    await expect(page).toHaveURL(/\/dashboard/, { timeout: 60_000 });

    await expect(page.getByTestId('menuLoadError')).toHaveCount(0);
    await expect(page.getByTestId('menuEmpty')).toHaveCount(0, { timeout: 60_000 });
    await ensureOperationalMenuView(page);
    await page
      .getByRole('treeitem', { name: /Carga de Pedidos/i })
      .first()
      .click({ timeout: 90_000 });

    await expect(page).toHaveURL(/\/pedidos\/carga/, { timeout: 20_000 });
    await expect(page.getByTestId('page-dashboard')).toHaveCount(0);
    await expect(page.getByTestId('page-pedidos-carga')).toBeVisible({ timeout: 30_000 });
  });
});