import type { ExcelImportCompletePayload } from '@paqsuite/react-core';
import type { ExcelImportRowPayload } from './mapExcelImportToCarga';

export function extractValidRowsFromGenExcelComplete(
  payload: ExcelImportCompletePayload,
): ExcelImportRowPayload[] {
  if (payload.status !== 'done' && payload.status !== 'partial') {
    return [];
  }

  const data = payload.data;
  if (data === null || typeof data !== 'object') {
    return [];
  }

  const rows = (data as { rows?: unknown }).rows;
  if (!Array.isArray(rows)) {
    return [];
  }

  return rows.filter((row): row is ExcelImportRowPayload => typeof row === 'object' && row !== null);
}