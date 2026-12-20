import { act } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import type { ReportDesignerContext } from '@paqsuite/react-core';

const fetchPublicConfigMock = vi.fn();

vi.mock('../config/api/publicConfigApi', () => ({
  fetchPublicConfig: () => fetchPublicConfigMock(),
}));

vi.mock('react-i18next', () => ({
  useTranslation: () => ({
    t: (key: string) => key,
  }),
}));

vi.mock('./DxReportDesignerApp', () => ({
  default: () => <div data-testid="mockDxReportDesignerApp" />,
}));

import { DxReportDesignerPanel } from './DxReportDesignerPanel';

const context: ReportDesignerContext = {
  reportId: 1,
  processCode: 'pw_consultastock',
  designerEndpoint: 'http://example.test/DXXRD',
  reportCode: 'pw_consultastock',
};

function renderPanel() {
  const container = document.createElement('div');
  document.body.appendChild(container);
  const root: Root = createRoot(container);

  act(() => {
    root.render(<DxReportDesignerPanel context={context} />);
  });

  return {
    container,
    unmount: () => {
      act(() => root.unmount());
      container.remove();
    },
  };
}

describe('DxReportDesignerPanel', () => {
  beforeEach(() => {
    fetchPublicConfigMock.mockReset();
    fetchPublicConfigMock.mockResolvedValue({
      gridLayoutsEnabled: false,
      pivotsEnabled: false,
      pivotLayoutsEnabled: false,
      excelImportEnabled: false,
      securityAdminEnabled: true,
      emissionDxReportingMode: 'fake',
    });
  });

  it('muestra panel piloto cuando emissionDxReportingMode es fake', async () => {
    const mounted = renderPanel();
    await act(async () => {
      await Promise.resolve();
    });

    expect(mounted.container.querySelector('[data-testid="emissions.designer.stubPanel"]')).not.toBeNull();
    expect(mounted.container.textContent).toContain('pw_consultastock');
    mounted.unmount();
  });
});