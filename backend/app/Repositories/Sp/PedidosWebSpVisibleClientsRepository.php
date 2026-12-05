<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Exceptions\AuthFlowException;
use App\Support\AuthErrorCodes;
use Illuminate\Database\QueryException;

final class PedidosWebSpVisibleClientsRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    public function assertCommercialProfile(int $userId): void
    {
        try {
            $this->spCaller->execute('pq_sp_pedidosweb_assert_commercial_profile', [
                'user_id' => $userId,
            ]);
        } catch (QueryException $exception) {
            $this->rethrowCommercialProfile($exception);
        }
    }

    /**
     * @return list<string>
     */
    public function listCodClientsForUser(int $userId): array
    {
        try {
            $rows = $this->spCaller->call('pq_sp_pedidosweb_visible_clientes_for_user', [
                'user_id' => $userId,
            ]);
        } catch (QueryException $exception) {
            $this->rethrowCommercialProfile($exception);
        }

        return array_values(array_map(
            static fn (object $row): string => trim((string) ($row->cod_client ?? '')),
            $rows,
        ));
    }

    private function rethrowCommercialProfile(QueryException $exception): never
    {
        $message = $exception->getMessage();
        if (str_contains($message, 'auth.noCommercialProfile')) {
            throw new AuthFlowException(
                AuthErrorCodes::noCommercialProfile,
                'auth.noCommercialProfile',
                403,
            );
        }

        throw $exception;
    }
}