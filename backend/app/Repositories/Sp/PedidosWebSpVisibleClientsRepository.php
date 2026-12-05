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

    /**
     * Búsqueda textual sobre clientes visibles (asistente carga).
     *
     * @return list<array{codCliente: string, razonSocial: string, nombre: string}>
     */
    public function searchForUser(int $userId, string $q, int $limit = 11): array
    {
        $q = trim($q);
        if ($q === '') {
            return [];
        }

        $limit = min(100, max(1, $limit));

        try {
            $rows = $this->spCaller->call('pq_sp_pedidosweb_visible_clientes_search', [
                'user_id' => $userId,
                'q' => $q,
                'page_size' => $limit,
            ]);
        } catch (QueryException $exception) {
            $this->rethrowCommercialProfile($exception);
        }

        return array_values(array_map(static function (object $row): array {
            $razon = trim((string) ($row->razon_soci ?? ''));
            $nombre = trim((string) ($row->nombre ?? ''));

            return [
                'codCliente' => trim((string) ($row->cod_client ?? '')),
                'razonSocial' => $razon !== '' ? $razon : $nombre,
                'nombre' => $nombre,
            ];
        }, $rows));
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