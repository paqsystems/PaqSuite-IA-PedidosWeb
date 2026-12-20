import { describe, expect, it } from 'vitest';
import i18n from './i18n';

describe('excelImport transport i18n (CC #7 ST)', () => {
  it.each(['es', 'en', 'pt', 'fr', 'it'] as const)(
    'traduce excelImport.error.transport en %s',
    (locale) => {
      const value = i18n.t('excelImport.error.transport', { lng: locale });
      expect(value).not.toBe('excelImport.error.transport');
    },
  );
});