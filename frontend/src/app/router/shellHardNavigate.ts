import { shellRouterPathRef } from './shellRouterPathRef';

/**
 * Si `navigate()` solo cambió la URL sin actualizar el Outlet, recargar la ruta (SPA fallida).
 */
export function shellHardNavigateIfNeeded(href: string): void {
  const targetUrl = new URL(href, window.location.origin);
  const target = `${targetUrl.pathname}${targetUrl.search}`;

  const reloadIfDesync = (): boolean => {
    const windowPath = `${window.location.pathname}${window.location.search}`;
    if (windowPath !== target) {
      window.location.assign(target);
      return true;
    }

    if (shellRouterPathRef.current !== targetUrl.pathname) {
      window.location.assign(target);
      return true;
    }

    return false;
  };

  window.requestAnimationFrame(() => {
    if (reloadIfDesync()) {
      return;
    }
    window.setTimeout(() => {
      reloadIfDesync();
    }, 120);
  });
}