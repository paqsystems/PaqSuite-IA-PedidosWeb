import {
  ChatAssistantPage,
  useLlmCredentialSelection,
} from '@paqsuite/react-core';
import { useCallback, useEffect, useState } from 'react';
import { useTranslation } from 'react-i18next';
import { LlmPreferencesModalHost } from '../llmCredentials/LlmPreferencesModalHost';
import { pedidosWebEnsureActiveLlmCredential } from '../llmCredentials/pedidosWebEnsureActiveLlmCredential';
import {
  notifyLlmCredentialsChanged,
  subscribeLlmCredentialsChanged,
} from '../llmCredentials/llmCredentialsSync';

/** GEN-21 — wrapper host sobre SDK (CC PQ #36). */
export function ChatAssistantHostPage() {
  const { t } = useTranslation();
  const [preferencesVisible, setPreferencesVisible] = useState(false);
  const [credentialsRevision, setCredentialsRevision] = useState(0);

  const selection = useLlmCredentialSelection({ autoSelectFirstEnabled: true });

  const openPreferences = useCallback(() => {
    setPreferencesVisible(true);
  }, []);

  const bumpCredentialsRevision = useCallback(() => {
    setCredentialsRevision((current) => current + 1);
  }, []);

  const refreshCredentials = useCallback(() => {
    void (async () => {
      await pedidosWebEnsureActiveLlmCredential();
      await selection.refresh();
      bumpCredentialsRevision();
    })();
  }, [bumpCredentialsRevision, selection]);

  const closePreferences = useCallback(() => {
    setPreferencesVisible(false);
    refreshCredentials();
  }, [refreshCredentials]);

  const handleCredentialsChanged = useCallback(() => {
    notifyLlmCredentialsChanged();
    refreshCredentials();
  }, [refreshCredentials]);

  useEffect(() => {
    return subscribeLlmCredentialsChanged(() => {
      void (async () => {
        await pedidosWebEnsureActiveLlmCredential();
        await selection.refresh();
        bumpCredentialsRevision();
      })();
    });
  }, [bumpCredentialsRevision, selection]);

  useEffect(() => {
    if (credentialsRevision === 0) {
      return;
    }
    void selection.refresh();
  }, [credentialsRevision, selection]);

  return (
    <div data-testid="pedidoswebChatAssistantHost">
      <ChatAssistantPage
        turnUrl="/api/v1/chat-assistant/turns"
        welcomeText={t('pedidosweb.chatAssistant.welcome', {
          project: t('shell.productName', { defaultValue: 'Pedidos Web' }),
        })}
        onOpenPreferences={openPreferences}
        credentials={selection.credentials}
        activeCredentialId={selection.activeCredentialId}
        onActiveCredentialChange={(id) => void selection.setActiveCredentialId(id)}
        credentialsRevision={credentialsRevision}
        t={(key) => t(key)}
      />
      <LlmPreferencesModalHost
        visible={preferencesVisible}
        onClose={closePreferences}
        onCredentialsChanged={handleCredentialsChanged}
      />
    </div>
  );
}