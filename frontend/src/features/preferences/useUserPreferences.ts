import { useCallback, useEffect, useRef, useState } from 'react';
import type { SessionContext } from '../auth/types';
import { patchOpenInNewTabPreference, preferencesRequest } from './preferencesApi';
import {
  defaultLocale,
  defaultOpenInNewTab,
  resolvePreferencesFromSession,
  type ResolvedUserPreferences,
} from './userPreferences';
import { normalizeThemeKey } from '../theme/model/normalizeThemeKey';

/**
 * Evita que un GET lento de preferencias pise un PATCH reciente de `openInNewTab`
 * (síntoma ST CC #8: el switch vuelve a «apagado» tras encenderlo).
 */
export function shouldApplyLoadedPreferences(loadGeneration: number, activeGeneration: number): boolean {
  return loadGeneration === activeGeneration;
}

export function useUserPreferences(sessionContext: SessionContext) {
  const [preferences, setPreferences] = useState<ResolvedUserPreferences>(() =>
    resolvePreferencesFromSession(sessionContext),
  );
  const [isSavingOpenInNewTab, setIsSavingOpenInNewTab] = useState(false);
  const preferencesLoadGenerationRef = useRef(0);
  const sessionUserId = sessionContext.user.id;

  useEffect(() => {
    let isCancelled = false;
    const loadGeneration = ++preferencesLoadGenerationRef.current;

    async function loadPreferences() {
      try {
        const envelope = await preferencesRequest();

        if (isCancelled || !shouldApplyLoadedPreferences(loadGeneration, preferencesLoadGenerationRef.current)) {
          return;
        }

        setPreferences({
          locale: envelope.resultado.locale?.trim() || defaultLocale,
          theme: normalizeThemeKey(envelope.resultado.theme),
          openInNewTab: envelope.resultado.openInNewTab ?? defaultOpenInNewTab,
        });
      } catch {
        if (
          isCancelled
          || !shouldApplyLoadedPreferences(loadGeneration, preferencesLoadGenerationRef.current)
        ) {
          return;
        }

        setPreferences(resolvePreferencesFromSession(sessionContext));
      }
    }

    void loadPreferences();

    return () => {
      isCancelled = true;
    };
  }, [sessionContext, sessionUserId]);

  const updateOpenInNewTab = useCallback(async (openInNewTab: boolean) => {
    preferencesLoadGenerationRef.current += 1;
    const previousValue = preferences.openInNewTab;
    setPreferences((currentPreferences) => ({
      ...currentPreferences,
      openInNewTab,
    }));
    setIsSavingOpenInNewTab(true);

    try {
      const envelope = await patchOpenInNewTabPreference(openInNewTab);
      setPreferences((currentPreferences) => ({
        ...currentPreferences,
        openInNewTab: envelope.resultado.openInNewTab,
      }));
    } catch {
      setPreferences((currentPreferences) => ({
        ...currentPreferences,
        openInNewTab: previousValue,
      }));
    } finally {
      setIsSavingOpenInNewTab(false);
    }
  }, [preferences.openInNewTab]);

  return {
    preferences,
    isSavingOpenInNewTab,
    updateOpenInNewTab,
  };
}