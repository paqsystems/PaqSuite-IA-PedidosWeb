import { act, type ReactElement } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { describe, expect, it } from 'vitest';
import { PedidosCargaImportBand } from './PedidosCargaImportBand';

function renderBand(ui: ReactElement) {
  const container = document.createElement('div');
  document.body.appendChild(container);
  const root: Root = createRoot(container);

  act(() => {
    root.render(ui);
  });

  return {
    container,
    unmount: () => {
      act(() => {
        root.unmount();
      });
      container.remove();
    },
  };
}

describe('PedidosCargaImportBand', () => {
  it('agrupa toolbar, hint y tipo bajo pedidos-carga-excel-toolbar', () => {
    const { container, unmount } = renderBand(
      <PedidosCargaImportBand
        excelToolbar={<div data-testid="excel-toolbar-mock" />}
        hint="Hint importación"
        tipoComprobante={
          <p data-testid="label-tipo-comprobante">
            Pedido
          </p>
        }
        asistentePanel={<div data-testid="asistente-mock" />}
      />,
    );

    const wrapper = container.querySelector('[data-testid="pedidos-carga-excel-toolbar"]');
    expect(wrapper).not.toBeNull();
    expect(wrapper?.querySelector('[data-testid="excel-toolbar-mock"]')).not.toBeNull();
    expect(wrapper?.textContent).toContain('Hint importación');
    expect(wrapper?.querySelector('[data-testid="label-tipo-comprobante"]')).not.toBeNull();
    expect(wrapper?.querySelector('[data-testid="asistente-mock"]')).not.toBeNull();

    unmount();
  });
});