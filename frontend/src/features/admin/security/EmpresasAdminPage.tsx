import {
  EmpresasAdminPage as EmpresasAdminPageSdk,
  listEmpresas,
  type EmpresaListItem,
} from '@paqsuite/react-core';
import { applyPedidosWebAppearance } from '../../theme/applyPedidosWebAppearance';
import { resolveSessionThemeKey } from '../../theme/model/normalizeThemeKey';
import { useCallback, useEffect } from 'react';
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

  /** MONO: alinear shell con `pq_empresa` si la sesión aún trae `users.theme` legacy. */
  useEffect(() => {
    let cancelled = false;
    void listEmpresas({ platform: sdk.platform }).then((result) => {
      if (cancelled || result.kind !== 'ok') {
        return;
      }
      const items = result.envelope.resultado.items ?? [];
      const active =
        items.find((row) => row.habilitada) ?? items[0];
      const empresaTheme = active?.theme?.trim();
      if (!empresaTheme) {
        return;
      }
      if (resolveSessionThemeKey(session.theme) === resolveSessionThemeKey(empresaTheme)) {
        return;
      }
      const nextSession = { ...session, theme: empresaTheme };
      updateStoredSessionContext(nextSession);
      setSessionContext(nextSession);
      void applyPedidosWebAppearance(empresaTheme);
    });
    return () => {
      cancelled = true;
    };
  }, [sdk.platform, session, setSessionContext]);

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