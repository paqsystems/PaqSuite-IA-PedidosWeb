import { describe, expect, it } from 'vitest';
import type { MenuNode } from '@paqsuite/react-core';
import { normalizeSdkMenuRouteNames } from './normalizeSdkMenuRouteNames';

function processNode(routePath: string | null, routeName?: string | null): MenuNode {
  return {
    id: 1,
    menuKey: 'test',
    labelKey: 'menu.test',
    text: 'Test',
    routeName: routeName ?? null,
    procedimiento: 'pw_test',
    order: 1,
    nodeType: 'process',
    iconName: null,
    processType: 'P',
    permissions: null,
    children: [],
    ...(routePath !== undefined ? ({ routePath } as { routePath: string | null }) : {}),
  } as MenuNode;
}

describe('normalizeSdkMenuRouteNames', () => {
  it('copia routePath a routeName cuando falta', () => {
    const [node] = normalizeSdkMenuRouteNames([processNode('/pedidos/carga', null)]);
    expect(node.routeName).toBe('/pedidos/carga');
  });

  it('conserva routeName si ya viene', () => {
    const [node] = normalizeSdkMenuRouteNames([processNode('/x', '/pedidos/carga')]);
    expect(node.routeName).toBe('/pedidos/carga');
  });
});