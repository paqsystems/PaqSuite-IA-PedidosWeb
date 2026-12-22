import {
  preferenceGet,
  preferenceRemove,
  preferenceSet,
} from '../../../shared/mobile/webPreferencesStorage';
import {
  buildMenuPresentationStorageKey,
  defaultMenuPresentationState,
  type MenuDisplayMode,
  type MenuPresentationState,
} from './menuPresentationStorage';

const storagePrefix = 'pedidosweb.mobile';

export type MenuPresentationPersistedNative = Pick<
  MenuPresentationState,
  'menuDisplayMode' | 'menuTreeExpanded'
>;

export function buildMenuNativePreferenceKey(userId: number): string {
  return `${storagePrefix}.menu.${userId}`;
}

export function buildMenuNativeMigrationKey(userId: number): string {
  return `${storagePrefix}.menuMigrated.${userId}`;
}

function defaultNativePersisted(): MenuPresentationPersistedNative {
  return {
    menuDisplayMode: defaultMenuPresentationState.menuDisplayMode,
    menuTreeExpanded: defaultMenuPresentationState.menuTreeExpanded,
  };
}

function parseDisplayMode(raw: string | null | undefined): MenuDisplayMode {
  return raw === 'allBranches' ? 'allBranches' : 'operationalOnly';
}

function readLegacyLocalStorage(userId: number): MenuPresentationPersistedNative | null {
  if (typeof window === 'undefined') {
    return null;
  }

  const displayRaw = localStorage.getItem(buildMenuPresentationStorageKey(userId, 'displayMode'));
  const treeRaw = localStorage.getItem(buildMenuPresentationStorageKey(userId, 'treeExpanded'));

  if (displayRaw === null && treeRaw === null) {
    return null;
  }

  return {
    menuDisplayMode: parseDisplayMode(displayRaw),
    menuTreeExpanded: treeRaw === null ? true : treeRaw === 'true',
  };
}

function clearLegacyLocalStorageMenuKeys(userId: number): void {
  if (typeof window === 'undefined') {
    return;
  }

  localStorage.removeItem(buildMenuPresentationStorageKey(userId, 'sidebarVisible'));
  localStorage.removeItem(buildMenuPresentationStorageKey(userId, 'treeExpanded'));
  localStorage.removeItem(buildMenuPresentationStorageKey(userId, 'displayMode'));
}

function parseStoredJson(raw: string | null | undefined): MenuPresentationPersistedNative | null {
  if (!raw) {
    return null;
  }

  try {
    const parsed = JSON.parse(raw) as Partial<MenuPresentationPersistedNative>;
    if (parsed.menuDisplayMode !== 'allBranches' && parsed.menuDisplayMode !== 'operationalOnly') {
      return null;
    }

    return {
      menuDisplayMode: parsed.menuDisplayMode,
      menuTreeExpanded:
        typeof parsed.menuTreeExpanded === 'boolean'
          ? parsed.menuTreeExpanded
          : defaultMenuPresentationState.menuTreeExpanded,
    };
  } catch {
    return null;
  }
}

export async function migrateLocalStorageToNativePreferences(
  userId: number,
): Promise<MenuPresentationPersistedNative> {
  const payload = readLegacyLocalStorage(userId) ?? defaultNativePersisted();

  await preferenceSet(buildMenuNativePreferenceKey(userId), JSON.stringify(payload));
  await preferenceSet(buildMenuNativeMigrationKey(userId), '1');

  clearLegacyLocalStorageMenuKeys(userId);

  return payload;
}

async function ensureMigrated(userId: number): Promise<void> {
  const flag = await preferenceGet(buildMenuNativeMigrationKey(userId));
  if (flag === '1') {
    return;
  }

  await migrateLocalStorageToNativePreferences(userId);
}

export async function readMenuPresentationNative(
  userId: number,
): Promise<MenuPresentationPersistedNative> {
  await ensureMigrated(userId);

  const stored = await preferenceGet(buildMenuNativePreferenceKey(userId));
  return parseStoredJson(stored) ?? defaultNativePersisted();
}

export async function writeMenuPresentationNative(
  userId: number,
  state: MenuPresentationPersistedNative,
): Promise<void> {
  await preferenceSet(
    buildMenuNativePreferenceKey(userId),
    JSON.stringify({
      menuDisplayMode: state.menuDisplayMode,
      menuTreeExpanded: state.menuTreeExpanded,
    }),
  );

  const flag = await preferenceGet(buildMenuNativeMigrationKey(userId));
  if (flag !== '1') {
    await preferenceSet(buildMenuNativeMigrationKey(userId), '1');
  }
}