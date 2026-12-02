import { Navigate, NavLink, Outlet, useLocation, useNavigate, useParams } from 'react-router-dom';
import {
  TaskAutomationsMonitorPage,
  TaskDefinitionFormPage,
  TaskDefinitionsPage,
  TaskExecutionsPage,
  TaskProcessesPage,
} from '@paqsuite/react-core';
import { useTranslation } from 'react-i18next';
import { useGenTasksSdkProps } from './useGenTasksSdkProps';
import { resolveTasksBackupBackend } from './resolveTasksBackupBackend';
import { useTaskDefinitionEmpresaOptions } from './useTaskDefinitionEmpresaOptions';
import { useTaskProcessSimulationMap } from './useTaskProcessSimulationMap';
import './tareasProgramadasShell.css';

const BASE = '/general/tareas-programadas';

export function TareasProgramadasLayout() {
  const { t } = useTranslation();
  const location = useLocation();

  return (
    <div className="pwTareasProgramadas" data-testid="page-tareas-programadas">
      <h1 className="pwTareasProgramadas__title">{t('menu.tareasProgramadas')}</h1>
      <nav className="pwTareasProgramadas__nav" aria-label={t('menu.tareasProgramadas')}>
        <NavLink
          to={`${BASE}/procesos`}
          className="pwTareasProgramadas__tab"
          data-testid="tareasProgramadas.tab.procesos"
        >
          {t('tareasProgramadas.tabs.procesos')}
        </NavLink>
        <NavLink
          to={`${BASE}/definiciones`}
          className="pwTareasProgramadas__tab"
          data-testid="tareasProgramadas.tab.definiciones"
        >
          {t('tareasProgramadas.tabs.definiciones')}
        </NavLink>
        <NavLink
          to={`${BASE}/ejecuciones`}
          className="pwTareasProgramadas__tab"
          data-testid="tareasProgramadas.tab.ejecuciones"
        >
          {t('tareasProgramadas.tabs.ejecuciones')}
        </NavLink>
        <NavLink
          to={`${BASE}/historial`}
          className="pwTareasProgramadas__tab"
          data-testid="tareasProgramadas.tab.historial"
        >
          {t('tareasProgramadas.tabs.historial')}
        </NavLink>
      </nav>
      <div className="pwTareasProgramadas__body">
        <Outlet key={location.pathname} />
      </div>
    </div>
  );
}

export function TareasProgramadasIndexRedirect() {
  return <Navigate to="definiciones" replace />;
}

/** Anidamiento definiciones / nueva / editar (mismo patrón Partes). */
export function TareasProgramadasDefinicionesSection() {
  const location = useLocation();
  return <Outlet key={location.pathname} />;
}

export function TareasProgramadasProcesosPage() {
  const sdk = useGenTasksSdkProps();

  return (
    <div data-testid="tareasProgramadas.procesos">
      <TaskProcessesPage t={sdk.t} platform={sdk.platform} accessToken={sdk.accessToken} />
    </div>
  );
}

export function TareasProgramadasDefinicionesPage() {
  const navigate = useNavigate();
  const sdk = useGenTasksSdkProps();
  const supportsSimulationByProcessId = useTaskProcessSimulationMap(sdk.platform, sdk.accessToken);

  return (
    <div data-testid="tareasProgramadas.definiciones">
      <TaskDefinitionsPage
        t={sdk.t}
        platform={sdk.platform}
        accessToken={sdk.accessToken}
        supportsSimulationByProcessId={supportsSimulationByProcessId}
        onNew={() => navigate(`${BASE}/definiciones/nueva`)}
        onEdit={(id) => navigate(`${BASE}/definiciones/${id}/editar`)}
      />
    </div>
  );
}

export function TareasProgramadasDefinicionFormPage() {
  const navigate = useNavigate();
  const { id } = useParams<{ id: string }>();
  const sdk = useGenTasksSdkProps();
  const isEdit = id !== undefined;
  const backupBackend = resolveTasksBackupBackend();
  const empresas = useTaskDefinitionEmpresaOptions();

  return (
    <div>
      <TaskDefinitionFormPage
        mode={isEdit ? 'edit' : 'create'}
        definitionId={isEdit ? Number(id) : undefined}
        tenancyMode="single"
        backupBackend={backupBackend}
        empresas={empresas}
        t={sdk.t}
        platform={sdk.platform}
        accessToken={sdk.accessToken}
        onCancel={() => navigate(`${BASE}/definiciones`)}
        onSaved={() => navigate(`${BASE}/definiciones`)}
      />
    </div>
  );
}

export function TareasProgramadasEjecucionesPage() {
  const sdk = useGenTasksSdkProps();
  const supportsSimulationByProcessId = useTaskProcessSimulationMap(sdk.platform, sdk.accessToken);

  return (
    <div data-testid="tareasProgramadas.ejecuciones">
      <TaskAutomationsMonitorPage
        t={sdk.t}
        platform={sdk.platform}
        accessToken={sdk.accessToken}
        supportsSimulationByProcessId={supportsSimulationByProcessId}
      />
    </div>
  );
}

export function TareasProgramadasHistorialPage() {
  const sdk = useGenTasksSdkProps();

  return (
    <div data-testid="tareasProgramadas.historial">
      <TaskExecutionsPage t={sdk.t} platform={sdk.platform} accessToken={sdk.accessToken} />
    </div>
  );
}
