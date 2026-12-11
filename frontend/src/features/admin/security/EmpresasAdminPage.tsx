import { EmpresasAdminPage as EmpresasAdminPageSdk, type EmpresaListItem } from '@paqsuite/react-core';
import { applyPedidosWebAppearance } from '../../theme/applyPedidosWebAppearance';
import { useCallback } from 'react';
import { updateStoredSessionContext } from '../../auth/authStorage';
import { useRequiredSessionContext } from '../../auth/AuthProvider';
import { AdminSecurityGate } from './shared/AdminSecurityGate';
import { useGenAdminSdkProps } from './useGenAdminSdkProps';

export function EmpresasAdminPage() {
  const sdk = useGenAdminSdkProps();
  const session = useRequiredSessionContext();

  const previewTheme = useCallback((themeKey: string) => {
    void applyPedidosWebAppearance(themeKey);
  }, []);

  const restoreTheme = useCallback((themeKey: string) => {
    void applyPedidosWebAppearance(themeKey);
  }, []);

  const handleEmpresaSaved = useCallback(
    (item: EmpresaListItem) => {
      updateStoredSessionContext({
        ...session,
        theme: item.theme ?? session.theme,
      });
      void applyPedidosWebAppearance(item.theme ?? session.theme);
    },
    [session],
  );

  return (
    <AdminSecurityGate>
      <div data-testid="adminEmpresasPage" style={{ padding: 16 }}>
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