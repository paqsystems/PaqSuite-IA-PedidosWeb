import { describe, expect, it } from 'vitest';
import i18n from './i18n';

const SMART_CAPTURE_KEYS = [
  'smartCapture.label.assistant',
  'smartCapture.discardThread',
  'smartCapture.cta.goToPreferences',
  'smartCapture.tooltip.expand',
  'smartCapture.dropZone.primary',
] as const;

describe('genSmartCapture i18n (CC #6 ST)', () => {
  it.each(['es', 'en', 'pt', 'fr', 'it'] as const)(
    'resuelve claves GEN-03 en %s',
    (locale) => {
      for (const key of SMART_CAPTURE_KEYS) {
        const value = i18n.t(key, { lng: locale });
        expect(value).not.toBe(key);
        expect(value.length).toBeGreaterThan(0);
      }
    },
  );

  it('muestra título en español para carga pedidos smoke', () => {
    expect(i18n.t('smartCapture.label.assistant', { lng: 'es' })).toBe(
      'Captura inteligente',
    );
  });
});