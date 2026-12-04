import { SecurityRolesPage } from '@paqsuite/react-core';
import { useNavigate } from 'react-router-dom';
import { AdminSecurityGate } from '../shared/AdminSecurityGate';
import { useGenAdminSdkProps } from '../useGenAdminSdkProps';

export function RolesAdminPage() {
  const navigate = useNavigate();
  const sdk = useGenAdminSdkProps();

  return (
    <AdminSecurityGate>
      <div data-testid="adminRolesPage" style={{ padding: 16 }}>
        <SecurityRolesPage
          accessToken={sdk.accessToken}
          platform={sdk.platform}
          i18nNamespace={sdk.i18nNamespace}
          t={sdk.t}
          onNavigateToAtributos={(rolId) => navigate(`/admin/roles/${rolId}/atributos`)}
        />
      </div>
    </AdminSecurityGate>
  );
}