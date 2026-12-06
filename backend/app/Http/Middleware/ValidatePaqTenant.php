<?php

namespace App\Http\Middleware;

use App\Support\AuthErrorCodes;
use PaqSuite\LaravelCore\Http\Responses\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use PaqSuite\LaravelCore\Tenancy\ClienteCodeNormalizer;
use Symfony\Component\HttpFoundation\Response;

final class ValidatePaqTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        // Sidecar DX Reporting: field-schema usa token, sin X-Paq-Cliente.
        if ($this->isSidecarDesignerSchemaRequest($request)) {
            return $next($request);
        }

        $headerName = (string) config('paqsuite_tenant.headerName', 'X-Paq-Cliente');
        $tenant = ClienteCodeNormalizer::normalize(
            is_string($request->header($headerName)) ? $request->header($headerName) : null
        );
        $allowedClients = array_map(
            static fn (string $client): string => ClienteCodeNormalizer::normalize($client),
            config('paqsuite_tenant.allowedClients', [])
        );

        if ($tenant === '' || ! in_array($tenant, $allowedClients, true)) {
            return ApiResponse::error(
                AuthErrorCodes::tenantInvalid,
                'tenant.invalid',
                400
            );
        }

        return $next($request);
    }

    private function isSidecarDesignerSchemaRequest(Request $request): bool
    {
        if (! $request->is('api/v1/emissions/design/field-schema')) {
            return false;
        }

        $configured = trim((string) config('emissions.designer.sidecarToken', ''));
        if ($configured === '') {
            return false;
        }

        $header = trim((string) $request->header('X-Paq-Sidecar-Schema-Token', ''));

        return $header !== '' && hash_equals($configured, $header);
    }
}
