<?php

namespace App\Services\ExcelImport\Gen;

use App\Models\PqExcelProceso;
use App\Models\PqExcelProcesoCampo;
use App\Services\ExcelImport\Dto\ExcelRowError;
use App\Services\ExcelImport\ExcelColumnI18nResolver;
use App\Services\ExcelImport\ExcelImportNormalizer;
use App\Services\ExcelImport\ExcelImportParserService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Normalización estructural de filas GEN (paridad con ExcelImportParserService host).
 */
final class PedidosWebGenExcelStructuralRowService
{
    public function __construct(
        private readonly ExcelColumnI18nResolver $columnI18nResolver,
        private readonly ExcelImportNormalizer $normalizer,
    ) {
    }

    /**
     * @param array<string, mixed> $rowByHeader claves = encabezados del workbook
     * @return array{normalized: array<string, mixed>, errors: list<ExcelRowError>}
     */
    public function normalize(PqExcelProceso $proceso, array $rowByHeader): array
    {
        $campos = $proceso->campos()
            ->where('activo', true)
            ->orderBy('orden_campo')
            ->get();

        $headerMap = $this->headerMapFromRowKeys(array_keys($rowByHeader));
        $columnIndexByCampo = $this->columnI18nResolver->buildColumnIndexMap(
            (string) $proceso->codigo_proceso,
            $headerMap,
            $campos,
        );

        $mantenerEspacios = (bool) $proceso->mantener_espacios_en_blanco_default;
        $mantenerCaracteres = (bool) $proceso->mantener_caracteres_especiales_default;

        $rawByInterno = [];
        foreach ($columnIndexByCampo as $interno => $colIndex) {
            $header = $this->resolveHeaderForColumn($rowByHeader, $proceso, $campos, (string) $interno);
            if ($header !== null) {
                $rawByInterno[$interno] = $rowByHeader[$header] ?? null;
            }
        }

        $errores = [];
        $normalized = [];
        foreach ($campos as $campo) {
            $interno = (string) $campo->nombre_campo_interno;
            $raw = $rawByInterno[$interno] ?? null;
            $cell = $this->normalizer->normalizeCellValue($raw, $mantenerEspacios, $mantenerCaracteres);
            $normalized[$interno] = $this->castValue($cell['value'], $campo, $errores);
        }

        return ['normalized' => $normalized, 'errors' => $errores];
    }

    /**
     * @param array<string, mixed> $rowByHeader
     */
    private function resolveHeaderForColumn(
        array $rowByHeader,
        PqExcelProceso $proceso,
        Collection $campos,
        string $interno,
    ): ?string {
        $campo = $campos->firstWhere('nombre_campo_interno', $interno);
        if ($campo === null) {
            return null;
        }

        foreach ($this->columnI18nResolver->allHeaderVariants((string) $proceso->codigo_proceso, $campo) as $variant) {
            if (array_key_exists($variant, $rowByHeader)) {
                return $variant;
            }
        }

        return null;
    }

    /**
     * @param list<string> $headers
     * @return array<string, int>
     */
    private function headerMapFromRowKeys(array $headers): array
    {
        $map = [];
        foreach ($headers as $index => $header) {
            $label = trim((string) $header);
            if ($label === '') {
                continue;
            }
            if (isset($map[$label])) {
                return ['__DUPLICATE__' => 0];
            }
            $map[$label] = $index + 1;
        }

        return $map;
    }

    /**
     * @param list<ExcelRowError> $errores
     */
    private function castValue(mixed $value, PqExcelProcesoCampo $campo, array &$errores): mixed
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            if ($campo->es_columna_obligatoria_estructural) {
                $errores[] = new ExcelRowError(
                    'formato',
                    sprintf('%s: valor requerido', $campo->nombre_columna_excel),
                    null,
                    $campo->nombre_campo_interno,
                    $campo->nombre_columna_excel,
                );
            }

            return null;
        }

        return match ($campo->tipo_dato) {
            'texto', 'codigo' => $this->castTexto($value, $campo, $errores),
            'entero' => $this->castEntero($value, $campo, $errores),
            'decimal' => $this->castDecimal($value, $campo, $errores),
            'fecha' => $this->castFecha($value, $campo, $errores),
            'booleano' => $this->castBooleano($value, $campo, $errores),
            default => $value,
        };
    }

    /** @param list<ExcelRowError> $errores */
    private function castTexto(mixed $value, PqExcelProcesoCampo $campo, array &$errores): ?string
    {
        $text = is_string($value) ? $value : (string) $value;
        if ($campo->largo_maximo !== null && mb_strlen($text) > (int) $campo->largo_maximo) {
            $errores[] = new ExcelRowError(
                'formato',
                sprintf('%s: largo maximo excedido', $campo->nombre_columna_excel),
                null,
                $campo->nombre_campo_interno,
                $campo->nombre_columna_excel,
            );
        }

        return $text;
    }

    /** @param list<ExcelRowError> $errores */
    private function castEntero(mixed $value, PqExcelProcesoCampo $campo, array &$errores): ?int
    {
        if (is_numeric($value) && (int) $value == $value) {
            return (int) $value;
        }

        $errores[] = new ExcelRowError(
            'formato',
            sprintf('%s: valor entero invalido', $campo->nombre_columna_excel),
            null,
            $campo->nombre_campo_interno,
            $campo->nombre_columna_excel,
        );

        return null;
    }

    /** @param list<ExcelRowError> $errores */
    private function castDecimal(mixed $value, PqExcelProcesoCampo $campo, array &$errores): ?float
    {
        if (! is_numeric($value)) {
            $errores[] = new ExcelRowError(
                'formato',
                sprintf('%s: valor decimal invalido', $campo->nombre_columna_excel),
                null,
                $campo->nombre_campo_interno,
                $campo->nombre_columna_excel,
            );

            return null;
        }

        return (float) $value;
    }

    /** @param list<ExcelRowError> $errores */
    private function castFecha(mixed $value, PqExcelProcesoCampo $campo, array &$errores): ?string
    {
        try {
            if (is_numeric($value)) {
                $date = ExcelDate::excelToDateTimeObject((float) $value);

                return Carbon::instance($date)->format('Y-m-d');
            }

            return Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            $errores[] = new ExcelRowError(
                'formato',
                sprintf('%s: fecha invalida', $campo->nombre_columna_excel),
                null,
                $campo->nombre_campo_interno,
                $campo->nombre_columna_excel,
            );

            return null;
        }
    }

    /** @param list<ExcelRowError> $errores */
    private function castBooleano(mixed $value, PqExcelProcesoCampo $campo, array &$errores): ?string
    {
        $text = is_string($value) ? strtoupper(trim($value)) : (string) $value;
        $valid = ['0', '1', 'N', 'S', 'VERDADERO', 'FALSO'];
        if (! in_array($text, $valid, true)) {
            $errores[] = new ExcelRowError(
                'formato',
                sprintf('%s: valor booleano invalido', $campo->nombre_columna_excel),
                null,
                $campo->nombre_campo_interno,
                $campo->nombre_columna_excel,
            );
        }

        return $text;
    }
}