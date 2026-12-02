import { act, type ReactElement, type ReactNode } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { beforeEach, describe, expect, it, vi } from 'vitest';

const emissionDesignerMock = vi.fn(
  ({
    renderDesigner,
    hasDesignPermission,
    isNative,
  }: {
    renderDesigner: (context: unknown) => ReactNode;
    hasDesignPermission: boolean;
    isNative: boolean;
  }) => (
    <div
      data-testid="mockEmissionReportDesignerPage"
      data-has-design={String(hasDesignPermission)}
      data-native={String(isNative)}
    >
      {renderDesigner({ reportUrl: 'test-url' })}
    </div>
  ),
);

vi.mock('@paqsuite/react-core', () => ({
  EmissionReportDesignerPage: emissionDesignerMock,
  isNativeApp: () => false,
}));

vi.mock('../../auth/authStorage', () => ({
  getStoredToken: () => 'token-test',
}));

vi.mock('../../../shared/mobile/mobileRuntime', () => ({
  getActiveTenantSync: () => 'DEMO',
}));

vi.mock('../../auth/AuthProvider', () => ({
  useRequiredSessionContext: () => ({
    security: { accesoTotal: false, roles: ['Supervisor'] },
  }),
}));

vi.mock('../../emissions/DxReportDesignerPanel', () => ({
  DxReportDesignerPanel: () => <div data-testid="mockDxReportDesignerPanel" />,
}));

import { DiseniadorReportesPage } from './DiseniadorReportesPage';

function renderPage() {
  const container = document.createElement('div');
  document.body.appendChild(container);
  const root: Root = createRoot(container);

  act(() => {
    root.render(<DiseniadorReportesPage />);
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

describe('DiseniadorReportesPage', () => {
  beforeEach(() => {
    emissionDesignerMock.mockClear();
  });

  it('monta EmissionReportDesignerPage con permiso de diseño y panel DXXRD', () => {
    const mounted = renderPage();

    const shell = mounted.container.querySelector('[data-testid="page-diseniador-reportes"]');
    expect(shell).not.toBeNull();

    const sdk = mounted.container.querySelector('[data-testid="mockEmissionReportDesignerPage"]');
    expect(sdk?.getAttribute('data-has-design')).toBe('true');
    expect(sdk?.getAttribute('data-native')).toBe('false');
    expect(mounted.container.querySelector('[data-testid="mockDxReportDesignerPanel"]')).not.toBeNull();

    mounted.unmount();
  });
});