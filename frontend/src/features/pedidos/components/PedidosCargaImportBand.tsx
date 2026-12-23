import type { ReactNode } from 'react';

type PedidosCargaImportBandProps = {
  excelToolbar: ReactNode;
  hint: ReactNode;
  tipoComprobante: ReactNode;
  asistentePanel: ReactNode;
};

/** Franja CC44 — Excel+hint izquierda; tipo + Captura IA derecha. */
export function PedidosCargaImportBand({
  excelToolbar,
  hint,
  tipoComprobante,
  asistentePanel,
}: PedidosCargaImportBandProps) {
  return (
    <div className="pedidosCargaImportBand" data-testid="pedidos-carga-excel-toolbar">
      <div className="pedidosCargaImportBand__left">
        {excelToolbar}
        <p className="pedidosCargaExcelToolbar__hint">{hint}</p>
      </div>
      <div className="pedidosCargaImportBand__right">
        {tipoComprobante}
        {asistentePanel}
      </div>
    </div>
  );
}