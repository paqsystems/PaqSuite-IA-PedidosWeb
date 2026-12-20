import { test, expect } from '@playwright/test';
import {
  loginTareasAdmin,
  mockTareasProgramadasApi,
  pickDxSelectOption,
  gotoTareasIndexExpectDefiniciones,
  expectTareasDefinicionesReady,
  expectTareasProcesosReady,
  expectTareasMonitoreoReady,
  expectTareasHistorialReady,
  openTareasNuevaDefinicion,
  gotoTareasTab,
  TAREAS_UI_TIMEOUT_MS,
} from '../helpers/tareasProgramadasMocks';

test.describe.configure({ timeout: 90_000 });

test.describe('GEN-13 tareas programadas (CC #20)', () => {
  test('muestra las cuatro solapas y aterriza en definiciones', async ({ page }) => {
    await mockTareasProgramadasApi(page);
    await loginTareasAdmin(page);

    await gotoTareasIndexExpectDefiniciones(page);

    await expect(page.getByTestId('tareasProgramadas.tab.procesos')).toBeVisible();
    await expect(page.getByTestId('tareasProgramadas.tab.definiciones')).toBeVisible();
    await expect(page.getByTestId('tareasProgramadas.tab.ejecuciones')).toBeVisible();
    await expect(page.getByTestId('tareasProgramadas.tab.historial')).toBeVisible();
  });

  test('navega entre solapas de procesos, definiciones, ejecuciones e historial', async ({ page }) => {
    await mockTareasProgramadasApi(page);
    await loginTareasAdmin(page);
    await gotoTareasTab(page, 'definiciones');

    await expect(page.getByTestId('tareasProgramadas.tab.procesos')).toHaveAttribute(
      'href',
      /\/general\/tareas-programadas\/procesos$/,
    );
    await expect(page.getByTestId('tareasProgramadas.tab.ejecuciones')).toHaveAttribute(
      'href',
      /\/general\/tareas-programadas\/ejecuciones$/,
    );

    await gotoTareasTab(page, 'procesos');
    await gotoTareasTab(page, 'definiciones');
    await gotoTareasTab(page, 'ejecuciones');
    await gotoTareasTab(page, 'historial');
  });

  test('alta definición BACKUP_DATABASE diaria y lista en grilla', async ({ page }) => {
    const state = {
      definitions: [] as Array<Record<string, unknown>>,
      executions: [] as Array<Record<string, unknown>>,
      nextDefinitionId: 1,
      nextExecutionId: 1,
      definitionsDeleted: [] as Array<Record<string, unknown>>,
      lastRunPayload: null as Record<string, unknown> | null,
    };
    await mockTareasProgramadasApi(page, state);
    await loginTareasAdmin(page);
    await page.goto('/general/tareas-programadas/definiciones');
    await expectTareasDefinicionesReady(page);

    await openTareasNuevaDefinicion(page);

    await pickDxSelectOption(page, 'tareasProgramadas.definiciones.process', 'Backup de base de datos');

    const taskTitle = 'Backup diario demo E2E';
    await page.getByTestId('tareasProgramadas.definiciones.taskTitle').locator('input').fill(taskTitle);

    const createResponse = page.waitForResponse(
      (response) =>
        response.url().includes('/api/v1/task-definitions') && response.request().method() === 'POST',
    );
    await page.getByTestId('tareasProgramadas.definiciones.save').click();
    const response = await createResponse;
    expect(response.ok()).toBeTruthy();

    await page.waitForURL(/\/general\/tareas-programadas\/definiciones\/?$/, {
      timeout: TAREAS_UI_TIMEOUT_MS,
    });
    await expectTareasDefinicionesReady(page);
    await expect(
      page.locator('[data-testid="tareasProgramadas.definiciones.grid"]').locator('.dx-datagrid-rowsview').getByText(taskTitle),
    ).toBeVisible();

    expect(state.definitions).toHaveLength(1);
    expect(state.definitions[0]?.taskTitle).toBe(taskTitle);
    expect(state.definitions[0]?.frequencyType).toBe('DAILY');
    expect(state.definitions[0]?.processId).toBe(1);
  });

  test('historial muestra ejecución tras crear definición', async ({ page }) => {
    const state = {
      definitions: [
        {
          id: 7,
          processId: 1,
          taskTitle: 'Backup existente',
          isActive: true,
          frequencyType: 'DAILY',
          frequencyInterval: 1,
          baseDate: '2026-11-11',
          baseTime: '03:00',
          companyIds: [1],
        },
      ],
      executions: [
        {
          id: 100,
          definitionId: 7,
          companyId: 1,
          statusCode: 'EXITOSA',
          mode: 'MANUAL',
          isSimulation: false,
          message: 'Backup mock OK',
          startedAt: '2026-11-11T12:00:00Z',
          finishedAt: '2026-11-11T12:01:00Z',
        },
      ],
      nextDefinitionId: 8,
      nextExecutionId: 101,
      definitionsDeleted: [],
      lastRunPayload: null,
    };
    await mockTareasProgramadasApi(page, state);
    await loginTareasAdmin(page);
    await page.goto('/general/tareas-programadas/historial');

    await expectTareasHistorialReady(page);
    await expect(page.getByText('Exitosa')).toBeVisible();
    await expect(
      page.locator('[data-testid="tareasProgramadas.ejecuciones.grid"]').locator('.dx-datagrid-rowsview').getByText('7'),
    ).toBeVisible();
  });
});