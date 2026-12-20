import { useMemo } from 'react';
import { useTranslation } from 'react-i18next';
import type { ConsultaMeta } from '../api/consultaApi';
import { formatConsultaFechaProceso } from '../utils/formatConsultaFechaProceso';

export type ConsultaFechaProcesoMetaProps = {
  meta: ConsultaMeta | null;
  'data-testid': string;
};

/** Metadata ERP bajo cabecera §4.3 — `.ps-filter-meta` (no es zona 2 de filtros). */
export function ConsultaFechaProcesoMeta({ meta, 'data-testid': testId }: ConsultaFechaProcesoMetaProps) {
  const { t, i18n } = useTranslation();

  const valueLabel = useMemo(() => {
    const rawValue = meta?.fecha_proceso;
    if (!rawValue) {
      return t('consultas.fechaProcesoSinDato');
    }
    return formatConsultaFechaProceso(rawValue, i18n.language);
  }, [i18n.language, meta?.fecha_proceso, t]);

  return (
    <p className="pwConsultaFechaProcesoMeta ps-filter-meta" data-testid={testId}>
      {t('consultas.fechaProceso', { value: valueLabel })}
    </p>
  );
}