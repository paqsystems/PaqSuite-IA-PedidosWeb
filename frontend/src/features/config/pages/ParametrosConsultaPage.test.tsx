import { act, type ReactElement } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { describe, expect, it, vi, beforeEach } from 'vitest';

vi.mock('@paqsuite/react-core', () => ({
  ParametrosGeneralesPage: ({
    programa,
    testId,
  }: {
    programa: string;
    testId?: string;
  }) => (
    <div data-testid={testId} data-programa={programa} className="mockParametrosSdk" />
  ),
  isNativeApp: () => false,
}));

vi.mock('../api/parametrosConsultaApi', () => ({
  fetchParametrosConsulta: vi.fn().mockResolvedValue({ items: [] }),
}));

vi.mock('../api/pedidosWebParametrosReadOnlyApi', () => ({
  createPedidosWebParametrosReadOnlyApi: () => ({
    list: vi.fn().mockResolvedValue([]),
    update: vi.fn(),
  }),
}));

vi.mock('../../auth/authStorage', () => ({
  getStoredToken: () => 'token-test',
}));

vi.mock('../../../shared/mobile/mobileRuntime', () => ({
  getActiveTenantSync: () => 'DEMO',
}));

import { ParametrosConsultaPage } from './ParametrosConsultaPage';

function renderPage() {
  const container = document.createElement('div');
  document.body.appendChild(container);
  const root: Root = createRoot(container);

  act(() => {
    root.render(<ParametrosConsultaPage />);
  });

  return {
    container,
    unmount: () => {
      act(() => {
        root.unmount();
      });
      container.remove();
    },
  };
}

describe('ParametrosConsultaPage', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('monta ParametrosGeneralesPage con programa PedidosWeb y shell read-only', () => {
    const mounted = renderPage();
    const shell = mounted.container.querySelector('[data-testid="page-parametros-consulta"]');

    expect(shell).not.toBeNull();
    expect(shell?.classList.contains('pqParametrosConsultaReadOnly')).toBe(true);

    const sdk = mounted.container.querySelector('.mockParametrosSdk');
    expect(sdk?.getAttribute('data-programa')).toBe('PedidosWeb');

    mounted.unmount();
  });
});