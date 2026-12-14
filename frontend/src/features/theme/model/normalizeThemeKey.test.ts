import { describe, expect, it } from 'vitest';
import { normalizeThemeKey, resolveSessionThemeKey } from './normalizeThemeKey';

describe('normalizeThemeKey', () => {
  it('normaliza alias legacy light', () => {
    expect(normalizeThemeKey('light')).toBe('generic.light');
  });

  it('conserva generic.dark', () => {
    expect(normalizeThemeKey('generic.dark')).toBe('generic.dark');
  });

  it('acepta temas extendidos del catalogo DX', () => {
    expect(normalizeThemeKey('material.blue.light')).toBe('material.blue.light');
  });

  it('aplica fallback para tema invalido', () => {
    expect(normalizeThemeKey('xx')).toBe('generic.light');
  });

  it('resolveSessionThemeKey conserva paqsuite.*', () => {
    expect(resolveSessionThemeKey('paqsuite.orange.compact')).toBe('paqsuite.orange.compact');
    expect(resolveSessionThemeKey('paqsuite.violet.material')).toBe('paqsuite.violet.material');
  });
});
