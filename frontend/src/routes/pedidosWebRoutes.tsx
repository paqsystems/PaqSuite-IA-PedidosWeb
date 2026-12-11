import type { ReactElement } from 'react';
import { ParametrosConsultaPage } from '../features/config/pages/ParametrosConsultaPage';
import { ChequesPage } from '../features/consultas/pages/ChequesPage';
import { DetallePedidosPage } from '../features/consultas/pages/DetallePedidosPage';
import { DeudaPage } from '../features/consultas/pages/DeudaPage';
import { HistorialVentasPage } from '../features/consultas/pages/HistorialVentasPage';
import { StockPage } from '../features/consultas/pages/StockPage';
import { ExcelImportHistoryPage } from '../features/excelImport/pages/ExcelImportHistoryPage';
import { ExcelImportProcessPage } from '../features/excelImport/pages/ExcelImportProcessPage';
import { ExcelStagingGridPage } from '../features/excelImport/pages/ExcelStagingGridPage';
import { DiseniadorReportesPage } from '../features/gen/pages/DiseniadorReportesPage';
import { IntegracionLogsPage } from '../features/integracion/pages/IntegracionLogsPage';
import { mvpMenuRoutePaths } from '../features/menu/mvpMenuRoutes';
import { ImportacionMasivaPage } from '../features/pedidos/importacionMasiva/pages/ImportacionMasivaPage';
import { PedidosCargaPage } from '../features/pedidos/pages/PedidosCargaPage';
import { PedidosIngresadosPage } from '../features/pedidos/pages/PedidosIngresadosPage';
import { PedidosPendientesPage } from '../features/pedidos/pages/PedidosPendientesPage';
import { PresupuestosPage } from '../features/presupuestos/pages/PresupuestosPage';
import { TratativasPage } from '../features/presupuestos/pages/TratativasPage';
import { DashboardPage } from '../features/shell/pages/DashboardPage';

export type PedidosWebRoutePath = (typeof mvpMenuRoutePaths)[number];

export type PedidosWebRoute = {
  path: PedidosWebRoutePath;
  element: ReactElement;
};

/**
 * Import estático en rutas MVP: en dev, `React.lazy` dejó el Outlet colgado en Suspense
 * (la URL cambiaba y el proceso anterior seguía visible). Smoke y navegación menú requieren montaje fiable.
 * No compensar con `window.location.assign` / hard reload: remonta AuthProvider y borra el shell.
 * SoT: SPEC-101-09 § Historial — navegación menú SPA.
 */
export const pedidosWebRoutes: PedidosWebRoute[] = [
  { path: '/pedidos/carga', element: <PedidosCargaPage /> },
  { path: '/pedidos/importacion-masiva', element: <ImportacionMasivaPage /> },
  { path: '/presupuestos/ingresados', element: <PresupuestosPage /> },
  { path: '/pedidos/ingresados', element: <PedidosIngresadosPage /> },
  { path: '/pedidos/pendientes', element: <PedidosPendientesPage /> },
  { path: '/pedidos/detalle', element: <DetallePedidosPage /> },
  { path: '/consultas/deuda', element: <DeudaPage /> },
  { path: '/consultas/cheques', element: <ChequesPage /> },
  { path: '/consultas/historial', element: <HistorialVentasPage /> },
  { path: '/consultas/stock', element: <StockPage /> },
  { path: '/presupuestos/tratativas', element: <TratativasPage /> },
  { path: '/dashboard', element: <DashboardPage /> },
  { path: '/integracion/logs', element: <IntegracionLogsPage /> },
  { path: '/general/parametros', element: <ParametrosConsultaPage /> },
  { path: '/general/diseniador-reportes', element: <DiseniadorReportesPage /> },
  { path: '/excel-import/historial', element: <ExcelImportHistoryPage /> },
  { path: '/excel-import/procesos/:codigoProceso', element: <ExcelImportProcessPage /> },
  { path: '/excel-import/lotes/:guidImportacion', element: <ExcelStagingGridPage /> },
];