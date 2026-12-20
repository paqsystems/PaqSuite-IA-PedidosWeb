<?php

namespace App\Services\ExcelImport;

use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportBinaryExporter;
use PaqSuite\LaravelCore\ExcelImport\Dto\ExcelImportProcess;
/**
 * Plantilla host (PhpSpreadsheet + i18n); errores/planillas mínimas GEN con parche compat Excel.
 */
final class PedidosWebExcelImportBinaryExporter implements ExcelImportBinaryExporter
{
    public function __construct(
        private readonly ExcelTemplateService $templateService,
        private readonly ExcelColumnI18nResolver $columnI18nResolver,
        private readonly ExcelCompatibleXlsxBinaryExporter $compatibleExporter,
    ) {
    }

    public function template(ExcelImportProcess $process, ?array $descriptor = null): string
    {
        $proceso = $this->templateService->findActiveProceso($process->processCode);
        $locale = $this->columnI18nResolver->resolveLocaleFromRequest(
            request()->header('Accept-Language'),
            request()->query('locale'),
        );
        $spreadsheet = $this->templateService->generateSpreadsheet($proceso, $locale);
        $binary = $this->templateService->writeSpreadsheetToString($spreadsheet);

        return $this->compatibleExporter->wrapCompatible($binary);
    }

    public function errors(array $errors): string
    {
        return $this->compatibleExporter->errors($errors);
    }

    public function workbookFromRows(array $rows, string $sheetName = 'Hoja1'): string
    {
        return $this->compatibleExporter->workbookFromRows($rows, $sheetName);
    }
}