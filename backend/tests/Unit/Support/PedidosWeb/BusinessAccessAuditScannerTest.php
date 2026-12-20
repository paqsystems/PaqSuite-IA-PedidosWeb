<?php

declare(strict_types=1);

namespace Tests\Unit\Support\PedidosWeb;

use App\Support\PedidosWeb\BusinessAccessAuditScanner;
use Tests\TestCase;

final class BusinessAccessAuditScannerTest extends TestCase
{
    public function testConsultaListadoServiceNoLongerUsesDirectQueryBuilder(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/ConsultaListadoService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testIntegracionMaestroSpRepositoryHasNoReviewFindings(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Repositories/Sp/PedidosWebSpIntegracionMaestroRepository.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testMaestroSpRepositoryFacadeHasNoDirectSqlAccess(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/Integracion/Maestros/Repositories/MaestroSpRepository.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testTransaccionSpRepositoryFacadeHasNoDirectSqlAccess(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/Integracion/Transacciones/Repositories/TransaccionSpRepository.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testExportComprobantesRepositoryFacadeHasNoDirectSqlAccess(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/Integracion/Export/StoredProcedureExportComprobantesRepository.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testLogIntegracionServiceNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/LogIntegracionService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testDeudaConsultaServiceNoLongerUsesDirectQueryBuilder(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/DeudaConsultaService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testChequesConsultaServiceNoLongerUsesDirectQueryBuilder(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/ChequesConsultaService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testHistorialVentasConsultaServiceNoLongerUsesDirectQueryBuilder(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/HistorialVentasConsultaService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testStockConsultaServiceNoLongerUsesDirectQueryBuilder(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/StockConsultaService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testDetallePedidosConsultaServiceNoLongerUsesDirectQueryBuilder(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/DetallePedidosConsultaService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testComprobanteGrabacionValidatorNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/ComprobanteGrabacionValidator.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testCabeceraInicialServiceNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/CabeceraInicialService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testArticuloRepositoryNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Repositories/PedidosWeb/ArticuloRepository.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testArticuloCargaLookupServiceNoLongerUsesDbSelect(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/ArticuloCargaLookupService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testClienteRepositoryNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Repositories/PedidosWeb/ClienteRepository.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testCargaAsistenteClienteToolNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/CargaAsistente/Tools/CargaAsistenteClienteTool.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testCargaAsistenteCabeceraToolNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/CargaAsistente/Tools/CargaAsistenteCabeceraTool.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testVisibilityDataServiceNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/Visibility/VisibilityDataService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testDashboardOperativoServiceNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/DashboardOperativoService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testPedidoServiceNoLongerQueriesPedidoCabeceraTableDirectly(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/PedidoService.php'
                && $finding['status'] === 'review'
                && str_contains($finding['code'], 'PqPedidoswebPedidoCabecera'),
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testPedidosWebParameterServiceNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/PedidosWebParameterService.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testPedidoIndividualGenExcelImportHandlerNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/ExcelImport/Gen/PedidoIndividualGenExcelImportHandler.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }

    public function testPedidosWebExcelImportValidationOrchestratorNoLongerUsesEloquentQuery(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $directAccess = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/ExcelImport/Gen/PedidosWebExcelImportValidationOrchestrator.php'
                && $finding['status'] === 'review',
        );

        self::assertSame([], array_values($directAccess));
    }
}
