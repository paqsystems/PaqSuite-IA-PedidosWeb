import { defaultThemeKey, isSupportedThemeKey } from './supportedThemes';

const legacyThemeAliases: Record<string, string> = {
  default: 'generic.light',
  light: 'generic.light',
  dark: 'generic.dark',
};

export function normalizeThemeKey(theme: string | null | undefined): string {
  if (theme === undefined || theme === null || theme.trim() === '') {
    return defaultThemeKey;
  }

  const trimmedTheme = theme.trim();
  const resolvedTheme = legacyThemeAliases[trimmedTheme] ?? trimmedTheme;

  if (isSupportedThemeKey(resolvedTheme)) {
    return resolvedTheme;
  }

  return defaultThemeKey;
}

/** Conserva claves canónicas `paqsuite.*` (24 apariencias GEN-19); legacy vía `normalizeThemeKey`. */
export function resolveSessionThemeKey(theme: string | null | undefined): string {
  const trimmed = theme?.trim() ?? '';
  if (trimmed.startsWith('paqsuite.')) {
    return trimmed;
  }
  return normalizeThemeKey(theme);
}

export function resolveInitialTheme(sessionTheme: string | null | undefined): string {
  return resolveSessionThemeKey(sessionTheme);
}
