import {
  clearApiBaseUrlOverride,
  getCachedResolvedApiBaseUrl,
  hydrateApiBaseUrlCache,
  readApiBaseUrlOverride,
  writeApiBaseUrlOverride,
} from '@paqsuite/react-core';
import { isNativeApp } from '../platform/isNativeApp';
import {
  mobilePreferenceKeys,
  readMobilePreferences,
  removeMobilePreference,
  writeMobilePreference,
} from './mobilePreferences';
import { normalizeTenant } from './normalizeTenant';

const defaultWebApiBaseUrl = String(import.meta.env.VITE_API_BASE_URL ?? '/api/v1');
const defaultWebTenant = String(import.meta.env.VITE_TENANT_DEFAULT_CLIENT ?? 'desarrollo');

/** Precarga login native sin historial en Preferences (CC PQ #42-01). */
export const MOBILE_LOGIN_DEFAULT_TENANT = 'demo';
const defaultNativeApiBaseUrl = String(
  import.meta.env.VITE_MOBILE_API_BASE_URL ??
    import.meta.env.VITE_API_BASE_URL ??
    'https://pedidosweb-paqsystems.on-forge.com/api/v1',
);

/** URL embebida en el APK (sin override en Preferences). */
export function getBuiltinNativeApiBaseUrl(): string {
  return normalizeApiBaseUrl(defaultNativeApiBaseUrl);
}

function resolveNativeEnvBaseUrl(): string {
  const fromMobile = String(import.meta.env.VITE_MOBILE_API_BASE_URL ?? '').trim();
  if (fromMobile.length > 0) {
    return fromMobile;
  }

  const fromEnv = String(import.meta.env.VITE_API_BASE_URL ?? '').trim();
  if (/^https?:\/\//i.test(fromEnv)) {
    return fromEnv;
  }

  return getBuiltinNativeApiBaseUrl();
}

/** Barras normales en URL; en Windows a veces se pegan backslashes por error. */
export function normalizeApiBaseUrl(apiBaseUrl: string): string {
  return apiBaseUrl
    .trim()
    .replace(/\\/g, '/')
    .replace(/^(https?):\/(?!\/)/i, '$1://')
    .replace(/\/+$/, '');
}

function syncCachedApiBaseFromSdk(): void {
  cachedApiBaseUrl =
    getCachedResolvedApiBaseUrl() ??
    (isNativeApp() ? getBuiltinNativeApiBaseUrl() : defaultWebApiBaseUrl.replace(/\/+$/, ''));
}

let cachedApiBaseUrl: string | null = null;
let cachedTenant: string | null = null;

export async function bootstrapMobileRuntime(): Promise<void> {
  if (!isNativeApp()) {
    syncCachedApiBaseFromSdk();
    if (cachedTenant === null) {
      cachedTenant = defaultWebTenant;
    }
    return;
  }

  // Migración GEN-22: `main.tsx` antes de bootstrapPedidosWebApiBase (CC41).
  await hydrateApiBaseUrlCache({
    envBaseUrl: resolveNativeEnvBaseUrl(),
    projectSlug: 'pedidosweb',
  });
  syncCachedApiBaseFromSdk();

  const snapshot = await readMobilePreferences();
  cachedTenant = snapshot.activeTenant ?? snapshot.lastTenant ?? null;

  document.documentElement.classList.add('pedidosWebNativeShell');
}

export function getApiBaseUrlSync(): string {
  if (cachedApiBaseUrl === null) {
    syncCachedApiBaseFromSdk();
  }

  return cachedApiBaseUrl ?? getBuiltinNativeApiBaseUrl();
}

export function getActiveTenantSync(): string {
  if (cachedTenant !== null) {
    return cachedTenant;
  }

  return isNativeApp() ? MOBILE_LOGIN_DEFAULT_TENANT : defaultWebTenant;
}

/** Web: el badge de login usa `paqCliente` (GEN-19); el header debe coincidir. */
export function resolveTenantForApiHeaders(): string {
  if (isNativeApp()) {
    return getActiveTenantSync();
  }

  if (typeof sessionStorage !== 'undefined') {
    const persistedCliente = sessionStorage.getItem('paqCliente')?.trim();
    if (persistedCliente) {
      return normalizeTenant(persistedCliente);
    }
  }

  return getActiveTenantSync();
}

/** Solo memoria (web GEN-19 / bootstrap). Native: no escribe Preferences — usar commit/ephemeral. */
export async function setActiveTenant(tenant: string): Promise<void> {
  setEphemeralTenantForApi(tenant);
}

export function setEphemeralTenantForApi(tenant: string): void {
  cachedTenant = normalizeTenant(tenant);
}

export async function commitTenantAfterSuccessfulLogin(tenant: string): Promise<void> {
  const normalizedTenant = normalizeTenant(tenant);
  cachedTenant = normalizedTenant;

  if (!isNativeApp()) {
    return;
  }

  await Promise.all([
    writeMobilePreference(mobilePreferenceKeys.activeTenant, normalizedTenant),
    writeMobilePreference(mobilePreferenceKeys.lastTenant, normalizedTenant),
  ]);
}

export async function clearActiveTenant(): Promise<void> {
  if (!isNativeApp()) {
    cachedTenant = defaultWebTenant;
    return;
  }

  const snapshot = await readMobilePreferences();
  cachedTenant = snapshot.lastTenant;

  await removeMobilePreference(mobilePreferenceKeys.activeTenant);
}

export async function getLastTenantForLogin(): Promise<string> {
  if (!isNativeApp()) {
    return defaultWebTenant;
  }

  const snapshot = await readMobilePreferences();
  return (
    snapshot.lastTenant ??
    snapshot.activeTenant ??
    MOBILE_LOGIN_DEFAULT_TENANT
  );
}

export async function setApiBaseUrlOverride(apiBaseUrl: string): Promise<void> {
  if (!isNativeApp()) {
    return;
  }

  const trimmedUrl = normalizeApiBaseUrl(apiBaseUrl);

  if (trimmedUrl.length === 0) {
    await clearApiBaseUrlOverride();
    await removeMobilePreference(mobilePreferenceKeys.apiBaseUrlOverride);
  } else {
    await writeApiBaseUrlOverride(trimmedUrl);
    await removeMobilePreference(mobilePreferenceKeys.apiBaseUrlOverride);
  }

  await hydrateApiBaseUrlCache({
    envBaseUrl: resolveNativeEnvBaseUrl(),
    projectSlug: 'pedidosweb',
  });
  syncCachedApiBaseFromSdk();
}

export async function getApiBaseUrlOverride(): Promise<string> {
  if (!isNativeApp()) {
    return '';
  }

  return (await readApiBaseUrlOverride()) ?? '';
}