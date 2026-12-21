import {
  clearApiBaseUrlOverride,
  readApiBaseUrlOverride,
  writeApiBaseUrlOverride,
} from '@paqsuite/react-core';
import { Preferences } from '@capacitor/preferences';
import { mobilePreferenceKeys } from './mobilePreferences';

const unifiedMigrationKey = 'pedidosweb.mobile.sdkApiUrlUnified.v1';

const staleOverrideHostFragments = [
  'backankas.on-forge.com',
  'backquentopedidosweb',
  'backend.pedidosweb.paqsystems.com',
] as const;

export function isStaleApiOverrideUrl(apiBaseUrl: string): boolean {
  const normalized = apiBaseUrl.trim().toLowerCase();
  if (normalized.length === 0) {
    return false;
  }

  return staleOverrideHostFragments.some((fragment) => normalized.includes(fragment));
}

/**
 * Unifica override en clave GEN-22 (`paqMobile.apiBaseUrlOverride`) y limpia overrides legacy/obsoletos.
 */
export async function migrateNativeApiUrlPreferences(): Promise<void> {
  const [legacyOverride, sdkOverride, migrationDone] = await Promise.all([
    Preferences.get({ key: mobilePreferenceKeys.apiBaseUrlOverride }),
    readApiBaseUrlOverride(),
    Preferences.get({ key: unifiedMigrationKey }),
  ]);

  const legacyValue = legacyOverride.value?.trim() ?? '';
  const sdkValue = sdkOverride?.trim() ?? '';

  if (legacyValue.length > 0 && sdkValue.length === 0) {
    await writeApiBaseUrlOverride(legacyValue);
    await Preferences.remove({ key: mobilePreferenceKeys.apiBaseUrlOverride });
  }

  const effective = (await readApiBaseUrlOverride())?.trim() ?? legacyValue;
  if (effective.length > 0 && isStaleApiOverrideUrl(effective)) {
    await clearApiBaseUrlOverride();
    await Preferences.remove({ key: mobilePreferenceKeys.apiBaseUrlOverride });
  }

  if (migrationDone.value !== '1') {
    await Preferences.set({ key: unifiedMigrationKey, value: '1' });
  }
}