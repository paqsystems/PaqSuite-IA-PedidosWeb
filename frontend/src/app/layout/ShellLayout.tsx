import { useCallback, useEffect, useMemo, useState } from 'react';
import { Outlet, useLocation, useNavigate } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import {
  defaultMenuSidebarLabels,
  syncPsShellBridgeTokens,
  LanguageSelector,
  MenuAuthProvider,
  MenuSidebar,
  ShellLayout as SdkShellLayout,
  ShellEmpresaChip,
  ShellHeaderCrumb,
  ShellHeaderToolbarButton,
  NotificationsBell,
  resolveShellHeaderCrumb,
  formatUserMenuAppearanceCaption,
  UserAvatarMenu,
  type MenuNode,
  type LocaleCode,
} from '@paqsuite/react-core';
import { useAuth, useRequiredSessionContext } from '../../features/auth/AuthProvider';
import { getStoredToken } from '../../features/auth/authStorage';
import { filterMenuTreeForAdminSecurity } from '../../features/admin/security/shared/adminSecurityMenu';
import type { MenuNode as HostMenuNode } from '../../features/menu/menuApi';
import { fetchPublicConfig } from '../../features/config/api/publicConfigApi';
import { MobileRouteGuard } from '../../features/mobile/MobileRouteGuard';
import { filterMenuTreeForMobileV3 } from '../../features/mobile/pedidosWebMobilePolicy';
import { normalizeSdkMenuRouteNames } from '../../features/menu/utils/normalizeSdkMenuRouteNames';
import { findProcessRouteByMenuKey } from '../../features/menu/utils/findProcessRouteByMenuKey';
import { MobileConfigButton } from '../../features/mobile/MobileConfigButton';
import { useCurrentLocale } from '../../features/i18n/hooks/useCurrentLocale';
import { isSupportedLocale } from '../../features/i18n/model/supportedLocales';
import { useUserPreferences } from '../../features/preferences/useUserPreferences';
import { isNativeApp } from '../../shared/platform/isNativeApp';
import {
  closeNativeShellMenuDrawerIfOpen,
  toggleNativeShellMenuDrawer,
} from '../../shared/mobile/closeNativeShellMenuDrawer';
import { getActiveTenantSync } from '../../shared/mobile/mobileRuntime';
import { appVersion } from '../../shared/config/appVersion';
import { openShellProcess } from '../../shared/navigation/openShellProcess';
import { useMenuPresentation } from '../../features/menu/hooks/useMenuPresentation';

function resolveSelectorLocale(locale: string): LocaleCode {
  const baseLocale = locale.split('-')[0]?.toLowerCase() ?? 'es';
  if (isSupportedLocale(baseLocale)) {
    return baseLocale as LocaleCode;
  }

  return 'es';
}

export function ShellLayout() {
  const sessionContext = useRequiredSessionContext();
  const location = useLocation();
  const navigate = useNavigate();
  const { t, i18n } = useTranslation();
  const { logout } = useAuth();
  const nativeApp = isNativeApp();
  const [menuItems, setMenuItems] = useState<MenuNode[]>([]);
  const [securityAdminEnabled, setSecurityAdminEnabled] = useState<boolean | null>(null);

  const { currentLocale, changeLocale, isSaving, saveErrorKey } = useCurrentLocale();
  const { preferences } = useUserPreferences(sessionContext);
  const {
    sidebarVisible: menuSidebarVisible,
    menuTreeExpanded,
    menuDisplayMode,
    menuPresentationHydrated,
    toggleSidebarVisible: toggleMenuSidebarVisible,
    toggleMenuTreeExpanded: toggleMenuTreeExpandedBase,
    toggleMenuDisplayMode,
  } = useMenuPresentation(sessionContext.user.id);

  /** En vista operativa el SDK no expande el árbol; el 2.º botón pasa a vista con ramas (GEN-07). */
  const menuPresentation = useMemo(
    () => ({
      sidebarVisible: menuSidebarVisible,
      menuTreeExpanded,
      menuDisplayMode,
      toggleSidebarVisible: toggleMenuSidebarVisible,
      toggleMenuDisplayMode,
      toggleMenuTreeExpanded: () => {
        if (menuDisplayMode === 'operationalOnly') {
          toggleMenuDisplayMode();
          return;
        }
        toggleMenuTreeExpandedBase();
      },
    }),
    [
      menuSidebarVisible,
      menuTreeExpanded,
      menuDisplayMode,
      toggleMenuSidebarVisible,
      toggleMenuDisplayMode,
      toggleMenuTreeExpandedBase,
    ],
  );

  const handleToggleSidebarVisible = useCallback(() => {
    if (nativeApp) {
      toggleNativeShellMenuDrawer();
      return;
    }
    menuPresentation.toggleSidebarVisible();
  }, [nativeApp, menuPresentation]);

  const menuT = useCallback(
    (key: string) => t(key),
    // MenuSidebar re-mapea el árbol cuando cambia `t`; estabilizar entre renders del shell.
    [i18n.language],
  );

  const handleMenuItemsLoaded = useCallback((items: MenuNode[]) => {
    setMenuItems(items);
  }, []);

  const accessToken = getStoredToken();
  const platform = useMemo(
    () => ({
      cliente: getActiveTenantSync().toUpperCase(),
      tenancy: 'single' as const,
    }),
    [],
  );

  useEffect(() => {
    syncPsShellBridgeTokens();
  }, [sessionContext.theme]);

  useEffect(() => {
    let mounted = true;

    void fetchPublicConfig()
      .then((config) => {
        if (mounted) {
          setSecurityAdminEnabled(config.securityAdminEnabled);
        }
      })
      .catch(() => {
        // Mantener null: no asumir flag off (evita filtrar menú incompleto).
      });

    return () => {
      mounted = false;
    };
  }, []);

  const transformMenuItems = useCallback(
    (items: MenuNode[]): MenuNode[] => {
      const withRoutes = normalizeSdkMenuRouteNames(items);
      const withoutDisabledAdmin = filterMenuTreeForAdminSecurity(
        withRoutes as unknown as HostMenuNode[],
        securityAdminEnabled !== false,
      );
      const filtered = nativeApp ? filterMenuTreeForMobileV3(withoutDisabledAdmin) : withoutDisabledAdmin;
      return filtered as unknown as MenuNode[];
    },
    [nativeApp, securityAdminEnabled],
  );

  const menuSidebarLabels = useMemo(
    () => ({
      ...defaultMenuSidebarLabels,
      controls: t('shell.menu.controls'),
      toggleVisible: t('shell.menu.toggleSidebar'),
      toggleExpand: t('shell.menu.toggleExpand'),
      expandAll:
        menuDisplayMode === 'operationalOnly'
          ? t('shell.menu.viewAllBranches')
          : t('shell.menu.expandAll'),
      collapseAll: t('shell.menu.collapseAll'),
      toggleDisplayMode: t('shell.menu.toggleDisplayMode'),
      viewOperational: t('shell.menu.viewOperational'),
      viewAllBranches: t('shell.menu.viewAllBranches'),
      searchPlaceholder: t('menu.searchPlaceholder', { defaultValue: defaultMenuSidebarLabels.searchPlaceholder }),
      empty: t('shell.menu.empty'),
      loadError: t('shell.menu.error'),
      retry: t('menu.retry', { defaultValue: defaultMenuSidebarLabels.retry }),
      title: t('shell.menu.brandTitle', { defaultValue: defaultMenuSidebarLabels.title }),
      tag: t('shell.menu.brandTag', { defaultValue: defaultMenuSidebarLabels.tag }),
      brand: t('shell.menu.footBrand', { defaultValue: defaultMenuSidebarLabels.brand }),
      tagline: t('shell.menu.footTagline', { defaultValue: defaultMenuSidebarLabels.tagline }),
      expandSidebarFromRail: t('shell.menu.expandFromRail', {
        defaultValue: defaultMenuSidebarLabels.expandSidebarFromRail,
      }),
    }),
    [menuDisplayMode, t, i18n.language],
  );

  const effectiveOpenInNewTab = nativeApp ? false : preferences.openInNewTab;
  const selectorLocale = resolveSelectorLocale(currentLocale);

  const shellHeaderCrumb = useMemo(
    () =>
      resolveShellHeaderCrumb(menuItems, location.pathname, (key, fallback) =>
        t(key, { defaultValue: fallback ?? key }),
      ),
    [location.pathname, menuItems, t, i18n.language],
  );

  const navigateToMenuProcess = useCallback(
    (routeName: string) => {
      closeNativeShellMenuDrawerIfOpen();
      openShellProcess(routeName, {
        openInNewTab: effectiveOpenInNewTab,
        navigate: (to) => navigate(to),
        location: {
          origin: window.location.origin,
          search: location.search,
        },
      });
    },
    [effectiveOpenInNewTab, location.search, navigate],
  );

  useEffect(() => {
    closeNativeShellMenuDrawerIfOpen();
  }, [location.pathname, nativeApp]);

  /**
   * Puente GEN-07: DevExtreme TreeView (DX 26) a veces no entrega `routeName`/`nodeType` en
   * `onItemClick` o el clic no llega al handler del SDK. Resolvemos por `data-testid` + árbol cargado.
   */
  const handleMenuNavigateCapture = useCallback(
    (event: React.MouseEvent<HTMLDivElement>) => {
      const target = event.target as HTMLElement;
      const nodeEl =
        target.closest('[data-testid^="menuNode-"]') ??
        target.closest('.dx-treeview-item-content')?.querySelector('[data-testid^="menuNode-"]');
      if (!nodeEl) {
        return;
      }

      const testId = nodeEl.getAttribute('data-testid') ?? '';
      const menuKey = testId.startsWith('menuNode-') ? testId.slice('menuNode-'.length) : '';
      if (menuKey === '') {
        return;
      }

      const route = findProcessRouteByMenuKey(menuItems, menuKey);
      if (!route) {
        return;
      }

      event.preventDefault();
      event.stopPropagation();
      navigateToMenuProcess(route);
    },
    [menuItems, navigateToMenuProcess],
  );

  return (
    <MenuAuthProvider value={{ items: menuItems, setItems: setMenuItems }}>
      <SdkShellLayout
        brand={nativeApp ? '' : t('app.title')}
        navigationCrumb={
          nativeApp || !shellHeaderCrumb ? null : (
            <ShellHeaderCrumb>{shellHeaderCrumb}</ShellHeaderCrumb>
          )
        }
        headerToolbarSlot={
          nativeApp ? null : (
            <>
              <ShellHeaderToolbarButton
                icon="favorites"
                testId="shellHeaderAssistant"
                hint={t('avatar.chatAssistant')}
                onClick={() => navigate('/chat-assistant')}
              />
              <NotificationsBell
                platform={platform}
                accessToken={accessToken}
                t={(key) => t(key)}
                onOpenLink={(url) => {
                  if (url.startsWith('http')) {
                    window.open(url, '_blank', 'noopener,noreferrer');
                    return;
                  }
                  navigate(url);
                }}
              />
            </>
          )
        }
        empresaSlot={
          nativeApp ? null : (
            <ShellEmpresaChip
              label={sessionContext.installationName ?? getActiveTenantSync()}
            />
          )
        }
        sidebarVisible={nativeApp ? false : menuPresentation.sidebarVisible}
        onToggleSidebarVisible={handleToggleSidebarVisible}
        languageSlot={
          <>
            {nativeApp ? <MobileConfigButton /> : null}
            <LanguageSelector
              testId="localeSelectorHeader"
              variant="header"
              locale={selectorLocale}
              disabled={isSaving}
              onLocaleChange={(nextLocale) => {
                void changeLocale(nextLocale);
              }}
            />
            {saveErrorKey !== null ? (
              <span data-testid="locale-save-error">{t(saveErrorKey)}</span>
            ) : null}
          </>
        }
        avatarSlot={
          <UserAvatarMenu
            userName={sessionContext.user.displayName}
            userRole={sessionContext.security.roles[0] ?? ''}
            locale={selectorLocale}
            appearanceCaption={formatUserMenuAppearanceCaption(
              selectorLocale,
              sessionContext.theme,
            )}
            isNativeApp={nativeApp}
            showPreferences
            showChat
            showOpenInNewTab={false}
            showOpenAssistantInNewTab={!nativeApp}
            onPreferences={() => navigate('/preferences')}
            onChat={() => navigate('/chat-assistant')}
            onOpenAssistantInNewTab={() => {
              const chatUrl = `${window.location.origin}/chat-assistant`;
              const popup = window.open(chatUrl, '_blank', 'noopener,noreferrer');
              if (popup === null) {
                navigate('/chat-assistant');
              }
            }}
            onChangePassword={() => {
              navigate('/change-password');
            }}
            onLogout={() => {
              void logout();
            }}
            labels={{
              preferences: t('avatar.preferences'),
              chat: t('avatar.chatAssistant'),
              openAssistantInNewTab: t('avatar.openAssistantInNewTab'),
              changePassword: t('avatar.changePassword'),
              logout: t('avatar.logout'),
            }}
          />
        }
        menuSlot={
          nativeApp && !menuPresentationHydrated ? null : (
            <div className="pedidosWebMenuNavigateBridge" onClickCapture={handleMenuNavigateCapture}>
              <MenuSidebar
                platform={platform}
                accessToken={accessToken}
                userId={sessionContext.user.id}
                storageAppId="pedidosweb"
                presentation={menuPresentation}
                locale={i18n.language}
                t={menuT}
                labels={menuSidebarLabels}
                openInNewTab={false}
                isNativeApp={nativeApp}
                transformItems={transformMenuItems}
                onItemsLoaded={handleMenuItemsLoaded}
                activeRouteName={location.pathname}
                onNavigate={navigateToMenuProcess}
              />
            </div>
          )
        }
        footer={{
          brandLabel: t('shell.footer.brand'),
          empresa: getActiveTenantSync(),
          cliente: sessionContext.installationName,
          user: sessionContext.user.displayName,
          sessionLabel: t('shell.footer.session'),
          version: t('shell.footer.version', { version: appVersion }),
        }}
      >
        <MobileRouteGuard />
        <Outlet key={location.pathname} />
      </SdkShellLayout>

    </MenuAuthProvider>
  );
}