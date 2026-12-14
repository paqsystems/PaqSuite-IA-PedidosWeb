/**
 * Cabecera §4.3 — shim host hasta pin `@paqsuite/react-core` con `ProcessPageHead` publicado (≥ beta.40).
 * Eliminar este archivo al adoptar exports SDK (`useProcessPageHeadPropsFromMenu`).
 */
import { useMemo, type ReactNode } from 'react';
import { useLocation } from 'react-router-dom';
import { useMenuAuth } from '@paqsuite/react-core';

export type HostMenuNode = {
  id: number;
  labelKey: string | null;
  text: string;
  routeName: string | null;
  nodeType: 'process' | 'group';
  iconName: string | null;
  descriptionKey: string | null;
  descriptionText: string | null;
  processType: string | null;
  children: HostMenuNode[];
};

function translateOrFallback(key: string, fallback: string, t: (key: string) => string): string {
  const translated = t(key);
  return translated !== key && translated.trim() !== '' ? translated : fallback;
}

function resolveMenuCaption(
  node: Pick<HostMenuNode, 'labelKey' | 'text'>,
  t: (key: string) => string,
): string {
  const key = node.labelKey?.trim();
  if (!key) {
    return node.text;
  }
  return translateOrFallback(key, node.text, t);
}

function resolveMenuDescription(
  node: Pick<HostMenuNode, 'descriptionKey' | 'descriptionText'>,
  t: (key: string, fallback?: string) => string,
): string | null {
  const fallback = node.descriptionText?.trim() ?? '';
  const key = node.descriptionKey?.trim();
  if (!key) {
    return fallback !== '' ? fallback : null;
  }
  const translated = translateOrFallback(key, fallback, (k) => t(k, fallback));
  return translated.trim() !== '' ? translated : null;
}

function findParent(nodes: HostMenuNode[], childId: number): HostMenuNode | null {
  for (const node of nodes) {
    if (node.children?.some((child) => child.id === childId)) {
      return node;
    }
    const nested = findParent(node.children ?? [], childId);
    if (nested) {
      return nested;
    }
  }
  return null;
}

function findMenuProcessContext(
  nodes: HostMenuNode[],
  routeName: string,
): { process: HostMenuNode; parentGroup: HostMenuNode | null } | null {
  const normalized = routeName.replace(/\/+$/, '') || '/';

  function walk(list: HostMenuNode[]): HostMenuNode | null {
    for (const node of list) {
      if (node.nodeType === 'process' && node.routeName) {
        const nodeRoute = node.routeName.replace(/\/+$/, '') || '/';
        if (nodeRoute === normalized) {
          return node;
        }
      }
      const child = walk(node.children ?? []);
      if (child) {
        return child;
      }
    }
    return null;
  }

  const process = walk(nodes);
  if (!process) {
    return null;
  }

  return { process, parentGroup: findParent(nodes, process.id) };
}

const PROCESS_TYPE_ICON: Record<string, string> = {
  a: 'edit',
  c: 'find',
  p: 'preferences',
  f: 'folder',
  informe: 'chart',
  i: 'chart',
  g: 'folder',
};

/** Alias menú (menuIconMaps GEN-07) — misma resolución que TreeView. */
const MENU_ICON_ALIASES: Record<string, string> = {
  design: 'palette',
  shield: 'security',
  list: 'orderedlist',
  pkg: 'box',
  clip: 'paste',
};

function resolveProcessPageIconName(
  iconName: string | null | undefined,
  processType: string | null | undefined,
): string {
  const explicit = (iconName ?? '').trim().toLowerCase();
  if (explicit) {
    return MENU_ICON_ALIASES[explicit] ?? explicit;
  }
  const type = (processType ?? '').trim().toLowerCase();
  if (type && PROCESS_TYPE_ICON[type]) {
    return PROCESS_TYPE_ICON[type];
  }
  return 'product';
}

export type HostProcessPageHeadProps = {
  eyebrow?: ReactNode;
  title: ReactNode;
  subtitle?: string | null;
  iconName?: string | null;
  processType?: string | null;
  actions?: ReactNode;
  'data-testid'?: string;
};

export function HostProcessPageHead({
  eyebrow,
  title,
  subtitle,
  iconName,
  processType,
  actions,
  'data-testid': testId = 'processPageHead',
}: HostProcessPageHeadProps) {
  const dxIcon = resolveProcessPageIconName(iconName, processType);
  const showSubtitle = typeof subtitle === 'string' && subtitle.trim() !== '';

  return (
    <header className="ps-page-head" data-testid={testId}>
      <div className="ps-page-icon" aria-hidden>
        <i className={`dx-icon dx-icon-${dxIcon}`} />
      </div>
      <div className="pqProcessPageHeadCopy">
        {eyebrow ? <div className="ps-eyebrow">{eyebrow}</div> : null}
        <h1>{title}</h1>
        {showSubtitle ? <p>{subtitle}</p> : null}
      </div>
      {actions ? <div className="ps-page-actions">{actions}</div> : null}
    </header>
  );
}

export type ProcessPageHeadContentFallbacks = {
  titleKey: string;
  subtitleKey: string;
  defaultIconName: string;
};

function useProcessPageHeadPropsFromMenu(
  menuRouteName: string,
  translate: (key: string) => string,
  fallbacks: ProcessPageHeadContentFallbacks,
) {
  const location = useLocation();
  const auth = useMenuAuth();
  const route = menuRouteName || location.pathname;
  const menuT = useMemo(
    () => (key: string, fallback?: string) => {
      const value = translate(key);
      if (value && value !== key) {
        return value;
      }
      if (fallback !== undefined && fallback.trim() !== '') {
        return fallback;
      }
      return key;
    },
    [translate],
  );

  return useMemo(() => {
    const items = (auth?.items ?? []) as unknown as HostMenuNode[];
    if (items.length === 0) {
      return {
        eyebrow: undefined,
        title: translate(fallbacks.titleKey),
        subtitle: null as string | null,
        iconName: fallbacks.defaultIconName,
        processType: undefined,
      };
    }

    const ctx = findMenuProcessContext(items, route);
    if (!ctx) {
      const fallbackSubtitle = translate(fallbacks.subtitleKey);
      return {
        eyebrow: undefined,
        title: translate(fallbacks.titleKey),
        subtitle:
          fallbackSubtitle && fallbackSubtitle !== fallbacks.subtitleKey ? fallbackSubtitle : null,
        iconName: fallbacks.defaultIconName,
        processType: undefined,
      };
    }

    const { process, parentGroup } = ctx;
    const title = resolveMenuCaption(process, (key) => menuT(key, process.text));
    const subtitle = resolveMenuDescription(process, menuT);
    const eyebrow = parentGroup
      ? resolveMenuCaption(parentGroup, (key) => menuT(key, parentGroup.text))
      : null;

    return {
      eyebrow: eyebrow ?? undefined,
      title: title || translate(fallbacks.titleKey),
      subtitle,
      iconName: process.iconName ?? fallbacks.defaultIconName,
      processType: process.processType ?? undefined,
    };
  }, [auth?.items, route, menuT, translate, fallbacks]);
}

export function useHostProcessPageHead(
  menuRouteName: string,
  translate: (key: string) => string,
  fallbacks: ProcessPageHeadContentFallbacks,
) {
  return useProcessPageHeadPropsFromMenu(menuRouteName, translate, fallbacks);
}