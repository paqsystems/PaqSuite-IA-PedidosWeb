import { render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { ChatAssistantHostPage } from './ChatAssistantHostPage';

vi.mock('@paqsuite/react-core', () => ({
  ChatAssistantPage: () => <div data-testid="sdkChatAssistantPage" />,
  LlmPreferencesPanel: () => null,
  defaultLlmProviderCatalog: [],
}));

vi.mock('react-i18next', () => ({
  useTranslation: () => ({
    t: (key: string) => key,
  }),
}));

describe('ChatAssistantHostPage', () => {
  it('monta wrapper GEN-21 con testid estable', () => {
    render(<ChatAssistantHostPage />);
    expect(screen.getByTestId('pedidoswebChatAssistantHost')).toBeTruthy();
    expect(screen.getByTestId('sdkChatAssistantPage')).toBeTruthy();
  });
});