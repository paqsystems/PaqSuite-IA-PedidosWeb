import { expect, test, type Page } from '@playwright/test';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { menuEnvelope } from '../helpers/menuMock';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const excelFixturePath = path.join(__dirname, '../../fixtures/pedido-individual-min.xlsx');

const batchId = 'e2e-batch-pedido-individual';

const sessionPayload = {
  token: 'token-pedidosweb',
  user: { id: 10, displayName: 'Supervisor MVP', login: 'supervisor.mvp' },
  functionalProfile: 'supervisor',
  codCliente: null,
  codVendedor: 'VEN001',
  locale: 'es-AR',
  theme: 'light',
  firstLogin: false,
  inactivityTimeoutMinutes: 10,
  security: { roles: ['Supervisor'], accesoTotal: true },
};

const menuFixture = [
  {
    id: 2,
    menuKey: 'cargaPedidosPresupuestos',
    labelKey: 'menu.cargaPedidosPresupuestos',
    text: 'Carga de Pedidos',
    routePath: '/pedidos/carga',
    procedimiento: 'pw_cargapedidos',
    tipoProceso: 'P',
    order: 11,
    nodeType: 'process',
    children: [],
  },
];

async function mockCargaShell(page: Page) {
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

  await page.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: menuEnvelope(menuFixture) }),
    });
  });

  await page.route('**/api/v1/public/config', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { securityAdminEnabled: false, excelImportEnabled: true },
      }),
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

  await page.route('**/api/v1/config/public', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { excelImportEnabled: true, gridLayoutsEnabled: false },
      }),
    });
  });

  await page.route('**/api/v1/config/parametros-carga', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          modificaPrecio: true,
          modificaBonArt: true,
          modificaBonCli: true,
          modificaListaPrec: true,
          modificaCondVta: true,
          modificaDirEntr: true,
          modificaExpreso: true,
          clienteLeyenda1: true,
          clienteLeyenda2: true,
          clienteLeyenda3: true,
          clienteLeyenda4: true,
          clienteLeyenda5: true,
          functionalProfile: 'supervisor',
          codMotivoCierreExitoso: 1,
          noEliminaPedido: false,
          noModificaPedido: false,
          cargaRecurrente: true,
        },
      }),
    });
  });

  await page.route('**/api/v1/clientes', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: [{ codCliente: 'CLI001', nombre: 'Cliente Demo', razonSocial: 'Cliente Demo SA' }],
      }),
    });
  });

  await page.route('**/api/v1/clientes/*/cabecera-inicial', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          cabecera: {
            cod_cliente: 'CLI001',
            cod_vended: 'VEN001',
            vendedor_nombre: 'Vendedor Demo',
            cod_condvta: 1,
            cod_transpor: 'MVP',
            id_de: 1,
            direccion_entrega: 'Calle Demo 123',
            lista_precios: 1,
            lista_precios_descripcion: 'Lista Demo',
            moneda: 1,
            incluye_iva: false,
            bonif_1: 0,
            bonif_2: 0,
            bonif_3: 0,
            observaciones: '',
            cod_perfil: 'MVP',
            leyenda_1: 'Leyenda pie 1',
            leyenda_2: 'Leyenda pie 2',
          },
          catalogos: {
            condicionesVenta: [{ codigo: 1, descripcion: 'Contado' }],
            transportes: [{ codigo: 'MVP', descripcion: 'Transporte Demo' }],
            listasPrecios: [{ cod_lista: 1, descripcion: 'Lista Demo', moneda: 1, incluye_iva: false }],
            direccionesEntrega: [{ id_de: 1, direccion: 'Calle Demo 123', localidad: 'CABA', habitual: true }],
            perfiles: [{ cod_perfil: 'MVP', descripcion: 'Perfil MVP' }],
          },
        },
      }),
    });
  });

  await page.route('**/api/v1/articulos**', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { items: [], total: 0 },
      }),
    });
  });
}

async function mockGenExcelBatchApis(page: Page) {
  const validatedBatch = {
    batchId,
    processCode: 'PEDIDO_INDIVIDUAL',
    status: 'validated',
    allowPartial: false,
    validRows: 1,
    errorRows: 0,
    totalRows: 1,
    processedRows: null,
    failedRows: null,
    data: null,
  };

  const doneBatch = {
    ...validatedBatch,
    status: 'done',
    processedRows: 1,
    failedRows: 0,
    data: {
      rows: [
        {
          cod_cliente: 'CLI001',
          cod_articulo: 'ART-001',
          cantidad: 2,
          precio: 100,
          porc_bonif: 0,
          porc_iva: 21,
          descripcion_articulo: 'Articulo demo importado',
        },
      ],
    },
  };

  await page.route('**/api/v1/excel-import/processes/PEDIDO_INDIVIDUAL/template', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
      body: Buffer.from('PK\x03\x04', 'binary'),
      headers: { 'Content-Disposition': 'attachment; filename="PEDIDO_INDIVIDUAL-plantilla.xlsx"' },
    });
  });

  await page.route('**/api/v1/excel-import/batches', async (route) => {
    if (route.request().method() !== 'POST') {
      await route.fallback();
      return;
    }

    await route.fulfill({
      status: 201,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: validatedBatch }),
    });
  });

  await page.route(`**/api/v1/excel-import/batches/${batchId}/errors**`, async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { items: [], total: 0, page: 1, pageSize: 25 },
      }),
    });
  });

  await page.route(`**/api/v1/excel-import/batches/${batchId}/process`, async (route) => {
    if (route.request().method() !== 'POST') {
      await route.fallback();
      return;
    }

    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: doneBatch }),
    });
  });

  await page.route(`**/api/v1/excel-import/batches/${batchId}`, async (route) => {
    if (route.request().method() !== 'GET') {
      await route.fallback();
      return;
    }

    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: validatedBatch }),
    });
  });
}

async function login(page: Page) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('supervisor.mvp');
  await page.locator('input[name="password"]').fill('secret');
  await page.getByTestId('login-submit').click();
  await expect(page).toHaveURL(/\/dashboard$/);
}

test.describe('Pedidos carga — GEN-14 Excel (oleadas)', () => {
  test('oleada 1: toolbar SDK visible', async ({ page }) => {
    await mockCargaShell(page);
    await login(page);
    await page.goto('/pedidos/carga?modo=nuevo');

    await expect(page.getByTestId('pedidos-carga-excel-toolbar')).toBeVisible({ timeout: 15_000 });
    await expect(page.getByTestId('excelImport.toolbar')).toBeVisible();
    await expect(page.getByTestId('excelImport.template')).toBeVisible();
    await expect(page.getByTestId('excelImport.import')).toBeVisible();
  });

  test('oleada 2: descarga plantilla GEN', async ({ page }) => {
    await mockCargaShell(page);
    await mockGenExcelBatchApis(page);
    await login(page);
    await page.goto('/pedidos/carga?modo=nuevo');

    const downloadPromise = page.waitForEvent('download');
    await page.getByTestId('excelImport.template').click();
    const download = await downloadPromise;
    expect(download.suggestedFilename()).toContain('plantilla');
  });

  test('oleada 3-5: importar, validar, procesar e hidratar carga', async ({ page }) => {
    test.setTimeout(120_000);
    await mockCargaShell(page);
    await mockGenExcelBatchApis(page);
    await login(page);

    await page.goto('/pedidos/carga?modo=nuevo');
    await expect(page.getByTestId('excelImport.toolbar')).toBeVisible({ timeout: 15_000 });

    await page.getByTestId('excelImport.import').click();
    await expect(page.getByTestId('excelImport.modal')).toBeVisible({ timeout: 20_000 });

    const fileInput = page.getByTestId('excelImport.fileInput');
    await expect(fileInput).toBeAttached({ timeout: 15_000 });
    await fileInput.setInputFiles(excelFixturePath);

    await expect(page.getByTestId('excelImport.sheet')).toBeVisible({ timeout: 10_000 });
    await page.getByTestId('excelImport.validate').click();
    await page.getByTestId('excelImport.process').click();

    await expect(page.getByTestId('cliente-cargado')).toBeAttached({ timeout: 20_000 });
    await expect(page.getByRole('gridcell', { name: 'ART-001' })).toBeVisible({ timeout: 15_000 });
  });
});