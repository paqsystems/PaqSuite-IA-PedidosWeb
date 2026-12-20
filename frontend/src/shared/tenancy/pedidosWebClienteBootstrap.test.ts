import { describe, expect, it } from 'vitest';

const pedidosWeb2026HostPattern =
  /^([a-z0-9][a-z0-9_-]*)\.pedidosweb2026\.paqsystems\.com$/i;

function clienteFromHost(hostname: string): string {
  const match = hostname.trim().toLowerCase().match(pedidosWeb2026HostPattern);
  return match?.[1] ?? '';
}

describe('pedidosWeb2026 hostname', () => {
  it('extrae slug de subdominio', () => {
    expect(clienteFromHost('desarrollo.pedidosweb2026.paqsystems.com')).toBe('desarrollo');
    expect(clienteFromHost('demo.pedidosweb2026.paqsystems.com')).toBe('demo');
  });

  it('ignora otros hosts', () => {
    expect(clienteFromHost('frontend.pedidosweb2026.paqsystems.com')).toBe('frontend');
    expect(clienteFromHost('localhost')).toBe('');
  });
});