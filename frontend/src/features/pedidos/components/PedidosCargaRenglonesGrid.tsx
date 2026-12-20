import { useCallback, useEffect, useMemo, useState } from 'react';
import { useTranslation } from 'react-i18next';
import { Button as DataGridButton, Column } from 'devextreme-react/data-grid';
import { ProcessDataGrid } from '@paqsuite/react-core';
import type { ComprobanteRenglon } from '../api/comprobanteApi';
import {
  calcularImporteNetoRenglon,
  calcularPrecioNetoUnitario,
  eliminarRenglonDeLista,
  renglonesValidosParaGrabar,
} from '../utils/renglonesCarga';
import { cantidadVisibleParaUsuario } from '../utils/cargaUnidadesVenta';
import { PedidosCargaRenglonEditDialog } from './PedidosCargaRenglonEditDialog';

type PedidosCargaRenglonesGridProps = {
  renglones: ComprobanteRenglon[];
  readOnly: boolean;
  isLoading: boolean;
  modificaPrecio: boolean;
  modificaBonArt: boolean;
  cargaUnidadesVenta?: boolean;
  bonificacionNetaCabecera: number;
  monedaSimbolo?: string;
  autoOpenRenglonId?: number | null;
  onAutoOpenConsumed?: () => void;
  onRenglonesChange: (
    renglones:
      | ComprobanteRenglon[]
      | ((current: ComprobanteRenglon[]) => ComprobanteRenglon[]),
  ) => void;
};

const gridId = 'grid-renglones-carga';

function isRenglonConArticulo(renglon: ComprobanteRenglon): boolean {
  return renglon.codArticulo.trim() !== '';
}

export function PedidosCargaRenglonesGrid({
  renglones,
  readOnly,
  isLoading,
  modificaPrecio,
  modificaBonArt,
  cargaUnidadesVenta = false,
  bonificacionNetaCabecera,
  monedaSimbolo = '$',
  autoOpenRenglonId = null,
  onAutoOpenConsumed,
  onRenglonesChange,
}: PedidosCargaRenglonesGridProps) {
  const { t } = useTranslation();
  const [renglonEnEdicion, setRenglonEnEdicion] = useState<ComprobanteRenglon | null>(null);
  const [editDialogVisible, setEditDialogVisible] = useState(false);

  const renglonesVisibles = useMemo(
    () => renglonesValidosParaGrabar(renglones),
    [renglones],
  );

  const gridRenderKey = useMemo(
    () =>
      renglonesVisibles
        .map(
          (renglon) =>
            `${renglon.renglon}:${renglon.precio}:${renglon.cantidad}:${renglon.cantidadVenta ?? ''}`,
        )
        .join('|'),
    [renglonesVisibles],
  );

  const handleEliminar = useCallback(
    (renglonId: number) => {
      onRenglonesChange((current) => eliminarRenglonDeLista(current, renglonId));
    },
    [onRenglonesChange],
  );

  const handleGuardarEdicion = useCallback(
    (renglonActualizado: ComprobanteRenglon) => {
      onRenglonesChange((current) =>
        current.map((renglon) =>
          Number(renglon.renglon) === Number(renglonActualizado.renglon)
            ? { ...renglonActualizado }
            : renglon,
        ),
      );
    },
    [onRenglonesChange],
  );

  const abrirEdicion = useCallback((renglon: ComprobanteRenglon) => {
    setRenglonEnEdicion({ ...renglon });
    setEditDialogVisible(true);
  }, []);

  const cerrarEdicion = useCallback(() => {
    setEditDialogVisible(false);
    setRenglonEnEdicion(null);
  }, []);

  useEffect(() => {
    if (autoOpenRenglonId === null || autoOpenRenglonId === undefined) {
      return;
    }

    const renglon = renglonesVisibles.find((item) => item.renglon === autoOpenRenglonId);
    if (renglon) {
      abrirEdicion(renglon);
    }

    onAutoOpenConsumed?.();
  }, [abrirEdicion, autoOpenRenglonId, onAutoOpenConsumed, renglonesVisibles]);

  return (
    <div data-testid={gridId} className="pedidosCargaRenglonesGrid">
      <ProcessDataGrid
        key={gridRenderKey}
        dataSource={renglonesVisibles.map((renglon) => ({ ...renglon }))}
        keyExpr="renglon"
        showBorders={true}
        disabled={isLoading}
        loading={isLoading}
        columnAutoWidth={true}
        hoverStateEnabled={true}
        exportEnabled={false}
        layoutsEnabled={false}
        groupPanelVisible={false}
        filterRowVisible={false}
        headerFilterVisible={false}
        columnChooserEnabled={false}
        summaryEnabled={false}
        paging={{ enabled: false }}
        t={(key) => t(key)}
      >
        {!readOnly ? (
          <Column
            type="buttons"
            width={88}
            caption={t('grid.column.actions')}
            allowHiding={false}
          >
            <DataGridButton
              name="renglonEditar"
              icon="edit"
              hint={t('grid.action.edit')}
              onClick={(cell) => {
                const row = cell.row?.data as ComprobanteRenglon | undefined;
                if (row && isRenglonConArticulo(row)) {
                  abrirEdicion(row);
                }
              }}
            />
            <DataGridButton
              name="renglonEliminar"
              icon="trash"
              hint={t('grid.action.delete')}
              onClick={(cell) => {
                const row = cell.row?.data as ComprobanteRenglon | undefined;
                const renglonId = row?.renglon ?? cell.row?.key;
                if (renglonId !== undefined) {
                  handleEliminar(Number(renglonId));
                }
              }}
            />
          </Column>
        ) : null}
        <Column dataField="codArticulo" caption={t('pedidos.carga.grid.articulo')} allowEditing={false} />
        <Column
          dataField="descripcionArticulo"
          caption={t('pedidos.carga.grid.descripcion')}
          allowEditing={false}
        />
        <Column
          dataField="cantidad"
          caption={t('pedidos.carga.grid.cantidad')}
          dataType="number"
          allowEditing={false}
          calculateCellValue={(row: ComprobanteRenglon) =>
            cantidadVisibleParaUsuario(row.cantidad, row.cantidadVenta, cargaUnidadesVenta)
          }
        />
        <Column
          dataField="precio"
          caption={t('pedidos.carga.grid.precio')}
          dataType="number"
          format={`${monedaSimbolo} #,##0.00`}
          allowEditing={false}
          cssClass="renglon-precio"
        />
        <Column
          dataField="porcBonif"
          caption={t('pedidos.carga.grid.bonificacion')}
          dataType="number"
          format="#0.##'%'"
          allowEditing={false}
          cssClass="renglon-bonificacion"
        />
        <Column
          caption={t('pedidos.carga.grid.precioNetoUnitario')}
          allowEditing={false}
          calculateCellValue={(row: ComprobanteRenglon) =>
            calcularPrecioNetoUnitario(row.precio, row.porcBonif, bonificacionNetaCabecera)
          }
          format={`${monedaSimbolo} #,##0.00`}
          cssClass="renglon-precio-neto-unitario"
        />
        <Column
          caption={t('pedidos.carga.grid.importeNeto')}
          allowEditing={false}
          calculateCellValue={(row: ComprobanteRenglon) =>
            calcularImporteNetoRenglon(row, bonificacionNetaCabecera)
          }
          format={`${monedaSimbolo} #,##0.00`}
        />
      </ProcessDataGrid>

      <PedidosCargaRenglonEditDialog
        visible={editDialogVisible}
        renglon={renglonEnEdicion}
        readOnly={readOnly}
        modificaPrecio={modificaPrecio}
        modificaBonArt={modificaBonArt}
        cargaUnidadesVenta={cargaUnidadesVenta}
        bonificacionNetaCabecera={bonificacionNetaCabecera}
        monedaSimbolo={monedaSimbolo}
        onClose={cerrarEdicion}
        onSave={handleGuardarEdicion}
      />
    </div>
  );
}
