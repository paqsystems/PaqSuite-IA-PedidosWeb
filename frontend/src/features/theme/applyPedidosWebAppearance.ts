import {
  applyPsAppearance,
  normalizeThemeFromApi,
} from '@paqsuite/react-core';

import { normalizeThemeKey } from './model/normalizeThemeKey';

/** Alias cortos de preferencias PedidosWeb → claves del catálogo stock GEN. */
const pedidosWebStockThemeAliases: Record<string, string> = {
  carmine: 'generic.carmine',
  'carmine.compact': 'generic.carmine.compact',
  darkmoon: 'generic.darkmoon',
  'darkmoon.compact': 'generic.darkmoon.compact',
  darkviolet: 'generic.darkviolet',
  'darkviolet.compact': 'generic.darkviolet.compact',
  greenmist: 'generic.greenmist',
  'greenmist.compact': 'generic.greenmist.compact',
  softblue: 'generic.softblue',
  'softblue.compact': 'generic.softblue.compact',
  contrast: 'generic.contrast',
  'contrast.compact': 'generic.contrast.compact',
};

/** Resuelve clave API / preferencias a catálogo canónico `paqsuite.*`. */
export function resolvePaqsuiteThemeKey(
  themeKey: string | null | undefined,
): string {
  const trimmed = themeKey?.trim() ?? '';
  if (trimmed.startsWith('paqsuite.')) {
    return trimmed;
  }
  const legacyOrStock = normalizeThemeKey(themeKey);
  const catalogStockKey =
    pedidosWebStockThemeAliases[legacyOrStock] ?? legacyOrStock;
  return normalizeThemeFromApi(catalogStockKey);
}

/** Aplica GEN-19 UI profesional + runtime DevExtreme (SPEC-101-071). */
export async function applyPedidosWebAppearance(
  themeKey: string,
): Promise<void> {
  const paqsuiteTheme = resolvePaqsuiteThemeKey(themeKey);
  await applyPsAppearance(paqsuiteTheme);
}