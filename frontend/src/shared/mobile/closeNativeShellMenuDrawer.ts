import { isNativeApp } from '../platform/isNativeApp';

function resolveShellMenuToggleButton(): HTMLElement | null {
  const toggle = document.querySelector('[data-testid="shellMenuToggle"]');
  if (!toggle) {
    return null;
  }
  return (
    toggle.querySelector<HTMLElement>('.dx-button') ??
    toggle.querySelector<HTMLElement>('button') ??
    (toggle as HTMLElement)
  );
}

/** Cierra el drawer GEN-01 (`pqShellMenuOpen`) en Capacitor tras elegir proceso. */
export function closeNativeShellMenuDrawerIfOpen(): void {
  if (!isNativeApp()) {
    return;
  }
  const shell = document.querySelector('[data-testid="shellLayout"]');
  if (!shell?.classList.contains('pqShellMenuOpen')) {
    return;
  }
  resolveShellMenuToggleButton()?.click();
}

/** En native, el SDK abre drawer con `menuOpen` en viewport estrecho; en ancho el hamburger llama al host. */
export function toggleNativeShellMenuDrawer(): void {
  if (!isNativeApp()) {
    return;
  }
  resolveShellMenuToggleButton()?.click();
}