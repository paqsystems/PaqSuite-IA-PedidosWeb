<?php

namespace App\Services\Visibility;

use App\Exceptions\AuthFlowException;
use App\Models\PqPedidoswebCliente;
use App\Models\User;
use App\Repositories\Sp\PedidosWebSpVisibleClientsRepository;
use App\Services\Auth\CommercialProfileResolver;
use App\Support\AuthErrorCodes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class VisibleClientsResolver
{
    public function __construct(
        private readonly CommercialProfileResolver $commercialProfileResolver,
        private readonly PedidosWebSpVisibleClientsRepository $spVisibleClientsRepository,
    ) {}

    public function visibleClientsForUser(User $user): Builder
    {
        if (DB::connection()->getDriverName() === 'sqlsrv') {
            $userId = (int) $user->id;
            $this->spVisibleClientsRepository->assertCommercialProfile($userId);

            return PqPedidoswebCliente::query()->whereIn(
                'cod_client',
                function ($subquery) use ($userId): void {
                    $subquery->select('cod_client')
                        ->fromRaw('dbo.fn_pq_pedidosweb_visible_clientes(?) as vc', [$userId]);
                }
            );
        }

        $commercialProfile = $this->commercialProfileResolver->resolveForUser($user);
        $cliente = $commercialProfile['cliente'];
        $vendedor = $commercialProfile['vendedor'];

        if ($cliente !== null && $vendedor !== null) {
            throw new AuthFlowException(
                AuthErrorCodes::noCommercialProfile,
                'auth.noCommercialProfile',
                403
            );
        }

        $query = PqPedidoswebCliente::query();

        if ($cliente !== null) {
            return $query->where('cod_client', (string) $cliente->cod_client);
        }

        if ($vendedor === null) {
            throw new AuthFlowException(
                AuthErrorCodes::noCommercialProfile,
                'auth.noCommercialProfile',
                403
            );
        }

        if ((bool) $vendedor->supervisor) {
            return $query;
        }

        return $query->where('cod_vended', (string) $vendedor->cod_vended);
    }

    /**
     * Restringe `$query` al universo de clientes visibles con JOIN a subconsulta
     * (sin `WHERE IN` de lista PHP — SQL Server limita 2100 parámetros).
     */
    public function joinVisibleClients(Builder $query, User $user, string $localClientColumn): Builder
    {
        return $query->joinSub(
            $this->visibleClientsForUser($user)->select('cod_client'),
            'clientes_visibles',
            'clientes_visibles.cod_client',
            '=',
            $localClientColumn
        );
    }
}
