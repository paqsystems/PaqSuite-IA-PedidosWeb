import { PermisosAdminPage as PermisosAdminPageSdk } from '@paqsuite/react-core';
import { AdminSecurityGate } from '../shared/AdminSecurityGate';
import { useGenAdminSdkProps } from '../useGenAdminSdkProps';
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
          defaultEmpresaId={1}
          t={sdk.t}
        />
      </div>
    </AdminSecurityGate>
  );
}