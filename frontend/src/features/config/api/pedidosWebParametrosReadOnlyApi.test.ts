import { describe, expect, it, vi } from 'vitest';
import { ApiClientError } from '../../../shared/http/client';
import { createPedidosWebParametrosReadOnlyApi } from './pedidosWebParametrosReadOnlyApi';

vi.mock('../../../shared/http/client', async (importOriginal) => {
  const actual = await importOriginal<typeof import('../../../shared/http/client')>();

  return {
    ...actual,
    apiRequest: vi.fn(),
  };
});

import { apiRequest } from '../../../shared/http/client';

describe('createPedidosWebParametrosReadOnlyApi', () => {
  it('devuelve ítems GEN y no llama onError en éxito', async () => {
    const onError = vi.fn();
    vi.mocked(apiRequest).mockResolvedValueOnce({
      error: 0,
      respuesta: 'ok',
      resultado: {
        items: [
          {
            programa: 'PedidosWeb',
            clave: 'demo',
            tipoValor: 'S',
            valor: 'x',
            caption: 'Demo',
            tooltip: null,
          },
        ],
      },
    });

    const api = createPedidosWebParametrosReadOnlyApi({ onError });
    const items = await api.list('PedidosWeb');

    expect(items).toHaveLength(1);
    expect(onError).not.toHaveBeenCalled();
  });

  it('notifica onError con clave envelope ante ApiClientError', async () => {
    const onError = vi.fn();
    vi.mocked(apiRequest).mockRejectedValueOnce(
      new ApiClientError(500, 'parametros.loadError', 5001, null),
    );

    const api = createPedidosWebParametrosReadOnlyApi({ onError });
    const items = await api.list('PedidosWeb');

    expect(items).toEqual([]);
    expect(onError).toHaveBeenCalledWith('parametros.loadError');
  });
});