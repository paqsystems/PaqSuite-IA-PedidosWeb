/** Política de montaje del catálogo de artículos en `PedidosCargaPage` (CC PQ #43). */

export function shouldPrecargarArticulosStockEnMount(articulosCargaBusquedaRemota: boolean | undefined): boolean {
  return articulosCargaBusquedaRemota !== true;
}

export function shouldPrecargarArticulosPreciosPorLista(
  articulosCargaBusquedaRemota: boolean | undefined,
  readOnly: boolean,
): boolean {
  if (articulosCargaBusquedaRemota === true) {
    return false;
  }

  return !readOnly;
}

export function shouldBloquearClientePorPrecargaStock(
  articulosCargaBusquedaRemota: boolean | undefined,
  articulosStockPrecargaPendiente: boolean,
): boolean {
  if (articulosCargaBusquedaRemota === true) {
    return false;
  }

  return articulosStockPrecargaPendiente;
}

export function shouldMostrarPanelPrecargaStock(
  articulosCargaBusquedaRemota: boolean | undefined,
  articulosStockPrecargaPendiente: boolean,
): boolean {
  if (articulosCargaBusquedaRemota === true) {
    return false;
  }

  return articulosStockPrecargaPendiente;
}