import { describe, expect, it } from 'vitest';
import {
  resolveMobileLoadArticulosPreciosPorLista,
  resolveMobileLoadArticulosStockOnMount,
} from './usePedidosCargaMobile';

describe('usePedidosCargaMobile catalogo mount (CC45)', () => {
  it('no precarga stock hasta que parametros-carga esté listo', () => {
    expect(resolveMobileLoadArticulosStockOnMount(false, false)).toBe(false);
    expect(resolveMobileLoadArticulosStockOnMount(false, true)).toBe(false);
  });

  it('precarga stock solo con flag false y parametros listos', () => {
    expect(resolveMobileLoadArticulosStockOnMount(true, false)).toBe(true);
    expect(resolveMobileLoadArticulosStockOnMount(true, true)).toBe(false);
    expect(resolveMobileLoadArticulosStockOnMount(true, undefined)).toBe(true);
  });

  it('no precarga precios por lista en búsqueda remota', () => {
    expect(resolveMobileLoadArticulosPreciosPorLista(true, true, false)).toBe(false);
    expect(resolveMobileLoadArticulosPreciosPorLista(true, false, false)).toBe(true);
    expect(resolveMobileLoadArticulosPreciosPorLista(false, false, false)).toBe(false);
    expect(resolveMobileLoadArticulosPreciosPorLista(true, false, true)).toBe(false);
  });
});