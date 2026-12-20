import { createTareasProgramadasTranslator, normalizeLocale } from '@paqsuite/react-core';
import { useMemo } from 'react';
import { useTranslation } from 'react-i18next';
import { getStoredToken } from '../../auth/authStorage';
import { getActiveTenantSync } from '../../../shared/mobile/mobileRuntime';

export function useGenTasksSdkProps() {
  const { i18n } = useTranslation();
  const accessToken = getStoredToken() ?? undefined;
  const platform = useMemo(
    () => ({
      cliente: getActiveTenantSync(),
      tenancy: 'single' as const,
    }),
    [],
  );
  const t = useMemo(() => {
    const locale = normalizeLocale(i18n.language) ?? 'es';
    return createTareasProgramadasTranslator(locale);
  }, [i18n.language]);

  return { t, accessToken, platform };
}
