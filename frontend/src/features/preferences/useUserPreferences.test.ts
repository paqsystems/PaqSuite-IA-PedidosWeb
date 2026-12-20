import { describe, expect, it } from 'vitest';
import { shouldApplyLoadedPreferences } from './useUserPreferences';

describe('useUserPreferences load generation (CC #8 ST)', () => {
  it('aplica solo la respuesta GET de la generación activa', () => {
    expect(shouldApplyLoadedPreferences(1, 1)).toBe(true);
    expect(shouldApplyLoadedPreferences(1, 2)).toBe(false);
  });
});