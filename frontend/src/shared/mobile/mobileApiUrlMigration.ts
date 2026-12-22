import {
  clearApiBaseUrlOverride,
  readApiBaseUrlOverride,
  writeApiBaseUrlOverride,
} from '@paqsuite/react-core';
import { mobilePreferenceKeys } from './mobilePreferences';
import { preferenceGet, preferenceRemove, preferenceSet } from './webPreferencesStorage';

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
    preferenceGet(mobilePreferenceKeys.apiBaseUrlOverride),
    readApiBaseUrlOverride(),
    preferenceGet(unifiedMigrationKey),
  ]);

  const legacyValue = legacyOverride?.trim() ?? '';
  const sdkValue = sdkOverride?.trim() ?? '';

  if (legacyValue.length > 0 && sdkValue.length === 0) {
    await writeApiBaseUrlOverride(legacyValue);
    await preferenceRemove(mobilePreferenceKeys.apiBaseUrlOverride);
  }

  const effective = (await readApiBaseUrlOverride())?.trim() ?? legacyValue;
  if (effective.length > 0 && isStaleApiOverrideUrl(effective)) {
    await clearApiBaseUrlOverride();
    await preferenceRemove(mobilePreferenceKeys.apiBaseUrlOverride);
  }

  if (migrationDone !== '1') {
    await preferenceSet(unifiedMigrationKey, '1');
  }
}