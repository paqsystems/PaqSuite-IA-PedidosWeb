import { describe, expect, it } from 'vitest';
import type { MenuNode } from '@paqsuite/react-core';
import { findProcessRouteByMenuKey } from './findProcessRouteByMenuKey';

function node(partial: Partial<MenuNode> & Pick<MenuNode, 'menuKey'>): MenuNode {
  return {
    id: 1,
    labelKey: null,
    text: partial.menuKey,
    routeName: null,
    procedimiento: null,
    order: 1,
    iconName: null,
    processType: null,
    permissions: null,
    children: [],
    nodeType: 'group',
    ...partial,
  };
}

describe('findProcessRouteByMenuKey', () => {
  it('encuentra ruta en hijo proceso', () => {
    const tree: MenuNode[] = [
      node({
        menuKey: 'grp',
        nodeType: 'group',
        children: [
          node({
            menuKey: 'pedidosIngresados',
            nodeType: 'process',
            routeName: '/pedidos/ingresados',
          }),
        ],
      }),
    ];

    expect(findProcessRouteByMenuKey(tree, 'pedidosIngresados')).toBe('/pedidos/ingresados');
  });

  it('devuelve null si no es proceso o no hay ruta', () => {
    const tree: MenuNode[] = [
      node({ menuKey: 'soloGrupo', nodeType: 'group' }),
    ];
    expect(findProcessRouteByMenuKey(tree, 'soloGrupo')).toBeNull();
  });
});