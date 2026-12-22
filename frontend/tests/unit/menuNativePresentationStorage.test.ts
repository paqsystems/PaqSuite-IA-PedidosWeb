import { beforeEach, describe, expect, it } from 'vitest';
import {
  buildMenuPresentationStorageKey,
  writeMenuPresentationState,
} from '../../src/features/menu/utils/menuPresentationStorage';
import {
  buildMenuNativeMigrationKey,
  buildMenuNativePreferenceKey,
  migrateLocalStorageToNativePreferences,
  readMenuPresentationNative,
  writeMenuPresentationNative,
} from '../../src/features/menu/utils/menuNativePresentationStorage';

describe('menuNativePresentationStorage (CC42-02)', () => {
  beforeEach(() => {
    localStorage.clear();
  });

  it('persiste y restaura modo y expansión por userId', async () => {
    await writeMenuPresentationNative(7, {
      menuDisplayMode: 'allBranches',
      menuTreeExpanded: false,
    });

    await expect(readMenuPresentationNative(7)).resolves.toEqual({
      menuDisplayMode: 'allBranches',
      menuTreeExpanded: false,
    });
  });

  it('no mezcla preferencias entre usuarios', async () => {
    await writeMenuPresentationNative(7, {
      menuDisplayMode: 'allBranches',
      menuTreeExpanded: false,
    });

    await expect(readMenuPresentationNative(8)).resolves.toEqual({
      menuDisplayMode: 'operationalOnly',
      menuTreeExpanded: true,
    });
  });

  it('migra localStorage legacy una sola vez', async () => {
    localStorage.setItem(buildMenuPresentationStorageKey(7, 'displayMode'), 'allBranches');
    localStorage.setItem(buildMenuPresentationStorageKey(7, 'treeExpanded'), 'false');

    const migrated = await migrateLocalStorageToNativePreferences(7);

    expect(migrated).toEqual({
      menuDisplayMode: 'allBranches',
      menuTreeExpanded: false,
    });
    expect(localStorage.getItem(buildMenuNativeMigrationKey(7))).toBe('1');
    expect(localStorage.getItem(buildMenuPresentationStorageKey(7, 'displayMode'))).toBeNull();

    const key = buildMenuNativePreferenceKey(7);
    const beforeRead = localStorage.getItem(key);
    await readMenuPresentationNative(7);
    expect(localStorage.getItem(key)).toBe(beforeRead);
  });

  it('writeMenuPresentationState web no contamina migración native', async () => {
    writeMenuPresentationState(7, {
      sidebarVisible: true,
      menuTreeExpanded: true,
      menuDisplayMode: 'allBranches',
    });

    const migrated = await migrateLocalStorageToNativePreferences(7);

    expect(migrated.menuDisplayMode).toBe('allBranches');
    expect(localStorage.getItem(buildMenuNativePreferenceKey(7))).toContain('allBranches');
  });
});