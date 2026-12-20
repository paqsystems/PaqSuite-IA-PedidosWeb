import type { MenuNode } from '@paqsuite/react-core';

type MenuNodeWithOptionalPath = MenuNode & { routePath?: string | null };

/**
 * GEN-07 MenuSidebar solo navega con `routeName` en el TreeView.
 * La API del host puede enviar `routePath`; sin este puente el clic no hace nada.
 */
export function normalizeSdkMenuRouteNames(nodes: MenuNode[]): MenuNode[] {
  return nodes.map((node) => {
    const raw = node as MenuNodeWithOptionalPath;
    const fromName =
      typeof raw.routeName === 'string' && raw.routeName.trim() !== '' ? raw.routeName.trim() : null;
    const fromPath =
      typeof raw.routePath === 'string' && raw.routePath.trim() !== '' ? raw.routePath.trim() : null;
    const routeName = fromName ?? fromPath;

    return {
      ...node,
      routeName,
      children: normalizeSdkMenuRouteNames(raw.children ?? []),
    };
  });
}