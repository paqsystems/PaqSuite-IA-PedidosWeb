import type { Page } from '@playwright/test';

/** `ProcessDataGrid` del SDK (GEN-11) — test id fijo desde react-core ≥ oleada ProcessDataGrid unificado. */
export const processDataGridTestId = 'processDataGrid';

export function mainProcessDataGrid(page: Page) {
  return page.getByTestId(processDataGridTestId).first();
}