import { DialogActionButton } from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import Popup from 'devextreme-react/popup';
import { pedidosCargaProcessDialogWrapperClass } from '../../components/pedidosCargaProcessDialog';

type ImportacionMasivaEliminarModalProps = {
  visible: boolean;
  onConfirm: () => void;
  onCancel: () => void;
};

export function ImportacionMasivaEliminarModal({
  visible,
  onConfirm,
  onCancel,
}: ImportacionMasivaEliminarModalProps) {
  const { t } = useTranslation();

  return (
    <Popup
      visible={visible}
      onHiding={onCancel}
      showCloseButton
      title={t('pedidos.importacionMasiva.eliminarTitulo')}
      width={420}
      height="auto"
      wrapperAttr={{ class: pedidosCargaProcessDialogWrapperClass() }}
      elementAttr={{ 'data-testid': 'importacionMasivaModalEliminar' }}
    >
      <div className="pqProcessMessagePopup__body">
        <p className="pqProcessMessagePopup__message">{t('pedidos.importacionMasiva.eliminarMensaje')}</p>
        <div className="pqProcessMessagePopup__actions">
          <DialogActionButton text={t('abm.cancel')} stylingMode="outlined" onClick={onCancel} />
          <DialogActionButton
            text={t('abm.action.delete')}
            type="danger"
            stylingMode="contained"
            onClick={onConfirm}
          />
        </div>
      </div>
    </Popup>
  );
}