import { expect, test } from '@playwright/test';

/**
 * Smoke local real (no mocks): requiere backend :8088 + EXCEL_IMPORT_ENABLED=true.
 * PowerShell:
 *   $env:PLAYWRIGHT_LIVE_BACKEND='1'
 *   $env:CI='1'
 *   $env:VITE_API_BASE_URL='/api/v1'
 *   npx playwright test cc44-live-local-excel-band.spec.ts
 */
const live = process.env.PLAYWRIGHT_LIVE_BACKEND === '1';

test.describe('CC44 — banda Excel (backend local)', () => {
  test.skip(!live, 'Definir PLAYWRIGHT_LIVE_BACKEND=1 para smoke contra :8088');

  test('login VPQ y toolbar GEN-14 visible en carga', async ({ page }) => {
    const codigo = process.env.PLAYWRIGHT_LOGIN_CODIGO ?? 'VPQ';
    const password = process.env.PLAYWRIGHT_LOGIN_PASSWORD ?? 'Paqsystems26*';

    await page.goto('/login?cliente=demo');
    await page.getByTestId('loginUsername').fill(codigo);
    await page.getByTestId('loginPassword').fill(password);
    await page.getByTestId('login-submit').click();
    await expect(page).toHaveURL(/\/dashboard/, { timeout: 30_000 });

    await page.goto('/pedidos/carga?modo=nuevo&cliente=demo');
    await expect(page.getByTestId('page-pedidos-carga')).toBeVisible({ timeout: 30_000 });

    const band = page.getByTestId('pedidos-carga-excel-toolbar');
    await expect(band).toBeVisible({ timeout: 20_000 });
    await expect(band.getByTestId('excelImport.toolbar')).toBeVisible();
    await expect(band.getByTestId('excelImport.template')).toBeVisible();
    await expect(band.getByTestId('excelImport.import')).toBeVisible();
    await expect(page.getByTestId('label-tipo-comprobante')).toBeVisible();
  });
});