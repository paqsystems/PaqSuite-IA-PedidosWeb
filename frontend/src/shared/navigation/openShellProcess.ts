import { isNativeApp } from '@paqsuite/react-core';
import { getActiveTenantSync } from '../mobile/mobileRuntime';

export function resolveProcessHref(
  routeName: string,
  location: Pick<Location, 'origin' | 'search'>,
): string {
  const url = new URL(routeName, location.origin);
  const currentCliente = new URLSearchParams(location.search).get('cliente');
  const cliente = (currentCliente || getActiveTenantSync() || '').trim();

  if (cliente !== '' && !url.searchParams.get('cliente')) {
    url.searchParams.set('cliente', cliente);
  }

  return `${url.pathname}${url.search}`;
}

/**
 * GEN-07 / GEN-08 — navegación de procesos desde menú.
 * `MenuSidebar` debe usar `openInNewTab={false}` para que siempre invoque `onNavigate`; la preferencia
 * del avatar se aplica aquí (mismo patrón que Partes `openShellProcess`).
 *
 * Solo `navigate` in-app: un hard reload (`location.assign`) remontaba AuthProvider
 * («Cargando sesión…») y borraba el shell entero. Las rutas MVP ya son import estático.
 */
export function openShellProcess(
  routeName: string,
  options: {
    openInNewTab: boolean;
    navigate: (to: string) => void;
    location?: Pick<Location, 'origin' | 'search'>;
  },
): void {
  const location = options.location ?? window.location;
  const href = resolveProcessHref(routeName, location);

  if (!options.openInNewTab || isNativeApp()) {
    options.navigate(href);
    return;
  }

  const absolute = new URL(href, location.origin).href;
  const popup = window.open(absolute, '_blank', 'noopener,noreferrer');
  if (popup === null) {
    options.navigate(href);
  }
}
