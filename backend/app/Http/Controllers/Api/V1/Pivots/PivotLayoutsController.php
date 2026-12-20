<?php

namespace App\Http\Controllers\Api\V1\Pivots;

use App\Exceptions\AuthFlowException;
use App\Exceptions\PivotFlowException;
use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\PqPivotConfig;
use App\Services\Pivots\PivotConfigService;
use App\Services\Pivots\PivotMetadataResolver;
use App\Services\Visibility\VisibilityPermissionGuard;
use App\Support\AuthErrorCodes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * GEN-12 pivot layouts — contrato SDK (/api/v1/pivot-layouts) sobre persistencia PedidosWeb (PivotConfigService).
 */
final class PivotLayoutsController extends Controller
{
    public function __construct(
        private readonly PivotConfigService $pivotConfigService,
        private readonly PivotMetadataResolver $pivotMetadataResolver,
        private readonly VisibilityPermissionGuard $visibilityPermissionGuard,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $disabled = $this->disabledResponse();
        if ($disabled !== null) {
            return $disabled;
        }

        $validated = $request->validate([
            'consultaId' => ['required', 'string', 'max:100'],
        ]);

        $user = $request->user();
        if ($user === null) {
            return ApiResponse::error(AuthErrorCodes::unauthenticated, 'auth.unauthenticated', 401);
        }

        try {
            $consulta = $this->pivotMetadataResolver->findActiveConsulta($validated['consultaId']);
            $this->visibilityPermissionGuard->ensureRepoPermission($user, (string) $consulta->procedimiento_host);
            $items = $this->pivotConfigService->listConfigs($validated['consultaId'], $user);
        } catch (AuthFlowException|PivotFlowException $exception) {
            return ApiResponse::error(
                $exception->errorCode(),
                $exception->respuestaKey(),
                $exception->httpStatus()
            );
        }

        return ApiResponse::success([
            'items' => array_map(static fn (array $item): array => [
                'id' => (int) $item['configId'],
                'layoutName' => (string) $item['nombre'],
                'isOwner' => (bool) $item['isOwner'],
                'updatedAt' => $item['updatedAt'] ?? '',
            ], $items),
        ]);
    }

    public function active(Request $request): JsonResponse
    {
        $disabled = $this->disabledResponse();
        if ($disabled !== null) {
            return $disabled;
        }

        $validated = $request->validate([
            'consultaId' => ['required', 'string', 'max:100'],
        ]);

        $user = $request->user();
        if ($user === null) {
            return ApiResponse::error(AuthErrorCodes::unauthenticated, 'auth.unauthenticated', 401);
        }

        try {
            $consulta = $this->pivotMetadataResolver->findActiveConsulta($validated['consultaId']);
            $this->visibilityPermissionGuard->ensureRepoPermission($user, (string) $consulta->procedimiento_host);
            $payload = $this->pivotConfigService->getActiveConfig($validated['consultaId'], $user);
        } catch (AuthFlowException|PivotFlowException $exception) {
            return ApiResponse::error(
                $exception->errorCode(),
                $exception->respuestaKey(),
                $exception->httpStatus()
            );
        }

        return ApiResponse::success($this->mapActiveToGen12($payload));
    }

    public function store(Request $request): JsonResponse
    {
        $disabled = $this->disabledResponse();
        if ($disabled !== null) {
            return $disabled;
        }

        $validated = $request->validate([
            'consultaId' => ['required', 'string', 'max:100'],
            'layoutName' => ['required', 'string', 'max:200'],
            'stateJson' => ['required'],
        ]);

        $user = $request->user();
        if ($user === null) {
            return ApiResponse::error(AuthErrorCodes::unauthenticated, 'auth.unauthenticated', 401);
        }

        try {
            $consulta = $this->pivotMetadataResolver->findActiveConsulta($validated['consultaId']);
            $this->visibilityPermissionGuard->ensureRepoPermission($user, (string) $consulta->procedimiento_host);

            $configuracionJson = $this->stateJsonToConfiguracion($validated['stateJson']);
            $created = $this->pivotConfigService->createConfig(
                $validated['consultaId'],
                trim($validated['layoutName']),
                $configuracionJson,
                (int) $consulta->version_definicion,
                $user
            );
        } catch (AuthFlowException|PivotFlowException $exception) {
            return ApiResponse::error(
                $exception->errorCode(),
                $exception->respuestaKey(),
                $exception->httpStatus()
            );
        } catch (ValidationException $exception) {
            return $this->mapValidationException($exception);
        }

        return ApiResponse::success($this->mapActiveToGen12($created), 'pivotLayout.created', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $disabled = $this->disabledResponse();
        if ($disabled !== null) {
            return $disabled;
        }

        $validated = $request->validate([
            'stateJson' => ['required'],
        ]);

        $user = $request->user();
        if ($user === null) {
            return ApiResponse::error(AuthErrorCodes::unauthenticated, 'auth.unauthenticated', 401);
        }

        $config = PqPivotConfig::query()
            ->where('pivot_id', $id)
            ->where('eliminado', false)
            ->firstOrFail();

        if ((int) $config->created_by_user_id !== (int) $user->id) {
            return ApiResponse::error(3001, 'pivotLayout.forbidden', 403);
        }

        try {
            $consulta = $this->pivotMetadataResolver->findActiveConsulta($config->consulta_id);
            $this->visibilityPermissionGuard->ensureRepoPermission($user, (string) $consulta->procedimiento_host);

            $configuracionJson = $this->stateJsonToConfiguracion($validated['stateJson']);
            $updated = $this->pivotConfigService->updateConfig($config, $configuracionJson, $user);
        } catch (AuthFlowException|PivotFlowException $exception) {
            return ApiResponse::error(
                $exception->errorCode(),
                $exception->respuestaKey(),
                $exception->httpStatus()
            );
        } catch (ValidationException $exception) {
            return $this->mapValidationException($exception);
        }

        return ApiResponse::success($this->mapActiveToGen12($updated), 'pivotLayout.updated');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $disabled = $this->disabledResponse();
        if ($disabled !== null) {
            return $disabled;
        }

        $user = $request->user();
        if ($user === null) {
            return ApiResponse::error(AuthErrorCodes::unauthenticated, 'auth.unauthenticated', 401);
        }

        $config = PqPivotConfig::query()
            ->where('pivot_id', $id)
            ->where('eliminado', false)
            ->firstOrFail();

        if ((int) $config->created_by_user_id !== (int) $user->id) {
            return ApiResponse::error(3001, 'pivotLayout.forbidden', 403);
        }

        try {
            $consulta = $this->pivotMetadataResolver->findActiveConsulta($config->consulta_id);
            $this->visibilityPermissionGuard->ensureRepoPermission($user, (string) $consulta->procedimiento_host);
            $this->pivotConfigService->deleteConfig($config, $user);
        } catch (AuthFlowException|PivotFlowException $exception) {
            return ApiResponse::error(
                $exception->errorCode(),
                $exception->respuestaKey(),
                $exception->httpStatus()
            );
        }

        return ApiResponse::success([], 'pivotLayout.deleted');
    }

    public function setActive(Request $request): JsonResponse
    {
        $disabled = $this->disabledResponse();
        if ($disabled !== null) {
            return $disabled;
        }

        $validated = $request->validate([
            'consultaId' => ['required', 'string', 'max:100'],
            'layoutId' => ['nullable', 'integer'],
        ]);

        $user = $request->user();
        if ($user === null) {
            return ApiResponse::error(AuthErrorCodes::unauthenticated, 'auth.unauthenticated', 401);
        }

        try {
            $consulta = $this->pivotMetadataResolver->findActiveConsulta($validated['consultaId']);
            $this->visibilityPermissionGuard->ensureRepoPermission($user, (string) $consulta->procedimiento_host);

            $this->pivotConfigService->setActiveConfig(
                $validated['consultaId'],
                $validated['layoutId'] ?? null,
                $user
            );
        } catch (AuthFlowException|PivotFlowException $exception) {
            return ApiResponse::error(
                $exception->errorCode(),
                $exception->respuestaKey(),
                $exception->httpStatus()
            );
        } catch (ValidationException $exception) {
            return ApiResponse::error(1000, 'validation.failed', 422);
        }

        return ApiResponse::success(['layoutId' => $validated['layoutId'] ?? null], 'pivotLayout.activeUpdated');
    }

    private function disabledResponse(): ?JsonResponse
    {
        if (config('paqsuite_mvp.pivotLayoutsEnabled') !== true) {
            return ApiResponse::error(3001, 'pivotLayout.forbidden', 403);
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{layoutId: int|null, layoutName: string|null, stateJson: string|null}
     */
    private function mapActiveToGen12(array $payload): array
    {
        $configId = $payload['configId'] ?? null;
        if ($configId === null) {
            return [
                'layoutId' => null,
                'layoutName' => null,
                'stateJson' => null,
            ];
        }

        $nombre = (string) ($payload['nombre'] ?? '');
        $configuracionJson = $payload['configuracionJson'] ?? null;

        return [
            'layoutId' => (int) $configId,
            'layoutName' => $nombre !== '' ? $nombre : null,
            'stateJson' => $this->configuracionToStateJson($configuracionJson),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function stateJsonToConfiguracion(mixed $stateJson): array
    {
        if (is_string($stateJson)) {
            if ($stateJson === '') {
                throw ValidationException::withMessages(['stateJson' => ['validation.required']]);
            }

            $decoded = json_decode($stateJson, true);
            if (! is_array($decoded)) {
                throw ValidationException::withMessages(['stateJson' => ['validation.json']]);
            }

            return $decoded;
        }

        if (is_array($stateJson)) {
            return $stateJson;
        }

        throw ValidationException::withMessages(['stateJson' => ['validation.required']]);
    }

    private function configuracionToStateJson(mixed $configuracionJson): ?string
    {
        if ($configuracionJson === null) {
            return null;
        }

        if (! is_array($configuracionJson)) {
            return null;
        }

        $encoded = json_encode($configuracionJson, JSON_UNESCAPED_UNICODE);

        return $encoded === false ? null : $encoded;
    }

    private function mapValidationException(ValidationException $exception): JsonResponse
    {
        $nombreErrors = $exception->errors()['nombre'] ?? [];

        if (in_array('pivotLayout.duplicateName', $nombreErrors, true)) {
            return ApiResponse::error(2001, 'pivotLayout.duplicate', 409);
        }

        $jsonErrors = $exception->errors()['configuracionJson'] ?? [];

        if (in_array('pivotLayout.payloadTooLarge', $jsonErrors, true)) {
            return ApiResponse::error(1000, 'pivotLayout.payloadTooLarge', 422);
        }

        throw $exception;
    }
}