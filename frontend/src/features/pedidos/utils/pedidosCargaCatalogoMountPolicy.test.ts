import { describe, expect, it } from 'vitest';
import {
  shouldBloquearClientePorPrecargaStock,
  shouldMostrarPanelPrecargaStock,
  shouldPrecargarArticulosPreciosPorLista,
  shouldPrecargarArticulosStockEnMount,
} from './pedidosCargaCatalogoMountPolicy';

describe('pedidosCargaCatalogoMountPolicy', () => {
  it('no precarga stock cuando búsqueda remota está activa', () => {
    expect(shouldPrecargarArticulosStockEnMount(true)).toBe(false);
    expect(shouldPrecargarArticulosStockEnMount(false)).toBe(true);
    expect(shouldPrecargarArticulosStockEnMount(undefined)).toBe(true);
  });

  it('no precarga precios por lista en modo remoto', () => {
    expect(shouldPrecargarArticulosPreciosPorLista(true, false)).toBe(false);
    expect(shouldPrecargarArticulosPreciosPorLista(false, false)).toBe(true);
    expect(shouldPrecargarArticulosPreciosPorLista(false, true)).toBe(false);
  });

  it('no bloquea cliente ni muestra panel en modo remoto', () => {
    expect(shouldBloquearClientePorPrecargaStock(true, true)).toBe(false);
    expect(shouldMostrarPanelPrecargaStock(true, true)).toBe(false);
    expect(shouldBloquearClientePorPrecargaStock(false, true)).toBe(true);
    expect(shouldMostrarPanelPrecargaStock(false, true)).toBe(true);
  });
});