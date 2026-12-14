import { useCallback, useMemo, useState } from 'react';
import { useTranslation } from 'react-i18next';
import { ParametrosGeneralesPage, isNativeApp } from '@paqsuite/react-core';
import { ConsultaKardexMobileView } from '../../../shared/consultas/ConsultaKardexMobileView';
import { getStoredToken } from '../../auth/authStorage';
import { getActiveTenantSync } from '../../../shared/mobile/mobileRuntime';
import { fetchParametrosConsulta, type ParametroConsultaRow } from '../api/parametrosConsultaApi';
import { createPedidosWebParametrosReadOnlyApi } from '../api/pedidosWebParametrosReadOnlyApi';
import { mapParametroConsultaRow } from '../utils/resolveParametroConsultaTexts';
import { PedidosWebProcessPageHead } from '../../../shared/ui/process/PedidosWebProcessPageHead';
import './parametrosConsultaReadOnly.css';

const PROGRAMA = 'PedidosWeb';

function remapParametrosI18nKey(key: string): string {
  if (key.startsWith('parametros.PedidosWeb.')) {
    return key.replace('parametros.PedidosWeb.', 'parametros.pedidosWeb.');
  }

  return key;
}

export function ParametrosConsultaPage() {
  const { t, i18n } = useTranslation();
  const native = isNativeApp();
  const [listError, setListError] = useState<string | null>(null);
  const accessToken = getStoredToken() ?? undefined;
  const platform = useMemo(
    () => ({
      cliente: getActiveTenantSync(),
      tenancy: 'single' as const,
    }),
    [],
  );

  const parametrosApi = useMemo(
    () =>
      createPedidosWebParametrosReadOnlyApi({
        onSuccess: () => setListError(null),
        onError: (key) => setListError(t(key, { defaultValue: key })),
      }),
    [t],
  );

  const translateParametros = useCallback(
    (key: string) => {
      const hostKey = remapParametrosI18nKey(key);
      const hostValue = t(hostKey, { defaultValue: '' });
      if (hostValue !== '' && hostValue !== hostKey) {
        return hostValue;
      }

      return t(key, { defaultValue: key });
    },
    [t],
  );

  const loadData = useCallback(async () => {
    const result = await fetchParametrosConsulta();

    return {
      items: result.items.map((row) => mapParametroConsultaRow(t, row)),
      meta: null,
    };
  }, [t, i18n.language]);

  if (native) {
    return (
      <ConsultaKardexMobileView
        mode="client"
        pageTestId="page-parametros-consulta-mobile"
        pageTitleKey="pages.consultaParametros"
        listTestId="parametrosKardexList"
        keyExpr="id"
        loadData={loadData}
        detailTitle={(item) => item.caption}
        detailFields={[
          { labelKey: 'parametros.column.caption', getValue: (item) => item.caption },
          { labelKey: 'parametros.column.valor', getValue: (item) => item.valorMostrado },
          {
            labelKey: 'parametros.column.tooltip',
            getValue: (item) => item.tooltip || '—',
            visible: (item) => item.tooltip.trim().length > 0,
          },
        ]}
        renderCard={(item: ParametroConsultaRow) => (
          <article className="consultaKardexCard">
            <div className="consultaKardexCard__title">{item.caption}</div>
            <div className="consultaKardexCard__subtitle">{item.valorMostrado}</div>
          </article>
        )}
      />
    );
  }

  return (
    <div
      className="pqParametrosConsultaReadOnly pqParametrosConsultaReadOnly--professionalHead"
      data-testid="page-parametros-consulta"
    >
      <PedidosWebProcessPageHead menuRouteName="/general/parametros" />
      {listError ? (
        <div role="alert" data-testid="parametrosConsultaListError">
          {listError}
        </div>
      ) : null}
      <ParametrosGeneralesPage
        programa={PROGRAMA}
        t={translateParametros}
        platform={platform}
        accessToken={accessToken}
        parametrosApi={parametrosApi}
        testId="page-parametros-consulta"
      />
    </div>
  );
}