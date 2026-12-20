import { expect, type Page, type Route } from '@playwright/test';

export const TAREAS_UI_TIMEOUT_MS = 20_000;

/** Listo = shell host + grilla SDK (más estable que `.root` en Playwright). */
export async function expectTareasDefinicionesReady(page: Page) {
  await expect(page.getByTestId('page-tareas-programadas')).toBeVisible();
  const grid = page.locator('[data-testid="tareasProgramadas.definiciones.grid"]');
  if (!(await grid.isVisible().catch(() => false))) {
    await page.goto('/general/tareas-programadas/definiciones');
  }
  await expect(grid).toBeVisible({ timeout: TAREAS_UI_TIMEOUT_MS });
}

export async function expectTareasProcesosReady(page: Page) {
  await expect(page.locator('[data-testid="tareasProgramadas.procesos.grid"]')).toBeVisible({
    timeout: TAREAS_UI_TIMEOUT_MS,
  });
}

export async function expectTareasMonitoreoReady(page: Page) {
  await expect(page.locator('[data-testid="tareasProgramadas.monitoreo.root"]')).toBeVisible({
    timeout: TAREAS_UI_TIMEOUT_MS,
  });
}

export async function expectTareasHistorialReady(page: Page) {
  await expect(page.locator('[data-testid="tareasProgramadas.ejecuciones.grid"]')).toBeVisible({
    timeout: TAREAS_UI_TIMEOUT_MS,
  });
}

export async function gotoTareasIndexExpectDefiniciones(page: Page) {
  await page.goto('/general/tareas-programadas');
  await expect(page).toHaveURL(/\/general\/tareas-programadas\/definiciones\/?$/);
  const grid = page.locator('[data-testid="tareasProgramadas.definiciones.grid"]');
  if (!(await grid.isVisible().catch(() => false))) {
    await page.goto('/general/tareas-programadas/definiciones');
  }
  await expectTareasDefinicionesReady(page);
}

export type TareasTabSegment = 'procesos' | 'definiciones' | 'ejecuciones' | 'historial';

/** Navegación estable (NavLink a veces actualiza URL sin remontar el outlet en Vite E2E). */
export async function gotoTareasTab(page: Page, segment: TareasTabSegment) {
  await page.goto(`/general/tareas-programadas/${segment}`);
  switch (segment) {
    case 'procesos':
      await expectTareasProcesosReady(page);
      break;
    case 'definiciones':
      await expectTareasDefinicionesReady(page);
      break;
    case 'ejecuciones':
      await expectTareasMonitoreoReady(page);
      break;
    case 'historial':
      await expectTareasHistorialReady(page);
      break;
    default:
      break;
  }
}

export async function openTareasNuevaDefinicion(page: Page) {
  const grid = page.locator('[data-testid="tareasProgramadas.definiciones.grid"]');
  await expect(grid).toBeVisible({ timeout: TAREAS_UI_TIMEOUT_MS });

  const newBtn = page.locator('[data-testid="tareasProgramadas.definiciones.new"]');
  if ((await newBtn.count()) > 0) {
    await newBtn.click();
  } else {
    await grid.locator('.dx-datagrid-toolbar-button').first().click();
  }

  const form = page.locator('[data-testid="tareasProgramadas.definiciones.form"]');
  const navigated =
    (await page
      .waitForURL(/\/definiciones\/nueva$/, { timeout: 5_000 })
      .then(() => form.isVisible())
      .catch(() => false)) === true;

  if (!navigated) {
    await page.goto('/general/tareas-programadas/definiciones/nueva');
  }

  await expect(form).toBeVisible({ timeout: TAREAS_UI_TIMEOUT_MS });
}

/** Checkboxes CC #22 — Playwright role + label (DX 26 no expone `.dx-checkbox-checked` estable en el contenedor testid). */
export async function expectBackupNameParameterCheckboxes(
  page: Page,
  expected: { dateTime: boolean; weekday: boolean; month: boolean },
) {
  const dateTime = page.getByRole('checkbox', { name: /fecha y hora en el nombre/i });
  const weekday = page.getByRole('checkbox', { name: /d[ií]a de la semana/i });
  const month = page.getByRole('checkbox', { name: /^Agregar mes$/i });
  if (expected.dateTime) await expect(dateTime).toBeChecked();
  else await expect(dateTime).not.toBeChecked();
  if (expected.weekday) await expect(weekday).toBeChecked();
  else await expect(weekday).not.toBeChecked();
  if (expected.month) await expect(month).toBeChecked();
  else await expect(month).not.toBeChecked();
}

export const tareasSessionPayload = {
  token: 'test-token',
  user: { id: 1, displayName: 'Admin MVP', login: 'admin.mvp' },
  functionalProfile: 'admin',
  codCliente: null,
  codVendedor: null,
  locale: 'es-AR',
  theme: 'light',
  firstLogin: false,
  inactivityTimeoutMinutes: 10,
  security: { roles: ['Administrador'], accesoTotal: true },
};

const backupProcess = {
  id: 1,
  processCode: 'BACKUP_DATABASE',
  processName: 'Backup de base de datos',
  moduleCode: 'GEN',
  isActive: true,
  supportsManualExecution: true,
  supportsScheduledExecution: true,
  supportsSimulation: false,
  worksByCompany: true,
  selectionStrategyAuto: 'BY_CRITERIA',
  selectionStrategyManual: 'NOT_APPLICABLE',
};

const backupParameters = {
  items: [
    {
      id: 1,
      parameterCode: 'includeDateTimeInName',
      parameterName: 'Incluir fecha y hora en el nombre',
      dataType: 'BOOL',
      uiControlType: 'CHECKBOX',
      isRequired: true,
      isUserEditable: true,
      isMultivalue: false,
      displayOrder: 20,
      defaultValue: false,
      metadataJson: { appliesToModes: ['manual', 'automatic'], valueSource: 'definition' },
    },
    {
      id: 2,
      parameterCode: 'includeWeekdayInName',
      parameterName: 'Incluir día de la semana en el nombre',
      dataType: 'BOOL',
      uiControlType: 'CHECKBOX',
      isRequired: false,
      isUserEditable: true,
      isMultivalue: false,
      displayOrder: 21,
      defaultValue: false,
      metadataJson: { appliesToModes: ['manual', 'automatic'], valueSource: 'definition' },
    },
    {
      id: 3,
      parameterCode: 'includeMonthInName',
      parameterName: 'Incluir mes en el nombre',
      dataType: 'BOOL',
      uiControlType: 'CHECKBOX',
      isRequired: false,
      isUserEditable: true,
      isMultivalue: false,
      displayOrder: 22,
      defaultValue: false,
      metadataJson: { appliesToModes: ['manual', 'automatic'], valueSource: 'definition' },
    },
    {
      id: 4,
      parameterCode: 'backupPolicy',
      parameterName: 'Política de backup',
      dataType: 'ENUM',
      uiControlType: 'SELECT',
      isRequired: false,
      isUserEditable: true,
      isMultivalue: false,
      displayOrder: 30,
      defaultValue: 'overwrite',
      allowedValuesSource: 'overwrite|append',
      metadataJson: { appliesToModes: ['manual', 'automatic'], valueSource: 'definition' },
    },
  ],
};

type MockState = {
  definitions: Array<Record<string, unknown>>;
  executions: Array<Record<string, unknown>>;
  nextDefinitionId: number;
  nextExecutionId: number;
  /** Historial conservado tras DELETE físico de definición (CC #22). */
  definitionsDeleted: Array<Record<string, unknown>>;
  lastRunPayload: Record<string, unknown> | null;
};

const defaultMockState = (): MockState => ({
  definitions: [],
  executions: [],
  nextDefinitionId: 1,
  nextExecutionId: 1,
  definitionsDeleted: [],
  lastRunPayload: null,
});

function parseDefinitionId(url: string): number | null {
  const match = url.match(/\/task-definitions\/(\d+)(?:\/|$|\?)/);
  return match ? Number(match[1]) : null;
}

function findDefinition(state: MockState, id: number): Record<string, unknown> | undefined {
  return state.definitions.find((d) => d.id === id);
}

function envelope<T>(resultado: T) {
  return { error: 0, respuesta: 'ok', resultado };
}

export async function mockTareasProgramadasApi(page: Page, state: MockState = defaultMockState()) {
  await page.route('**/api/v1/**', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(envelope({})),
    });
  });

  await page.route('**/api/v1/auth/login', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(envelope(tareasSessionPayload)),
    });
  });

  await page.route('**/api/v1/auth/me', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(envelope(tareasSessionPayload)),
    });
  });

  await page.route('**/api/v1/config/public', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(
        envelope({
          gridLayoutsEnabled: false,
          pivotsEnabled: false,
          pivotLayoutsEnabled: false,
          excelImportEnabled: false,
          securityAdminEnabled: false,
        }),
      ),
    });
  });

  await page.route('**/api/v1/user/menu', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(envelope([])),
    });
  });

  await page.route('**/api/v1/users/me/preferences', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(
        envelope({ locale: 'es', theme: 'generic.light', openInNewTab: false }),
      ),
    });
  });

  await page.route('**/api/v1/task-processes', async (route: Route) => {
    if (route.request().method() !== 'GET') {
      await route.continue();
      return;
    }
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(envelope({ items: [backupProcess] })),
    });
  });

  await page.route('**/api/v1/task-processes/1/parameters', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(envelope(backupParameters)),
    });
  });

  await page.route('**/api/v1/task-definitions**', async (route: Route) => {
    const url = route.request().url();
    const method = route.request().method();
    const id = parseDefinitionId(url);

    if (method === 'GET' && id !== null && !url.includes('/run')) {
      const item = findDefinition(state, id);
      await route.fulfill({
        status: id && item ? 200 : 404,
        contentType: 'application/json',
        body: JSON.stringify(
          item
            ? envelope({
                ...item,
                parameters: item.parameters ?? [],
              })
            : { error: 4404, respuesta: 'No encontrada', resultado: null },
        ),
      });
      return;
    }

    if (method === 'GET' && id === null) {
      const items = state.definitions.map((d) => ({
        ...d,
        hasExecutionHistory: Boolean(
          (d.hasExecutionHistory as boolean) ||
            state.executions.some((e) => e.definitionId === d.id),
        ),
      }));
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(envelope({ items, total: items.length })),
      });
      return;
    }

    if (method === 'POST' && url.endsWith('/task-definitions')) {
      const body = route.request().postDataJSON() as Record<string, unknown>;
      const newId = state.nextDefinitionId++;
      const now = new Date().toISOString();
      const item = {
        id: newId,
        processId: body.processId,
        taskTitle: body.taskTitle,
        taskDescription: body.taskDescription ?? '',
        isActive: body.isActive ?? true,
        frequencyType: body.frequencyType,
        frequencyInterval: body.frequencyInterval ?? 1,
        frequencyDaysMask: body.frequencyDaysMask ?? null,
        baseDate: body.baseDate,
        baseTime: body.baseTime,
        nextRunAt: now,
        lastRunAt: null,
        lastStatusCode: null,
        hasExecutionHistory: false,
        companyIds: body.companyIds ?? [1],
        parameters: body.parameters ?? [],
        notifyEnabled: body.notifyEnabled ?? false,
        notifyOnError: body.notifyOnError ?? true,
        notifyOnSuccess: body.notifyOnSuccess ?? false,
        notifyEmails: body.notifyEmails ?? [],
      };
      state.definitions.push(item);
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(envelope(item)),
      });
      return;
    }

    if (method === 'PATCH' && id !== null) {
      const body = route.request().postDataJSON() as Record<string, unknown>;
      const idx = state.definitions.findIndex((d) => d.id === id);
      if (idx < 0) {
        await route.fulfill({ status: 404, contentType: 'application/json', body: '{}' });
        return;
      }
      state.definitions[idx] = { ...state.definitions[idx], ...body, id };
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(envelope(state.definitions[idx])),
      });
      return;
    }

    if (method === 'DELETE' && id !== null) {
      const idx = state.definitions.findIndex((d) => d.id === id);
      if (idx < 0) {
        await route.fulfill({
          status: 404,
          contentType: 'application/json',
          body: JSON.stringify({ error: 4404, respuesta: 'No encontrada', resultado: null }),
        });
        return;
      }
      const removed = state.definitions.splice(idx, 1)[0];
      state.definitionsDeleted.push(removed);
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(envelope({ id, deleted: true })),
      });
      return;
    }

    if (method === 'POST' && id !== null && url.includes('/run')) {
      const def = findDefinition(state, id);
      if (!def) {
        await route.fulfill({ status: 404, contentType: 'application/json', body: '{}' });
        return;
      }
      state.lastRunPayload = route.request().postDataJSON() as Record<string, unknown>;
      const executionId = state.nextExecutionId++;
      state.executions.push({
        id: executionId,
        definitionId: id,
        companyId: 1,
        statusCode: 'EN_EJECUCION',
        mode: 'MANUAL',
        isSimulation: false,
        message: 'async mock',
        startedAt: new Date().toISOString(),
        finishedAt: null,
      });
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(
          envelope({
            statusCode: 'EN_EJECUCION',
            executions: [
              {
                id: executionId,
                definitionId: id,
                statusCode: 'EN_EJECUCION',
              },
            ],
          }),
        ),
      });
      return;
    }

    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(envelope({})),
    });
  });

  await page.route('**/api/v1/task-executions**', async (route: Route) => {
    const method = route.request().method();
    if (method !== 'GET') {
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(envelope({})),
      });
      return;
    }

    if (state.executions.length === 0 && state.definitions.length > 0) {
      const def = state.definitions[0];
      state.executions.push({
        id: state.nextExecutionId++,
        definitionId: def.id,
        companyId: 1,
        statusCode: 'EXITOSA',
        mode: 'MANUAL',
        isSimulation: false,
        message: 'Backup E2E mock',
        startedAt: new Date().toISOString(),
        finishedAt: new Date().toISOString(),
      });
    }

    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify(
        envelope({
          items: state.executions,
          total: state.executions.length,
          page: 1,
          pageSize: 25,
          totalPages: 1,
        }),
      ),
    });
  });
}

export async function loginTareasAdmin(page: Page) {
  await page.goto('/login');
  await page.locator('input[name="codigo"]').fill('admin.mvp');
  await page.locator('input[name="password"]').fill('secret');
  await page.getByTestId('login-submit').click();
  await page.waitForURL(/\/dashboard$/);
}

export async function pickDxSelectOption(page: Page, testId: string, optionText: string) {
  const root = page.getByTestId(testId);
  await root.click();
  const overlay = page.locator('.dx-dropdowneditor-overlay').last();
  await overlay.locator('.dx-list-item').filter({ hasText: optionText }).click();
}

const backupNameParameterCheckboxLabels: Record<string, RegExp> = {
  includeDateTimeInName: /fecha y hora en el nombre/i,
  includeWeekdayInName: /d[ií]a de la semana/i,
  includeMonthInName: /^Agregar mes$/i,
};

export async function clickDxCheckbox(page: Page, testId: string) {
  const code = testId.split('.').pop() ?? '';
  const pattern = backupNameParameterCheckboxLabels[code];
  if (pattern) {
    await page.getByRole('checkbox', { name: pattern }).click();
    return;
  }
  const root = page.getByTestId(testId);
  await root.locator('.dx-checkbox').click();
}

export function createEmptyTareasMockState(): MockState {
  return defaultMockState();
}
