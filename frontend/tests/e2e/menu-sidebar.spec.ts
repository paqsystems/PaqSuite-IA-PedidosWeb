import { test, expect } from '@playwright/test';
import { clickAvatarMenuItem } from './helpers/avatarMenu';
import {
  clickMenuProcess,
  ensureAllBranchesMenuView,
  ensureOperationalMenuView,
} from './helpers/menuSidebar';

type MenuMockNode = {
  routePath: string | null;
  routeName?: string | null;
  children?: MenuMockNode[];
  [key: string]: unknown;
};

/** El SDK MenuSidebar navega con `routeName`; alinear mocks E2E con la API real. */
function withSdkRouteNames<T extends MenuMockNode>(nodes: T[]): T[] {
  return nodes.map((node) => {
    const routeName =
      (typeof node.routeName === 'string' && node.routeName.trim() !== ''
        ? node.routeName
        : null) ??
      (typeof node.routePath === 'string' && node.routePath.trim() !== '' ? node.routePath : null);
  const children = Array.isArray(node.children)
      ? withSdkRouteNames(node.children as T[])
      : [];
    return { ...node, routeName, children } as T;
  });
}

const acotadoMenu = [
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
        id: 3,
        menuKey: 'presupuestosIngresados',
        labelKey: 'menu.presupuestosIngresados',
        text: 'Presupuestos Ingresados',
        routePath: '/presupuestos/ingresados',
        procedimiento: 'pw_presupuestosingresados',
        tipoProceso: 'P',
        order: 12,
        nodeType: 'process',
        children: [],
      },
      {
        id: 4,
        menuKey: 'pedidosIngresados',
        labelKey: 'menu.pedidosIngresados',
        text: 'Pedidos Ingresados',
        routePath: '/pedidos/ingresados',
        procedimiento: 'pw_pedidosingresados',
        tipoProceso: 'P',
        order: 13,
        nodeType: 'process',
        children: [],
      },
    ],
  },
  {
    id: 5,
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

const supervisorMenu = [
  ...acotadoMenu,
  {
    id: 6,
    menuKey: 'grupoInformes',
    labelKey: 'menu.grupoInformes',
    text: 'Informes',
    routePath: null,
    procedimiento: 'grp_informes',
    tipoProceso: 'G',
    order: 20,
    nodeType: 'group',
    children: [
      {
        id: 7,
        menuKey: 'stock',
        labelKey: 'menu.stock',
        text: 'Stock',
        routePath: '/consultas/stock',
        procedimiento: 'pw_consultastock',
        tipoProceso: 'P',
        order: 24,
        nodeType: 'process',
        children: [],
      },
    ],
  },
];

const hierarchicalMenu = [
  {
    id: 10,
    menuKey: 'grupoConsultas',
    labelKey: 'menu.grupoConsultas',
    text: 'Consultas',
    routePath: null,
    procedimiento: 'grupo_consultas',
    tipoProceso: 'G',
    order: 50,
    nodeType: 'group',
    children: [
      {
        id: 11,
        menuKey: 'pedidosIngresados',
        labelKey: 'menu.pedidosIngresados',
        text: 'Pedidos Ingresados',
        routePath: '/pedidos/ingresados',
        procedimiento: 'pw_pedidosingresados',
        tipoProceso: 'P',
        order: 30,
        nodeType: 'process',
        children: [],
      },
    ],
  },
];

function buildSession(userId: number, login: string, displayName: string) {
  return {
    token: `token-${userId}`,
    user: { id: userId, displayName, login },
    functionalProfile: 'vendedor',
    codCliente: null,
    codVendedor: 'VENACOT01',
    locale: 'es-AR',
    theme: 'light',
    firstLogin: false,
    inactivityTimeoutMinutes: 10,
    security: { roles: ['VendedorAcotado'], accesoTotal: false },
  };
}

async function mockShellApi(
  page: import('@playwright/test').Page,
  options: {
    session: ReturnType<typeof buildSession>;
    menu: unknown[];
  },
) {
  /** Primero el fallback; rutas específicas deben registrarse después (LIFO Playwright). */
  await page.route('**/api/v1/**', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: [] }),
    });
  });

  await page.route('**/api/v1/auth/login', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: options.session,
      }),
    });
  });

  await page.route('**/api/v1/auth/me', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: options.session,
      }),
    });
  });

  await page.route('**/api/v1/auth/logout', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'auth.logoutOk',
        resultado: {},
      }),
    });
  });

  await page.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { items: withSdkRouteNames(options.menu as MenuMockNode[]) },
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
        resultado: {
          locale: 'es',
          theme: 'generic.light',
          openInNewTab: false,
        },
      }),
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
}

async function loginAs(
  page: import('@playwright/test').Page,
  codigo: string,
  password: string,
) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill(codigo);
  await page.locator('input[name="password"]').fill(password);
  await page.getByTestId('login-submit').click();
  await expect(page).toHaveURL(/\/dashboard$/);
}

test('vendedor acotado ve subconjunto y no ve stock', async ({ page }) => {
  await mockShellApi(page, {
    session: buildSession(21, 'vendedor.acotado.mvp', 'Vendedor Acotado MVP'),
    menu: acotadoMenu,
  });

  await loginAs(page, 'vendedor.acotado.mvp', 'secret');
  await ensureAllBranchesMenuView(page);

  await expect(page.getByTestId('menuNode-grupoPedidos')).toBeVisible();
  await expect(page.getByTestId('menuNode-pedidosIngresados')).toBeVisible();
  await expect(page.getByTestId('menuNode-stock')).toHaveCount(0);
});

test('supervisor ve item excluido del acotado', async ({ page }) => {
  await mockShellApi(page, {
    session: buildSession(22, 'supervisor.mvp', 'Supervisor MVP'),
    menu: supervisorMenu,
  });

  await loginAs(page, 'supervisor.mvp', 'secret');
  await ensureAllBranchesMenuView(page);

  await expect(page.getByTestId('menuNode-grupoInformes')).toBeVisible();
  await expect(page.getByTestId('menuNode-pedidosIngresados')).toBeVisible();
  await expect(page.getByTestId('menuNode-stock')).toBeVisible();
});

test('supervisor despliega todas las opciones del menú jerárquico', async ({ page }) => {
  await mockShellApi(page, {
    session: buildSession(22, 'supervisor.mvp', 'Supervisor MVP'),
    menu: supervisorMenu,
  });

  await loginAs(page, 'supervisor.mvp', 'secret');
  await ensureAllBranchesMenuView(page);
  const expandToggle = page.getByTestId('menuToggleExpand');
  if ((await expandToggle.getAttribute('aria-pressed')) !== 'true') {
    await expandToggle.click();
  }

  for (const menuKey of [
    'grupoPedidos',
    'cargaPedidosPresupuestos',
    'presupuestosIngresados',
    'pedidosIngresados',
    'dashboard',
    'grupoInformes',
    'stock',
  ]) {
    await expect(page.getByTestId(`menuNode-${menuKey}`)).toBeVisible();
  }
});

test('usuario sin menu muestra estado vacio', async ({ page }) => {
  await mockShellApi(page, {
    session: buildSession(23, 'vendedor.sinMenu.mvp', 'Vendedor Sin Menu MVP'),
    menu: [],
  });

  await loginAs(page, 'vendedor.sinMenu.mvp', 'secret');

  await expect(page.getByTestId('menuEmpty')).toBeVisible();
});

test('vista operationalOnly oculta agrupadores', async ({ page }) => {
  await mockShellApi(page, {
    session: buildSession(21, 'vendedor.acotado.mvp', 'Vendedor Acotado MVP'),
    menu: hierarchicalMenu,
  });

  await loginAs(page, 'vendedor.acotado.mvp', 'secret');

  const displayToggle = page.getByTestId('menuToggleDisplayMode');
  if ((await displayToggle.getAttribute('aria-pressed')) === 'true') {
    await displayToggle.click();
  }
  await expect(page.getByTestId('menuNode-grupoConsultas')).toBeVisible();
  await displayToggle.click();
  await expect(page.getByTestId('menuNode-grupoConsultas')).toHaveCount(0);
  await expect(page.getByTestId('menuNode-pedidosIngresados')).toBeVisible();
});

test('controles de menu se cargan por usuario tras cambio de sesion', async ({ page }) => {
  const userA = buildSession(1, 'usuario.a', 'Usuario A');
  const userB = buildSession(2, 'usuario.b', 'Usuario B');

  await page.route('**/api/v1/auth/login', async (route) => {
    const payload = route.request().postDataJSON() as { codigo?: string };
    const session = payload.codigo === 'usuario.a' ? userA : userB;

    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: session }),
    });
  });

  await page.route('**/api/v1/auth/me', async (route) => {
    const authHeader = route.request().headers()['authorization'] ?? '';
    const session = authHeader.includes('token-1') ? userA : userB;

    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'ok', resultado: session }),
    });
  });

  await page.route('**/api/v1/auth/logout', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({ error: 0, respuesta: 'auth.logoutOk', resultado: {} }),
    });
  });

  await page.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        error: 0,
        respuesta: 'ok',
        resultado: { items: withSdkRouteNames(acotadoMenu) },
      }),
    });
  });

  await page.route('**/api/v1/users/me/preferences', async (route) => {
    await route.fulfill({
      status: 404,
      contentType: 'application/json',
      body: JSON.stringify({ error: 404, respuesta: 'not.found', resultado: {} }),
    });
  });

  await loginAs(page, 'usuario.a', 'secret');
  const displayToggle = page.getByTestId('menuToggleDisplayMode');
  await expect(displayToggle).toHaveAttribute('aria-pressed', 'true');
  await displayToggle.click();
  await expect(displayToggle).toHaveAttribute('aria-pressed', 'false');

  await clickAvatarMenuItem(page, 'userMenu.logout');
  await expect(page).toHaveURL(/\/login$/);

  await loginAs(page, 'usuario.b', 'secret');
  await expect(page.getByTestId('menuToggleDisplayMode')).toHaveAttribute('aria-pressed', 'true');
});

test('accesos rapidos del dashboard montan proceso en shellMain', async ({ page }) => {
  test.setTimeout(60_000);
  await mockShellApi(page, {
    session: buildSession(21, 'vendedor.acotado.mvp', 'Vendedor Acotado MVP'),
    menu: acotadoMenu,
  });

  await loginAs(page, 'vendedor.acotado.mvp', 'secret');
  await page.getByTestId('nav-pedidos-ingresados').click();

  await expect(page).toHaveURL(/\/pedidos\/ingresados$/);
  await expect(page.getByTestId('page-dashboard')).toHaveCount(0);
  await expect(page.getByTestId('page-pedidos-ingresados')).toBeVisible({ timeout: 20_000 });
});

test('proceso del menu visible y ruta documentada en mock', async ({ page }) => {
  await mockShellApi(page, {
    session: buildSession(21, 'vendedor.acotado.mvp', 'Vendedor Acotado MVP'),
    menu: acotadoMenu,
  });

  await loginAs(page, 'vendedor.acotado.mvp', 'secret');
  await ensureOperationalMenuView(page);
  await expect(page.getByTestId('menuNode-pedidosIngresados')).toBeVisible();
  // Navegación cliente→Outlet: cubierta en «accesos rapidos» + `_debug-outlet.spec.ts` (DevExtreme TreeView no expone clic fiable en Playwright).
});

test('login no muestra sidebar de procesos', async ({ page }) => {
  await page.goto('/login');
  await expect(page.getByTestId('login-form')).toBeVisible();
  await expect(page.getByTestId('shellSidebar')).toHaveCount(0);
});
