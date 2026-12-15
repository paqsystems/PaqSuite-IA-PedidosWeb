import { DialogActionButton } from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import Popup from 'devextreme-react/popup';
import { pedidosCargaProcessDialogWrapperClass } from './pedidosCargaProcessDialog';

type PedidosCargaConfirmacionDialogProps = {
  visible: boolean;
  message: string;
  onClose: () => void;
};

export function PedidosCargaConfirmacionDialog({
  visible,
  message,
  onClose,
}: PedidosCargaConfirmacionDialogProps) {
  const { t } = useTranslation();

  return (
    <Popup
      visible={visible}
      onHiding={onClose}
      dragEnabled={false}
      showCloseButton={true}
      width={460}
      height="auto"
      title={t('pedidos.carga.confirmacionTitulo')}
      wrapperAttr={{ class: pedidosCargaProcessDialogWrapperClass() }}
      elementAttr={{ 'data-testid': 'dialog-confirmacion-grabar' }}
    >
      <div className="pqProcessMessagePopup__body">
        <p className="pqProcessMessagePopup__message" data-testid="confirmacion-grabacion">
          {message}
        </p>
        <div className="pqProcessMessagePopup__actions">
          <DialogActionButton
            text={t('pedidos.carga.confirmacionCerrar')}
            type="default"
            stylingMode="contained"
            onClick={onClose}
            elementAttr={{ 'data-testid': 'confirmacion-grabacion-cerrar' }}
          />
        </div>
      </div>
    </Popup>
  );
}