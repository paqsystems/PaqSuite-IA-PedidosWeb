import { act, type ReactNode } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { beforeEach, describe, expect, it, vi } from 'vitest';

type SessionMock = {
  security: { accesoTotal: boolean; roles: string[] };
};

const { emissionDesignerMock, sessionMock, nativeAppMock } = vi.hoisted(() => {
  const sessionMock: SessionMock = {
    security: { accesoTotal: false, roles: ['Supervisor'] },
  };
  const nativeAppMock = vi.fn(() => false);

  const emissionDesignerMock = vi.fn(
    ({
      renderDesigner,
      hasDesignPermission,
      isNative,
      hasNotificationServiceAdmin,
      accessToken,
      platform,
    }: {
      renderDesigner: (context: unknown) => ReactNode;
      hasDesignPermission: boolean;
      isNative: boolean;
      hasNotificationServiceAdmin?: boolean;
      accessToken?: string;
      platform?: { cliente?: string; tenancy?: string };
    }) => (
      <div
        data-testid="mockEmissionReportDesignerPage"
        data-has-design={String(hasDesignPermission)}
        data-native={String(isNative)}
        data-ns-admin={String(hasNotificationServiceAdmin)}
        data-token={accessToken ?? ''}
        data-cliente={platform?.cliente ?? ''}
      >
        {renderDesigner({ reportUrl: 'test-url' })}
      </div>
    ),
  );

  return { emissionDesignerMock, sessionMock, nativeAppMock };
});

vi.mock('@paqsuite/react-core', () => ({
  EmissionReportDesignerPage: emissionDesignerMock,
  isNativeApp: nativeAppMock,
}));

vi.mock('../../auth/authStorage', () => ({
  getStoredToken: () => 'token-test',
}));

vi.mock('../../../shared/mobile/mobileRuntime', () => ({
  getActiveTenantSync: () => 'DEMO',
}));

vi.mock('../../auth/AuthProvider', () => ({
  useRequiredSessionContext: () => ({
    security: sessionMock.security,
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
    nativeAppMock.mockReturnValue(false);
    sessionMock.security = { accesoTotal: false, roles: ['Supervisor'] };
  });

  it('monta EmissionReportDesignerPage con permiso de diseño y panel DXXRD', () => {
    const mounted = renderPage();

    expect(mounted.container.querySelector('[data-testid="page-diseniador-reportes"]')).not.toBeNull();

    const sdk = mounted.container.querySelector('[data-testid="mockEmissionReportDesignerPage"]');
    expect(sdk?.getAttribute('data-has-design')).toBe('true');
    expect(sdk?.getAttribute('data-native')).toBe('false');
    expect(sdk?.getAttribute('data-ns-admin')).toBe('false');
    expect(sdk?.getAttribute('data-token')).toBe('token-test');
    expect(sdk?.getAttribute('data-cliente')).toBe('DEMO');
    expect(mounted.container.querySelector('[data-testid="mockDxReportDesignerPanel"]')).not.toBeNull();

    const props = emissionDesignerMock.mock.calls.at(-1)?.[0];
    expect(props?.hasNotificationServiceAdmin).toBe(false);
    expect(props?.platform).toMatchObject({ cliente: 'DEMO', tenancy: 'single' });

    mounted.unmount();
  });

  it('concede diseño con accesoTotal sin rol Supervisor', () => {
    sessionMock.security = { accesoTotal: true, roles: ['Vendedor'] };
    const mounted = renderPage();

    expect(
      mounted.container
        .querySelector('[data-testid="mockEmissionReportDesignerPage"]')
        ?.getAttribute('data-has-design'),
    ).toBe('true');

    mounted.unmount();
  });

  it('niega diseño sin Supervisor ni accesoTotal', () => {
    sessionMock.security = { accesoTotal: false, roles: ['Vendedor'] };
    const mounted = renderPage();

    expect(
      mounted.container
        .querySelector('[data-testid="mockEmissionReportDesignerPage"]')
        ?.getAttribute('data-has-design'),
    ).toBe('false');

    mounted.unmount();
  });

  it('propaga isNative desde isNativeApp', () => {
    nativeAppMock.mockReturnValue(true);
    const mounted = renderPage();

    expect(
      mounted.container
        .querySelector('[data-testid="mockEmissionReportDesignerPage"]')
        ?.getAttribute('data-native'),
    ).toBe('true');

    mounted.unmount();
  });
});