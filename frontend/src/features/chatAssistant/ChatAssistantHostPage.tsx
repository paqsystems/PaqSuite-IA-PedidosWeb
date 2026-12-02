import { ChatAssistantPage } from '@paqsuite/react-core';
import { useCallback, useState } from 'react';
import { useTranslation } from 'react-i18next';
import { LlmPreferencesModalHost } from '../llmCredentials/LlmPreferencesModalHost';

/** GEN-21 — wrapper host sobre SDK (CC PQ #36). */
export function ChatAssistantHostPage() {
  const { t } = useTranslation();
  const [preferencesVisible, setPreferencesVisible] = useState(false);
  const [credentialsRevision, setCredentialsRevision] = useState(0);

  const openPreferences = useCallback(() => {
    setPreferencesVisible(true);
  }, []);

  const bumpCredentialsRevision = useCallback(() => {
    setCredentialsRevision((current) => current + 1);
  }, []);

  const closePreferences = useCallback(() => {
    setPreferencesVisible(false);
    bumpCredentialsRevision();
  }, [bumpCredentialsRevision]);

  return (
    <div data-testid="pedidoswebChatAssistantHost">
      <ChatAssistantPage
        turnUrl="/api/v1/chat-assistant/turns"
        welcomeText={t('pedidosweb.chatAssistant.welcome', {
          project: t('shell.productName', { defaultValue: 'Pedidos Web' }),
        })}
        onOpenPreferences={openPreferences}
        credentialsRevision={credentialsRevision}
        t={(key) => t(key)}
      />
      <LlmPreferencesModalHost
        visible={preferencesVisible}
        onClose={closePreferences}
        onCredentialsChanged={bumpCredentialsRevision}
      />
    </div>
  );
}