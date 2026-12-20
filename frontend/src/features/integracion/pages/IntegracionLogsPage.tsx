import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';
import DateBox from 'devextreme-react/date-box';
import SelectBox from 'devextreme-react/select-box';
import { Column } from 'devextreme-react/data-grid';
import { isNativeApp } from '../../../shared/platform/isNativeApp';
import { DataGridDx } from '../../../shared/ui/grids';
import { PedidosWebProcessPageHead } from '../../../shared/ui/process/PedidosWebProcessPageHead';
import { ProcessFilterField } from '../../../shared/ui/process/ProcessFilterField';
import { ProcessFilterSearchButton } from '../../../shared/ui/process/ProcessFilterSearchButton';
import { ProcessFiltersCard } from '../../../shared/ui/process/ProcessFiltersCard';
import { fetchIntegracionLogs, type IntegracionLogRow } from '../api/integracionApi';
import { IntegracionLogsMobileView } from './IntegracionLogsMobileView';

const proceso = 'pw_logsintegracion';
const gridId = 'pw_logsintegracion';

const severidadOptions = ['info', 'warning', 'error'] as const;

export function IntegracionLogsPage() {
  if (isNativeApp()) {
    return <IntegracionLogsMobileView />;
  }

  return <IntegracionLogsWebView />;
}

function IntegracionLogsWebView() {
  const { t } = useTranslation();
  const [draftFechaDesde, setDraftFechaDesde] = useState<Date | null>(null);
  const [draftFechaHasta, setDraftFechaHasta] = useState<Date | null>(null);
  const [draftSeveridad, setDraftSeveridad] = useState<string | null>(null);
  const [appliedFechaDesde, setAppliedFechaDesde] = useState<Date | null>(null);
  const [appliedFechaHasta, setAppliedFechaHasta] = useState<Date | null>(null);
  const [appliedSeveridad, setAppliedSeveridad] = useState<string | null>(null);
  const [rows, setRows] = useState<IntegracionLogRow[]>([]);
  const [fechaProceso, setFechaProceso] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [loadError, setLoadError] = useState<string | null>(null);
  const [refreshToken, setRefreshToken] = useState(0);
  const rowsRef = useRef<IntegracionLogRow[]>([]);
  rowsRef.current = rows;

  const severidadDataSource = useMemo(
    () =>
      severidadOptions.map((value) => ({
        value,
        label: t(`integracion.severidad.${value}`),
      })),
    [t],
  );

  useEffect(() => {
    let mounted = true;
    const showBlockingLoader = rowsRef.current.length === 0;

    const loadLogs = async () => {
      if (showBlockingLoader) {
        setIsLoading(true);
      }
      setLoadError(null);
      try {
        const result = await fetchIntegracionLogs({
          fechaDesde: appliedFechaDesde ? appliedFechaDesde.toISOString() : null,
          fechaHasta: appliedFechaHasta ? appliedFechaHasta.toISOString() : null,
          severidad: appliedSeveridad,
        });
        if (!mounted) {
          return;
        }
        setRows(result.items);
        setFechaProceso(result.fechaProceso);
      } catch {
        if (!mounted) {
          return;
        }
        setRows([]);
        setFechaProceso(null);
        setLoadError(t('grid.error.load'));
      } finally {
        if (mounted) {
          setIsLoading(false);
        }
      }
    };

    void loadLogs();

    return () => {
      mounted = false;
    };
  }, [appliedFechaDesde, appliedFechaHasta, appliedSeveridad, refreshToken, t]);

  const handleSearch = useCallback(() => {
    if (
      draftFechaDesde === appliedFechaDesde &&
      draftFechaHasta === appliedFechaHasta &&
      draftSeveridad === appliedSeveridad
    ) {
      setRefreshToken((value) => value + 1);
      return;
    }
    setAppliedFechaDesde(draftFechaDesde);
    setAppliedFechaHasta(draftFechaHasta);
    setAppliedSeveridad(draftSeveridad);
  }, [
    appliedFechaDesde,
    appliedFechaHasta,
    appliedSeveridad,
    draftFechaDesde,
    draftFechaHasta,
    draftSeveridad,
  ]);

  const fechaProcesoLabel = useMemo(() => {
    if (!fechaProceso) {
      return t('integracion.fechaProcesoSinDato');
    }
    return fechaProceso;
  }, [fechaProceso, t]);

  return (
    <section data-testid="page-integracion-logs">
      <PedidosWebProcessPageHead menuRouteName="/integracion/logs" />
      <p className="ps-filter-meta" data-testid="logsIntegracionFechaProceso">
        {t('integracion.fechaProceso', { value: fechaProcesoLabel })}
      </p>

      <ProcessFiltersCard data-testid="logsIntegracionFiltros">
        <ProcessFilterField label={t('integracion.filterDesde')}>
          <DateBox
            value={draftFechaDesde}
            onValueChanged={(event) => {
              setDraftFechaDesde((event.value as Date | null) ?? null);
            }}
            inputAttr={{ 'data-testid': 'logsIntegracionFilterDesde' }}
          />
        </ProcessFilterField>
        <ProcessFilterField label={t('integracion.filterHasta')}>
          <DateBox
            value={draftFechaHasta}
            onValueChanged={(event) => {
              setDraftFechaHasta((event.value as Date | null) ?? null);
            }}
            inputAttr={{ 'data-testid': 'logsIntegracionFilterHasta' }}
          />
        </ProcessFilterField>
        <ProcessFilterField label={t('integracion.filterSeveridad')}>
          <SelectBox
            dataSource={severidadDataSource}
            valueExpr="value"
            displayExpr="label"
            value={draftSeveridad}
            showClearButton={true}
            onValueChanged={(event) => {
              setDraftSeveridad((event.value as string | null) ?? null);
            }}
            inputAttr={{ 'data-testid': 'logsIntegracionFilterSeveridad' }}
          />
        </ProcessFilterField>
        <ProcessFilterSearchButton
          data-testid="logsIntegracionFilterBuscar"
          hintKey="integracion.aplicarFiltros"
          onClick={handleSearch}
        />
      </ProcessFiltersCard>

      <div data-testid="logsIntegracionGrid">
        <DataGridDx<IntegracionLogRow>
          proceso={proceso}
          gridId={gridId}
          dataSource={rows}
          keyExpr="id"
          isLoading={isLoading}
          loadError={loadError}
          rowActions={[]}
          exportEnabled={true}
        >
          <Column dataField="fecha" caption={t('integracion.column.fecha')} />
          <Column dataField="tipo" caption={t('integracion.column.tipo')} />
          <Column dataField="severidad" caption={t('integracion.column.severidad')} />
          <Column dataField="origen" caption={t('integracion.column.origen')} />
          <Column dataField="mensaje" caption={t('integracion.column.mensaje')} />
          <Column
            dataField="procesado"
            caption={t('integracion.column.procesado')}
            dataType="boolean"
          />
        </DataGridDx>
      </div>
    </section>
  );
}