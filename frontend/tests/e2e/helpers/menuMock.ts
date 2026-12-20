export type MenuMockNode = {
  routePath: string | null;
  routeName?: string | null;
  children?: MenuMockNode[];
  [key: string]: unknown;
};

/** Alinea mocks E2E al contrato MenuSidebar SDK (`routeName` + árbol anidado). */
export function withSdkRouteNames<T extends MenuMockNode>(nodes: T[]): T[] {
  return nodes.map((node) => {
    const routeName =
      (typeof node.routeName === 'string' && node.routeName.trim() !== ''
        ? node.routeName
        : null) ??
      (typeof node.routePath === 'string' && node.routePath.trim() !== ''
        ? node.routePath
        : null);
    const children = Array.isArray(node.children)
      ? withSdkRouteNames(node.children as T[])
      : [];
    return { ...node, routeName, children } as T;
  });
}

export function menuEnvelope(nodes: MenuMockNode[]): { items: MenuMockNode[] } {
  return { items: withSdkRouteNames(nodes) };
}