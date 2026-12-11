import { UsuariosAdminPage as UsuariosAdminPageSdk } from '@paqsuite/react-core';
import { AdminSecurityGate } from './shared/AdminSecurityGate';
import { useGenAdminSdkProps } from './useGenAdminSdkProps';

export function UsuariosAdminPage() {
  const sdk = useGenAdminSdkProps();

  return (
    <AdminSecurityGate>
      <div data-testid="adminUsuariosPage">
        <UsuariosAdminPageSdk
          accessToken={sdk.accessToken}
          platform={sdk.platform}
          i18nNamespace={sdk.i18nNamespace}
        />
      </div>
    </AdminSecurityGate>
  );
}