import { useLlmCredentialSelection } from '@paqsuite/react-core';
import { useCallback, useEffect, useMemo } from 'react';
import { subscribeLlmCredentialsChanged } from '../../../llmCredentials/llmCredentialsSync';
import { pedidosWebEnsureActiveLlmCredential } from '../../../llmCredentials/pedidosWebEnsureActiveLlmCredential';

export type CargaOperationalConfiguration = {
  credentialId: number;
  displayName: string;
  isEnabled: boolean;
  supportsVision: boolean;
};

/** GEN-16 + CC ST #9 — credenciales BYOK compartidas con chat/preferencias. */
export function useCargaAsistenteLlmCredential() {
  const selection = useLlmCredentialSelection({ autoSelectFirstEnabled: true });

  useEffect(() => {
    return subscribeLlmCredentialsChanged(() => {
      void (async () => {
        await pedidosWebEnsureActiveLlmCredential();
        await selection.refresh();
      })();
    });
  }, [selection]);

  const operationalConfigurations = useMemo<CargaOperationalConfiguration[]>(
    () =>
      selection.credentials.map((credential) => ({
        credentialId: credential.id,
        displayName: credential.nombre,
        isEnabled: credential.enabled,
        supportsVision: credential.supportsVision,
      })),
    [selection.credentials],
  );

  const selectedConfiguration = useMemo(() => {
    if (selection.activeCredentialId === null) {
      return null;
    }
    return (
      operationalConfigurations.find(
        (item) => item.credentialId === selection.activeCredentialId,
      ) ?? null
    );
  }, [operationalConfigurations, selection.activeCredentialId]);

  const selectCredential = useCallback(
    (credentialId: number | null) => {
      void selection.setActiveCredentialId(credentialId);
    },
    [selection],
  );

  const reload = useCallback(async () => {
    await pedidosWebEnsureActiveLlmCredential();
    await selection.refresh();
  }, [selection]);

  return {
    isLoading: selection.loading,
    operationalConfigurations,
    selectedConfiguration,
    selectedCredentialId: selection.activeCredentialId,
    selectCredential,
    reload,
    configurationRequired: selection.configurationRequired,
  };
}