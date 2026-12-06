import { useCallback, useEffect, useMemo, useRef, useState, type ReactNode } from 'react';
import {
  ConsultaGrillaPivotShell as ConsultaGrillaPivotShellSdk,
  PivotLayoutsBar,
  type PivotGridBlockHandle,
} from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import { fetchPublicConfig } from '../../../features/config/api/publicConfigApi';
import { useRequiredSessionContext } from '../../../features/auth/AuthProvider';
import { fetchPivotDataset, fetchPivotMetadata } from '../services/pivotApi';
import { normalizePivotStoreRecords } from '../utils/normalizePivotStoreRecords';
import { mapPivotMetadataToCatalog } from '../../../features/consultas/utils/mapPivotMetadataToCatalog';

type ConsultaGrillaPivotShellSdkAdapterProps = {
  consultaId: string;
  proceso?: string | null;
  refreshToken?: number;
  gridContent: ReactNode;
};

export function ConsultaGrillaPivotShellSdkAdapter({
  consultaId,
  proceso = null,
  refreshToken = 0,
  gridContent,
}: ConsultaGrillaPivotShellSdkAdapterProps) {
  const { t, i18n } = useTranslation();
  const session = useRequiredSessionContext();
  const pivotRef = useRef<PivotGridBlockHandle>(null);
  const [pivotsEnabled, setPivotsEnabled] = useState(false);
  const [configLoaded, setConfigLoaded] = useState(false);
  const [metadata, setMetadata] = useState<Awaited<ReturnType<typeof fetchPivotMetadata>> | null>(null);
  const [pivotRows, setPivotRows] = useState<Record<string, unknown>[]>([]);

  useEffect(() => {
    let cancelled = false;

    void fetchPublicConfig()
      .then((config) => {
        if (!cancelled) {
          setPivotsEnabled(config.pivotsEnabled);
        }
      })
      .catch(() => {
        if (!cancelled) {
          setPivotsEnabled(false);
        }
      })
      .finally(() => {
        if (!cancelled) {
          setConfigLoaded(true);
        }
      });

    return () => {
      cancelled = true;
    };
  }, []);

  useEffect(() => {
    if (!configLoaded || !pivotsEnabled) {
      return;
    }

    let cancelled = false;

    void fetchPivotMetadata(consultaId)
      .then((result) => {
        if (!cancelled) {
          setMetadata(result);
        }
      })
      .catch(() => {
        if (!cancelled) {
          setMetadata(null);
        }
      });

    return () => {
      cancelled = true;
    };
  }, [configLoaded, consultaId, pivotsEnabled]);

  const catalog = useMemo(
    () => (metadata ? mapPivotMetadataToCatalog(metadata, proceso ?? undefined) : null),
    [metadata, proceso],
  );

  const loadPivotDataset = useCallback(async () => {
    if (!metadata) {
      return [];
    }

    const result = await fetchPivotDataset(consultaId, {
      filtros: metadata.filtrosGenerales.reduce<Record<string, unknown>>((filters, filtro) => {
        if (filtro.obligatorio && filtro.dataField === 'codCliente' && session.codCliente) {
          filters.codCliente = session.codCliente;
        }
        return filters;
      }, {}),
      pagina: 1,
      tamanoPagina: 500,
    });
    const rows = normalizePivotStoreRecords(result.items, metadata.campos);
    setPivotRows(rows);
    return rows;
  }, [consultaId, metadata, refreshToken, session.codCliente]);

  const pivotLayoutsSlot = catalog ? (
    <PivotLayoutsBar
      consultaId={consultaId}
      accessToken={session.token}
      getPivotState={() => {
        const state = pivotRef.current?.captureState();
        return state ? (JSON.parse(state) as Record<string, unknown>) : null;
      }}
      applyPivotStateJson={(state) => {
        pivotRef.current?.applyState(state ? JSON.stringify(state) : null);
      }}
      canExport={pivotRows.length > 0}
      exportEnabled={false}
      layoutLabels={{
        originalLabel: t('grid.layout.original'),
      }}
      getPivotComponent={() => undefined}
    >
      {null}
    </PivotLayoutsBar>
  ) : null;

  if (!configLoaded || !pivotsEnabled || !catalog) {
    return <>{gridContent}</>;
  }

  return (
    <ConsultaGrillaPivotShellSdk
      consultaId={consultaId}
      catalog={catalog}
      locale={i18n.language}
      loadPivotDataset={loadPivotDataset}
      pivotRef={pivotRef}
      toolbarLayoutsSlot={pivotLayoutsSlot}
      gridView={gridContent}
      onPivotDatasetError={() => setPivotRows([])}
    />
  );
}
