import { PermisosAdminPage as PermisosAdminPageSdk } from '@paqsuite/react-core';
import { AdminSecurityGate } from '../shared/AdminSecurityGate';
import { useGenAdminSdkProps } from '../useGenAdminSdkProps';

/** Debe coincidir con `PAQSUITE_MONO_EMPRESA_ID` del backend (default 8). */
const MONO_EMPRESA_ID = Number(import.meta.env.VITE_MONO_EMPRESA_ID ?? 8);

export function PermisosAdminPage() {
  const sdk = useGenAdminSdkProps();

  return (
    <AdminSecurityGate>
      <div data-testid="adminPermisosPage" style={{ padding: 16 }}>
        <PermisosAdminPageSdk
          accessToken={sdk.accessToken}
          platform={sdk.platform}
          i18nNamespace={sdk.i18nNamespace}
          tenancyMode="single"
          defaultEmpresaId={MONO_EMPRESA_ID}
          t={sdk.t}
        />
      </div>
    </AdminSecurityGate>
  );
}