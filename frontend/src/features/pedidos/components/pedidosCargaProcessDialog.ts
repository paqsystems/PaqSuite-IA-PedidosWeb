/** Wrapper GEN para popups mensaje / confirmación / bloqueo en Carga de pedidos. */
export const PEDIDOS_CARGA_PROCESS_DIALOG_WRAPPER_CLASS =
  'pqProcessMessagePopup pqProcessMessagePopup--accentTitle pedidosCargaDialogPopup';

export function pedidosCargaProcessDialogWrapperClass(extra?: string): string {
  return [PEDIDOS_CARGA_PROCESS_DIALOG_WRAPPER_CLASS, extra].filter(Boolean).join(' ');
}