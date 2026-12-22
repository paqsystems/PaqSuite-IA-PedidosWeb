import Button from 'devextreme-react/button';
import type { TFunction } from 'i18next';
import { SelectBoxDx } from '../../../shared/ui/controls/SelectBoxDx';
import type { ArticuloOption } from '../api/comprobanteApi';
import { etiquetaArticulo } from '../utils/cargaCatalogos';

export type PedidosCargaArticuloSelectPrecargaProps = {
  articulosOrdenados: ArticuloOption[];
  articuloSeleccionado: string | null;
  onArticuloSeleccionadoChange: (codArticulo: string | null) => void;
  listaPreciosValida: boolean;
  articulosStockLoading: boolean;
  articulosStockEmpty: boolean;
  articulosPreciosListos: boolean;
  articulosPreciosLoading: boolean;
  onRefreshStock: () => void;
  onAgregar: () => void;
  agregarDisabled: boolean;
  t: TFunction;
};

export function PedidosCargaArticuloSelectPrecarga({
  articulosOrdenados,
  articuloSeleccionado,
  onArticuloSeleccionadoChange,
  listaPreciosValida,
  articulosStockLoading,
  articulosStockEmpty,
  articulosPreciosListos,
  articulosPreciosLoading,
  onRefreshStock,
  onAgregar,
  agregarDisabled,
  t,
}: PedidosCargaArticuloSelectPrecargaProps) {
  return (
    <>
      <SelectBoxDx
        dataSource={articulosOrdenados}
        valueExpr="codArticulo"
        displayExpr={(item: ArticuloOption | null) => (item ? etiquetaArticulo(item, t) : '')}
        value={articuloSeleccionado}
        searchEnabled={true}
        searchExpr={['codArticulo', 'descripcion']}
        searchMode="contains"
        isLoading={articulosStockLoading}
        autoSelectSingleMatch={articulosPreciosListos}
        disabled={
          !listaPreciosValida ||
          articulosStockLoading ||
          articulosStockEmpty ||
          !articulosPreciosListos
        }
        onValueChanged={(event) => {
          onArticuloSeleccionadoChange((event.value as string | null) ?? null);
        }}
        placeholder={t('pedidos.carga.articuloPlaceholder')}
        inputAttr={{ 'data-testid': 'articulo-select' }}
      />
      <div data-testid="articulosRefresh">
        <Button
          icon="refresh"
          stylingMode="outlined"
          hint={t('grid.refresh')}
          disabled={articulosStockLoading}
          onClick={() => {
            onRefreshStock();
          }}
        />
      </div>
      <div data-testid="btn-agregar-articulo">
        <Button
          text={t('pedidos.carga.agregarArticulo')}
          stylingMode="outlined"
          disabled={agregarDisabled || articulosPreciosLoading}
          onClick={() => {
            onAgregar();
          }}
        />
      </div>
    </>
  );
}