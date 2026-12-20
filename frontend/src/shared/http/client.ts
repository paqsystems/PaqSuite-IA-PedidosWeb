import {
  dispatchAuthenticatedRequestSucceeded,
  dispatchAuthExpired,
} from '../../features/auth/authEvents';
import { getApiBaseUrlSync, resolveTenantForApiHeaders } from '../mobile/mobileRuntime';

const tenantHeaderName = 'X-Paq-Cliente';

export function getApiBaseUrl(): string {
  return getApiBaseUrlSync();
}

export function buildTenantHeaders(cliente?: string): Record<string, string> {
  const tenant = (cliente ?? resolveTenantForApiHeaders()).trim().toUpperCase();

  return {
    [tenantHeaderName]: tenant,
  };
}

type ApiRequestOptions = RequestInit & {
  skipAuth?: boolean;
};

export async function apiRequest<T>(path: string, options: ApiRequestOptions = {}): Promise<{
  error: number;
  respuesta: string;
  resultado: T;
}> {
  const headers = new Headers(options.headers ?? {});
  const tenantHeaders = buildTenantHeaders();

  Object.entries(tenantHeaders).forEach(([headerName, headerValue]) => {
    headers.set(headerName, headerValue);
  });

  if (!headers.has('Content-Type') && options.body) {
    headers.set('Content-Type', 'application/json');
  }

  if (!options.skipAuth) {
    const token = localStorage.getItem('pedidosweb.auth.token');

    if (token) {
      headers.set('Authorization', `Bearer ${token}`);
    }
  }

  const response = await fetch(`${getApiBaseUrlSync()}${path}`, {
    ...options,
    headers,
  });

  const payload = await response.json();

  if (!response.ok) {
    if (response.status === 401 && !options.skipAuth) {
      dispatchAuthExpired(payload.respuesta ?? 'auth.unauthenticated');
    }

    throw new ApiClientError(
      response.status,
      payload.respuesta ?? 'request.failed',
      payload.error ?? response.status,
      payload.resultado,
    );
  }

  if (!options.skipAuth) {
    dispatchAuthenticatedRequestSucceeded();
  }

  return payload;
}

export class ApiClientError extends Error {
  constructor(
    public readonly status: number,
    public readonly respuestaKey: string,
    public readonly errorCode: number,
    public readonly resultado?: unknown,
  ) {
    super(respuestaKey);
  }
}
