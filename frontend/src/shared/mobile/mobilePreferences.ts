import { preferenceGet, preferenceRemove, preferenceSet } from './webPreferencesStorage';

const storagePrefix = 'pedidosweb.mobile';

export const mobilePreferenceKeys = {
  activeTenant: `${storagePrefix}.tenant`,
  lastTenant: `${storagePrefix}.lastTenant`,
  apiBaseUrlOverride: `${storagePrefix}.apiBaseUrlOverride`,
} as const;

export type MobilePreferenceSnapshot = {
  activeTenant: string | null;
  lastTenant: string | null;
  apiBaseUrlOverride: string | null;
};

export async function readMobilePreferences(): Promise<MobilePreferenceSnapshot> {
  const [activeTenant, lastTenant, apiBaseUrlOverride] = await Promise.all([
    preferenceGet(mobilePreferenceKeys.activeTenant),
    preferenceGet(mobilePreferenceKeys.lastTenant),
    preferenceGet(mobilePreferenceKeys.apiBaseUrlOverride),
  ]);

  return {
    activeTenant: activeTenant ?? null,
    lastTenant: lastTenant ?? null,
    apiBaseUrlOverride: apiBaseUrlOverride ?? null,
  };
}

export async function writeMobilePreference(key: string, value: string): Promise<void> {
  await preferenceSet(key, value);
}

export async function removeMobilePreference(key: string): Promise<void> {
  await preferenceRemove(key);
}