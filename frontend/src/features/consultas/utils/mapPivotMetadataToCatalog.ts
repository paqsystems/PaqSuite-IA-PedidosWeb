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

  if (['valor', 'valores', 'data', 'dato', 'metrica', 'métrica', 'metric'].includes(role)) {
    return 'data';
  }

  if (['filtro', 'filter', 'filtros'].includes(role)) {
    return 'filter';
  }

  /** Catálogo host (CC PQ #4): `dimension` / `metrica` — el layout inicial viene de `pivotBase`. */
  if (['dimension', 'dimensiones'].includes(role)) {
    return undefined;
  }

  return undefined;
}

function resolveMetadataDataField(ref: string, metadataCampos: PivotCampoMetadata[]): string | null {
  const byId = metadataCampos.find((campo) => campo.campoId === ref);
  if (byId) {
    return byId.dataField;
  }

  const byField = metadataCampos.find((campo) => campo.dataField === ref);
  if (byField) {
    return byField.dataField;
  }

  return ref.trim() !== '' ? ref : null;
}

/**
 * Aplica `pivot_base_json` al catálogo SDK (filas/columnas/valores).
 * Sin esto, campos `dimension` quedan sin `area` y el PivotGrid DX arranca vacío.
 */
export function applyPivotBaseToCatalog(
  campos: PivotCampoCatalogDto[],
  pivotBase: Record<string, unknown>,
  metadataCampos: PivotCampoMetadata[],
): PivotCampoCatalogDto[] {
  if (campos.length === 0 || Object.keys(pivotBase).length === 0) {
    return campos;
  }

  const next = campos.map((campo) => ({ ...campo }));

  const patchField = (dataField: string, changes: Partial<PivotCampoCatalogDto>) => {
    const index = next.findIndex((campo) => campo.dataField === dataField);
    if (index >= 0) {
      next[index] = { ...next[index], ...changes };
    }
  };

  const assignAreaList = (refs: unknown, area: NonNullable<PivotCampoCatalogDto['area']>) => {
    if (!Array.isArray(refs)) {
      return;
    }

    refs.forEach((ref) => {
      const dataField = resolveMetadataDataField(String(ref), metadataCampos);
      if (dataField) {
        patchField(dataField, { area });
      }
    });
  };

  assignAreaList(pivotBase.filas, 'row');
  assignAreaList(pivotBase.columnas, 'column');
  assignAreaList(pivotBase.filtrosInternos, 'filter');

  const valores = pivotBase.valores;
  if (Array.isArray(valores)) {
    valores.forEach((valor) => {
      const typed = valor as { campoId?: string; agregacion?: string };
      const ref = String(typed.campoId ?? '');
      const meta =
        metadataCampos.find((campo) => campo.campoId === ref || campo.dataField === ref) ?? null;
      const dataField = meta?.dataField ?? (ref || null);
      if (!dataField) {
        return;
      }

      const summaryType = meta
        ? resolveSummaryType({
            ...meta,
            agregacionDefault: typed.agregacion ?? meta.agregacionDefault,
          })
        : typed.agregacion
          ? resolveSummaryType({
              campoId: ref,
              dataField,
              caption: dataField,
              tipoDato: 'number',
              rolCampo: 'metrica',
              rolesPermitidos: [],
              agregacionDefault: typed.agregacion,
            })
          : 'sum';

      patchField(dataField, {
        area: 'data',
        summaryType: summaryType ?? 'sum',
      });
    });
  }

  return next;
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

  const campos = applyPivotBaseToCatalog(
    metadata.campos.map(mapCampo),
    metadata.pivotBase ?? {},
    metadata.campos,
  );

  return {
    consultaId: metadata.consultaId,
    proceso,
    mostrarGrillaYPivot,
    soloPivot,
    campos,
  };
}
