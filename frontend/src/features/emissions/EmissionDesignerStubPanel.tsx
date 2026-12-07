import { useTranslation } from 'react-i18next';
import type { ReportDesignerContext } from '@paqsuite/react-core';

type EmissionDesignerStubPanelProps = {
  context: ReportDesignerContext;
};

/**
 * Diseñador piloto cuando `PAQSUITE_EMISSION_DX_MODE=fake` (PDF stub, sin sidecar DXXRD).
 */
export function EmissionDesignerStubPanel({ context }: EmissionDesignerStubPanelProps) {
  const { t } = useTranslation();

  return (
    <div
      data-testid="emissions.designer.stubPanel"
      role="status"
      style={{ padding: 16, maxWidth: 640, lineHeight: 1.5 }}
    >
      <h3 style={{ marginTop: 0 }}>{t('emissions.designer.stubTitle')}</h3>
      <p>{t('emissions.designer.stubBody')}</p>
      <p style={{ opacity: 0.85, fontSize: 14 }}>{t('emissions.designer.stubHint')}</p>
      <p style={{ fontSize: 13, opacity: 0.75 }} data-testid="emissions.designer.processCode">
        {context.processCode}
        {context.reportCode ? ` · ${context.reportCode}` : ''}
      </p>
    </div>
  );
}