import { readPersistedClienteCode, resolveClienteLogoUrl } from '@paqsuite/react-core';
import { normalizeTenant } from '../../shared/mobile/normalizeTenant';
import { pedidosWebClientePersistence } from '../../shared/tenancy/pedidosWebClienteBootstrap';

export function resolveAuthClienteLogoUrl(): string {
  const persistedCliente = readPersistedClienteCode(pedidosWebClientePersistence);
  const fallbackCliente = normalizeTenant(
    String(import.meta.env.VITE_TENANT_DEFAULT_CLIENT ?? 'desarrollo'),
  );
  const cliente =
    persistedCliente.cookieCliente ??
    persistedCliente.sessionCliente ??
    fallbackCliente ??
    'desarrollo';
  return resolveClienteLogoUrl(cliente);
}