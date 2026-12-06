import { describe, expect, it, vi } from 'vitest';
import { openShellProcess, resolveProcessHref } from './openShellProcess';

describe('openShellProcess', () => {
  it('navega in-app cuando openInNewTab es false', () => {
    const navigate = vi.fn();
    openShellProcess('/pedidos/carga', {
      openInNewTab: false,
      navigate,
      location: { origin: 'http://127.0.0.1:3010', search: '?cliente=demo' },
    });
    expect(navigate).toHaveBeenCalledWith('/pedidos/carga?cliente=demo');
  });

  it('usa window.open y no navega cuando openInNewTab es true y el popup abre', () => {
    const navigate = vi.fn();
    const open = vi.fn(() => ({}));
    vi.stubGlobal('open', open);

    openShellProcess('/consultas/stock', {
      openInNewTab: true,
      navigate,
      location: { origin: 'http://127.0.0.1:3010', search: '?cliente=demo' },
    });

    expect(open).toHaveBeenCalled();
    expect(navigate).not.toHaveBeenCalled();
    vi.unstubAllGlobals();
  });

  it('hace fallback a navigate si el popup está bloqueado', () => {
    const navigate = vi.fn();
    vi.stubGlobal('open', vi.fn(() => null));

    openShellProcess('/consultas/deuda', {
      openInNewTab: true,
      navigate,
      location: { origin: 'http://127.0.0.1:3010', search: '?cliente=demo' },
    });

    expect(navigate).toHaveBeenCalledWith('/consultas/deuda?cliente=demo');
    vi.unstubAllGlobals();
  });
});

describe('resolveProcessHref', () => {
  it('preserva cliente en query al abrir proceso', () => {
    expect(
      resolveProcessHref('/dashboard', { origin: 'http://localhost', search: '?cliente=demo' }),
    ).toBe('/dashboard?cliente=demo');
  });
});