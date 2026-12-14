import { EmpresasAdminPage as EmpresasAdminPageSdk, type EmpresaListItem } from '@paqsuite/react-core';
import { applyPedidosWebAppearance } from '../../theme/applyPedidosWebAppearance';
import { useCallback } from 'react';
import { updateStoredSessionContext } from '../../auth/authStorage';
import { useAuth, useRequiredSessionContext } from '../../auth/AuthProvider';
import { AdminSecurityGate } from './shared/AdminSecurityGate';
import { useGenAdminSdkProps } from './useGenAdminSdkProps';

export function EmpresasAdminPage() {
  const sdk = useGenAdminSdkProps();
  const session = useRequiredSessionContext();
  const { setSessionContext } = useAuth();

  const previewTheme = useCallback((themeKey: string) => {
    void applyPedidosWebAppearance(themeKey);
  }, []);

  const restoreTheme = useCallback((themeKey: string) => {
    void applyPedidosWebAppearance(themeKey);
  }, []);

  const handleEmpresaSaved = useCallback(
    async (item: EmpresaListItem) => {
      const nextTheme = (item.theme?.trim() || session.theme).trim();
      const nextSession = { ...session, theme: nextTheme };
      updateStoredSessionContext(nextSession);
      setSessionContext(nextSession);
      await applyPedidosWebAppearance(nextTheme);
    },
    [session, setSessionContext],
  );

  return (
    <AdminSecurityGate>
      <div data-testid="adminEmpresasPage">
        <EmpresasAdminPageSdk
          accessToken={sdk.accessToken}
          platform={sdk.platform}
          i18nNamespace={sdk.i18nNamespace}
          tenancyMode="single"
          onPreviewTheme={previewTheme}
          onRestoreCommittedTheme={restoreTheme}
          onEmpresaSaved={handleEmpresaSaved}
        />
      </div>
    </AdminSecurityGate>
  );
}