import { DialogActionButton } from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import Popup from 'devextreme-react/popup';
import { pedidosCargaProcessDialogWrapperClass } from '../../components/pedidosCargaProcessDialog';
import type { ImportacionMasivaSalidaAccion } from '../hooks/useImportacionMasivaNavigationGuard';

type ImportacionMasivaSalidaModalProps = {
  visible: boolean;
  onConfirm: (accion: ImportacionMasivaSalidaAccion) => void;
  onCancel: () => void;
};

export function ImportacionMasivaSalidaModal({
  visible,
  onConfirm,
  onCancel,
}: ImportacionMasivaSalidaModalProps) {
  const { t } = useTranslation();

  return (
    <Popup
      visible={visible}
      onHiding={onCancel}
      showCloseButton
      title={t('pedidos.importacionMasiva.salidaTitulo')}
      width={520}
      height="auto"
      wrapperAttr={{ class: pedidosCargaProcessDialogWrapperClass() }}
      elementAttr={{ 'data-testid': 'importacionMasivaModalSalida' }}
    >
      <div className="pqProcessMessagePopup__body">
        <p className="pqProcessMessagePopup__message">{t('pedidos.importacionMasiva.salidaMensaje')}</p>
        <div className="pqProcessMessagePopup__actions">
          <DialogActionButton
            text={t('pedidos.importacionMasiva.salidaCancelar')}
            stylingMode="outlined"
            onClick={() => onConfirm('cancelar')}
          />
          <DialogActionButton
            text={t('pedidos.importacionMasiva.salidaRetornar')}
            stylingMode="text"
            onClick={() => onConfirm('retornar')}
          />
          <DialogActionButton
            text={t('pedidos.importacionMasiva.salidaGrabarTodo')}
            type="default"
            stylingMode="contained"
            onClick={() => onConfirm('grabarTodo')}
          />
        </div>
      </div>
    </Popup>
  );
}