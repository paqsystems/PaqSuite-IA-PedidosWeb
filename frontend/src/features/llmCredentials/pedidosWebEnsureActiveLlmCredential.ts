import {
  firstEnabledCredentialId,
  getActiveCredentialPreference,
  listLlmCredentials,
  resolveActiveCredential,
  setActiveCredentialPreference,
} from '@paqsuite/react-core';

/**
 * Host shim — misma semántica que `ensureActiveLlmCredentialPreference` (Framework).
 * Sustituir por el export del SDK cuando el pin incluya `ensureActiveLlmCredentialPreference` (CC #36).
 */
export async function pedidosWebEnsureActiveLlmCredential(): Promise<void> {
  const [listResult, prefResult] = await Promise.all([
    listLlmCredentials(),
    getActiveCredentialPreference(),
  ]);

  const items = listResult.kind === 'ok' ? listResult.envelope.resultado.items ?? [] : [];
  const activeId =
    prefResult.kind === 'ok'
      ? prefResult.envelope.resultado.activeLlmCredentialId ?? null
      : null;

  const resolved = resolveActiveCredential(items, activeId);
  if (!resolved.configurationRequired) {
    return;
  }

  const candidate = firstEnabledCredentialId(items);
  if (candidate !== null) {
    await setActiveCredentialPreference(candidate);
  }
}