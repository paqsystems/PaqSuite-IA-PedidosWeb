import { isNativeApp } from '../../../shared/platform/isNativeApp';

export const menuAppId = 'pedidosweb';

/** Una vez por navegador: forzar vista operativa (CC #28) si quedó `allBranches` en localStorage. */
const CC28_OPERATIONAL_MIGRATION_KEY = 'pedidosweb.cc28.defaultOperational.v1';

export type MenuDisplayMode = 'allBranches' | 'operationalOnly';

export type MenuPresentationState = {
  sidebarVisible: boolean;
  menuTreeExpanded: boolean;
  menuDisplayMode: MenuDisplayMode;
};

export const defaultMenuPresentationState: MenuPresentationState = {
  sidebarVisible: true,
  menuTreeExpanded: true,
  // CC #28 — vista plana por defecto (Chrome/Preview); el usuario puede pasar a jerárquica.
  menuDisplayMode: 'operationalOnly',
};

export function buildMenuPresentationStorageKey(
  userId: number,
  suffix: 'sidebarVisible' | 'treeExpanded' | 'displayMode',
): string {
  return `${menuAppId}.${userId}.menu.${suffix}`;
}

function readWebMenuPresentationState(userId: number): MenuPresentationState {
  const sidebarVisibleRaw = localStorage.getItem(
    buildMenuPresentationStorageKey(userId, 'sidebarVisible'),
  );
  const menuTreeExpandedRaw = localStorage.getItem(
    buildMenuPresentationStorageKey(userId, 'treeExpanded'),
  );
  const displayModeKey = buildMenuPresentationStorageKey(userId, 'displayMode');
  const menuDisplayModeRaw = localStorage.getItem(displayModeKey);

  if (localStorage.getItem(CC28_OPERATIONAL_MIGRATION_KEY) !== '1') {
    localStorage.setItem(CC28_OPERATIONAL_MIGRATION_KEY, '1');
    localStorage.setItem(displayModeKey, 'operationalOnly');
    const sidebarVisible = sidebarVisibleRaw === null ? true : sidebarVisibleRaw === 'true';
    return {
      sidebarVisible,
      menuTreeExpanded: menuTreeExpandedRaw === null ? true : menuTreeExpandedRaw === 'true',
      menuDisplayMode: 'operationalOnly',
    };
  }

  const sidebarVisible = sidebarVisibleRaw === null ? true : sidebarVisibleRaw === 'true';

  return {
    sidebarVisible,
    menuTreeExpanded: menuTreeExpandedRaw === null ? true : menuTreeExpandedRaw === 'true',
    menuDisplayMode:
      menuDisplayModeRaw === 'allBranches' ? 'allBranches' : 'operationalOnly',
  };
}

export function readMenuPresentationState(userId: number): MenuPresentationState {
  if (typeof window === 'undefined') {
    return defaultMenuPresentationState;
  }

  if (isNativeApp()) {
    return {
      ...defaultMenuPresentationState,
      sidebarVisible: false,
    };
  }

  return readWebMenuPresentationState(userId);
}

export function writeMenuPresentationState(
  userId: number,
  state: MenuPresentationState,
): void {
  if (typeof window === 'undefined' || isNativeApp()) {
    return;
  }

  localStorage.setItem(
    buildMenuPresentationStorageKey(userId, 'sidebarVisible'),
    String(state.sidebarVisible),
  );
  localStorage.setItem(
    buildMenuPresentationStorageKey(userId, 'treeExpanded'),
    String(state.menuTreeExpanded),
  );
  localStorage.setItem(
    buildMenuPresentationStorageKey(userId, 'displayMode'),
    state.menuDisplayMode,
  );
}