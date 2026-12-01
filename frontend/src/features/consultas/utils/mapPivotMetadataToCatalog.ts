import type { PivotConsultaCatalogDto, PivotCampoCatalogDto } from '@paqsuite/react-core';
import type { PivotCampoMetadata, PivotMetadataResult } from '../../../shared/types/pivotMetadata';

const summaryTypes = new Set<NonNullable<PivotCampoCatalogDto['summaryType']>>([
  'sum',
  'avg',
  'min',
  'max',
  'count',
]);

function resolveDataType(tipoDato: string): PivotCampoCatalogDto['dataType'] {
  const normalized = tipoDato.trim().toLowerCase();

  if (['number', 'numeric', 'decimal', 'integer', 'int', 'float', 'currency'].includes(normalized)) {
    return 'number';
  }

  if (normalized === 'date') {
    return 'date';
  }

  if (['datetime', 'datetime2', 'timestamp'].includes(normalized)) {
    return 'datetime';
  }

  if (['boolean', 'bool'].includes(normalized)) {
    return 'boolean';
  }

  return 'string';
}

function resolveSummaryType(campo: PivotCampoMetadata): PivotCampoCatalogDto['summaryType'] {
  const normalized = String(campo.agregacionDefault ?? '').trim().toLowerCase();
  const resolved = normalized === 'average' ? 'avg' : normalized;

  return summaryTypes.has(resolved as NonNullable<PivotCampoCatalogDto['summaryType']>)
    ? (resolved as NonNullable<PivotCampoCatalogDto['summaryType']>)
    : undefined;
}

function resolveAllowedSummaryTypes(
  campo: PivotCampoMetadata,
): NonNullable<PivotCampoCatalogDto['allowedSummaryTypes']> | undefined {
  const values = (campo.agregacionesPermitidas ?? [])
    .map((value) => (value.trim().toLowerCase() === 'average' ? 'avg' : value.trim().toLowerCase()))
    .filter((value): value is NonNullable<PivotCampoCatalogDto['summaryType']> =>
      summaryTypes.has(value as NonNullable<PivotCampoCatalogDto['summaryType']>),
    );

  return values.length > 0 ? Array.from(new Set(values)) : undefined;
}

function resolveArea(campo: PivotCampoMetadata): PivotCampoCatalogDto['area'] {
  const role = campo.rolCampo.trim().toLowerCase();

  if (['fila', 'row', 'rows'].includes(role)) {
    return 'row';
  }

  if (['columna', 'column', 'columns'].includes(role)) {
    return 'column';
  }

  if (['valor', 'valores', 'data', 'dato', 'metrica', 'métrica'].includes(role)) {
    return 'data';
  }

  if (['filtro', 'filter', 'filtros'].includes(role)) {
    return 'filter';
  }

  return undefined;
}

function mapCampo(campo: PivotCampoMetadata): PivotCampoCatalogDto {
  return {
    dataField: campo.dataField,
    dataType: resolveDataType(campo.tipoDato),
    nombreVisible: campo.caption,
    summaryType: resolveSummaryType(campo),
    allowedSummaryTypes: resolveAllowedSummaryTypes(campo),
    area: resolveArea(campo),
  };
}

export function mapPivotMetadataToCatalog(
  metadata: PivotMetadataResult,
  proceso?: string,
): PivotConsultaCatalogDto {
  const mostrarGrillaYPivot = metadata.configuracionGeneral.mostrarGrillaYPivot === true;
  const soloPivot = metadata.configuracionGeneral.soloPivot === true;

  return {
    consultaId: metadata.consultaId,
    proceso,
    mostrarGrillaYPivot,
    soloPivot,
    campos: metadata.campos.map(mapCampo),
  };
}
