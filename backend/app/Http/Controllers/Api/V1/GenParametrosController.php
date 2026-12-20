<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\AuthFlowException;
use App\Http\Controllers\Controller;
use App\Services\Visibility\VisibilityPermissionGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PaqSuite\LaravelCore\Http\Responses\ApiResponse;
use PaqSuite\LaravelCore\Http\Responses\PaqSuiteEnvelopeCatalog;
use PaqSuite\LaravelCore\Parametros\ParametrosException;
use PaqSuite\LaravelCore\Parametros\ParametroService;

/**
 * GEN-10 — listado parámetros (PedidosWeb solo lectura; sin PATCH).
 */
final class GenParametrosController extends Controller
{
    public function __construct(
        private readonly ParametroService $service,
        private readonly VisibilityPermissionGuard $visibilityPermissionGuard,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user === null) {
            return ApiResponse::errorFromCatalog(PaqSuiteEnvelopeCatalog::AUTH_UNAUTHENTICATED);
        }

        try {
            $this->visibilityPermissionGuard->ensurePermission(
                $user,
                (string) config('paqsuite_visibility.procedimientos.consultaParametros'),
                'repo',
            );
        } catch (AuthFlowException $exception) {
            return ApiResponse::error(
                $exception->errorCode(),
                $exception->respuestaKey(),
                $exception->httpStatus(),
            );
        }

        $programa = trim((string) $request->query('programa', 'PedidosWeb'));

        try {
            return ApiResponse::success(['items' => $this->service->list($programa)]);
        } catch (ParametrosException $exception) {
            return ApiResponse::error(
                PaqSuiteEnvelopeCatalog::PARAMETROS_VALIDATION_FAILED,
                $exception->messageKey,
                $exception->httpStatus,
            );
        } catch (\Throwable $throwable) {
            report($throwable);

            return ApiResponse::error(
                PaqSuiteEnvelopeCatalog::PARAMETROS_VALIDATION_FAILED,
                'parametros.loadError',
                500,
            );
        }
    }
}