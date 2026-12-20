import type { CellPreparedEvent } from 'devextreme/ui/data_grid';
import type { ConsultaMeta } from '../api/consultaApi';
import type { DataGridRowAction } from '../../../shared/ui/grids';
import { ConsultaInformePivotPage } from './ConsultaInformePivotPage';

type BaseRow = Record<string, unknown> & {
  id: string;
};

/** Listados comprobante (pedidos / presupuestos): misma superficie GEN-11/12 que informes. */
export type ConsultaComprobantePivotPageProps<TRecord extends BaseRow> = {
  pageTestId: string;
  pageTitleKey: string;
  menuRouteName: string;
  proceso: string;
  gridId: string;
  pivotConsultaId: string;
  testIdPrefix: string;
  loadData: () => Promise<{ items: TRecord[]; meta: ConsultaMeta | null }>;
  columns: React.ReactNode;
  rowActions?: DataGridRowAction<TRecord>[];
  headerExtra?: React.ReactNode;
  onCellPrepared?: (event: CellPreparedEvent) => void;
  emissionProcessCode?: string;
  refreshToken?: number;
};

export function ConsultaComprobantePivotPage<TRecord extends BaseRow>(
  props: ConsultaComprobantePivotPageProps<TRecord>,
) {
  return <ConsultaInformePivotPage<TRecord> {...props} />;
}