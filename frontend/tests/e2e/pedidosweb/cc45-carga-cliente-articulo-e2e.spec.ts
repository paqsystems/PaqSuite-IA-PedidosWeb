import { expect, test } from '@playwright/test';
import {
  abrirCargaPedidosDesdeMenu,
  agregarArticuloDemo,
  agregarArticuloRemotoDemo,
  articulosRequestsOfKind,
  getPedidosCargaApiJournal,
  mockPedidosWebApi,
  navegarCargaPedidosDesdeLogin,
  seleccionarClienteDemo,
} from './helpers/pedidosCargaMvpMocks';

/**
 * CC PQ #45 — Parte E (E2E web profundo).
 * Login → menú Carga de Pedidos → cliente → artículo, con journal de `/articulos`
 * y contraste precarga vs búsqueda remota (policies mount CC43/CC45).
 */
test.describe('CC45 — carga pedidos cliente y artículo (E2E profundo)', () => {
  test.describe.configure({ mode: 'serial' });

  test('precarga: stock masivo, precios por lista y renglón en grilla', async ({ page }) => {
    test.setTimeout(120_000);

    await mockPedidosWebApi(page, { articulosCargaBusquedaRemota: false });

    await page.goto('/login');
    await expect(page.getByTestId('loginUsername')).toBeVisible({ timeout: 15_000 });
    await page.locator('input[name="codigo"]').fill('supervisor.mvp');
    await page.locator('input[name="password"]').fill('secret');

    const loginResponse = page.waitForResponse(
      (response) => response.url().includes('/api/v1/auth/login') && response.status() === 200,
    );
    await page.getByTestId('login-submit').click();
    const loginBody = (await (await loginResponse).json()) as { error: number };
    expect(loginBody.error).toBe(0);
    await expect(page).toHaveURL(/\/dashboard/);
    await expect(page.getByTestId('page-dashboard')).toBeVisible({ timeout: 15_000 });

    const parametros = await abrirCargaPedidosDesdeMenu(page);
    expect(parametros.articulosCargaBusquedaRemota).toBe(false);

    const journal = getPedidosCargaApiJournal();
    expect(journal.parametrosCargaCount).toBeGreaterThanOrEqual(1);

    await expect
      .poll(() => articulosRequestsOfKind(journal, 'stock').length, { timeout: 20_000 })
      .toBeGreaterThan(0);

    await expect(page.getByTestId('cliente-select')).toBeEnabled({ timeout: 25_000 });
    await expect(page.getByTestId('form-articulo-carga')).toBeVisible();

    await seleccionarClienteDemo(page);

    expect(articulosRequestsOfKind(journal, 'precios').length).toBeGreaterThan(0);
    expect(articulosRequestsOfKind(journal, 'busqueda')).toHaveLength(0);

    await agregarArticuloDemo(page);

    await expect(page.getByRole('gridcell', { name: 'ART-001' })).toBeVisible();
    await expect(page.getByRole('gridcell', { name: 'Artículo demo' })).toBeVisible();
    await expect(page.getByTestId('btn-grabar-pedido')).toBeVisible();
    await expect(page.getByTestId('btn-grabar-pedido').getByRole('button')).toBeEnabled();
  });

  test('búsqueda remota: sin precarga masiva, consulta con q tras cliente', async ({ page }) => {
    test.setTimeout(180_000);

    await mockPedidosWebApi(page, { articulosCargaBusquedaRemota: true });

    const parametros = await navegarCargaPedidosDesdeLogin(page);
    expect(parametros.articulosCargaBusquedaRemota).toBe(true);

    const journal = getPedidosCargaApiJournal();
    expect(journal.parametrosCargaCount).toBeGreaterThanOrEqual(1);
    expect(articulosRequestsOfKind(journal, 'stock')).toHaveLength(0);
    expect(articulosRequestsOfKind(journal, 'precios')).toHaveLength(0);

    await expect(page.getByTestId('cliente-select')).toBeEnabled({ timeout: 10_000 });

    await seleccionarClienteDemo(page, { waitArticulosCatalogAfterCliente: false });

    expect(articulosRequestsOfKind(journal, 'precios')).toHaveLength(0);

    await agregarArticuloRemotoDemo(page);

    const busquedas = articulosRequestsOfKind(journal, 'busqueda');
    expect(busquedas.length).toBeGreaterThan(0);
    expect(busquedas.some((url) => url.includes('q=ART-'))).toBe(true);
    expect(busquedas.some((url) => url.includes('lista_precios=1'))).toBe(true);

    await expect(page.getByTestId('btn-grabar-pedido')).toBeVisible();
    await expect(page.getByTestId('btn-grabar-pedido').getByRole('button')).toBeEnabled();
  });
});