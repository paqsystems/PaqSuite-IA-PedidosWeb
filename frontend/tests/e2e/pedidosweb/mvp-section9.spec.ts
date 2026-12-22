import { expect, test } from '@playwright/test';
import { clickMenuProcess } from '../helpers/menuSidebar';
import {
  agregarArticuloDemo,
  login,
  mockPedidosWebApi,
  seleccionarClienteDemo,
} from './helpers/pedidosCargaMvpMocks';

test.describe.configure({ mode: 'serial' });
test('smoke sección 9: login y navegación a carga', async ({ page }) => {
  await mockPedidosWebApi(page);
  await login(page);

  await clickMenuProcess(page, 'cargaPedidosPresupuestos');
  await expect(page).toHaveURL(/\/pedidos\/carga/);
  await expect(page.getByTestId('page-pedidos-carga')).toBeVisible();
});

test('dashboard §9 paso 8: muestra KPIs con unidades y resumen mensual', async ({ page }) => {
  await mockPedidosWebApi(page);
  await login(page);

  await expect(page.getByTestId('page-dashboard')).toBeVisible();
  await expect(page.getByTestId('dashboardKpiPresupuestosCantidad')).toContainText('1');
  await expect(page.getByTestId('dashboardKpiPresupuestosImporte')).toContainText('10.00');
  await expect(page.getByTestId('dashboardKpiPresupuestosUnidades')).toContainText('4');
  await expect(page.getByTestId('dashboardKpiPedidosIngresadosCantidad')).toContainText('2');
  await expect(page.getByTestId('dashboardKpiPedidosIngresadosImporte')).toContainText('20.00');
  await expect(page.getByTestId('dashboardKpiPedidosIngresadosUnidades')).toContainText('8');
  await expect(page.getByTestId('dashboardKpiPedidosPendientesCantidad')).toContainText('3');
  await expect(page.getByTestId('dashboardKpiPedidosPendientesImporte')).toContainText('30.00');
  await expect(page.getByTestId('dashboardKpiPedidosPendientesUnidades')).toContainText('12');
  await expect(page.getByTestId('dashboardTopClientePresupuestos')).toContainText('Cliente Demo');
  await expect(page.getByTestId('dashboardTopClientePedidos')).toContainText('Cliente Demo');
  await expect(page.getByTestId('dashboardOperativo.mesEnCurso')).toBeVisible();
  await expect(page.getByTestId('dashboardMesEnCurso.estado.0')).toBeVisible();
  await expect(page.getByTestId('dashboardMesEnCurso-0-cantidad')).toContainText('2');
  await expect(page.getByTestId('dashboardMesEnCurso-0-importe')).toContainText('20.00');
  await expect(page.getByTestId('dashboardMesEnCurso-0-unidades')).toContainText('8');
  await expect(page.getByTestId('dashboardMesEnCurso-99-cantidad')).toContainText('1');
});

test('carga: lookup articulos muestra sufijo especial', async ({ page }) => {
  test.setTimeout(60_000);
  await mockPedidosWebApi(page);
  await login(page);

  await clickMenuProcess(page, 'cargaPedidosPresupuestos');
  await expect(page.getByTestId('page-pedidos-carga')).toBeVisible();

  await seleccionarClienteDemo(page);

  const articuloInput = page.getByTestId('articulo-select');
  await expect(articuloInput).toBeVisible({ timeout: 15_000 });
  await articuloInput.click();

  const articuloOverlay = page.locator('.dx-dropdowneditor-overlay').last();
  await expect(
    articuloOverlay.locator('.dx-list-item').filter({ hasText: 'ART-001 - Artículo demo — Disp.' }),
  ).toContainText('(*)', { timeout: 15_000 });
});

test('carga: grabar pedido muestra confirmación y toast mail fallido', async ({ page }) => {
  test.setTimeout(60_000);
  await mockPedidosWebApi(page);
  await login(page);

  await clickMenuProcess(page, 'cargaPedidosPresupuestos');
  await expect(page.getByTestId('page-pedidos-carga')).toBeVisible();

  await seleccionarClienteDemo(page);
  await agregarArticuloDemo(page);
  await expect(page.getByTestId('btn-grabar-pedido')).toBeVisible({ timeout: 15_000 });

  const grabarResponse = page.waitForResponse(
    (response) => response.url().includes('/comprobantes/grabar') && response.status() === 200,
  );
  await page.getByTestId('btn-grabar-pedido').getByRole('button').click();
  await grabarResponse;

  // DevExtreme Popup: el wrapper con data-testid queda oculto en DOM; el diálogo accesible es role=dialog.
  const confirmacionDialog = page.getByRole('dialog', { name: 'Comprobante grabado' });
  await expect(confirmacionDialog).toBeVisible({ timeout: 15_000 });
  await expect(confirmacionDialog.getByTestId('confirmacion-grabacion')).toContainText('42');
  await expect(confirmacionDialog.getByTestId('confirmacion-grabacion')).toContainText('E2E001');
  await expect(page.getByTestId('aviso-mail-envio-fallido')).toBeVisible();
});

test('consulta pedidos ingresados: comprobante visible y export habilitado', async ({ page }) => {
  test.setTimeout(60_000);
  await mockPedidosWebApi(page);
  await login(page);

  await clickMenuProcess(page, 'pedidosIngresados');
  await expect(page).toHaveURL(/\/pedidos\/ingresados/);
  await expect(page.getByTestId('page-pedidos-ingresados')).toBeVisible();
  await expect(page.getByRole('gridcell', { name: 'PED-E2E-001' })).toBeVisible({ timeout: 15_000 });

  const exportButton = page.getByTestId('gridExportExcel');
  await expect(exportButton).toBeVisible({ timeout: 15_000 });
  await expect(exportButton).toBeEnabled();
});
