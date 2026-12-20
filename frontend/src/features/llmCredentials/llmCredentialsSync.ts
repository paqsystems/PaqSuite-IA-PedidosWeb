/** Notifica a pantallas montadas (p. ej. Asistente IA) que cambió la config LLM. */
export const LLM_CREDENTIALS_CHANGED_EVENT = 'pedidosweb:llm-credentials-changed';

export function notifyLlmCredentialsChanged(): void {
  if (typeof window === 'undefined') {
    return;
  }
  window.dispatchEvent(new CustomEvent(LLM_CREDENTIALS_CHANGED_EVENT));
}

export function subscribeLlmCredentialsChanged(handler: () => void): () => void {
  window.addEventListener(LLM_CREDENTIALS_CHANGED_EVENT, handler);
  return () => window.removeEventListener(LLM_CREDENTIALS_CHANGED_EVENT, handler);
}