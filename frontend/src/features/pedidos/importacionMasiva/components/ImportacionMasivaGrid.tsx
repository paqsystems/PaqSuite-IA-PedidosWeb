import { useTranslation } from 'react-i18next';
import { Button as DataGridButton, Column } from 'devextreme-react/data-grid';
import Switch from 'devextreme-react/switch';
import { ProcessDataGrid } from '@paqsuite/react-core';
import type { BorradorFila } from '../types/importacionMasivaTypes';

type ImportacionMasivaGridRow = BorradorFila & { id: string };

type ImportacionMasivaGridProps = {
  filas: ImportacionMasivaGridRow[];
  disabled: boolean;
  onToggleTipo: (idInterno: string, esPedido: boolean) => void;
  onConsultar: (fila: BorradorFila) => void;
  onEliminar: (fila: BorradorFila) => void;
};

export function ImportacionMasivaGrid({
  filas,
  disabled,
  onToggleTipo,
  onConsultar,
  onEliminar,
}: ImportacionMasivaGridProps) {
  const { t } = useTranslation();

  return (
    <ProcessDataGrid
      proceso="pw_importacionmasiva"
      gridId="importacionMasivaBorrador"
      dataSource={filas}
      keyExpr="id"
      loading={disabled}
      disabled={disabled}
      exportEnabled={false}
      groupPanelVisible={false}
      t={(key) => t(key)}
    >
      <Column type="buttons" width={88} caption={t('grid.column.actions')}>
        <DataGridButton
          name="consultar"
          icon="find"
          hint={t('pedidos.importacionMasiva.consultar')}
          onClick={(event) => {
            const row = event.row?.data as ImportacionMasivaGridRow | undefined;
            if (row) {
              onConsultar(row);
            }
          }}
        />
        <DataGridButton
          name="eliminar"
          icon="trash"
          hint={t('pedidos.importacionMasiva.eliminar')}
          onClick={(event) => {
            const row = event.row?.data as ImportacionMasivaGridRow | undefined;
            if (row) {
              onEliminar(row);
            }
          }}
        />
      </Column>
      <Column dataField="cabecera.codCliente" caption={t('pedidos.importacionMasiva.columnCliente')} />
      <Column
        dataField="cabecera.razonSocial"
        caption={t('pedidos.carga.clienteOrden.razonSocial')}
      />
      <Column
        dataField="cabecera.vendedorNombre"
        caption={t('pedidos.importacionMasiva.columnVendedor')}
      />
      <Column dataField="cabecera.nivel" caption={t('pedidos.importacionMasiva.columnNivel')} dataType="number" />
      <Column
        caption={t('pedidos.importacionMasiva.columnTipo')}
        width={260}
        minWidth={240}
        alignment="center"
        allowSorting={false}
        cellRender={({ data }) => (
          <Switch
            value={data.esPedido}
            disabled={disabled}
            width={230}
            switchedOnText={t('pedidos.importacionMasiva.tipoPedido')}
            switchedOffText={t('pedidos.importacionMasiva.tipoPresupuesto')}
            onValueChanged={(event) => {
              if (!event.event) {
                return;
              }
              onToggleTipo(data.idInterno, Boolean(event.value));
            }}
            elementAttr={{
              class: 'importacionMasivaTipoSwitch',
              'data-testid': `importacionMasivaToggleTipo-${data.idInterno}`,
            }}
          />
        )}
      />
      <Column
        dataField="cantidadRenglones"
        caption={t('pedidos.importacionMasiva.columnRenglones')}
        dataType="number"
      />
      <Column
        dataField="totalImporte"
        caption={t('pedidos.importacionMasiva.columnTotal')}
        dataType="number"
        format="#,##0.00"
      />
      <Column dataField="errorGrabacion" caption={t('pedidos.importacionMasiva.columnError')} />
    </ProcessDataGrid>
  );
}
