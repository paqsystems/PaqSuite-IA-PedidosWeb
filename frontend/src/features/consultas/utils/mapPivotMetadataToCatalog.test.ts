import { describe, expect, it } from 'vitest';
import { mapPivotMetadataToCatalog } from './mapPivotMetadataToCatalog';
import type { PivotMetadataResult } from '../../../shared/types/pivotMetadata';

function buildMetadata(): PivotMetadataResult {
  return {
    consultaId: 'CONSULTA_CHEQUES',
    versionDefinicion: 3,
    pivotHabilitado: true,
    admiteDrilldown: true,
    configuracionGeneral: {
      mostrarGrillaYPivot: true,
      soloPivot: false,
    },
    pivotBase: {},
    campos: [
      {
        campoId: 'cliente',
        dataField: 'nombreCliente',
        caption: 'Cliente',
        tipoDato: 'string',
        rolCampo: 'fila',
        rolesPermitidos: ['fila'],
      },
      {
        campoId: 'importe',
        dataField: 'importe',
        caption: 'Importe',
        tipoDato: 'decimal',
        rolCampo: 'valor',
        rolesPermitidos: ['valor'],
        agregacionDefault: 'sum',
        agregacionesPermitidas: ['sum', 'average'],
      },
    ],
    filtrosGenerales: [],
    restricciones: {
      maximoFilas: 100,
      maximoColumnas: 20,
      maximoMetricas: 5,
      maximoRegistrosBase: 500,
      bloquearSiExcedeVolumen: true,
      requiereFiltroPrevio: false,
    },
    exportacion: {},
    persistencia: {},
  };
}

describe('mapPivotMetadataToCatalog', () => {
  it('maps domain metadata to the SDK catalog without changing its identity', () => {
    const catalog = mapPivotMetadataToCatalog(buildMetadata(), 'pw_cheques');

    expect(catalog).toMatchObject({
      consultaId: 'CONSULTA_CHEQUES',
      proceso: 'pw_cheques',
      mostrarGrillaYPivot: true,
      soloPivot: false,
    });
    expect(catalog.campos).toEqual([
      {
        dataField: 'nombreCliente',
        dataType: 'string',
        nombreVisible: 'Cliente',
        summaryType: undefined,
        allowedSummaryTypes: undefined,
        area: 'row',
      },
      {
        dataField: 'importe',
        dataType: 'number',
        nombreVisible: 'Importe',
        summaryType: 'sum',
        allowedSummaryTypes: ['sum', 'avg'],
        area: 'data',
      },
    ]);
  });
});
