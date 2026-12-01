<?php

declare(strict_types=1);

namespace Tests\Unit\Support\PedidosWeb;

use App\Support\PedidosWeb\BusinessAccessAuditScanner;
use Tests\TestCase;

final class BusinessAccessAuditScannerTest extends TestCase
{
    public function testItClassifiesDirectDomainAccessForReview(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $stockFindings = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/StockConsultaService.php'
                && $finding['status'] === 'review',
        );

        self::assertNotEmpty($stockFindings);
    }

    public function testItRecognizesExistingStoredProcedureAdapters(): void
    {
        $findings = app(BusinessAccessAuditScanner::class)->scan(app_path());

        $storedProcedureFindings = array_filter(
            $findings,
            static fn (array $finding): bool => $finding['path'] === 'Services/PedidosWeb/Integracion/Transacciones/Repositories/TransaccionSpRepository.php'
                && $finding['status'] === 'spAdapter',
        );

        self::assertNotEmpty($storedProcedureFindings);
    }
}
