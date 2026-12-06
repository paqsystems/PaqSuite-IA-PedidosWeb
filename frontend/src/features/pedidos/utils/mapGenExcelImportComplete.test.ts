import { describe, expect, it } from 'vitest';
import type { ExcelImportCompletePayload } from '@paqsuite/react-core';
import { extractValidRowsFromGenExcelComplete } from './mapGenExcelImportComplete';

describe('extractValidRowsFromGenExcelComplete', () => {
  it('returns rows when status is done with data.rows', () => {
    const payload: ExcelImportCompletePayload = {
      batchId: 'batch-1',
      processCode: 'PEDIDO_INDIVIDUAL',
      status: 'done',
      mode: 'sync',
      totalRows: 1,
      processedRows: 1,
      failedRows: 0,
      data: {
        rows: [{ cod_articulo: 'ART-001', cantidad: 2 }],
      },
    };

    expect(extractValidRowsFromGenExcelComplete(payload)).toEqual([
      { cod_articulo: 'ART-001', cantidad: 2 },
    ]);
  });

  it('returns empty array for validated status', () => {
    const payload: ExcelImportCompletePayload = {
      batchId: 'batch-1',
      processCode: 'PEDIDO_INDIVIDUAL',
      status: 'validated',
      mode: 'sync',
      totalRows: 1,
      processedRows: 0,
      failedRows: 0,
      data: null,
    };

    expect(extractValidRowsFromGenExcelComplete(payload)).toEqual([]);
  });
});