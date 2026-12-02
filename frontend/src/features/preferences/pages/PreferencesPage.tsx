import { LlmPreferencesPanel } from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import { pedidosWebLlmProviderCatalog } from '../../llmCredentials/pedidosWebLlmProviderCatalog';
import './PreferencesPage.css';

export function PreferencesPage() {
  const { t } = useTranslation();

  return (
    <main className="preferencesPage" data-testid="preferencesPage">
      <LlmPreferencesPanel
        presentation="page"
        providerCatalog={pedidosWebLlmProviderCatalog}
        entrySource="preferences"
        t={(key) => t(key)}
      />
    </main>
  );
}