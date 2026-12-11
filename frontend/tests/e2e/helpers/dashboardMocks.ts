import type { Page } from '@playwright/test';

export const minimalDashboardOperativo = {
  moneda: { simbolo: '$', codigo: 'ARS' },
  presupuestosActivos: { cantidad: 1, importe: 10, unidades: 4 },
  pedidosIngresados: { cantidad: 2, importe: 20, unidades: 8 },
  pedidosPendientes: { cantidad: 3, importe: 30, unidades: 12 },
  topClientePresupuestos: { cod_client: 'CLI001', razon_social: 'Cliente Demo', importe: 10 },
  topClientePedidosIngresados: { cod_client: 'CLI001', razon_social: 'Cliente Demo', importe: 20 },
  fechaCalculo: '2026-06-04T10:00:00Z',
};

export const minimalDashboardResumenMensual = {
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

export function menuItemsEnvelope(items: unknown[]) {
  return JSON.stringify({ error: 0, respuesta: 'ok', resultado: { items } });
}

export async function routeDashboardMocks(page: Page) {
  await page.route('**/api/v1/dashboard/operativo', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: minimalDashboardOperativo,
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
        resultado: minimalDashboardResumenMensual,
      }),
    });
  });
}

export async function routePublicConfigMock(page: Page, overrides: Record<string, unknown> = {}) {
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
          securityAdminEnabled: false,
          ...overrides,
        },
      }),
    });
  });
}