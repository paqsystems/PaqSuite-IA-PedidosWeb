import { useEffect } from 'react';
import {
  shouldStartIdleSession,
  startIdleSession,
  stopIdleSession,
} from '@paqsuite/react-core';
import { useAuth } from './AuthProvider';
import { authExpiredEventName } from './authEvents';
import type { AuthExpiredDetail } from './authEvents';
import { inactivityLogoutEnabled } from './sessionInactivity';

export function SessionLifecycleManager() {
  const { isAuthenticated, sessionContext, expireSession } = useAuth();

  useEffect(() => {
    function handleAuthExpired(event: Event) {
      const customEvent = event as CustomEvent<AuthExpiredDetail>;
      const reasonKey = customEvent.detail?.reasonKey ?? 'auth.unauthenticated';
      void expireSession({ reasonKey, revokeToken: false });
    }

    window.addEventListener(authExpiredEventName, handleAuthExpired as EventListener);

    return () => {
      window.removeEventListener(authExpiredEventName, handleAuthExpired as EventListener);
    };
  }, [expireSession]);

  useEffect(() => {
    if (!inactivityLogoutEnabled || !isAuthenticated || sessionContext === null) {
      stopIdleSession();
      return;
    }

    if (!shouldStartIdleSession(sessionContext.firstLogin)) {
      stopIdleSession();
      return;
    }

    startIdleSession({
      minutosWeb: sessionContext.inactivityTimeoutMinutes ?? undefined,
      onExpire: () => {
        void expireSession({ reasonKey: 'auth.unauthenticated', revokeToken: true });
      },
    });

    return () => {
      stopIdleSession();
    };
  }, [
    expireSession,
    isAuthenticated,
    sessionContext?.firstLogin,
    sessionContext?.inactivityTimeoutMinutes,
    sessionContext,
  ]);

  return null;
}
