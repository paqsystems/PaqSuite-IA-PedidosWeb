import { useEffect, useMemo, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';
import type { CellPreparedEvent } from 'devextreme/ui/data_grid';
import { Column, Button as DataGridButton } from 'devextreme-react/data-grid';
import type { DataGridRowAction } from '../../../shared/ui/grids';
import { ConsultaGrillaPivotShellSdkAdapter } from '../../../shared/pivot/components/ConsultaGrillaPivotShellSdkAdapter';
import { PedidosWebProcessPageHead } from '../../../shared/ui/process/PedidosWebProcessPageHead';
import { processClassNames, ProcessDataGrid } from '@paqsuite/react-core';
import { useProcessGridSdkProps } from '../../../shared/grid/useProcessGridSdkProps';
import type { ConsultaMeta } from '../api/consultaApi';
import { ConsultaFechaProcesoMeta } from './ConsultaFechaProcesoMeta';
import { ConsultaEmitReportToolbarItem } from '../../emissions/ConsultaEmitReportToolbarItem';
import '../consultasShared.css';

type BaseRow = Record<string, unknown> & {
  id: string;
};

type ConsultaInformePivotPageProps<TRecord extends BaseRow> = {
  pageTestId: string;
  pageTitleKey: string;
  /** Ruta menú (`routeName`) para cabecera §4.3. */
  menuRouteName: string;
  proceso: string;
  gridId: string;
  pivotConsultaId: string;
  testIdPrefix: string;
  loadData: () => Promise<{ items: TRecord[]; meta: ConsultaMeta | null }>;
  columns: React.ReactNode;
  rowActions?: DataGridRowAction<TRecord>[];
  headerExtra?: React.ReactNode | ((state: { isLoading: boolean }) => React.ReactNode);
  enableDrillDown?: boolean;
  onCellPrepared?: (event: CellPreparedEvent) => void;
  emissionProcessCode?: string;
  refreshToken?: number;
};

export function ConsultaInformePivotPage<TRecord extends BaseRow>({
  pageTestId,
  pageTitleKey: _pageTitleKey,
  menuRouteName,
  proceso,
  gridId,
  pivotConsultaId,
  testIdPrefix,
  loadData,
  columns,
  rowActions = [],
  headerExtra,
  onCellPrepared,
  emissionProcessCode,
  refreshToken: externalRefreshToken = 0,
}: ConsultaInformePivotPageProps<TRecord>) {
  const { t, i18n } = useTranslation();
  const { accessToken, platform } = useProcessGridSdkProps();
  const [rows, setRows] = useState<TRecord[]>([]);
  const [meta, setMeta] = useState<ConsultaMeta | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [loadError, setLoadError] = useState<string | null>(null);
  const [refreshToken, setRefreshToken] = useState(0);
  const rowsRef = useRef<TRecord[]>([]);
  rowsRef.current = rows;

  const toolbarEnd = useMemo(
    () => (
      <>
        {emissionProcessCode ? (
          <ConsultaEmitReportToolbarItem
            emissionProcessCode={emissionProcessCode}
            disabled={isLoading || rows.length === 0}
          />
        ) : null}
      </>
    ),
    [emissionProcessCode, isLoading, rows.length],
  );

  useEffect(() => {
    let mounted = true;

    const load = async () => {
      const showBlockingLoader = rowsRef.current.length === 0;
      if (showBlockingLoader) {
        setIsLoading(true);
      }
      setLoadError(null);

      try {
        const result = await loadData();

        if (!mounted) {
          return;
        }

        setRows(result.items);
        setMeta(result.meta);
      } catch {
        if (!mounted) {
          return;
        }

        setRows([]);
        setMeta(null);
        setLoadError('grid.error.load');
      } finally {
        if (mounted) {
          setIsLoading(false);
        }
      }
    };

    void load();

    return () => {
      mounted = false;
    };
  }, [externalRefreshToken, loadData, refreshToken]);

  const resolvedHeaderExtra =
    typeof headerExtra === 'function' ? headerExtra({ isLoading }) : headerExtra;

  return (
    <section className={processClassNames.page} data-testid={pageTestId}>
      <PedidosWebProcessPageHead menuRouteName={menuRouteName} />
      {resolvedHeaderExtra}
      <ConsultaFechaProcesoMeta meta={meta} data-testid={`${testIdPrefix}FechaProceso`} />
      {loadError ? (
        <div role="alert" data-testid={`${testIdPrefix}Error`}>
          {t(loadError)}
        </div>
      ) : null}
      <ConsultaGrillaPivotShellSdkAdapter
        consultaId={pivotConsultaId}
        proceso={proceso}
        refreshToken={refreshToken}
        renderGridView={(pivotToggleLeading) => (
          <ProcessDataGrid
            key={`${gridId}-${i18n.language}`}
            proceso={proceso}
            gridId={gridId}
            dataSource={rows}
            keyExpr="id"
            loading={isLoading && rows.length === 0}
            locale={i18n.language}
            t={(key) => t(key)}
            accessToken={accessToken}
            platform={platform}
            onRefresh={() => setRefreshToken((value) => value + 1)}
            toolbarLeading={
              <>
                {pivotToggleLeading}
                {toolbarEnd}
              </>
            }
            onCellPrepared={onCellPrepared}
          >
            <Column dataField="id" visible={false} />
            {rowActions.length > 0 ? (
              <Column
                type="buttons"
                width={Math.max(44, rowActions.length * 40)}
                caption={t('grid.column.actions')}
              >
                {rowActions.map((action) => (
                  <DataGridButton
                    key={action.actionKey}
                    icon={action.icon}
                    hint={t(action.hintKey)}
                    visible={(cell) => {
                      const row = cell.row?.data as TRecord | undefined;
                      if (!row) {
                        return false;
                      }
                      if (action.visible === undefined) {
                        return true;
                      }
                      return typeof action.visible === 'function' ? action.visible(row) : action.visible;
                    }}
                    onClick={(event) => {
                      const row = event.row?.data as TRecord | undefined;
                      if (row) {
                        action.onClick?.(row);
                      }
                    }}
                  />
                ))}
              </Column>
            ) : null}
            {columns}
          </ProcessDataGrid>
        )}
      />
    </section>
  );
}
