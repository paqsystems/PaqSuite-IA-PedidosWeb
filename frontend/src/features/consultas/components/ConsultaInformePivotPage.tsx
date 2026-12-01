import { useEffect, useMemo, useState } from 'react';
import { useTranslation } from 'react-i18next';
import type { CellPreparedEvent } from 'devextreme/ui/data_grid';
import { Column } from 'devextreme-react/data-grid';
import { ConsultaGrillaPivotShellSdkAdapter } from '../../../shared/pivot/components/ConsultaGrillaPivotShellSdkAdapter';
import { ProcessDataGrid } from '@paqsuite/react-core';
import type { ConsultaMeta } from '../api/consultaApi';
import { formatConsultaFechaProceso } from '../utils/formatConsultaFechaProceso';
import { ConsultaEmitReportToolbarItem } from '../../emissions/ConsultaEmitReportToolbarItem';

type BaseRow = Record<string, unknown> & {
  id: string;
};

type ConsultaInformePivotPageProps<TRecord extends BaseRow> = {
  pageTestId: string;
  pageTitleKey: string;
  proceso: string;
  gridId: string;
  pivotConsultaId: string;
  testIdPrefix: string;
  loadData: () => Promise<{ items: TRecord[]; meta: ConsultaMeta | null }>;
  columns: React.ReactNode;
  headerExtra?: React.ReactNode;
  enableDrillDown?: boolean;
  onCellPrepared?: (event: CellPreparedEvent) => void;
  emissionProcessCode?: string;
};

export function ConsultaInformePivotPage<TRecord extends BaseRow>({
  pageTestId,
  pageTitleKey,
  proceso,
  gridId,
  pivotConsultaId,
  testIdPrefix,
  loadData,
  columns,
  headerExtra,
  onCellPrepared,
  emissionProcessCode,
}: ConsultaInformePivotPageProps<TRecord>) {
  const { t, i18n } = useTranslation();
  const [rows, setRows] = useState<TRecord[]>([]);
  const [meta, setMeta] = useState<ConsultaMeta | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [loadError, setLoadError] = useState<string | null>(null);
  const [refreshToken, setRefreshToken] = useState(0);

  const fechaProcesoLabel = useMemo(() => {
    const rawValue = meta?.fecha_proceso;

    if (!rawValue) {
      return t('consultas.fechaProcesoSinDato');
    }

    return formatConsultaFechaProceso(rawValue, i18n.language);
  }, [i18n.language, meta?.fecha_proceso, t]);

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
      setIsLoading(true);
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
  }, [loadData, refreshToken, t]);

  return (
    <section data-testid={pageTestId}>
      <h2>{t(pageTitleKey)}</h2>
      <p>{t('consultas.fechaProceso', { value: fechaProcesoLabel })}</p>
      {headerExtra}
      {loadError ? (
        <div role="alert" data-testid={`${testIdPrefix}Error`}>
          {loadError}
        </div>
      ) : null}
      <ConsultaGrillaPivotShellSdkAdapter
        consultaId={pivotConsultaId}
        proceso={proceso}
        refreshToken={refreshToken}
        gridContent={
          <ProcessDataGrid
            proceso={proceso}
            gridId={gridId}
            dataSource={rows}
            keyExpr="id"
            loading={isLoading}
            locale={i18n.language}
            t={(key) => t(key)}
            onRefresh={() => setRefreshToken((value) => value + 1)}
            toolbarLeading={toolbarEnd}
            onCellPrepared={onCellPrepared}
          >
            <Column dataField="id" visible={false} />
            {columns}
          </ProcessDataGrid>
        }
      />
    </section>
  );
}
