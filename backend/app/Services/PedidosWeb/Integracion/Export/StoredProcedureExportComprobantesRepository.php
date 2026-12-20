<?php

namespace App\Services\PedidosWeb\Integracion\Export;

use App\Repositories\Sp\PedidosWebSpIntegracionExportComprobantesRepository;
use App\Services\PedidosWeb\Integracion\Export\Dto\ExportComprobantesPage;

/**
 * Fachada de compatibilidad — export comprobantes vía {@see PedidosWebSpIntegracionExportComprobantesRepository}.
 */
final class StoredProcedureExportComprobantesRepository implements ExportComprobantesRepositoryInterface
{
    private readonly PedidosWebSpIntegracionExportComprobantesRepository $inner;

    public function __construct(?PedidosWebSpIntegracionExportComprobantesRepository $inner = null)
    {
        $this->inner = $inner ?? app(PedidosWebSpIntegracionExportComprobantesRepository::class);
    }

    public function list(ExportComprobantesQuery $query): ExportComprobantesPage
    {
        return $this->inner->list($query);
    }
}