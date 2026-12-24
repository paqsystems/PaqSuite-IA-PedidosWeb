import { beforeEach, describe, expect, it, vi } from 'vitest';

const sdkIsNativeApp = vi.fn(() => false);

vi.mock('@paqsuite/react-core', () => ({
  isNativeApp: () => sdkIsNativeApp(),
}));

import { isNativeApp } from './isNativeApp';

describe('isNativeApp (host)', () => {
  beforeEach(() => {
    sdkIsNativeApp.mockReturnValue(false);
    vi.unstubAllEnvs();
  });

  it('usa Capacitor del SDK en APK (no solo flag E2E)', () => {
    sdkIsNativeApp.mockReturnValue(true);
    expect(isNativeApp()).toBe(true);
    expect(sdkIsNativeApp).toHaveBeenCalled();
  });

  it('VITE_E2E_FORCE_NATIVE simula native en Playwright', () => {
    vi.stubEnv('VITE_E2E_FORCE_NATIVE', 'true');
    expect(isNativeApp()).toBe(true);
  });
});