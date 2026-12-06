import { act, type ReactElement } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { MemoryRouter } from 'react-router-dom';
import { describe, expect, it, vi } from 'vitest';
import { ChatAssistantHostPage } from './ChatAssistantHostPage';

vi.mock('@paqsuite/react-core', () => ({
  ChatAssistantPage: () => <div data-testid="sdkChatAssistantPage" />,
  LlmPreferencesPanel: () => null,
  useLlmCredentialSelection: () => ({
    credentials: [],
    activeCredentialId: null,
    setActiveCredentialId: async () => {},
    refresh: async () => {},
  }),
  defaultLlmProviderCatalog: [],
}));

vi.mock('../llmCredentials/LlmPreferencesModalHost', () => ({
  LlmPreferencesModalHost: () => null,
}));

vi.mock('react-i18next', () => ({
  useTranslation: () => ({
    t: (key: string, opts?: { defaultValue?: string }) =>
      opts?.defaultValue ?? key,
  }),
}));

function renderView(ui: ReactElement) {
  const container = document.createElement('div');
  document.body.appendChild(container);
  const root: Root = createRoot(container);

  act(() => {
    root.render(<MemoryRouter>{ui}</MemoryRouter>);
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

describe('ChatAssistantHostPage', () => {
  it('monta wrapper GEN-21 con testid estable', () => {
    const view = renderView(<ChatAssistantHostPage />);
    expect(view.container.querySelector('[data-testid="pedidoswebChatAssistantHost"]')).not.toBeNull();
    expect(view.container.querySelector('[data-testid="sdkChatAssistantPage"]')).not.toBeNull();
    view.unmount();
  });
});