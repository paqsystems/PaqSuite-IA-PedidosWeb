<?php

namespace App\Services\Auth;

use App\Models\PqPedidoswebCliente;
use App\Models\PqPedidoswebLogin;
use App\Models\PqPedidoswebVendedor;
use App\Models\User;

final class CommercialProfileResolver
{
    /**
     * @return array{cliente: ?PqPedidoswebCliente, vendedor: ?PqPedidoswebVendedor}
     */
    public function resolveForUser(User $user): array
    {
        $loginCode = (string) $user->codigo;

        $login = PqPedidoswebLogin::query()
            ->where('usuario', $loginCode)
            ->orWhere('cod_usuario_web', $loginCode)
            ->orderByRaw('CASE WHEN usuario = ? THEN 0 ELSE 1 END', [$loginCode])
            ->first();

        if ($login !== null && filled($login->cod_usuario_web)) {
            $loginCode = (string) $login->cod_usuario_web;
        }

        $cliente = PqPedidoswebCliente::query()
            ->where('cod_login', $loginCode)
            ->first();

        $vendedor = PqPedidoswebVendedor::query()
            ->where('cod_login', $loginCode)
            ->first();

        if ($login !== null && filled($login->cod_asociado)) {
            $codAsociado = (string) $login->cod_asociado;
            $tipoCuenta = strtoupper(trim((string) ($login->tipo_cuenta ?? '')));

            if ($vendedor === null && $tipoCuenta === 'V') {
                $vendedor = PqPedidoswebVendedor::query()
                    ->where('cod_vended', $codAsociado)
                    ->first();
            }

            if ($cliente === null && $tipoCuenta === 'C') {
                $cliente = PqPedidoswebCliente::query()
                    ->where('cod_client', $codAsociado)
                    ->first();
            }
        }

        return [
            'cliente' => $cliente,
            'vendedor' => $vendedor,
        ];
    }
}
