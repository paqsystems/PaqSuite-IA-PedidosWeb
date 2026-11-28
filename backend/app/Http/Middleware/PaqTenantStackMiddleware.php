<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PaqSuite\LaravelCore\Http\Middleware\ApplyInstalacionDatabaseMiddleware;
use PaqSuite\LaravelCore\Http\Middleware\ResolveInstalacionMiddleware;
use Symfony\Component\HttpFoundation\Response;

/**
 * Despacha tenancy legacy (allowlist) o SDK (resolve + BD) según PAQSUITE_DEPLOY_MODE.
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
        if ($mode !== 'multi_instalacion') {
            return $this->legacyTenant->handle($request, $next);
        }

        return $this->resolveInstalacion->handle(
            $request,
            fn (Request $resolvedRequest): Response => $this->applyInstalacionDatabase->handle(
                $resolvedRequest,
                $next
            ),
        );
    }
}