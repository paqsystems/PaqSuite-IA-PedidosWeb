/** Pathname activo del `BrowserRouter` (actualizado en `ShellLayout`). */
export const shellRouterPathRef = {
  current: typeof window !== 'undefined' ? window.location.pathname : '/',
};