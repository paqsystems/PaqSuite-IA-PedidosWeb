import {
  firstEnabledCredentialId,
  getActiveCredentialPreference,
  listLlmCredentials,
  resolveActiveCredential,
  setActiveCredentialPreference,
} from '@paqsuite/react-core';

/** Marca la primera credencial habilitada como activa si aún no hay una válida (GEN-16). */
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