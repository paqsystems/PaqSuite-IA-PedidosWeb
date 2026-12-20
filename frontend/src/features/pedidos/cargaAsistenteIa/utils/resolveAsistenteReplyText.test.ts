import { describe, expect, it } from 'vitest';
import { resolveAsistenteReplyText } from './resolveAsistenteReplyText';

const catalog: Record<string, string> = {
  'pedidos.carga.asistente.denied': 'No tenés permiso para esa acción.',
  'pedidos.carga.asistente.emptyHint': 'Pedí ayuda.',
};

function t(key: string): string {
  return catalog[key] ?? key;
}

describe('resolveAsistenteReplyText', () => {
  it('traduce claves pedidos.carga.asistente.*', () => {
    expect(resolveAsistenteReplyText('pedidos.carga.asistente.denied', t)).toBe(
      'No tenés permiso para esa acción.',
    );
  });

  it('traduce cada línea en respuestas multilínea', () => {
    const raw = 'Cliente seleccionado.\npedidos.carga.asistente.denied';
    expect(resolveAsistenteReplyText(raw, t)).toBe(
      'Cliente seleccionado.\nNo tenés permiso para esa acción.',
    );
  });

  it('deja texto libre del backend sin cambios', () => {
    expect(resolveAsistenteReplyText('Seleccione un cliente (1-2).', t)).toBe(
      'Seleccione un cliente (1-2).',
    );
  });
});