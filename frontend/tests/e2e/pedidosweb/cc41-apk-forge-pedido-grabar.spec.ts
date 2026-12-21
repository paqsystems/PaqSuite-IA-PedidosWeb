import { expect, test } from '@playwright/test';
import { clickMenuProcess } from '../helpers/menuSidebar';
import {
  agregarArticuloDemo,
  login,
  mockPedidosWebApi,
  seleccionarClienteDemo,
} from './helpers/pedidosCargaMvpMocks';

/**
 * CC PQ #41 — Parte E (automático web).
 * Circuito carga → grabar pedido con API mockeada (misma base que mvp-section9).
 * No sustituye smoke APK Capacitor Forge (CA-41 manual).
 */
test.describe('CC41 — pedido grabar (E2E)', () => {
  test('login → menú carga → cliente → artículo → grabar → confirmación', async ({ page }) => {
    test.setTimeout(90_000);
    await mockPedidosWebApi(page);
    await login(page);

    await clickMenuProcess(page, 'cargaPedidosPresupuestos');
    await expect(page).toHaveURL(/\/pedidos\/carga/);
    await expect(page.getByTestId('page-pedidos-carga')).toBeVisible();

    await seleccionarClienteDemo(page);
    await agregarArticuloDemo(page);
    await expect(page.getByTestId('btn-grabar-pedido')).toBeVisible({ timeout: 15_000 });

    const grabarResponse = page.waitForResponse(
      (response) =>
        response.url().includes('/comprobantes/grabar') &&
        response.request().method() === 'POST' &&
        response.status() === 200,
    );
    await page.getByTestId('btn-grabar-pedido').getByRole('button').click();
    const response = await grabarResponse;
    const body = (await response.json()) as { error: number };
    expect(body.error).toBe(0);

    const confirmacionDialog = page.getByRole('dialog', { name: 'Comprobante grabado' });
    await expect(confirmacionDialog).toBeVisible({ timeout: 15_000 });
    await expect(confirmacionDialog.getByTestId('confirmacion-grabacion')).toContainText('42');
    await expect(confirmacionDialog.getByTestId('confirmacion-grabacion')).toContainText('E2E001');
    await expect(page.getByTestId('aviso-mail-envio-fallido')).toBeVisible();
  });
});