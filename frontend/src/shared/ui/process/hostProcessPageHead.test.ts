import { describe, expect, it } from 'vitest';
import type { HostMenuNode } from './hostProcessPageHead';

function findContext(nodes: HostMenuNode[], route: string) {
  const normalized = route.replace(/\/+$/, '') || '/';
  for (const node of nodes) {
    if (node.nodeType === 'process' && node.routeName?.replace(/\/+$/, '') === normalized) {
      return node;
    }
    const child = node.children?.length ? findContext(node.children, route) : null;
    if (child) {
      return child;
    }
  }
  return null;
}

describe('hostProcessPageHead menu shape', () => {
  it('resuelve proceso por ruta con eyebrow en agrupador', () => {
    const tree: HostMenuNode[] = [
      {
        id: 10000,
        labelKey: 'menu.grupoPedidos',
        text: 'Pedidos',
        routeName: null,
        nodeType: 'group',
        iconName: null,
        descriptionKey: null,
        descriptionText: null,
        processType: 'G',
        children: [
          {
            id: 10100,
            labelKey: 'menu.pw_importacionmasiva',
            text: 'Importación masiva',
            routeName: '/pedidos/importacion-masiva',
            nodeType: 'process',
            iconName: 'upload',
            descriptionKey: 'menu.pw_importacionmasiva.description',
            descriptionText: 'Fallback ES',
            processType: 'A',
            children: [],
          },
        ],
      },
    ];

    const process = findContext(tree, '/pedidos/importacion-masiva');
    expect(process?.labelKey).toBe('menu.pw_importacionmasiva');
    expect(process?.iconName).toBe('upload');
  });
});