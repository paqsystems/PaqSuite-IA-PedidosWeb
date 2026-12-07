import type { ParametroListItem, ParametrosApi } from '@paqsuite/react-core';
import { ApiClientError, apiRequest } from '../../../shared/http/client';

type GenParametrosPayload = {
  items?: ParametroListItem[];
};

type CreatePedidosWebParametrosReadOnlyApiOptions = {
  onError?: (respuestaKey: string) => void;
  onSuccess?: () => void;
};

/**
 * GEN-10 lectura vía `GET /api/v1/parametros` con cliente envelope del host.
 * Evita `infra.transport` del SDK cuando la respuesta no es envelope (p. ej. HTML 500).
 */
export function createPedidosWebParametrosReadOnlyApi(
  options: CreatePedidosWebParametrosReadOnlyApiOptions = {},
): ParametrosApi {
  const { onError, onSuccess } = options;

  return {
    async list(programa: string): Promise<ParametroListItem[]> {
      try {
        const response = await apiRequest<GenParametrosPayload>(
          `/parametros?programa=${encodeURIComponent(programa)}`,
        );

        onSuccess?.();

        return response.resultado.items ?? [];
      } catch (error) {
        const key =
          error instanceof ApiClientError
            ? error.respuestaKey
            : 'parametros.loadError';
        onError?.(key);

        return [];
      }
    },
    async update() {
      onError?.('parametros.readOnly');

      return Promise.reject(new Error('parametros.readOnly'));
    },
  };
}