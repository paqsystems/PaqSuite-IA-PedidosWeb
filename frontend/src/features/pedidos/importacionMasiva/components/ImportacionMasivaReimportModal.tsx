import { DialogActionButton } from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import Popup from 'devextreme-react/popup';
import { pedidosCargaProcessDialogWrapperClass } from '../../components/pedidosCargaProcessDialog';

type ImportacionMasivaReimportModalProps = {
  visible: boolean;
  onReplace: () => void;
  onAppend: () => void;
  onCancel: () => void;
};

export function ImportacionMasivaReimportModal({
  visible,
  onReplace,
  onAppend,
  onCancel,
}: ImportacionMasivaReimportModalProps) {
  const { t } = useTranslation();

  return (
    <Popup
      visible={visible}
      onHiding={onCancel}
      showCloseButton
      title={t('pedidos.importacionMasiva.reimportTitulo')}
      width={480}
      height="auto"
      wrapperAttr={{ class: pedidosCargaProcessDialogWrapperClass() }}
      elementAttr={{ 'data-testid': 'importacionMasivaModalReimport' }}
    >
      <div className="pqProcessMessagePopup__body">
        <p className="pqProcessMessagePopup__message">{t('pedidos.importacionMasiva.reimportMensaje')}</p>
        <div className="pqProcessMessagePopup__actions">
          <DialogActionButton text={t('abm.cancel')} stylingMode="outlined" onClick={onCancel} />
          <DialogActionButton
            text={t('pedidos.importacionMasiva.reimportAgregar')}
            stylingMode="text"
            onClick={onAppend}
          />
          <DialogActionButton
            text={t('pedidos.importacionMasiva.reimportReemplazar')}
            type="default"
            stylingMode="contained"
            onClick={onReplace}
          />
        </div>
      </div>
    </Popup>
  );
}