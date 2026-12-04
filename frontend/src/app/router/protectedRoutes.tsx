import { Navigate, Route } from 'react-router-dom';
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

export const protectedRouteElements = (
  <Route element={<RequireAuth />}>
    <Route path="/change-password" element={<ChangePasswordPage />} />
    <Route element={<RequirePasswordChange />}>
      {/* Layout sin `path`: hijos con rutas absolutas — RR7 actualiza Outlet con `navigate()`. */}
      <Route element={<ShellLayout />}>
        <Route path="/demo/abm" element={<AbmDemoPage />} />
        <Route path="/demo/export-empty" element={<ExportEmptyDemoPage />} />
        <Route path="/general/tareas-programadas" element={<TareasProgramadasLayout />}>
          <Route index element={<TareasProgramadasIndexRedirect />} />
          <Route path="procesos" element={<TareasProgramadasProcesosPage />} />
          <Route path="definiciones" element={<TareasProgramadasDefinicionesSection />}>
            <Route index element={<TareasProgramadasDefinicionesPage />} />
            <Route path="nueva" element={<TareasProgramadasDefinicionFormPage />} />
            <Route path=":id/editar" element={<TareasProgramadasDefinicionFormPage />} />
          </Route>
          <Route path="ejecuciones" element={<TareasProgramadasEjecucionesPage />} />
          <Route
            path="monitoreo"
            element={<Navigate to="/general/tareas-programadas/ejecuciones" replace />}
          />
          <Route path="historial" element={<TareasProgramadasHistorialPage />} />
        </Route>
        {pedidosWebRoutes.map((route) => (
          <Route key={route.path} path={route.path} element={route.element} />
        ))}
        {adminSecurityRoutes.map((route) => (
          <Route key={route.path} path={route.path} element={route.element} />
        ))}
        <Route path="/preferences" element={<PreferencesPage />} />
        <Route path="/chat-assistant" element={<ChatAssistantHostPage />} />
        <Route path="*" element={<ProcessPlaceholderPage />} />
      </Route>
    </Route>
  </Route>
);