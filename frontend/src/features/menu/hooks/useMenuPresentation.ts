import { useCallback, useLayoutEffect, useState } from 'react';
import { isNativeApp } from '../../../shared/platform/isNativeApp';
import {
  readMenuPresentationNative,
  writeMenuPresentationNative,
} from '../utils/menuNativePresentationStorage';
import {
  defaultMenuPresentationState,
  readMenuPresentationState,
  type MenuDisplayMode,
  type MenuPresentationState,
  writeMenuPresentationState,
} from '../utils/menuPresentationStorage';

function resolveInitialMenuState(userId: number | null): MenuPresentationState {
  if (userId === null) {
    return {
      ...defaultMenuPresentationState,
      sidebarVisible: !isNativeApp(),
    };
  }

  if (isNativeApp()) {
    return {
      ...defaultMenuPresentationState,
      sidebarVisible: false,
    };
  }

  return readMenuPresentationState(userId);
}

export function useMenuPresentation(userId: number | null) {
  const nativeApp = isNativeApp();
  const [state, setState] = useState<MenuPresentationState>(() => resolveInitialMenuState(userId));
  const [menuPresentationHydrated, setMenuPresentationHydrated] = useState(
    () => !nativeApp || userId === null,
  );

  useLayoutEffect(() => {
    if (userId === null) {
      setState({
        ...defaultMenuPresentationState,
        sidebarVisible: !nativeApp,
      });
      setMenuPresentationHydrated(true);
      return;
    }

    if (!nativeApp) {
      setState(readMenuPresentationState(userId));
      setMenuPresentationHydrated(true);
      return;
    }

    let cancelled = false;
    setMenuPresentationHydrated(false);

    void readMenuPresentationNative(userId).then((persisted) => {
      if (cancelled) {
        return;
      }

      setState({
        sidebarVisible: false,
        menuTreeExpanded: persisted.menuTreeExpanded,
        menuDisplayMode: persisted.menuDisplayMode,
      });
      setMenuPresentationHydrated(true);
    });

    return () => {
      cancelled = true;
    };
  }, [userId, nativeApp]);

  const persistState = useCallback(
    (updater: MenuPresentationState | ((current: MenuPresentationState) => MenuPresentationState)) => {
      setState((current) => {
        const nextState = typeof updater === 'function' ? updater(current) : updater;

        if (userId !== null) {
          if (nativeApp) {
            void writeMenuPresentationNative(userId, {
              menuDisplayMode: nextState.menuDisplayMode,
              menuTreeExpanded: nextState.menuTreeExpanded,
            });
          } else {
            writeMenuPresentationState(userId, nextState);
          }
        }

        return nextState;
      });
    },
    [nativeApp, userId],
  );

  const toggleSidebarVisible = useCallback(() => {
    persistState((current) => ({
      ...current,
      sidebarVisible: !current.sidebarVisible,
    }));
  }, [persistState]);

  const closeSidebarVisible = useCallback(() => {
    persistState((current) => {
      if (!current.sidebarVisible) {
        return current;
      }

      return {
        ...current,
        sidebarVisible: false,
      };
    });
  }, [persistState]);

  const toggleMenuTreeExpanded = useCallback(() => {
    persistState((current) => ({
      ...current,
      menuTreeExpanded: !current.menuTreeExpanded,
    }));
  }, [persistState]);

  const toggleMenuDisplayMode = useCallback(() => {
    persistState((current) => {
      const nextMode: MenuDisplayMode =
        current.menuDisplayMode === 'allBranches' ? 'operationalOnly' : 'allBranches';

      return {
        ...current,
        menuDisplayMode: nextMode,
      };
    });
  }, [persistState]);

  return {
    sidebarVisible: state.sidebarVisible,
    menuTreeExpanded: state.menuTreeExpanded,
    menuDisplayMode: state.menuDisplayMode,
    menuPresentationHydrated,
    toggleSidebarVisible,
    closeSidebarVisible,
    toggleMenuTreeExpanded,
    toggleMenuDisplayMode,
  };
}