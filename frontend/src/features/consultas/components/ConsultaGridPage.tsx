import { useEffect, useMemo, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';
import { Column } from 'devextreme-react/data-grid';
import { useGridLayouts } from '../../gridLayouts/hooks/useGridLayouts';
import { DataGridDx, type DataGridDxHandle, type DataGridRowAction } from '../../../shared/ui/grids';
import type { ConsultaMeta } from '../api/consultaApi';
import { GridRefreshButton } from './GridRefreshButton';
import { ConsultaFechaProcesoMeta } from './ConsultaFechaProcesoMeta';
import { ConsultaEmitReportToolbarItem } from '../../emissions/ConsultaEmitReportToolbarItem';
import '../consultasShared.css';

type BaseRow = Record<string, unknown> & {
  id: string;
};

type ConsultaGridPageProps<TRecord extends BaseRow> = {
  pageTestId: string;
  pageTitleKey: string;
  proceso: string;
  gridId: string;
  loadData: () => Promise<{ items: TRecord[]; meta: ConsultaMeta | null }>;
  columns: React.ReactNode;
  rowActions: DataGridRowAction<TRecord>[];
  refreshToken?: number;
  /** Código catálogo GEN-15 (p. ej. pw_pedidosingresados). */
  emissionProcessCode?: string;
};

export function ConsultaGridPage<TRecord extends BaseRow>({
  pageTestId,
  pageTitleKey,
  proceso,
  gridId,
  loadData,
  columns,
  rowActions,
  refreshToken = 0,
  emissionProcessCode,
}: ConsultaGridPageProps<TRecord>) {
  const { t, i18n } = useTranslation();
  const gridRef = useRef<DataGridDxHandle>(null);
  const { toolbar: layoutToolbar, saveAsDialog } = useGridLayouts({
    proceso,
    gridId,
    gridRef,
  });
  const [rows, setRows] = useState<TRecord[]>([]);
  const [meta, setMeta] = useState<ConsultaMeta | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [loadError, setLoadError] = useState<string | null>(null);
  const [internalRefreshToken, setInternalRefreshToken] = useState(0);
  const effectiveRefreshToken = refreshToken + internalRefreshToken;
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
        <GridRefreshButton onRefresh={() => setInternalRefreshToken((value) => value + 1)} />
        {layoutToolbar}
      </>
    ),
    [emissionProcessCode, isLoading, layoutToolbar, rows.length],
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
        setLoadError(t('grid.error.load'));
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
  }, [effectiveRefreshToken, loadData, t]);
        }
      }
    };

    void load();

    return () => {
      mounted = false;
    };
  }, [effectiveRefreshToken, i18n.language, loadData, t]);

  return (
    <section data-testid={pageTestId}>
      <h2>{t(pageTitleKey)}</h2>
      <p>{t('consultas.fechaProceso', { value: fechaProcesoLabel })}</p>
      <DataGridDx<TRecord>
        ref={gridRef}
        proceso={proceso}
        gridId={gridId}
        dataSource={rows}
        keyExpr="id"
        isLoading={isLoading}
        loadError={loadError}
        toolbarEnd={toolbarEnd}
        rowActions={rowActions}
      >
        <Column dataField="id" visible={false} />
        {columns}
      </DataGridDx>
      {saveAsDialog}
    </section>
  );
}
