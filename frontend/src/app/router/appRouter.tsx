import { createBrowserRouter, Navigate } from 'react-router-dom';
import { ChangePasswordPage } from '../../features/auth/ChangePasswordPage';
import { ChatAssistantHostPage } from '../../features/chatAssistant/ChatAssistantHostPage';
import { PreferencesPage } from '../../features/preferences/pages/PreferencesPage';
import { ShellLayout } from '../layout/ShellLayout';
import { RequireAuth } from './RequireAuth';
import { RequirePasswordChange } from './RequirePasswordChange';
import { AbmDemoPage } from '../../features/demo/pages/AbmDemoPage';
import { ExportEmptyDemoPage } from '../../features/demo/pages/ExportEmptyDemoPage';
import { ProcessPlaceholderPage } from '../../features/shell/pages/ProcessPlaceholderPage';
import { pedidosWebRoutes } from '../../routes/pedidosWebRoutes';
import { adminSecurityRoutes } from '../../routes/adminSecurityRoutes';
import {
  TareasProgramadasDefinicionFormPage,
  TareasProgramadasDefinicionesPage,
  TareasProgramadasDefinicionesSection,
  TareasProgramadasEjecucionesPage,
  TareasProgramadasHistorialPage,
  TareasProgramadasIndexRedirect,
  TareasProgramadasLayout,
  TareasProgramadasProcesosPage,
} from '../../features/gen/tareasProgramadas/TareasProgramadasSdkRoutes';
import { ForgotPasswordPage } from '../../features/auth/ForgotPasswordPage';
import { ResetPasswordPage } from '../../features/auth/ResetPasswordPage';
import { LoginRoute, RootRedirect } from './AppRoutes';

export const appRouter = createBrowserRouter([
  {
    path: '/login',
    element: <LoginRoute />,
  },
  {
    path: '/forgot-password',
    element: <ForgotPasswordPage />,
  },
  {
    path: '/reset-password',
    element: <ResetPasswordPage />,
  },
  {
    element: <RequireAuth />,
    children: [
      {
        path: '/change-password',
        element: <ChangePasswordPage />,
      },
      {
        element: <RequirePasswordChange />,
        children: [
          {
            // Layout sin path: hijos con rutas absolutas (mismo patrón Partes / protectedRoutes).
            element: <ShellLayout />,
            children: [
              { path: '/demo/abm', element: <AbmDemoPage /> },
              { path: '/demo/export-empty', element: <ExportEmptyDemoPage /> },
              {
                path: '/general/tareas-programadas',
                element: <TareasProgramadasLayout />,
                children: [
                  { index: true, element: <TareasProgramadasIndexRedirect /> },
                  { path: 'procesos', element: <TareasProgramadasProcesosPage /> },
                  {
                    path: 'definiciones',
                    element: <TareasProgramadasDefinicionesSection />,
                    children: [
                      { index: true, element: <TareasProgramadasDefinicionesPage /> },
                      { path: 'nueva', element: <TareasProgramadasDefinicionFormPage /> },
                      { path: ':id/editar', element: <TareasProgramadasDefinicionFormPage /> },
                    ],
                  },
                  { path: 'ejecuciones', element: <TareasProgramadasEjecucionesPage /> },
                  {
                    path: 'monitoreo',
                    element: <Navigate to="/general/tareas-programadas/ejecuciones" replace />,
                  },
                  { path: 'historial', element: <TareasProgramadasHistorialPage /> },
                ],
              },
              ...pedidosWebRoutes.map((route) => ({
                path: route.path,
                element: route.element,
              })),
              ...adminSecurityRoutes.map((route) => ({
                path: route.path,
                element: route.element,
              })),
              { path: '/preferences', element: <PreferencesPage /> },
              { path: '/chat-assistant', element: <ChatAssistantHostPage /> },
              { path: '*', element: <ProcessPlaceholderPage /> },
            ],
          },
        ],
      },
    ],
  },
  {
    path: '/',
    element: <RootRedirect />,
  },
  {
    path: '*',
    element: <RootRedirect />,
  },
]);