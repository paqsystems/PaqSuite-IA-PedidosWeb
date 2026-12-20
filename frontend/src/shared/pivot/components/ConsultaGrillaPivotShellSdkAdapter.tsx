import { useCallback, useEffect, useMemo, useRef, useState, type ReactNode } from 'react';
import {
  buildGridLayoutsToolbarLabels,
  ConsultaGrillaPivotShell as ConsultaGrillaPivotShellSdk,
  PivotLayoutSaveAsDialog,
  PivotLayoutsToolbarControls,
  usePivotLayouts,
  type PivotGridBlockHandle,
} from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import { fetchPublicConfig } from '../../../features/config/api/publicConfigApi';
import { useRequiredSessionContext } from '../../../features/auth/AuthProvider';
import { fetchPivotDataset, fetchPivotMetadata } from '../services/pivotApi';
import { normalizePivotStoreRecords } from '../utils/normalizePivotStoreRecords';
import { mapPivotMetadataToCatalog } from '../../../features/consultas/utils/mapPivotMetadataToCatalog';
import { useProcessGridSdkProps } from '../../grid/useProcessGridSdkProps';

type ConsultaGrillaPivotShellSdkAdapterProps = {
  consultaId: string;
  proceso?: string | null;
  refreshToken?: number;
  /** GEN-12: el toggle Grilla|Pivot va en `toolbarLeading` del host (ProcessDataGrid). */
  renderGridView: (toolbarLeading: ReactNode) => ReactNode;
};

export function ConsultaGrillaPivotShellSdkAdapter({
  consultaId,
  proceso = null,
  refreshToken = 0,
  renderGridView,
}: ConsultaGrillaPivotShellSdkAdapterProps) {
  const { t, i18n } = useTranslation();
  const session = useRequiredSessionContext();
  const { accessToken, platform } = useProcessGridSdkProps();
  const pivotRef = useRef<PivotGridBlockHandle>(null);
  const pivotMetadataPrimedRef = useRef(false);
  const [pivotsEnabled, setPivotsEnabled] = useState(false);
  const [pivotLayoutsEnabled, setPivotLayoutsEnabled] = useState(false);
  const [configLoaded, setConfigLoaded] = useState(false);
  const [saveAsOpen, setSaveAsOpen] = useState(false);
  const [metadata, setMetadata] = useState<Awaited<ReturnType<typeof fetchPivotMetadata>> | null>(null);
  const [metadataLoading, setMetadataLoading] = useState(false);
  const [metadataErrorKey, setMetadataErrorKey] = useState<string | null>(null);

  useEffect(() => {
    let cancelled = false;

    void fetchPublicConfig()
      .then((config) => {
        if (!cancelled) {
          setPivotsEnabled(config.pivotsEnabled);
          setPivotLayoutsEnabled(config.pivotLayoutsEnabled);
        }
      })
      .catch(() => {
        if (!cancelled) {
          setPivotsEnabled(false);
          setPivotLayoutsEnabled(false);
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
    const showBlockingMetadataLoader = !pivotMetadataPrimedRef.current;

    if (showBlockingMetadataLoader) {
      setMetadataLoading(true);
    }
    setMetadataErrorKey(null);

    void fetchPivotMetadata(consultaId)
      .then((result) => {
        if (!cancelled) {
          setMetadata(result);
          pivotMetadataPrimedRef.current = true;
        }
      })
      .catch(() => {
        if (!cancelled) {
          setMetadata(null);
          setMetadataErrorKey('pivot.metadataLoadFailed');
        }
      })
      .finally(() => {
        if (!cancelled) {
          setMetadataLoading(false);
        }
      });

    return () => {
      cancelled = true;
    };
  }, [configLoaded, consultaId, pivotsEnabled, refreshToken]);

  useEffect(() => {
    pivotMetadataPrimedRef.current = false;
    setMetadata(null);
  }, [consultaId]);

  const catalog = useMemo(
    () =>
      metadata?.pivotHabilitado
        ? mapPivotMetadataToCatalog(metadata, proceso ?? undefined)
        : null,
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

    return normalizePivotStoreRecords(result.items, metadata.campos);
  }, [consultaId, metadata, refreshToken, session.codCliente]);

  const layoutLabels = useMemo(
    () =>
      buildGridLayoutsToolbarLabels((key, fallback) =>
        t(key, { defaultValue: fallback ?? key }),
      ),
    [t],
  );

  const capturePivotLayoutState = useCallback(
    () => pivotRef.current?.captureState() ?? JSON.stringify({ fields: [] }),
    [],
  );

  const applyPivotLayoutState = useCallback((stateJson: string | null) => {
    pivotRef.current?.applyState(stateJson);
  }, []);

  const pivotLayouts = usePivotLayouts({
    consultaId,
    accessToken,
    platform,
    enabled: pivotLayoutsEnabled && Boolean(catalog),
    originalLabel: layoutLabels.originalLabel,
    captureState: capturePivotLayoutState,
    applyState: applyPivotLayoutState,
  });

  const pivotToolbarLayoutsSlot =
    pivotLayoutsEnabled && catalog ? (
      <>
        <PivotLayoutsToolbarControls
          layouts={pivotLayouts}
          labels={layoutLabels}
          onOpenSaveAs={() => setSaveAsOpen(true)}
        />
        <PivotLayoutSaveAsDialog
          visible={saveAsOpen}
          busy={pivotLayouts.busy}
          errorMessage={
            pivotLayouts.errorMessage &&
            ['layouts.saveAsFailed', 'layouts.saveFailed', 'layouts.error'].includes(pivotLayouts.errorMessage)
              ? layoutLabels.saveAsError
              : pivotLayouts.errorMessage
          }
          labels={layoutLabels}
          onHiding={() => setSaveAsOpen(false)}
          onConfirm={async (layoutName) => pivotLayouts.saveAs(layoutName)}
        />
      </>
    ) : null;

  const pivotShellUnavailable =
    configLoaded && pivotsEnabled && !metadataLoading && !catalog;

  if (!configLoaded) {
    return (
      <div
        className="pwConsultaShellPlaceholder"
        data-testid="consultaShellBootstrap"
        aria-busy="true"
      />
    );
  }

  if (!pivotsEnabled) {
    return <>{renderGridView(null)}</>;
  }

  if (metadataLoading) {
    return (
      <div
        className="pwConsultaShellPlaceholder"
        data-testid="consultaPivotMetadataLoading"
        aria-busy="true"
      />
    );
  }

  if (!catalog) {
    return (
      <>
        {pivotShellUnavailable && metadataErrorKey ? (
          <div role="status" data-testid="pivotMetadataUnavailable" className="pwConsultaPivotMetadataNotice">
            {t(metadataErrorKey, { defaultValue: t('grid.error.load') })}
          </div>
        ) : null}
        {renderGridView(null)}
      </>
    );
  }

  return (
    <ConsultaGrillaPivotShellSdk
      consultaId={consultaId}
      catalog={catalog}
      locale={i18n.language}
      loadPivotDataset={loadPivotDataset}
      pivotRef={pivotRef}
      toolbarLayoutsSlot={pivotToolbarLayoutsSlot}
      renderGridView={renderGridView}
      onPivotDatasetError={() => undefined}
    />
  );
}