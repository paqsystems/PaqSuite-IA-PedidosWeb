<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\PedidosWeb\BusinessAccessAuditScanner;
use Illuminate\Console\Command;

final class AuditPedidosWebBusinessAccessCommand extends Command
{
    protected $signature = 'pedidosweb:audit-business-access
                            {--strict : Falla si existe algún acceso que requiera revisión}
                            {--json : Imprime el inventario como JSON}';

    protected $description = 'Audita accesos de negocio directos y adapters SP de PedidosWeb';

    public function handle(BusinessAccessAuditScanner $scanner): int
    {
        $summary = $scanner->summarize(
            $scanner->scan(app_path()),
        );

        if ($this->option('json')) {
            $this->line((string) json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        } else {
            $this->table(
                ['Métrica', 'Cantidad'],
                [
                    ['Total hallazgos', $summary['total']],
                    ['Requieren revisión', $summary['review']],
                    ['Infraestructura permitida / adapter SP', $summary['allowed']],
                ],
            );

            foreach ($summary['findings'] as $finding) {
                $this->line(sprintf(
                    '%s:%d [%s] %s — %s',
                    $finding['path'],
                    $finding['line'],
                    $finding['status'],
                    $finding['kind'],
                    $finding['code'],
                ));
            }
        }

        if ($this->option('strict') && $summary['review'] > 0) {
            $this->error('La auditoría detectó accesos de negocio pendientes de migración.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
