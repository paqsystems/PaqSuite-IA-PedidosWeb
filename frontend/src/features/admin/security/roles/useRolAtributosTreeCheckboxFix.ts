import { useEffect } from 'react';
import TreeView from 'devextreme/ui/tree_view';

function isFlagAreaTarget(target: EventTarget | null): boolean {
  return target instanceof Element && Boolean(target.closest('.pqRolAtributosProcessRow__flag'));
}

/**
 * El TreeView del SDK envuelve cada fila; el clic en el checkbox burbujea y el árbol
 * re-renderiza el ítem antes de que React persista el valor. Stop en la fila del flag.
 */
export function useRolAtributosTreeCheckboxFix(active: boolean): void {
  useEffect(() => {
    if (!active) {
      return undefined;
    }

    const pageRoot = document.querySelector('[data-testid="adminRoleAtributosPage"]');
    if (!(pageRoot instanceof HTMLElement)) {
      return undefined;
    }

    const stopBubbleFromFlags = (event: Event): void => {
      if (isFlagAreaTarget(event.target)) {
        event.stopPropagation();
      }
    };

    let itemClickHandler: ((e: { event?: Event }) => void) | null = null;

    const configureTree = (): void => {
      const treeElement = pageRoot.querySelector('.pqRolAtributosTree');
      if (!(treeElement instanceof HTMLElement)) {
        return;
      }

      treeElement.removeEventListener('click', stopBubbleFromFlags);
      treeElement.removeEventListener('pointerdown', stopBubbleFromFlags);
      treeElement.addEventListener('click', stopBubbleFromFlags);
      treeElement.addEventListener('pointerdown', stopBubbleFromFlags);

      const instance = TreeView.getInstance(treeElement);
      if (!instance) {
        return;
      }

      instance.option('focusStateEnabled', false);

      if (itemClickHandler) {
        instance.off('itemClick', itemClickHandler);
      }
      itemClickHandler = (e: { event?: Event }) => {
        if (e.event && isFlagAreaTarget(e.event.target)) {
          e.event.stopPropagation();
        }
      };
      instance.on('itemClick', itemClickHandler);
    };

    configureTree();
    const observer = new MutationObserver(() => configureTree());
    observer.observe(pageRoot, { childList: true, subtree: true });

    return () => {
      observer.disconnect();
      const treeElement = pageRoot.querySelector('.pqRolAtributosTree');
      if (treeElement instanceof HTMLElement) {
        treeElement.removeEventListener('click', stopBubbleFromFlags);
        treeElement.removeEventListener('pointerdown', stopBubbleFromFlags);
        const instance = TreeView.getInstance(treeElement);
        if (instance && itemClickHandler) {
          instance.off('itemClick', itemClickHandler);
        }
      }
    };
  }, [active]);
}