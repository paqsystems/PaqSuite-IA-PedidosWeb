import { useCallback, useMemo, useState } from 'react';
import { useTranslation } from 'react-i18next';
import Tabs from 'devextreme-react/tabs';
import { Column } from 'devextreme-react/data-grid';
import { ComprobanteConsultaColumns } from '../../consultas/components/ComprobanteConsultaColumns';
import { ConsultaComprobantePivotPage } from '../../consultas/components/ConsultaComprobantePivotPage';
import { useComprobanteConsultaActions } from '../../consultas/hooks/useComprobanteConsultaActions';
import {
  fetchPresupuestosActivos,
  fetchPresupuestosCerrados,
  type PresupuestoConsultaRow,
} from '../../consultas/api/consultaApi';
import type { DataGridRowAction } from '../../../shared/ui/grids';
import { PresupuestoCierreDialog } from '../components/PresupuestoCierreDialog';
import { PresupuestoCierreDetalleDialog } from '../components/PresupuestoCierreDetalleDialog';

const presupuestosTabItems = [
  { id: 'activos', labelKey: 'presupuestos.tabs.activos' },
  { id: 'cerrados', labelKey: 'presupuestos.tabs.cerrados' },
] as const;

type PresupuestosTabId = (typeof presupuestosTabItems)[number]['id'];

function resolveProceso(tabId: PresupuestosTabId): string {
  return tabId === 'activos' ? 'pw_presupuestosactivos' : 'pw_presupuestoscerrados';
}

function resolvePivotConsultaId(tabId: PresupuestosTabId): string {
  return tabId === 'activos' ? 'CONSULTA_PRESUPUESTOS_ACTIVOS' : 'CONSULTA_PRESUPUESTOS_CERRADOS';
}

export function PresupuestosWebView() {
  const { t } = useTranslation();
  const [activeTabId, setActiveTabId] = useState<PresupuestosTabId>('activos');
  const [refreshToken, setRefreshToken] = useState(0);
  const [cierreTarget, setCierreTarget] = useState<PresupuestoConsultaRow | null>(null);
  const [cierreDialogVisible, setCierreDialogVisible] = useState(false);
  const [cierreDetalleTarget, setCierreDetalleTarget] = useState<PresupuestoConsultaRow | null>(null);
  const [cierreDetalleVisible, setCierreDetalleVisible] = useState(false);

  const reloadGrid = useCallback(() => {
    setRefreshToken((value) => value + 1);
  }, []);
  const { openCarga, handleCopiar } = useComprobanteConsultaActions();

  const proceso = resolveProceso(activeTabId);
  const gridId = proceso;
  const pivotConsultaId = resolvePivotConsultaId(activeTabId);

  const loadData = useCallback(
    () => (activeTabId === 'activos' ? fetchPresupuestosActivos() : fetchPresupuestosCerrados()),
    [activeTabId],
  );

  const tabLabels = useMemo(() => presupuestosTabItems.map((item) => t(item.labelKey)), [t]);
  const activeTabIndex = activeTabId === 'activos' ? 0 : 1;

  const handleTabChange = useCallback((tabIndex: number) => {
    setActiveTabId(tabIndex === 0 ? 'activos' : 'cerrados');
  }, []);

  const rowActions: DataGridRowAction<PresupuestoConsultaRow>[] = useMemo(
    () => [
      {
        actionKey: 'ver',
        icon: 'find',
        hintKey: 'grid.action.view',
        onClick: (row) => {
          if (activeTabId === 'cerrados') {
            setCierreDetalleTarget(row);
            setCierreDetalleVisible(true);
            return;
          }

          openCarga(row, 'ver', 'presupuesto');
        },
      },
      {
        actionKey: 'editar',
        icon: 'edit',
        hintKey: 'grid.action.edit',
        visible: (row) => activeTabId === 'activos' && row.puedeEditar,
        onClick: (row) => {
          openCarga(row, 'editar', 'presupuesto');
        },
      },
      {
        actionKey: 'convertir',
        icon: 'redo',
        hintKey: 'grid.action.convert',
        visible: (row) => activeTabId === 'activos' && row.puedeConvertir,
        onClick: (row) => {
          openCarga(row, 'convertir', 'presupuesto');
        },
      },
      {
        actionKey: 'cerrar',
        icon: 'close',
        hintKey: 'grid.action.close',
        visible: (row) => activeTabId === 'activos' && row.puedeCerrar,
        onClick: (row) => {
          setCierreTarget(row);
          setCierreDialogVisible(true);
        },
      },
      {
        actionKey: 'copiar',
        icon: 'copy',
        hintKey: 'grid.action.copy',
        visible: (row) => activeTabId === 'activos' && row.puedeCopiar,
        onClick: (row) => {
          handleCopiar(row, 'presupuesto');
        },
      },
    ],
    [activeTabId, handleCopiar, openCarga],
  );

  const tabsHeader = (
    <Tabs
      dataSource={tabLabels}
      selectedIndex={activeTabIndex}
      onSelectedIndexChange={(tabIndex) => handleTabChange(Number(tabIndex))}
      elementAttr={{ 'data-testid': 'presupuestos-tabs-99-98' }}
    />
  );

  return (
    <>
      <ConsultaComprobantePivotPage<PresupuestoConsultaRow>
        key={activeTabId}
        pageTestId="page-presupuestos-ingresados"
        pageTitleKey="pages.presupuestosIngresados"
        menuRouteName="/presupuestos/ingresados"
        proceso={proceso}
        gridId={gridId}
        pivotConsultaId={pivotConsultaId}
        testIdPrefix="presupuestosIngresados"
        loadData={loadData}
        refreshToken={refreshToken}
        rowActions={rowActions}
        headerExtra={tabsHeader}
        emissionProcessCode="pw_presupuestosingresados"
        columns={
          <ComprobanteConsultaColumns
            t={t}
            extraColumns={
              activeTabId === 'cerrados' ? (
                <>
                  <Column dataField="cierre.motivoDescripcion" caption={t('presupuestos.cierreDetalle.motivo')} />
                  <Column
                    dataField="cierre.fechaCierre"
                    caption={t('presupuestos.cierreDetalle.fecha')}
                    dataType="date"
                    format="dd/MM/yyyy"
                  />
                </>
              ) : null
            }
          />
        }
      />
      <PresupuestoCierreDialog
        visible={cierreDialogVisible}
        presupuesto={cierreTarget}
        onClose={() => {
          setCierreDialogVisible(false);
          setCierreTarget(null);
        }}
        onClosed={reloadGrid}
      />
      <PresupuestoCierreDetalleDialog
        visible={cierreDetalleVisible}
        presupuesto={cierreDetalleTarget}
        onClose={() => {
          setCierreDetalleVisible(false);
          setCierreDetalleTarget(null);
        }}
      />
    </>
  );
}