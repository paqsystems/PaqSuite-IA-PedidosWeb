/** Playwright E2E: simula shell mobile en Chromium (CC42 mobile login). */
export function isNativeApp(): boolean {
  return String(import.meta.env.VITE_E2E_FORCE_NATIVE ?? '').toLowerCase() === 'true';
}
