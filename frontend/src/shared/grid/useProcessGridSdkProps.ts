import { useMemo } from 'react';
import { getStoredToken } from '../../features/auth/authStorage';
import { getActiveTenantSync } from '../mobile/mobileRuntime';

/**
 * Props GEN-11 (`ProcessDataGrid` / layouts) y headers de plataforma MONO.
 */
export function useProcessGridSdkProps() {
  const accessToken = getStoredToken() ?? undefined;
  const platform = useMemo(
    () => ({
      cliente: getActiveTenantSync(),
      tenancy: 'single' as const,
    }),
    [],
  );

  return { accessToken, platform };
}