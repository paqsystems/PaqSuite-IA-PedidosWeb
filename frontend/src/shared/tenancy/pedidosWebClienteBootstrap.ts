import {
  bootstrapClienteFromWindow,
  normalizeClienteCode,
  type ClientePersistence,
} from '@paqsuite/react-core';
import { normalizeTenant } from '../mobile/normalizeTenant';
import { setActiveTenant } from '../mobile/mobileRuntime';
import { isNativeApp } from '../platform/isNativeApp';

const pedidosWebTenantHostPatterns = [
  /^([a-z0-9][a-z0-9_-]*)\.pedidosweb2026\.paqsystems\.com$/i,
  /^([a-z0-9][a-z0-9_-]*)\.pedidosweb\.paqsystems\.com$/i,
  /^pedidosweb-([a-z0-9][a-z0-9_-]*)\.paqsystems\.com$/i,
];

export const pedidosWebClientePersistence: ClientePersistence = {
  getCookie(name: string): string | null {
    if (typeof document === 'undefined') {
      return null;
    }
    const match = document.cookie.match(new RegExp(`(?:^|; )${name}=([^;]*)`));
    return match ? decodeURIComponent(match[1]) : null;
  },
  setCookie(name: string, value: string): void {
    if (typeof document === 'undefined') {
      return;
    }
    document.cookie = `${name}=${encodeURIComponent(value)};path=/;SameSite=Lax`;
  },
  getSession(key: string): string | null {
    if (typeof sessionStorage === 'undefined') {
      return null;
    }
    return sessionStorage.getItem(key);
  },
  setSession(key: string, value: string): void {
    if (typeof sessionStorage === 'undefined') {
      return;
    }
    sessionStorage.setItem(key, value);
  },
};

function clienteFromSubdomainPedidosWeb2026(hostname: string): string {
  const normalizedHostname = hostname.trim().toLowerCase();

  for (const hostPattern of pedidosWebTenantHostPatterns) {
    const match = normalizedHostname.match(hostPattern);
    if (match?.[1]) {
      return normalizeClienteCode(match[1]);
    }
  }

  return '';
}

/**
 * GEN-19 — tenant antes del Router. Subdominio pedidosweb2026 gana sobre query en ese host.
 */
export function bootstrapPedidosWebCliente(): string {
  // Mobile: tenant en login (`loginTenant`); no puente GEN-19 ni persistir DEMO en WebView.
  if (isNativeApp()) {
    return '';
  }

  const hostname =
    typeof window !== 'undefined' ? window.location.hostname : 'localhost';
  const search = typeof window !== 'undefined' ? window.location.search : '';

  const fromSubdomain = clienteFromSubdomainPedidosWeb2026(hostname);
  let effectiveSearch = search;
  if (fromSubdomain && !search.includes('cliente=')) {
    effectiveSearch = `?cliente=${encodeURIComponent(fromSubdomain)}`;
  }

  let cliente = bootstrapClienteFromWindow({
    persistence: pedidosWebClientePersistence,
    isDevBuild: import.meta.env.DEV,
    hostname,
    search: effectiveSearch,
  });

  if (import.meta.env.DEV && !effectiveSearch.includes('cliente=')) {
    const devDefault = normalizeClienteCode(
      import.meta.env.VITE_TENANT_DEFAULT_CLIENT ?? 'desarrollo',
    );
    if (devDefault) {
      cliente = devDefault;
      pedidosWebClientePersistence.setCookie('paqCliente', cliente);
      pedidosWebClientePersistence.setSession('paqCliente', cliente);
    }
  }

  void setActiveTenant(normalizeTenant(cliente));

  return cliente;
}