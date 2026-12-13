import { RolAtributosPage } from '@paqsuite/react-core';
import { useNavigate, useParams } from 'react-router-dom';
import { AdminSecurityGate } from '../shared/AdminSecurityGate';
import { useGenAdminSdkProps } from '../useGenAdminSdkProps';
import { useRolAtributosTreeCheckboxFix } from './useRolAtributosTreeCheckboxFix';

export function RoleAttributesPage() {
  const { rolId } = useParams();
  const navigate = useNavigate();
  const sdk = useGenAdminSdkProps();
  const parsedRolId = Number(rolId);
  const validRolId = Number.isFinite(parsedRolId) && parsedRolId > 0 ? parsedRolId : 0;

  useRolAtributosTreeCheckboxFix(validRolId > 0);

  return (
    <AdminSecurityGate>
      <div data-testid="adminRoleAtributosPage">
        <RolAtributosPage
          rolId={validRolId}
          accessToken={sdk.accessToken}
          platform={sdk.platform}
          t={sdk.t}
          onBack={() => navigate('/admin/roles')}
        />
      </div>
    </AdminSecurityGate>
  );
}