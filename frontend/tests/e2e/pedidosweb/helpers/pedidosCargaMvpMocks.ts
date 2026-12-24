import { expect, type Page } from '@playwright/test';
import { menuEnvelope } from '../../helpers/menuMock';

export type MockPedidosWebApiOptions = {
  articulosCargaBusquedaRemota?: boolean;
};

export type ArticulosRequestKind = 'stock' | 'precios' | 'busqueda' | 'byCodigo' | 'otro';

export type PedidosCargaApiJournal = {
  articulosGetUrls: string[];
  parametrosCargaCount: number;
};

const demoArticulo = {
  codArticulo: 'ART-001',
  descripcion: 'Artículo demo',
  precio: 100,
  porcIva: 21,
  bonificacion: 0,
  disponibleNeto: 150,
  disponibleNetoBase: null,
  especial: true,
  equivalenciaVentas: 1,
};

let activeJournal: PedidosCargaApiJournal | null = null;

export function getPedidosCargaApiJournal(): PedidosCargaApiJournal {
  if (!activeJournal) {
    throw new Error('mockPedidosWebApi no inicializado en esta página');
  }

  return activeJournal;
}

export function classifyArticulosRequest(url: string): ArticulosRequestKind {
  const parsed = new URL(url);
  if (parsed.searchParams.get('codigos')) {
    return 'byCodigo';
  }

  if ((parsed.searchParams.get('q') ?? '').trim() !== '') {
    return 'busqueda';
  }

  if (parsed.searchParams.get('solo_catalogo') === '1') {
    return 'precios';
  }

  if (!parsed.searchParams.has('lista_precios')) {
    return 'stock';
  }

  return 'otro';
}

export function articulosRequestsOfKind(
  journal: PedidosCargaApiJournal,
  kind: ArticulosRequestKind,
): string[] {
  return journal.articulosGetUrls.filter((url) => classifyArticulosRequest(url) === kind);
}

const menuFixture = [
  {
    id: 1,
    menuKey: 'grupoPedidos',
    labelKey: 'menu.grupoPedidos',
    text: 'Pedidos',
    routePath: null,
    procedimiento: 'grp_pedidos',
    tipoProceso: 'G',
    order: 10,
    nodeType: 'group',
    children: [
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
      {
        id: 4,
        menuKey: 'pedidosIngresados',
        labelKey: 'menu.pedidosIngresados',
        text: 'Pedidos ingresados',
        routePath: '/pedidos/ingresados',
        procedimiento: 'pw_pedidosingresados',
        tipoProceso: 'P',
        order: 12,
        nodeType: 'process',
        children: [],
      },
    ],
  },
  {
    id: 3,
    menuKey: 'dashboard',
    labelKey: 'menu.dashboard',
    text: 'Dashboard',
    routePath: '/dashboard',
    procedimiento: 'pw_dashboard',
    tipoProceso: 'P',
    order: 40,
    nodeType: 'process',
    children: [],
  },
];

const dashboardResultado = {
  moneda: { simbolo: '$', codigo: 'ARS' },
  presupuestosActivos: { cantidad: 1, importe: 10, unidades: 4 },
  pedidosIngresados: { cantidad: 2, importe: 20, unidades: 8 },
  pedidosPendientes: { cantidad: 3, importe: 30, unidades: 12 },
  topClientePresupuestos: { cod_client: 'CLI001', razon_social: 'Cliente Demo', importe: 10 },
  topClientePedidosIngresados: { cod_client: 'CLI001', razon_social: 'Cliente Demo', importe: 20 },
};

const dashboardResumenMensual = {
  anio: 2026,
  mes: 6,
  porEstado: [
    { estado: 99, cantidad: 1, importe: 10, unidades: 4 },
    { estado: 98, cantidad: 0, importe: 0, unidades: 0 },
    { estado: 0, cantidad: 2, importe: 20, unidades: 8 },
    { estado: 1, cantidad: 3, importe: 30, unidades: 12 },
    { estado: 2, cantidad: 0, importe: 0, unidades: 0 },
    { estado: 3, cantidad: 0, importe: 0, unidades: 0 },
  ],
  fechaCalculo: '2026-06-04T10:00:00Z',
};

export async function mockPedidosWebApi(page: Page, options?: MockPedidosWebApiOptions) {
  const articulosCargaBusquedaRemota = options?.articulosCargaBusquedaRemota ?? false;
  activeJournal = {
    articulosGetUrls: [],
    parametrosCargaCount: 0,
  };
  // Fallback: evita que requests no mockeados pasen al backend real (401 → sesión expirada).
  await page.route('**/api/v1/**', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: {} }),
    });
  });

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
        resultado: { securityAdminEnabled: false },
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
        resultado: { gridLayoutsEnabled: false },
      }),
    });
  });

  await page.route('**/api/v1/auth/logout', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: null }),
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

  await page.route('**/api/v1/config/parametros-carga', async (route) => {
    if (activeJournal) {
      activeJournal.parametrosCargaCount += 1;
    }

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
          articulosCargaBusquedaRemota,
        },
      }),
    });
  });

  await page.route('**/api/v1/articulos**', async (route) => {
    if (activeJournal) {
      activeJournal.articulosGetUrls.push(route.request().url());
    }

    const parsed = new URL(route.request().url());
    const q = (parsed.searchParams.get('q') ?? '').trim().toUpperCase();
    const codigos = (parsed.searchParams.get('codigos') ?? '')
      .split(',')
      .map((codigo) => codigo.trim().toUpperCase())
      .filter(Boolean);

    let items = [demoArticulo];
    if (q !== '') {
      items = items.filter(
        (item) =>
          item.codArticulo.toUpperCase().includes(q) ||
          item.descripcion.toUpperCase().includes(q),
      );
    }

    if (codigos.length > 0) {
      items = items.filter((item) => codigos.includes(item.codArticulo.toUpperCase()));
    }

    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { items },
      }),
    });
  });

  await page.route('**/api/v1/comprobantes/grabar', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          cod_pedido: 'PED-E2E-001',
          nro_visible: 42,
          guidSufijo: 'E2E001',
          mailEnviado: false,
        },
      }),
    });
  });

  await page.route('**/api/v1/dashboard/operativo', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: dashboardResultado,
      }),
    });
  });

  await page.route('**/api/v1/dashboard/resumen-mensual', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: dashboardResumenMensual,
      }),
    });
  });

  await page.route('**/api/v1/consultas/pedidos-ingresados**', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: {
          items: [
            {
              codPedido: 'PED-E2E-001',
              codCliente: 'CLI001',
              razonSocial: 'Cliente Demo',
              estado: 0,
              numeroVisible: 42,
              total: 20,
              fecha: '2026-06-02T10:00:00Z',
              puedeEditar: true,
              puedeEliminar: true,
              puedeCopiar: true,
            },
          ],
          metadata: { fecha_proceso: '2026-06-02T12:00:00Z' },
        },
      }),
    });
  });
}

export async function login(page: Page) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('supervisor.mvp');
  await page.locator('input[name="password"]').fill('secret');
  await page.getByTestId('login-submit').click();
  await expect(page).toHaveURL(/\/dashboard/);
}

export async function seleccionarClienteDemo(
  page: Page,
  options?: { waitArticulosCatalogAfterCliente?: boolean },
) {
  const waitArticulos = options?.waitArticulosCatalogAfterCliente ?? true;

  const cabeceraInicialResponse = page.waitForResponse(
    (response) => response.url().includes('/cabecera-inicial') && response.status() === 200,
  );
  const articulosResponse = waitArticulos
    ? page.waitForResponse(
        (response) => response.url().includes('/api/v1/articulos') && response.status() === 200,
      )
    : null;

  const clienteInput = page.getByTestId('cliente-select');
  await expect(clienteInput).toBeVisible({ timeout: 15_000 });
  await clienteInput.click();

  const clienteOverlay = page.locator('.dx-dropdowneditor-overlay').last();
  await expect(clienteOverlay.locator('.dx-list-item').filter({ hasText: 'Cliente Demo SA' })).toBeVisible({
    timeout: 10_000,
  });
  await clienteOverlay.locator('.dx-list-item').filter({ hasText: 'Cliente Demo SA' }).click();
  await cabeceraInicialResponse;
  if (articulosResponse) {
    await articulosResponse;
  }

  await expect(page.getByTestId('cliente-cargado')).toBeAttached({ timeout: 15_000 });
  await expect(page.getByTestId('cabecera-perfil')).toBeVisible({ timeout: 15_000 });
}

export async function abrirCargaPedidosDesdeMenu(page: Page) {
  const parametrosCargaResponse = page.waitForResponse(
    (response) =>
      response.url().includes('/config/parametros-carga') && response.status() === 200,
  );

  const { clickMenuProcess } = await import('../../helpers/menuSidebar');
  await clickMenuProcess(page, 'cargaPedidosPresupuestos');

  await expect(page).toHaveURL(/\/pedidos\/carga/, { timeout: 20_000 });
  await expect(page.getByTestId('page-pedidos-carga')).toBeVisible({ timeout: 30_000 });

  const parametrosResponse = await parametrosCargaResponse;
  const parametrosBody = (await parametrosResponse.json()) as {
    resultado: { articulosCargaBusquedaRemota?: boolean };
  };

  return parametrosBody.resultado;
}

export async function navegarCargaPedidosDesdeLogin(page: Page) {
  await login(page);
  await expect(page.getByTestId('page-dashboard')).toBeVisible({ timeout: 15_000 });
  return abrirCargaPedidosDesdeMenu(page);
}

export async function agregarArticuloRemotoDemo(page: Page) {
  await expect(page.getByTestId('form-articulo-carga')).toBeVisible();
  await expect(page.getByTestId('articulosRefresh')).toBeVisible();

  const articuloInput = page.getByTestId('articulo-select');
  await expect(articuloInput).toBeEnabled({ timeout: 15_000 });

  await articuloInput.click();
  await articuloInput.pressSequentially('ART-001', { delay: 40 });

  const busquedaResponse = page.waitForResponse((response) => {
    const url = response.url();
    return url.includes('/api/v1/articulos') && url.includes('q=') && response.status() === 200;
  });
  await articuloInput.press('Tab');
  await busquedaResponse;

  const agregarArticuloBtn = page.getByTestId('btn-agregar-articulo').getByRole('button');
  const articuloOverlay = page.locator('.dx-dropdowneditor-overlay').last();

  if (!(await agregarArticuloBtn.isEnabled().catch(() => false))) {
    const listItem = articuloOverlay.locator('.dx-list-item').filter({ hasText: 'ART-001' });
    if (await listItem.isVisible().catch(() => false)) {
      await listItem.click();
    } else {
      await page.getByTestId('articulosRefresh').getByRole('button').click();
      await expect(articuloOverlay.locator('.dx-list-item').filter({ hasText: 'ART-001' })).toBeVisible({
        timeout: 15_000,
      });
      await articuloOverlay.locator('.dx-list-item').filter({ hasText: 'ART-001' }).click();
    }
  }

  await expect(agregarArticuloBtn).toBeEnabled({ timeout: 25_000 });
  await agregarArticuloBtn.click();

  await expect(page.getByRole('gridcell', { name: 'ART-001' })).toBeVisible({ timeout: 15_000 });

  await cerrarDialogoRenglonSiAbierto(page);
}

async function cerrarDialogoRenglonSiAbierto(page: Page) {
  const editOverlay = page.locator('.dx-overlay-shader');
  if (await editOverlay.isVisible().catch(() => false)) {
    await page.getByRole('button', { name: 'Aplicar cambios' }).click();
    await expect(editOverlay).toBeHidden({ timeout: 15_000 });
  }
}

export async function agregarArticuloDemo(page: Page) {
  await expect(page.getByTestId('form-articulo-carga')).toBeVisible();

  await page.getByTestId('articulo-select').click();
  await page.getByTestId('articulo-select').pressSequentially('ART-', { delay: 40 });

  const agregarArticuloBtn = page.getByTestId('btn-agregar-articulo').getByRole('button');
  await expect(agregarArticuloBtn).toBeEnabled({ timeout: 15_000 });
  await page.getByTestId('btn-agregar-articulo').getByRole('button').click();
  await expect(page.getByRole('gridcell', { name: 'ART-001' })).toBeVisible({ timeout: 15_000 });

  await cerrarDialogoRenglonSiAbierto(page);
}

