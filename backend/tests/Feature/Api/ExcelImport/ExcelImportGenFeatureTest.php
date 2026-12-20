<?php

namespace Tests\Feature\Api\ExcelImport;

use Laravel\Sanctum\Sanctum;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Support\ExcelImportFeatureTestCase;

final class ExcelImportGenFeatureTest extends ExcelImportFeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--path' => 'database/migrations/2026_12_03_120000_create_pq_excel_gen_batch_tables.php']);
    }

    public function testGenTemplatePedidoIndividualReturnsHostSpreadsheet(): void
    {
        Sanctum::actingAs($this->supervisorUser());

        $response = $this->get(
            '/api/v1/excel-import/processes/PEDIDO_INDIVIDUAL/template',
            array_merge($this->tenantHeaders(), ['Accept-Language' => 'es']),
        );

        $response->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $response->headers->get('content-type'),
        );

        $tmp = tempnam(sys_get_temp_dir(), 'gen_tpl');
        file_put_contents($tmp, $response->getContent());
        $sheet = IOFactory::load($tmp)->getActiveSheet();
        @unlink($tmp);

        $this->assertNotSame('', trim((string) $sheet->getCell('A1')->getValue()));
    }

    public function testGenBatchesRequiresAuth(): void
    {
        $this->postJson('/api/v1/excel-import/batches', [], $this->tenantHeaders())
            ->assertUnauthorized();
    }

    public function testGenBatchesUploadReturnsEnvelope(): void
    {
        Sanctum::actingAs($this->supervisorUser());

        $file = $this->buildExcelImportUploadedFile(
            ['codigo cliente', 'codigo de articulo', 'cantidad'],
            [['CLIMVP001', 'ART-HP-001', 1]],
            'pedido_individual_gen.xlsx',
            'Hoja1',
        );

        $response = $this->post('/api/v1/excel-import/batches', [
            'file' => $file,
            'processCode' => 'PEDIDO_INDIVIDUAL',
            'sheetName' => 'Hoja1',
        ], array_merge($this->tenantHeaders(), ['Accept' => 'application/json']));

        $response->assertCreated();
        $response->assertJsonPath('error', 0);
        $response->assertJsonStructure([
            'resultado' => ['batchId', 'status', 'processCode'],
        ]);
    }
}