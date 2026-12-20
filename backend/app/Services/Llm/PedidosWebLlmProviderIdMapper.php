<?php

namespace App\Services\Llm;

/**
 * Mapea proveedor GEN-16 (`pq_llm_credentials.proveedor`) al `providerId` del catálogo legacy / gateway HTTP.
 */
final class PedidosWebLlmProviderIdMapper
{
    public static function toProviderId(string $proveedor): string
    {
        $normalized = trim($proveedor);

        return match ($normalized) {
            'gemini' => 'googleGemini',
            default => $normalized,
        };
    }
}