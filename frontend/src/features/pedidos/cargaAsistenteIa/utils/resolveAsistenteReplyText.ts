import type { CargaAsistentePendingChoice } from '../model/cargaAsistenteTypes';

type TranslateFn = (key: string, options?: Record<string, unknown>) => string;

export function extractSearchedQFromActions(
  actions: Array<{ action?: string; payload?: Record<string, unknown> }> | undefined,
): string | undefined {
  if (!Array.isArray(actions)) {
    return undefined;
  }

  for (const item of actions) {
    if (item.action !== 'needsRefine') {
      continue;
    }
    const q = item.payload?.q;
    if (typeof q === 'string' && q.trim() !== '') {
      return q.trim();
    }
  }

  return undefined;
}

export function resolveAsistenteReplyText(
  replyText: string | undefined,
  translate: TranslateFn,
  searchedQ?: string,
): string {
  const text = (replyText ?? '').trim();
  if (text === '') {
    return translate('pedidos.carga.asistente.emptyHint');
  }

  if (text.includes('\n')) {
    return text
      .split('\n')
      .map((line) => resolveAsistenteReplyText(line, translate, searchedQ))
      .join('\n');
  }

  if (
    text === 'pedidos.carga.asistente.renglonNoEncontradoConQ'
    || (text === 'pedidos.carga.asistente.renglonNoEncontrado' && searchedQ)
  ) {
    return translate('pedidos.carga.asistente.renglonNoEncontradoConQ', {
      q: searchedQ ?? '',
    });
  }

  if (text.startsWith('pedidos.carga.asistente.')) {
    return translate(text);
  }

  return text;
}

export function formatAssistantReply(
  replyText: string | undefined,
  pending: CargaAsistentePendingChoice | null | undefined,
  translate: TranslateFn,
  actions?: Array<{ action?: string; payload?: Record<string, unknown> }>,
): string {
  const text = resolveAsistenteReplyText(
    replyText,
    translate,
    extractSearchedQFromActions(actions),
  );
  const options = pending?.options;

  if (!Array.isArray(options) || options.length === 0) {
    return text;
  }

  const lines = options.map((option) => {
    const n = option.n ?? '';
    const label = String(option.label ?? option.code ?? '');
    return `${n}. ${label}`;
  });

  return `${text}\n${lines.join('\n')}`;
}