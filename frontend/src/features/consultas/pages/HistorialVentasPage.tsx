import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';
import Popup from 'devextreme-react/popup';
import DateBox from 'devextreme-react/date-box';
import { Button as DataGridButton, Column } from 'devextreme-react/data-grid';
import { processClassNames, ProcessDataGrid } from '@paqsuite/react-core';
import { PedidosWebProcessPageHead } from '../../../shared/ui/process/PedidosWebProcessPageHead';
import { ProcessFilterField } from '../../../shared/ui/process/ProcessFilterField';
import { ProcessFilterSearchButton } from '../../../shared/ui/process/ProcessFilterSearchButton';
import { ProcessFiltersCard } from '../../../shared/ui/process/ProcessFiltersCard';
import { isNativeApp } from '../../../shared/platform/isNativeApp';
import { ConsultaKardexMobileView } from '../../../shared/consultas/ConsultaKardexMobileView';
import { ConsultaGrillaPivotShellSdkAdapter } from '../../../shared/pivot/components/ConsultaGrillaPivotShellSdkAdapter';
import { ConsultaFechaProcesoMeta } from '../components/ConsultaFechaProcesoMeta';
import { parseLocalCalendarDate } from '../utils/consultaFechaCalendario';
import { formatHistorialFechaParam } from '../utils/formatHistorialFechaParam';
import {
  fetchHistorialVentas,
  toHistorialDetalleRows,
  type ConsultaMeta,
  type HistorialVentasRow,
} from '../api/consultaApi';
import { getHistorialDetailFields, renderHistorialCard } from '../components/consultaMobileRenderers';
import { ConsultaEmitReportToolbarItem } from '../../emissions/ConsultaEmitReportToolbarItem';
import { useProcessGridSdkProps } from '../../../shared/grid/useProcessGridSdkProps';
import '../consultasShared.css';
const proceso = 'pw_historialventas';
const gridId = 'pw_historialventas';
const pivotConsultaId = 'CONSULTA_PILOTO_PIVOT';

const decimalColumnProps = {
  dataType: 'number' as const,
  format: '#,##0.00',
};

function historialFechaColumn(
  dataField: 'fechaEmision' | 'fechaRem',
  caption: string,
) {
  return (
    <Column
      dataField={dataField}
      caption={caption}
      dataType="date"
      format="dd/MM/yyyy"
      calculateCellValue={(row: HistorialVentasRow) => parseLocalCalendarDate(row[dataField])}
    />
  );
}

function historialColumns(t: (key: string) => string) {
  return (
    <>
      <Column dataField="codCliente" caption={t('consultas.column.cliente')} />
      <Column dataField="razonSocial" caption={t('consultas.column.razonSocial')} />
      <Column dataField="nRemito" caption={t('consultas.column.nRemito')} />
      <Column dataField="tipo" caption={t('consultas.column.tipo')} />
      <Column dataField="numero" caption={t('consultas.column.numero')} />
      {historialFechaColumn('fechaEmision', t('consultas.column.fechaEmision'))}
      <Column dataField="condVta" caption={t('consultas.column.condVta')} dataType="number" />
      <Column dataField="porcDesc" caption={t('consultas.column.porcDesc')} {...decimalColumnProps} />
      <Column dataField="cotiz" caption={t('consultas.column.cotiz')} {...decimalColumnProps} />
      <Column dataField="moneda" caption={t('consultas.column.moneda')} />
      <Column dataField="totalComp" caption={t('consultas.column.totalComp')} {...decimalColumnProps} />
      <Column dataField="codTransp" caption={t('consultas.column.codTransp')} />
      <Column dataField="nomTransp" caption={t('consultas.column.nomTransp')} />
      <Column dataField="codArticulo" caption={t('consultas.column.codArticulo')} />
      <Column dataField="descripcion" caption={t('consultas.column.descripcion')} />
      <Column dataField="codDep" caption={t('consultas.column.codDep')} />
      <Column dataField="um" caption={t('consultas.column.um')} />
      <Column dataField="cantidad" caption={t('consultas.column.cantidad')} {...decimalColumnProps} />
      <Column dataField="precio" caption={t('consultas.column.precio')} {...decimalColumnProps} />
      <Column dataField="totSinImp" caption={t('consultas.column.totSinImp')} {...decimalColumnProps} />
      <Column dataField="nCompRem" caption={t('consultas.column.nCompRem')} />
      <Column dataField="cantRem" caption={t('consultas.column.cantRem')} {...decimalColumnProps} />
      {historialFechaColumn('fechaRem', t('consultas.column.fechaRem'))}
    </>
  );
}

export function HistorialVentasPage() {
  if (isNativeApp()) {
    return <HistorialVentasMobileView />;
  }

  return <HistorialVentasWebView />;
}

function HistorialVentasMobileView() {
  const loadData = useCallback(() => fetchHistorialVentas(), []);

  return (
    <ConsultaKardexMobileView
      mode="client"
      pageTestId="page-consulta-historial-mobile"
      pageTitleKey="pages.consultaHistorial"
      listTestId="historialKardexList"
      keyExpr="id"
      loadData={loadData}
      detailTitle={(item) => `${item.tipo} ${item.numero}`}
      detailFields={getHistorialDetailFields()}
      renderCard={renderHistorialCard}
    />
  );
}

function resolveDateBoxCalendarValue(value: unknown): string | null {
  return formatHistorialFechaParam(value as Date | string | number | null | undefined) ?? null;
}

type HistorialVentasFiltrosFechaProps = {
  fechaDesde: string | null;
  fechaHasta: string | null;
  isLoading: boolean;
  onFechaDesdeChange: (value: string | null) => void;
  onFechaHastaChange: (value: string | null) => void;
  onSearch: () => void;
};

function HistorialVentasFiltrosFecha({
  fechaDesde,
  fechaHasta,
  isLoading,
  onFechaDesdeChange,
  onFechaHastaChange,
  onSearch,
}: HistorialVentasFiltrosFechaProps) {
  const { t } = useTranslation();

  return (
    <ProcessFiltersCard data-testid="historial-ventas-filtros">
      <ProcessFilterField label={t('consultas.historial.fechaDesde')}>
        <DateBox
          type="date"
          stylingMode="outlined"
          displayFormat="dd/MM/yyyy"
          dateSerializationFormat="yyyy-MM-dd"
          useMaskBehavior={true}
          showClearButton={true}
          value={fechaDesde}
          onValueChanged={(event) => onFechaDesdeChange(resolveDateBoxCalendarValue(event.value))}
          inputAttr={{ 'data-testid': 'historial-fecha-desde' }}
        />
      </ProcessFilterField>
      <ProcessFilterField label={t('consultas.historial.fechaHasta')}>
        <DateBox
          type="date"
          stylingMode="outlined"
          displayFormat="dd/MM/yyyy"
          dateSerializationFormat="yyyy-MM-dd"
          useMaskBehavior={true}
          showClearButton={true}
          value={fechaHasta}
          onValueChanged={(event) => onFechaHastaChange(resolveDateBoxCalendarValue(event.value))}
          inputAttr={{ 'data-testid': 'historial-fecha-hasta' }}
        />
      </ProcessFilterField>
      <ProcessFilterSearchButton
        data-testid="historial-ventas-search"
        disabled={isLoading}
        onClick={onSearch}
      />
    </ProcessFiltersCard>
  );
}

function HistorialVentasWebView() {
  const { t, i18n } = useTranslation();
  const { accessToken, platform } = useProcessGridSdkProps();
  const [rows, setRows] = useState<HistorialVentasRow[]>([]);
  const [meta, setMeta] = useState<ConsultaMeta | null>(null);
  const [isLoading, setIsLoading] = useState(false);
  const [loadError, setLoadError] = useState<string | null>(null);
  const [detalleVisible, setDetalleVisible] = useState(false);
  const [detalleRows, setDetalleRows] = useState<HistorialVentasRow[]>([]);
  const [refreshToken, setRefreshToken] = useState(0);
  const [draftFechaDesde, setDraftFechaDesde] = useState<string | null>(null);
  const [draftFechaHasta, setDraftFechaHasta] = useState<string | null>(null);
  const [appliedFechaDesde, setAppliedFechaDesde] = useState<string | null>(null);
  const [appliedFechaHasta, setAppliedFechaHasta] = useState<string | null>(null);
  const rowsRef = useRef<HistorialVentasRow[]>([]);
  rowsRef.current = rows;

  const toolbarLeading = useMemo(
    () => (
      <>
        <ConsultaEmitReportToolbarItem
          emissionProcessCode="pw_historialventas"
          disabled={isLoading || rows.length === 0}
        />
      </>
    ),
    [isLoading, rows.length],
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
        const result = await fetchHistorialVentas({
          fechaDesde: formatHistorialFechaParam(appliedFechaDesde),
          fechaHasta: formatHistorialFechaParam(appliedFechaHasta),
        });
        if (mounted) {
          setRows(result.items);
          setMeta(result.meta);
        }
      } catch {
        if (mounted) {
          setRows([]);
          setMeta(null);
          setLoadError('grid.error.load');
        }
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
  }, [appliedFechaDesde, appliedFechaHasta, refreshToken]);

  const handleHistorialSearch = useCallback(() => {
    if (
      draftFechaDesde === appliedFechaDesde &&
      draftFechaHasta === appliedFechaHasta
    ) {
      setRefreshToken((value) => value + 1);
      return;
    }
    setAppliedFechaDesde(draftFechaDesde);
    setAppliedFechaHasta(draftFechaHasta);
  }, [
    appliedFechaDesde,
    appliedFechaHasta,
    draftFechaDesde,
    draftFechaHasta,
  ]);

  const handleOpenDetalle = useCallback((row: HistorialVentasRow) => {
    setDetalleRows(toHistorialDetalleRows(row));
    setDetalleVisible(true);
  }, []);

  return (
    <section className={processClassNames.page} data-testid="page-consulta-historial">
      <PedidosWebProcessPageHead menuRouteName="/consultas/historial" />
      <HistorialVentasFiltrosFecha
        fechaDesde={draftFechaDesde}
        fechaHasta={draftFechaHasta}
        isLoading={isLoading}
        onFechaDesdeChange={setDraftFechaDesde}
        onFechaHastaChange={setDraftFechaHasta}
        onSearch={handleHistorialSearch}
      />
      <ConsultaFechaProcesoMeta meta={meta} data-testid="historialFechaProceso" />
      {!appliedFechaDesde && !appliedFechaHasta && meta?.dias_ventas_detalladas ? (
        <p>{t('consultas.historialPeriodo', { dias: meta.dias_ventas_detalladas })}</p>
      ) : null}
      {!isLoading && !loadError ? (
        <p data-testid="historial-registros-cargados">
          {t('consultas.historialRegistrosCargados', { count: rows.length })}
        </p>
      ) : null}
      {loadError ? (
        <div role="alert">
          {t(loadError)}
        </div>
      ) : null}
      <ConsultaGrillaPivotShellSdkAdapter
        consultaId={pivotConsultaId}
        proceso={proceso}
        refreshToken={refreshToken}
        renderGridView={(pivotToggleLeading) => (
          <ProcessDataGrid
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
                {toolbarLeading}
              </>
            }
          >
            <Column type="buttons" width={44} caption={t('grid.column.actions')}>
              <DataGridButton
                icon="info"
                hint={t('grid.action.viewDetail')}
                onClick={(event) => {
                  const row = event.row?.data as HistorialVentasRow | undefined;
                  if (row) {
                    handleOpenDetalle(row);
                  }
                }}
              />
            </Column>
            {historialColumns(t)}
          </ProcessDataGrid>
        )}
      />
      <Popup
        visible={detalleVisible}
        onHiding={() => setDetalleVisible(false)}
        dragEnabled={false}
        showCloseButton={true}
        width="90%"
        height={480}
        title={t('consultas.historialDetalleTitle')}
        elementAttr={{ 'data-testid': 'consultaHistorialDetallePopup' }}
      >
        <ProcessDataGrid
          proceso={proceso}
          gridId="pw_historialventas_detalle"
          dataSource={detalleRows}
          keyExpr="id"
          exportEnabled={false}
          layoutsEnabled={false}
          locale={i18n.language}
          t={(key) => t(key)}
          accessToken={accessToken}
          platform={platform}
        >
          {historialColumns(t)}
        </ProcessDataGrid>
      </Popup>
    </section>
  );
}
