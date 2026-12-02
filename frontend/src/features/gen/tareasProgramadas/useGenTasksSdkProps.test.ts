import { describe, expect, it } from 'vitest';
import { createTareasProgramadasTranslator, normalizeLocale } from '@paqsuite/react-core';

/**
 * AC-02 / TR #35: textos de grillas vía `createTareasProgramadasTranslator` (catálogo SDK).
 * Tabs del shell host siguen en `react-i18next` (`tareasProgramadas.tabs.*`).
 */
describe('createTareasProgramadasTranslator (contrato CC #35)', () => {
  it('traduce claves núcleo en español', () => {
    const t = createTareasProgramadasTranslator('es');
    expect(t('tareasProgramadas.definiciones.save')).toBe('Guardar');
    expect(t('tareasProgramadas.procesos.title')).toBe('Procesos programables');
  });

  it('aplica overrides it del pin (p. ej. monitoreo)', () => {
    const t = createTareasProgramadasTranslator('it');
    expect(t('tareasProgramadas.monitoreo.title')).toBe('Monitoraggio automatizzazioni');
    // Sin override SDK: fallback a catálogo es (comportamiento pin 2.4.30-beta.22).
    expect(t('tareasProgramadas.procesos.title')).toBe('Procesos programables');
  });

  it('sin clave de proceso: devuelve la key (el form usa processName de API como fallback)', () => {
    const t = createTareasProgramadasTranslator('es');
    expect(t('tareasProgramadas.procesos.item.BACKUP_DATABASE')).toBe(
      'tareasProgramadas.procesos.item.BACKUP_DATABASE',
    );
  });

  it('normalizeLocale: el hook usa ?? "es" cuando el SDK devuelve null', () => {
    expect(normalizeLocale('pt-BR')).toBe('pt');
    expect(normalizeLocale('xx') ?? 'es').toBe('es');
  });
});