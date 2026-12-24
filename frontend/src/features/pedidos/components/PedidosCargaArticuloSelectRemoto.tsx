import Button from 'devextreme-react/button';
import type { ValueChangedEvent } from 'devextreme/ui/select_box';
import type { TFunction } from 'i18next';
import { useCallback } from 'react';
import { SelectBoxDx } from '../../../shared/ui/controls/SelectBoxDx';
import { fetchArticuloCargaByCodigo, type ArticuloOption } from '../api/comprobanteApi';
import { useArticulosCargaDataSource } from '../hooks/useArticulosCargaDataSource';
import { etiquetaArticulo } from '../utils/cargaCatalogos';

export type PedidosCargaArticuloSelectRemotoProps = {
  listaPrecios: number | null | undefined;
  listaPreciosValida: boolean;
  articuloSeleccionado: string | null;
  onArticuloSeleccionadoChange: (codArticulo: string | null) => void;
  onArticuloDataChange: (articulo: ArticuloOption | null) => void;
  onAgregar: () => void;
  agregarDisabled: boolean;
  t: TFunction;
  articuloSelectTestId?: string;
  refreshTestId?: string;
  agregarTestId?: string;
};

export function PedidosCargaArticuloSelectRemoto({
  listaPrecios,
  listaPreciosValida,
  articuloSeleccionado,
  onArticuloSeleccionadoChange,
  onArticuloDataChange,
  onAgregar,
  agregarDisabled,
  t,
  articuloSelectTestId = 'articulo-select',
  refreshTestId = 'articulosRefresh',
  agregarTestId = 'btn-agregar-articulo',
}: PedidosCargaArticuloSelectRemotoProps) {
  const { dataSource, isLoading, refreshLastSearch, lazySelectBoxOptions } =
    useArticulosCargaDataSource(listaPrecios);

  const handleValueChanged = useCallback(
    (event: ValueChangedEvent) => {
      const cod = (event.value as string | null) ?? null;
      onArticuloSeleccionadoChange(cod);

      const selectedItem = event.component?.option('selectedItem') as ArticuloOption | null | undefined;
      if (selectedItem && selectedItem.codArticulo === cod) {
        onArticuloDataChange(selectedItem);
        return;
      }

      if (!cod || !listaPreciosValida) {
        onArticuloDataChange(null);
        return;
      }

      const codLista = Number(listaPrecios);
      if (Number.isNaN(codLista) || codLista <= 0) {
        onArticuloDataChange(null);
        return;
      }

      void fetchArticuloCargaByCodigo(cod, codLista)
        .then((articulo) => {
          onArticuloDataChange(articulo);
        })
        .catch(() => {
          onArticuloDataChange(null);
        });
    },
    [listaPrecios, listaPreciosValida, onArticuloDataChange, onArticuloSeleccionadoChange],
  );

  return (
    <>
      <SelectBoxDx
        dataSource={dataSource ?? []}
        valueExpr="codArticulo"
        displayExpr={(item: ArticuloOption | null) => (item ? etiquetaArticulo(item, t) : '')}
        value={articuloSeleccionado}
        searchEnabled={true}
        isLoading={isLoading}
        disableWhileLoading={false}
        autoSelectSingleMatch={true}
        disabled={!listaPreciosValida || dataSource === null}
        {...lazySelectBoxOptions}
        searchExpr={[...lazySelectBoxOptions.searchExpr]}
        onValueChanged={handleValueChanged}
        placeholder={t('pedidos.carga.articulosBusquedaRemotaHint')}
        inputAttr={{ 'data-testid': articuloSelectTestId }}
      />
      <div data-testid={refreshTestId}>
        <Button
          icon="refresh"
          stylingMode="outlined"
          hint={t('grid.refresh')}
          disabled={isLoading}
          onClick={() => {
            refreshLastSearch();
          }}
        />
      </div>
      <div data-testid={agregarTestId}>
        <Button
          text={t('pedidos.carga.agregarArticulo')}
          stylingMode="outlined"
          disabled={agregarDisabled || isLoading}
          onClick={() => {
            onAgregar();
          }}
        />
      </div>
    </>
  );
}