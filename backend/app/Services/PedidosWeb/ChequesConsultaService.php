<?php

namespace App\Services\PedidosWeb;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpChequesConsultaRepository;
use App\Services\Visibility\PedidosWebVisibilityGuard;
use App\Support\ConsultaPaginacion;
use Illuminate\Support\Facades\Schema;

/**
 * Consulta de cheques — join a clientes y columnas ERP/legacy.
 *
 * @see docs/02-producto/PedidosWeb/consulta-cheques.md
 */
final class ChequesConsultaService
{
    public function __construct(
        private readonly PedidosWebVisibilityGuard $visibilityGuard,
        private readonly PedidosWebSpChequesConsultaRepository $chequesConsultaRepository,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function listar(User $user, array $filters): array
    {
        if (! Schema::hasTable('pq_pedidosweb_cheques')) {
            return $this->emptyResult($filters);
        }

        $page = ConsultaPaginacion::resolvePage($filters['page'] ?? null);
        $pageSize = ConsultaPaginacion::resolvePageSize($filters['page_size'] ?? null);
        $codCliente = $this->resolveCodCliente($user, $filters);

        $pageData = $this->chequesConsultaRepository->listPaginated(
            (int) $user->id,
            $codCliente,
            $page,
            $pageSize,
        );

        return [
            'items' => $pageData['items'],
            'page' => $pageData['page'],
            'page_size' => $pageData['page_size'],
            'total' => $pageData['total'],
            'total_pages' => $pageData['total_pages'],
            'metadata' => $pageData['metadata'],
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function resolveCodCliente(User $user, array $filters): ?string
    {
        $codCliente = filled($filters['cod_cliente'] ?? null)
            ? trim((string) $filters['cod_cliente'])
            : null;

        if ($codCliente !== null) {
            $this->visibilityGuard->ensureCodClienteVisible($user, $codCliente);

            return $codCliente;
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function emptyResult(array $filters): array
    {
        $page = ConsultaPaginacion::resolvePage($filters['page'] ?? null);
        $pageSize = ConsultaPaginacion::resolvePageSize($filters['page_size'] ?? null);

        return [
            'items' => [],
            'page' => $page,
            'page_size' => $pageSize,
            'total' => 0,
            'total_pages' => 0,
            'metadata' => ['fecha_proceso' => null],
        ];
    }
}