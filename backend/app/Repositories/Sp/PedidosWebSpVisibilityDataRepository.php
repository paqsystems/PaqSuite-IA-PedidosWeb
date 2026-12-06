<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Exceptions\AuthFlowException;
use App\Models\PqPedidoswebClienteContacto;
use App\Models\PqPedidoswebPedidoCabecera;
use App\Models\User;
use App\Services\Visibility\VisibleClientPayloadMapper;
use App\Services\Visibility\VisibleClientsResolver;
use App\Support\SqlSchemaPresence;
use App\Support\VisibilityErrorCodes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class PedidosWebSpVisibilityDataRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
        private readonly VisibleClientsResolver $visibleClientsResolver,
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listVisibleClients(User $user): array
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            return $this->listVisibleClientsViaResolver($user);
        }

        $userId = (int) $user->id;
        $rows = $this->spCaller->call('pq_sp_pedidosweb_visible_clientes_detail_list', [
            'user_id' => $userId,
        ]);

        $contactosByClient = $this->contactosGroupedForUserSqlSrv($userId);

        return array_values(array_map(
            function (object $row) use ($contactosByClient): array {
                $codClient = trim((string) ($row->cod_client ?? ''));

                return VisibleClientPayloadMapper::mapCliente(
                    $row,
                    $contactosByClient[$codClient] ?? [],
                );
            },
            $rows,
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public function findVisibleClient(User $user, string $codCliente): array
    {
        $normalized = trim($codCliente);

        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            return $this->findVisibleClientViaResolver($user, $normalized);
        }

        $userId = (int) $user->id;
        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_visible_cliente_get', [
            'user_id' => $userId,
            'cod_client' => $normalized,
        ]);

        if ($row === null) {
            $this->throwNotFound();
        }

        $contactos = $this->mapContactoRows(
            $this->spCaller->call('pq_sp_pedidosweb_visible_contactos_list', [
                'user_id' => $userId,
                'cod_client' => $normalized,
            ])
        );

        return VisibleClientPayloadMapper::mapCliente($row, $contactos);
    }

    /**
     * @return array<string, mixed>
     */
    public function findVisibleComprobante(User $user, string $comprobanteId): array
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            return $this->findVisibleComprobanteViaResolver($user, $comprobanteId);
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_visible_comprobante_get', [
            'user_id' => (int) $user->id,
            'cod_pedido' => trim($comprobanteId),
        ]);

        if ($row === null) {
            $this->throwNotFound();
        }

        return $this->mapComprobanteRow($row);
    }

    /**
     * @return array<string, mixed>
     */
    public function buildDashboardResumen(User $user): array
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            return $this->buildDashboardResumenViaResolver($user);
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_visibility_dashboard_resumen_get', [
            'user_id' => (int) $user->id,
        ]);

        if ($row === null) {
            return $this->emptyDashboardResumen();
        }

        return [
            'visibleClientsCount' => (int) ($row->visible_clients_count ?? 0),
            'activeQuotesCount' => (int) ($row->active_quotes_count ?? 0),
            'enteredOrdersCount' => (int) ($row->entered_orders_count ?? 0),
            'pendingOrdersCount' => (int) ($row->pending_orders_count ?? 0),
            'activeQuotesTotal' => (float) ($row->active_quotes_total ?? 0),
            'enteredOrdersTotal' => (float) ($row->entered_orders_total ?? 0),
            'pendingOrdersTotal' => (float) ($row->pending_orders_total ?? 0),
        ];
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function contactosGroupedForUserSqlSrv(int $userId): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_clientescontactos')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_visible_contactos_list', [
            'user_id' => $userId,
        ]);

        $grouped = [];
        foreach ($rows as $row) {
            $key = trim((string) ($row->cod_client ?? ''));
            if ($key === '') {
                continue;
            }
            $grouped[$key][] = VisibleClientPayloadMapper::mapContacto($row);
        }

        return $grouped;
    }

    /**
     * @param  list<object>  $rows
     * @return array<int, array<string, mixed>>
     */
    private function mapContactoRows(array $rows): array
    {
        $mapped = [];
        foreach ($rows as $row) {
            $mapped[] = VisibleClientPayloadMapper::mapContacto($row);
        }

        return $mapped;
    }

    /**
     * @return array<string, mixed>
     */
    private function mapComprobanteRow(object $row): array
    {
        $fecha = $row->fecha ?? null;
        $fechaIso = null;
        if ($fecha !== null && $fecha !== '') {
            $fechaIso = Carbon::parse((string) $fecha)->toIso8601String();
        }

        return [
            'id' => (string) ($row->cod_pedido ?? ''),
            'codCliente' => (string) ($row->cod_cliente ?? ''),
            'codVendedor' => $row->cod_vended !== null ? (string) $row->cod_vended : null,
            'estado' => (int) ($row->estado ?? 0),
            'fecha' => $fechaIso,
            'total' => (float) ($row->total ?? 0),
            'totalIva' => (float) ($row->total_iva ?? 0),
            'observaciones' => $row->observaciones !== null ? (string) $row->observaciones : null,
        ];
    }

  /**
     * @return array<string, mixed>
     */
    private function emptyDashboardResumen(): array
    {
        return [
            'visibleClientsCount' => 0,
            'activeQuotesCount' => 0,
            'enteredOrdersCount' => 0,
            'pendingOrdersCount' => 0,
            'activeQuotesTotal' => 0.0,
            'enteredOrdersTotal' => 0.0,
            'pendingOrdersTotal' => 0.0,
        ];
    }

    private function throwNotFound(): never
    {
        throw new AuthFlowException(
            VisibilityErrorCodes::resourceNotFound,
            'resource.notFound',
            404
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function listVisibleClientsViaResolver(User $user): array
    {
        $clientes = $this->visibleClientsResolver->visibleClientsForUser($user)
            ->orderByRaw("COALESCE(NULLIF(LTRIM(RTRIM(razon_soci)), ''), nombre) ASC")
            ->get();

        $contactosByClient = $this->contactosGroupedViaResolver($user);

        return $clientes
            ->map(static fn ($cliente): array => VisibleClientPayloadMapper::mapCliente(
                $cliente,
                $contactosByClient[(string) $cliente->cod_client] ?? []
            ))
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function findVisibleClientViaResolver(User $user, string $normalized): array
    {
        $cliente = $this->visibleClientsResolver->visibleClientsForUser($user)
            ->where('cod_client', $normalized)
            ->first();

        if ($cliente === null) {
            $this->throwNotFound();
        }

        return VisibleClientPayloadMapper::mapCliente(
            $cliente,
            $this->contactosOfClientViaResolver($user, $normalized),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function findVisibleComprobanteViaResolver(User $user, string $comprobanteId): array
    {
        $comprobante = $this->visibleClientsResolver
            ->joinVisibleClients(
                PqPedidoswebPedidoCabecera::query()->where('cod_pedido', $comprobanteId),
                $user,
                'pq_pedidosweb_pedidoscabecera.cod_cliente'
            )
            ->first();

        if ($comprobante === null) {
            $this->throwNotFound();
        }

        return [
            'id' => (string) $comprobante->cod_pedido,
            'codCliente' => (string) $comprobante->cod_cliente,
            'codVendedor' => $comprobante->cod_vended !== null ? (string) $comprobante->cod_vended : null,
            'estado' => (int) $comprobante->estado,
            'fecha' => optional($comprobante->fecha)?->toIso8601String(),
            'total' => (float) $comprobante->total,
            'totalIva' => (float) $comprobante->total_iva,
            'observaciones' => $comprobante->observaciones !== null ? (string) $comprobante->observaciones : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildDashboardResumenViaResolver(User $user): array
    {
        $visibleClientsCount = $this->visibleClientsResolver->visibleClientsForUser($user)->count();

        if ($visibleClientsCount === 0) {
            return $this->emptyDashboardResumen();
        }

        return [
            'visibleClientsCount' => $visibleClientsCount,
            'activeQuotesCount' => $this->countComprobantesForStates($user, 'activeQuotes'),
            'enteredOrdersCount' => $this->countComprobantesForStates($user, 'enteredOrders'),
            'pendingOrdersCount' => $this->countComprobantesForStates($user, 'pendingOrders'),
            'activeQuotesTotal' => $this->sumComprobantesForStates($user, 'activeQuotes'),
            'enteredOrdersTotal' => $this->sumComprobantesForStates($user, 'enteredOrders'),
            'pendingOrdersTotal' => $this->sumComprobantesForStates($user, 'pendingOrders'),
        ];
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function contactosGroupedViaResolver(User $user): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_clientescontactos')) {
            return [];
        }

        $grouped = [];

        $this->visibleClientsResolver
            ->joinVisibleClients(
                PqPedidoswebClienteContacto::query(),
                $user,
                'pq_pedidosweb_clientescontactos.cod_client'
            )
            ->orderBy('pq_pedidosweb_clientescontactos.cod_contacto')
            ->get(['pq_pedidosweb_clientescontactos.*'])
            ->each(static function (PqPedidoswebClienteContacto $contacto) use (&$grouped): void {
                $key = (string) $contacto->cod_client;
                $grouped[$key][] = VisibleClientPayloadMapper::mapContacto($contacto);
            });

        return $grouped;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function contactosOfClientViaResolver(User $user, string $codCliente): array
    {
        if ($codCliente === '' || ! SqlSchemaPresence::hasTable('pq_pedidosweb_clientescontactos')) {
            return [];
        }

        return PqPedidoswebClienteContacto::query()
            ->where('cod_client', $codCliente)
            ->orderBy('cod_contacto')
            ->get()
            ->map(static fn (PqPedidoswebClienteContacto $contacto): array => VisibleClientPayloadMapper::mapContacto($contacto))
            ->all();
    }

    private function countComprobantesForStates(User $user, string $stateGroup): int
    {
        return $this->comprobantesVisibleQuery($user)
            ->whereIn('estado', $this->dashboardStates($stateGroup))
            ->count();
    }

    private function sumComprobantesForStates(User $user, string $stateGroup): float
    {
        return (float) $this->comprobantesVisibleQuery($user)
            ->whereIn('estado', $this->dashboardStates($stateGroup))
            ->sum('total');
    }

    private function comprobantesVisibleQuery(User $user): Builder
    {
        return $this->visibleClientsResolver->joinVisibleClients(
            PqPedidoswebPedidoCabecera::query(),
            $user,
            'pq_pedidosweb_pedidoscabecera.cod_cliente'
        );
    }

    /**
     * @return array<int, int>
     */
    private function dashboardStates(string $stateGroup): array
    {
        /** @var array<int, int> $states */
        $states = config('paqsuite_visibility.dashboardStates.'.$stateGroup, []);

        return $states;
    }
}