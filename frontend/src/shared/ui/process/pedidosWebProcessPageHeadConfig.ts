export type PedidosWebProcessPageHeadFallbacks = {
  titleKey: string;
  subtitleKey: string;
  defaultIconName: string;
  headTestId: string;
};

const FALLBACKS_BY_ROUTE: Record<string, PedidosWebProcessPageHeadFallbacks> = {
  '/pedidos/carga': {
    titleKey: 'pages.pedidosCarga',
    subtitleKey: 'menu.cargaPedidosPresupuestos.description',
    defaultIconName: 'cart',
    headTestId: 'pedidosCargaHead',
  },
  '/pedidos/importacion-masiva': {
    titleKey: 'pages.importacionMasiva',
    subtitleKey: 'menu.pw_importacionmasiva.description',
    defaultIconName: 'upload',
    headTestId: 'importacionMasivaHead',
  },
  '/presupuestos/ingresados': {
    titleKey: 'pages.presupuestosIngresados',
    subtitleKey: 'menu.presupuestosIngresados.description',
    defaultIconName: 'doc',
    headTestId: 'presupuestosIngresadosHead',
  },
  '/pedidos/ingresados': {
    titleKey: 'pages.pedidosIngresados',
    subtitleKey: 'menu.pedidosIngresados.description',
    defaultIconName: 'orderedlist',
    headTestId: 'pedidosIngresadosHead',
  },
  '/pedidos/pendientes': {
    titleKey: 'pages.pedidosPendientes',
    subtitleKey: 'menu.pedidosPendientes.description',
    defaultIconName: 'clock',
    headTestId: 'pedidosPendientesHead',
  },
  '/pedidos/detalle': {
    titleKey: 'pages.consultaDetallePedidos',
    subtitleKey: 'menu.detallePedidos.description',
    defaultIconName: 'detailslayout',
    headTestId: 'detallePedidosHead',
  },
  '/consultas/deuda': {
    titleKey: 'pages.consultaDeuda',
    subtitleKey: 'menu.deudaClientes.description',
    defaultIconName: 'money',
    headTestId: 'consultaDeudaHead',
  },
  '/consultas/cheques': {
    titleKey: 'pages.consultaCheques',
    subtitleKey: 'menu.chequesCartera.description',
    defaultIconName: 'check',
    headTestId: 'consultaChequesHead',
  },
  '/consultas/historial': {
    titleKey: 'pages.consultaHistorial',
    subtitleKey: 'menu.historialVentas.description',
    defaultIconName: 'chart',
    headTestId: 'consultaHistorialHead',
  },
  '/consultas/stock': {
    titleKey: 'pages.consultaStock',
    subtitleKey: 'menu.stock.description',
    defaultIconName: 'box',
    headTestId: 'consultaStockHead',
  },
  '/integracion/logs': {
    titleKey: 'menu.logsIntegracion',
    subtitleKey: 'menu.logsIntegracion.description',
    defaultIconName: 'event',
    headTestId: 'logsIntegracionHead',
  },
  '/general/parametros': {
    titleKey: 'menu.consultaParametros',
    subtitleKey: 'menu.consultaParametros.description',
    defaultIconName: 'preferences',
    headTestId: 'consultaParametrosHead',
  },
  '/general/diseniador-reportes': {
    titleKey: 'menu.diseniadorReportes',
    subtitleKey: 'menu.diseniadorReportes.description',
    defaultIconName: 'palette',
    headTestId: 'diseniadorReportesHead',
  },
  '/excel-import/historial': {
    titleKey: 'menu.historialImportExcel',
    subtitleKey: 'menu.historialImportExcel.description',
    defaultIconName: 'export',
    headTestId: 'historialImportExcelHead',
  },
  '/general/tareas-programadas': {
    titleKey: 'menu.tareasProgramadas',
    subtitleKey: 'menu.tareasProgramadas.description',
    defaultIconName: 'clock',
    headTestId: 'tareasProgramadasHead',
  },
};

export function resolvePedidosWebProcessPageHeadFallbacks(
  menuRouteName: string,
): PedidosWebProcessPageHeadFallbacks {
  return (
    FALLBACKS_BY_ROUTE[menuRouteName] ?? {
      titleKey: menuRouteName,
      subtitleKey: 'menu.generic.description',
      defaultIconName: 'product',
      headTestId: 'processPageHead',
    }
  );
}