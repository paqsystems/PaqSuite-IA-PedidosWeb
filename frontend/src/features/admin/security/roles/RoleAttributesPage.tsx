import { RolAtributosPage } from '@paqsuite/react-core';
import { useNavigate, useParams } from 'react-router-dom';
import { AdminSecurityGate } from '../shared/AdminSecurityGate';
import { useGenAdminSdkProps } from '../useGenAdminSdkProps';

export function RoleAttributesPage() {
  const { rolId } = useParams();
  const navigate = useNavigate();
  const sdk = useGenAdminSdkProps();
  const parsedRolId = Number(rolId);
  const validRolId = Number.isFinite(parsedRolId) && parsedRolId > 0 ? parsedRolId : 0;

  return (
    <AdminSecurityGate>
      <div data-testid="adminRoleAtributosPage" style={{ padding: 16 }}>
        <RolAtributosPage
          rolId={validRolId}
          accessToken={sdk.accessToken}
          platform={sdk.platform}
          i18nNamespace={sdk.i18nNamespace}
          t={sdk.t}
          onBack={() => navigate('/admin/roles')}
        />
      </div>
    </AdminSecurityGate>
  );
}