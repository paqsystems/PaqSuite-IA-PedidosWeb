import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useAuth } from '../auth/AuthProvider';
import { getStoredSessionContext, updateStoredSessionContext } from '../auth/authStorage';
import { ApiClientError } from '../../shared/http/client';
import { updateThemePreference } from './api/updateThemePreference';
import { CurrentThemeContext } from './hooks/useCurrentTheme';
import { resolveInitialTheme, resolveSessionThemeKey } from './model/normalizeThemeKey';
import { applyPedidosWebAppearance } from './applyPedidosWebAppearance';
import { defaultThemeKey } from './model/supportedThemes';

type ThemeProviderProps = {
  children: React.ReactNode;
};

function applyTheme(themeKey: string): void {
  void applyPedidosWebAppearance(resolveSessionThemeKey(themeKey));
}

export function ThemeProvider({ children }: ThemeProviderProps) {
  const { sessionContext, isAuthenticated, setSessionContext } = useAuth();
  const [currentTheme, setCurrentTheme] = useState(() =>
    isAuthenticated
      ? resolveInitialTheme(sessionContext?.theme)
      : defaultThemeKey,
  );
  const [persistedTheme, setPersistedTheme] = useState(() =>
    isAuthenticated
      ? resolveInitialTheme(sessionContext?.theme)
      : defaultThemeKey,
  );
  const [isSaving, setIsSaving] = useState(false);
  const [saveErrorKey, setSaveErrorKey] = useState<string | null>(null);
  const lastAppliedThemeRef = useRef<string | null>(
    resolveSessionThemeKey(getStoredSessionContext()?.theme ?? defaultThemeKey),
  );

  const applyThemeIfChanged = useCallback((themeKey: string) => {
    const normalized = resolveSessionThemeKey(themeKey);
    if (lastAppliedThemeRef.current === normalized) {
      return normalized;
    }
    lastAppliedThemeRef.current = normalized;
    applyTheme(normalized);
    return normalized;
  }, []);

  useEffect(() => {
    const nextTheme = isAuthenticated
      ? resolveInitialTheme(sessionContext?.theme)
      : defaultThemeKey;

    const normalized = applyThemeIfChanged(nextTheme);
    setPersistedTheme((previousTheme) => (previousTheme === normalized ? previousTheme : normalized));
    setCurrentTheme((previousTheme) => (previousTheme === normalized ? previousTheme : normalized));
  }, [applyThemeIfChanged, isAuthenticated, sessionContext?.theme]);

  const previewTheme = useCallback((requestedTheme: string) => {
    const normalizedTheme = resolveSessionThemeKey(requestedTheme);

    setSaveErrorKey(null);
    applyThemeIfChanged(normalizedTheme);
    setCurrentTheme((previousTheme) => (previousTheme === normalizedTheme ? previousTheme : normalizedTheme));
  }, [applyThemeIfChanged]);

  const revertThemePreview = useCallback(() => {
    setSaveErrorKey(null);
    applyThemeIfChanged(persistedTheme);
    setCurrentTheme((previousTheme) => (previousTheme === persistedTheme ? previousTheme : persistedTheme));
  }, [applyThemeIfChanged, persistedTheme]);

  const confirmTheme = useCallback(
    async (requestedTheme: string) => {
      const normalizedTheme = resolveSessionThemeKey(requestedTheme);

      if (!isAuthenticated || sessionContext === null) {
        applyThemeIfChanged(normalizedTheme);
        setCurrentTheme(normalizedTheme);
        setPersistedTheme(normalizedTheme);
        return true;
      }

      if (normalizedTheme === persistedTheme) {
        applyThemeIfChanged(normalizedTheme);
        setCurrentTheme(normalizedTheme);
        return true;
      }

      const previousTheme = persistedTheme;
      setSaveErrorKey(null);
      setIsSaving(true);
      setCurrentTheme(normalizedTheme);
      applyThemeIfChanged(normalizedTheme);

      try {
        const envelope = await updateThemePreference(normalizedTheme);
        const persistedTheme = resolveSessionThemeKey(envelope.resultado.theme);
        const nextSessionContext = {
          ...sessionContext,
          theme: persistedTheme,
        };

        setSessionContext(nextSessionContext);
        updateStoredSessionContext(nextSessionContext);
        applyThemeIfChanged(persistedTheme);
        setCurrentTheme(persistedTheme);
        setPersistedTheme(persistedTheme);
        return true;
      } catch (error) {
        applyThemeIfChanged(previousTheme);
        setCurrentTheme(previousTheme);
        setPersistedTheme(previousTheme);

        if (error instanceof ApiClientError && error.respuestaKey) {
          setSaveErrorKey(error.respuestaKey);
        } else {
          setSaveErrorKey('preferences.themeSaveFailed');
        }
        return false;
      } finally {
        setIsSaving(false);
      }
    },
    [applyThemeIfChanged, isAuthenticated, persistedTheme, sessionContext, setSessionContext],
      } finally {
        setIsSaving(false);
      }
    },
    [isAuthenticated, persistedTheme, sessionContext, setSessionContext],
  );

  const value = useMemo(
    () => ({
      currentTheme,
      persistedTheme,
      previewTheme,
      revertThemePreview,
      confirmTheme,
      isSaving,
      saveErrorKey,
    }),
    [confirmTheme, currentTheme, persistedTheme, previewTheme, revertThemePreview, isSaving, saveErrorKey],
  );

  return <CurrentThemeContext.Provider value={value}>{children}</CurrentThemeContext.Provider>;
}
