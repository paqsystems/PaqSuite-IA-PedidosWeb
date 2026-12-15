import { DialogActionButton } from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import Popup from 'devextreme-react/popup';
import { pedidosCargaProcessDialogWrapperClass } from './pedidosCargaProcessDialog';

type PedidosCargaErroresGrabacionDialogProps = {
  visible: boolean;
  messages: string[];
  onClose: () => void;
  titleKey?: string;
  introKey?: string;
  testId?: string;
};

export function PedidosCargaErroresGrabacionDialog({
  visible,
  messages,
  onClose,
  titleKey = 'pedidos.carga.erroresGrabacionTitulo',
  introKey = 'pedidos.carga.erroresGrabacionIntro',
  testId = 'dialog-errores-grabacion',
}: PedidosCargaErroresGrabacionDialogProps) {
  const { t } = useTranslation();

  return (
    <Popup
      visible={visible}
      onHiding={onClose}
      dragEnabled={false}
      showCloseButton={true}
      width={540}
      height="auto"
      title={t(titleKey)}
      wrapperAttr={{ class: pedidosCargaProcessDialogWrapperClass() }}
      elementAttr={{ 'data-testid': testId }}
    >
      <div className="pqProcessMessagePopup__body" role="alert">
        <p className="pqProcessMessagePopup__intro">{t(introKey)}</p>
        <ul className="pqProcessMessagePopup__list" data-testid="errores-grabacion-lista">
          {messages.map((message, index) => (
            <li key={`${index}-${message}`}>{message}</li>
          ))}
        </ul>
        <div className="pqProcessMessagePopup__actions">
          <DialogActionButton
            text={t('pedidos.carga.erroresGrabacionCerrar')}
            type="default"
            stylingMode="contained"
            onClick={onClose}
            elementAttr={{ 'data-testid': 'errores-grabacion-cerrar' }}
          />
        </div>
      </div>
    </Popup>
  );
}