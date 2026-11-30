<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PaqSuite\LaravelCore\Http\Middleware\ApplyInstalacionDatabaseMiddleware;
use PaqSuite\LaravelCore\Http\Middleware\ResolveInstalacionMiddleware;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resuelve siempre la instalación con el SDK y aplica el cambio de BD solo en multi_instalacion.
 */
final class PaqTenantStackMiddleware
{
    public function __construct(
        private readonly ValidatePaqTenant $legacyTenant,
        private readonly ResolveInstalacionMiddleware $resolveInstalacion,
        private readonly ApplyInstalacionDatabaseMiddleware $applyInstalacionDatabase,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $mode = strtolower(trim((string) config('paqsuite.deploy.mode', 'legacy_single_db')));

        $continue = function (Request $resolvedRequest) use ($mode, $next): Response {
            if ($mode !== 'multi_instalacion') {
                return $this->legacyTenant->handle($resolvedRequest, $next);
            }

            return $this->applyInstalacionDatabase->handle(
                $resolvedRequest,
                $next
            );
        };

        return $this->resolveInstalacion->handle(
            $request,
            $continue,
        );
    }
}