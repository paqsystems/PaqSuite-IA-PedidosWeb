import config from 'devextreme/core/config';
import { devextremeRuntimeLicenseKey } from '../../generated/devextremeRuntimeLicense';

let applied = false;

/** Registra licencia DX 26.1 una sola vez; preservar al llamar config() parcial después. */
export function applyDevExtremeLicense(): void {
  if (applied) {
    return;
  }
  if (import.meta.env.PROD && !devextremeRuntimeLicenseKey) {
    throw new Error(
      '[DevExtreme] Licencia faltante en producción. Ejecutá prebuild (write-devextreme-runtime-license.mjs) con VITE_DEVEXPRESS_LICENSE_KEY.',
    );
  }
  if (devextremeRuntimeLicenseKey) {
    config({ licenseKey: devextremeRuntimeLicenseKey });
  }
  applied = true;
}

export function getDevExtremeRuntimeLicenseKeyForConfig(): string {
  return devextremeRuntimeLicenseKey;
}