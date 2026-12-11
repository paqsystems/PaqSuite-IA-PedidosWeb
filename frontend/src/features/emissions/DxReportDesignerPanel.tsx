import { Suspense, lazy, useEffect, useMemo, useState } from 'react';
import { useTranslation } from 'react-i18next';
import type { ReportDesignerContext } from '@paqsuite/react-core';
import { fetchPublicConfig } from '../config/api/publicConfigApi';
import { EmissionDesignerStubPanel } from './EmissionDesignerStubPanel';
import {
  buildDxGetDesignerModelAction,
  readDxReportingConfig,
  resolveDxDesignerReportUrl,
} from './dxReportingConfig';

const LazyDxReportDesignerApp = lazy(() => import('./DxReportDesignerApp'));

export type PedidosWebDxReportSavedEvent = {
  url: string;
  layoutDefinition?: string;
  isNew: boolean;
};

type DxReportDesignerPanelProps = {
  context: ReportDesignerContext;
};

/**
 * Inyecta el diseñador DevExtreme Reporting real (host ASP.NET vía DXXRD).
 * Requiere `VITE_DX_REPORTING_HOST` y paquetes `devexpress-reporting*`.
 */
export function DxReportDesignerPanel({ context }: DxReportDesignerPanelProps) {
  const { t } = useTranslation();
  const config = useMemo(() => readDxReportingConfig(), []);
  const [dxReportingMode, setDxReportingMode] = useState<'fake' | 'remote' | null>(null);

  useEffect(() => {
    let active = true;
    void fetchPublicConfig()
      .then((publicConfig) => {
        if (active) {
          setDxReportingMode(publicConfig.emissionDxReportingMode);
        }
      })
      .catch(() => {
        if (active) {
          setDxReportingMode('fake');
        }
      });
    return () => {
      active = false;
    };
  }, []);

  if (dxReportingMode === null) {
    return (
      <div data-testid="emissions.designer.loading">{t('emissions.designer.loading')}</div>
    );
  }

  const forceLiveDx = String(import.meta.env.VITE_DX_REPORTING_FORCE_LIVE ?? '').toLowerCase() === 'true';
  if (dxReportingMode === 'fake' && !forceLiveDx) {
    return <EmissionDesignerStubPanel context={context} />;
  }

  if (!config.configured) {
    return (
      <div data-testid="emissions.designer.hostMissing" role="status" style={{ padding: 12 }}>
        <p>{t('emissions.designer.hostMissing')}</p>
        <p style={{ opacity: 0.8, fontSize: 13 }}>{t('emissions.designer.hostMissingHint')}</p>
        <p style={{ opacity: 0.7, fontSize: 12 }} data-testid="emissions.designer.processCode">
          {context.processCode}
        </p>
      </div>
    );
  }

  const reportUrl = resolveDxDesignerReportUrl({
    reportCode: context.reportCode,
    reportUrlDefault: config.reportUrl,
    processCode: context.processCode,
  });
  const getDesignerModelAction = buildDxGetDesignerModelAction(
    context.processCode,
    config.getDesignerModelAction,
  );

  return (
    <div
      data-testid="emissions.designer.dxHost"
      style={{ width: '100%', height: 'calc(100vh - 160px)', minHeight: 480 }}
    >
      <Suspense
        fallback={<div data-testid="emissions.designer.loading">{t('emissions.designer.loading')}</div>}
      >
        <LazyDxReportDesignerApp
          key={`${reportUrl}:${context.processCode}`}
          reportUrl={reportUrl}
          host={config.host}
          getDesignerModelAction={getDesignerModelAction}
          processCode={context.processCode}
          knownReportCodes={context.knownReportCodes ?? []}
          onDxReportSaved={context.onDxReportSaved}
        />
      </Suspense>
    </div>
  );
}
