import { expect, test } from '@playwright/test';

const liveEnabled = process.env.PLAYWRIGHT_LIVE_BACKEND === '1';

const loginCodigo = process.env.PLAYWRIGHT_LOGIN_CODIGO ?? '';
const loginPassword = process.env.PLAYWRIGHT_LOGIN_PASSWORD ?? '';
const tenantQuery = process.env.PLAYWRIGHT_CLIENTE_QUERY ?? 'dev';

test.describe('Preview — clientes visibles (API real)', () => {
  test.skip(
    !liveEnabled || loginCodigo === '' || loginPassword === '',
  'Definir PLAYWRIGHT_LIVE_BACKEND=1, PLAYWRIGHT_LOGIN_CODIGO y PLAYWRIGHT_LOGIN_PASSWORD',
  );

  test('login → carga de pedidos carga listado de clientes sin diálogo de error', async ({ page }) => {
    test.setTimeout(180_000);

    const clientesResponse = page.waitForResponse(
      (response) =>
        response.url().includes('/api/v1/clientes')
        && response.request().method() === 'GET',
      { timeout: 120_000 },
    );

    await page.goto(`/login?cliente=${encodeURIComponent(tenantQuery)}`);
    await page.locator('input[name="codigo"]').fill(loginCodigo);
    await page.locator('input[name="password"]').fill(loginPassword);
    await page.getByTestId('login-submit').click();
    await expect(page).toHaveURL(/\/dashboard/, { timeout: 90_000 });

    await page.goto(`/pedidos/carga?cliente=${encodeURIComponent(tenantQuery)}`);

    const response = await clientesResponse;
    expect(response.status(), await response.text()).toBe(200);

    const payload = (await response.json()) as {
      error?: number;
      respuesta?: string;
      resultado?: unknown;
    };
    expect(payload.error).toBe(0);
    expect(payload.respuesta).toBe('ok');
    expect(Array.isArray(payload.resultado)).toBe(true);
    expect((payload.resultado as unknown[]).length).toBeGreaterThan(0);

    await expect(page.getByTestId('dialog-errores-clientes')).toHaveCount(0, {
      timeout: 30_000,
    });
  });
});