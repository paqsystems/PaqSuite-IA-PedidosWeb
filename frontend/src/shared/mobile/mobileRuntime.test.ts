import { beforeEach, describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({
  readMobilePreferences: vi.fn(),
  writeMobilePreference: vi.fn(),
  removeMobilePreference: vi.fn(),
  isNativeApp: vi.fn(() => true),
}));

vi.mock('./mobilePreferences', () => ({
  mobilePreferenceKeys: {
    activeTenant: 'pedidosweb.mobile.tenant',
    lastTenant: 'pedidosweb.mobile.lastTenant',
    apiBaseUrlOverride: 'pedidosweb.mobile.apiBaseUrlOverride',
  },
  readMobilePreferences: mocks.readMobilePreferences,
  writeMobilePreference: mocks.writeMobilePreference,
  removeMobilePreference: mocks.removeMobilePreference,
}));

vi.mock('../platform/isNativeApp', () => ({
  isNativeApp: () => mocks.isNativeApp(),
}));

const { readMobilePreferences, writeMobilePreference, removeMobilePreference, isNativeApp } = mocks;

import {
  commitTenantAfterSuccessfulLogin,
  getLastTenantForLogin,
  MOBILE_LOGIN_DEFAULT_TENANT,
  setEphemeralTenantForApi,
} from './mobileRuntime';

describe('mobileRuntime tenant (CC42-01)', () => {
  beforeEach(() => {
    vi.clearAllMocks();
    isNativeApp.mockReturnValue(true);
    readMobilePreferences.mockResolvedValue({
      activeTenant: null,
      lastTenant: null,
      apiBaseUrlOverride: null,
    });
  });

  it('getLastTenantForLogin devuelve demo sin historial', async () => {
    await expect(getLastTenantForLogin()).resolves.toBe(MOBILE_LOGIN_DEFAULT_TENANT);
  });

  it('commitTenantAfterSuccessfulLogin persiste activo y last', async () => {
    await commitTenantAfterSuccessfulLogin('  Quento  ');

    expect(writeMobilePreference).toHaveBeenCalledTimes(2);
    expect(writeMobilePreference).toHaveBeenCalledWith('pedidosweb.mobile.tenant', 'quento');
    expect(writeMobilePreference).toHaveBeenCalledWith('pedidosweb.mobile.lastTenant', 'quento');
  });

  it('setEphemeralTenantForApi no escribe Preferences', () => {
    setEphemeralTenantForApi('desarrollo');

    expect(writeMobilePreference).not.toHaveBeenCalled();
    expect(removeMobilePreference).not.toHaveBeenCalled();
  });

  it('getLastTenantForLogin prioriza lastTenant guardado', async () => {
    readMobilePreferences.mockResolvedValue({
      activeTenant: 'activo',
      lastTenant: 'ultimo',
      apiBaseUrlOverride: null,
    });

    await expect(getLastTenantForLogin()).resolves.toBe('ultimo');
  });
});