import { useTranslation } from 'react-i18next';
import LoadIndicator from 'devextreme-react/load-indicator';
import Popup from 'devextreme-react/popup';
import { pedidosCargaProcessDialogWrapperClass } from './pedidosCargaProcessDialog';

type PedidosCargaArticulosStockLoadPanelProps = {
  visible: boolean;
};

export function PedidosCargaArticulosStockLoadPanel({
  visible,
}: PedidosCargaArticulosStockLoadPanelProps) {
  const { t } = useTranslation();

  return (
    <Popup
      visible={visible}
      dragEnabled={false}
      hideOnOutsideClick={false}
      showCloseButton={false}
      shading={true}
      width={420}
      height="auto"
      title={t('pedidos.carga.articulosStockLoadTitulo')}
      wrapperAttr={{
        class: pedidosCargaProcessDialogWrapperClass(
          'pedidosCargaDialogPopup--busy pqProcessMessagePopup--busy',
        ),
      }}
      elementAttr={{ 'data-testid': 'articulos-cargando' }}
    >
      <div className="pqProcessMessagePopup__busy">
        <LoadIndicator height={48} width={48} visible={true} />
        <p className="pqProcessMessagePopup__busyLead">{t('pedidos.carga.articulosCargando')}</p>
        <p className="pqProcessMessagePopup__hint">{t('pedidos.carga.articulosStockLoadHint')}</p>
      </div>
    </Popup>
  );
}