import { useCallback, useEffect, useMemo, useState } from 'react';
import { Outlet, useLocation, useNavigate } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import {
  applyShellTokens,
  defaultMenuSidebarLabels,
  LanguageSelector,
  MenuAuthProvider,
  MenuSidebar,
  ShellLayout as SdkShellLayout,
  useMenuPresentation,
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
import { MobileConfigButton } from '../../features/mobile/MobileConfigButton';
import { useCurrentLocale } from '../../features/i18n/hooks/useCurrentLocale';
import { isSupportedLocale } from '../../features/i18n/model/supportedLocales';
import { useUserPreferences } from '../../features/preferences/useUserPreferences';
import { ThemeSelectorModal } from '../../features/theme/components/ThemeSelectorModal';
import { isNativeApp } from '../../shared/platform/isNativeApp';
import { getActiveTenantSync } from '../../shared/mobile/mobileRuntime';
import { appVersion } from '../../shared/config/appVersion';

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
  const [isThemeModalOpen, setIsThemeModalOpen] = useState(false);

  const { currentLocale, changeLocale, isSaving, saveErrorKey } = useCurrentLocale();
  const { preferences, updateOpenInNewTab } = useUserPreferences(sessionContext);
  const menuPresentation = useMenuPresentation(sessionContext.user.id, 'pedidosweb');

  const accessToken = getStoredToken();
  const platform = useMemo(
    () => ({
      cliente: getActiveTenantSync().toUpperCase(),
      tenancy: 'single' as const,
    }),
    [],
  );

  useEffect(() => {
    applyShellTokens({});
  }, []);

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
      const withoutDisabledAdmin = filterMenuTreeForAdminSecurity(
        items as unknown as HostMenuNode[],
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
      expandAll: t('shell.menu.expandAll'),
      collapseAll: t('shell.menu.collapseAll'),
      toggleDisplayMode: t('shell.menu.toggleDisplayMode'),
      viewOperational: t('shell.menu.viewOperational'),
      viewAllBranches: t('shell.menu.viewAllBranches'),
      searchPlaceholder: t('menu.searchPlaceholder', { defaultValue: defaultMenuSidebarLabels.searchPlaceholder }),
      empty: t('shell.menu.empty'),
      loadError: t('shell.menu.error'),
      retry: t('menu.retry', { defaultValue: defaultMenuSidebarLabels.retry }),
    }),
    [t, i18n.language],
  );

  const effectiveOpenInNewTab = nativeApp ? false : preferences.openInNewTab;
  const selectorLocale = resolveSelectorLocale(currentLocale);

  return (
    <MenuAuthProvider value={{ items: menuItems, setItems: setMenuItems }}>
      <SdkShellLayout
        brand={t('app.title')}
        sidebarVisible={menuPresentation.sidebarVisible}
        onToggleSidebarVisible={menuPresentation.toggleSidebarVisible}
        languageSlot={
          <>
            {nativeApp ? <MobileConfigButton /> : null}
            <LanguageSelector
              testId="localeSelectorHeader"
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
            locale={selectorLocale}
            isNativeApp={nativeApp}
            showOpenInNewTab={!nativeApp}
            showChat={!nativeApp}
            showPreferences
            openInNewTab={effectiveOpenInNewTab}
            onOpenInNewTabChange={(openInNewTab) => {
              void updateOpenInNewTab(openInNewTab);
            }}
            onPreferences={() => {
              setIsThemeModalOpen(true);
            }}
            onChat={() => {
              if (nativeApp) {
                navigate('/chat-assistant');
                return;
              }
              window.open(`${window.location.origin}/chat-assistant`, '_blank', 'noopener,noreferrer');
            }}
            onChangePassword={() => {
              navigate('/change-password');
            }}
            onLogout={() => {
              void logout();
            }}
            labels={{
              preferences: t('avatar.appearance'),
              chat: t('avatar.chatAssistant'),
              openInNewTab: t('avatar.openInNewTab'),
              changePassword: t('avatar.changePassword'),
              logout: t('avatar.logout'),
            }}
          />
        }
        menuSlot={
          <MenuSidebar
            platform={platform}
            accessToken={accessToken}
            userId={sessionContext.user.id}
            storageAppId="pedidosweb"
            presentation={menuPresentation}
            locale={i18n.language}
            t={(key) => t(key)}
            labels={menuSidebarLabels}
            openInNewTab={effectiveOpenInNewTab}
            isNativeApp={nativeApp}
            transformItems={transformMenuItems}
            onItemsLoaded={setMenuItems}
            activeRouteName={location.pathname}
            onNavigate={(routeName) => {
              navigate(routeName);
            }}
          />
        }
        footer={{
          user: sessionContext.user.displayName,
          empresa: getActiveTenantSync(),
          cliente: sessionContext.installationName,
          version: appVersion,
        }}
      >
        <MobileRouteGuard />
        <Outlet />
      </SdkShellLayout>

      <ThemeSelectorModal
        isOpen={isThemeModalOpen}
        onClose={() => {
          setIsThemeModalOpen(false);
        }}
      />
    </MenuAuthProvider>
  );
}