import { useCallback, useMemo, useState } from 'react';
import { useTranslation } from 'react-i18next';
import { ConsultaComprobantePivotPage } from '../../consultas/components/ConsultaComprobantePivotPage';
import { ComprobanteConsultaColumns } from '../../consultas/components/ComprobanteConsultaColumns';
import { useComprobanteConsultaActions } from '../../consultas/hooks/useComprobanteConsultaActions';
import { fetchPedidosIngresados, type PedidoConsultaRow } from '../../consultas/api/consultaApi';
import type { DataGridRowAction } from '../../../shared/ui/grids';

const proceso = 'pw_pedidosingresados';
const gridId = 'pw_pedidosingresados';
const pivotConsultaId = 'CONSULTA_PEDIDOS_INGRESADOS';

export function PedidosIngresadosWebView() {
  const { t } = useTranslation();
  const [refreshToken, setRefreshToken] = useState(0);
  const reloadGrid = useCallback(() => {
    setRefreshToken((value) => value + 1);
  }, []);
  const { openCarga, handleCopiar, handleEliminarPedido } = useComprobanteConsultaActions({
    onChanged: reloadGrid,
  });
  const loadData = useCallback(() => fetchPedidosIngresados(), []);

  const rowActions: DataGridRowAction<PedidoConsultaRow>[] = useMemo(
    () => [
      {
        actionKey: 'ver',
        icon: 'find',
        hintKey: 'grid.action.view',
        onClick: (row) => {
          openCarga(row, 'ver');
        },
      },
      {
        actionKey: 'editar',
        icon: 'edit',
        hintKey: 'grid.action.edit',
        visible: (row) => row.puedeEditar,
        onClick: (row) => {
          openCarga(row, 'editar');
        },
      },
      {
        actionKey: 'eliminar',
        icon: 'trash',
        hintKey: 'grid.action.delete',
        visible: (row) => row.puedeEliminar,
        onClick: (row) => {
          void handleEliminarPedido(row);
        },
      },
      {
        actionKey: 'copiar',
        icon: 'copy',
        hintKey: 'grid.action.copy',
        visible: (row) => row.puedeCopiar,
        onClick: (row) => {
          handleCopiar(row);
        },
      },
    ],
    [handleCopiar, handleEliminarPedido, openCarga],
  );

  return (
    <ConsultaComprobantePivotPage<PedidoConsultaRow>
      pageTestId="page-pedidos-ingresados"
      pageTitleKey="pages.pedidosIngresados"
      menuRouteName="/pedidos/ingresados"
      proceso={proceso}
      gridId={gridId}
      pivotConsultaId={pivotConsultaId}
      testIdPrefix="pedidosIngresados"
      loadData={loadData}
      rowActions={rowActions}
      refreshToken={refreshToken}
      columns={<ComprobanteConsultaColumns t={t} />}
      emissionProcessCode="pw_pedidosingresados"
    />
  );
}