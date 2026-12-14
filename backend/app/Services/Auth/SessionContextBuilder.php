<?php

namespace App\Services\Auth;

use App\Exceptions\AuthFlowException;
use App\Models\User;
use App\Services\Security\UserRoleUnionService;
use App\Support\AuthErrorCodes;
use App\Support\LocaleNormalizer;
use App\Support\ThemeNormalizer;
use Illuminate\Http\Request;
use PaqSuite\LaravelCore\Http\Middleware\ResolveInstalacionMiddleware;
use PaqSuite\LaravelCore\Tenancy\InstalacionRecord;

final class SessionContextBuilder
{
    public function __construct(
        private readonly CommercialProfileResolver $commercialProfileResolver,
        private readonly InactivityTimeoutResolver $inactivityTimeoutResolver,
        private readonly UserRoleUnionService $userRoleUnionService,
        private readonly EmpresaShellThemeResolver $empresaShellThemeResolver,
    ) {}

    public function build(User $user, ?string $token = null): array
    {
        $installation = $this->resolvedInstallation();
        $union = $this->userRoleUnionService->resolveForUser($user);

        $commercialProfile = $this->commercialProfileResolver->resolveForUser($user);
        $cliente = $commercialProfile['cliente'];
        $vendedor = $commercialProfile['vendedor'];

        if ($cliente !== null && $vendedor !== null) {
            throw new AuthFlowException(
                AuthErrorCodes::noCommercialProfile,
                'auth.noCommercialProfile',
                403,
                'Usuario con perfil comercial ambiguo'
            );
        }

        $functionalProfile = null;
        $codCliente = null;
        $codVendedor = null;

        if ($cliente !== null) {
            $functionalProfile = 'cliente';
            $codCliente = (string) $cliente->cod_client;
        } elseif ($vendedor !== null) {
            $functionalProfile = $vendedor->supervisor ? 'supervisor' : 'vendedor';
            $codVendedor = (string) $vendedor->cod_vended;
        } else {
            throw new AuthFlowException(
                AuthErrorCodes::noCommercialProfile,
                'auth.noCommercialProfile',
                403
            );
        }

        $context = [
            'user' => [
                'id' => $user->id,
                'displayName' => (string) ($user->name_user ?? $user->codigo),
                'login' => (string) $user->codigo,
            ],
            'functionalProfile' => $functionalProfile,
            'codCliente' => $codCliente,
            'codVendedor' => $codVendedor,
            'installationName' => $installation?->nombre ?? '',
            'locale' => LocaleNormalizer::normalize($user->locale),
            'theme' => $this->resolveSessionTheme($user),
            'firstLogin' => (bool) $user->first_login,
            'inactivityTimeoutMinutes' => $this->inactivityTimeoutResolver->resolveMinutes(),
            'security' => [
                'roles' => $union->getRoleNames(),
                'accesoTotal' => $union->hasAccesoTotal(),
            ],
        ];

        if ($token !== null) {
            $context['token'] = $token;
        }

        return $context;
    }

    private function resolvedInstallation(): ?InstalacionRecord
    {
        $request = app()->bound(Request::class) ? app(Request::class) : null;
        $installation = $request?->attributes->get(ResolveInstalacionMiddleware::REQUEST_ATTRIBUTE);

        return $installation instanceof InstalacionRecord ? $installation : null;
    }

    private function resolveSessionTheme(User $user): string
    {
        $fromEmpresa = $this->empresaShellThemeResolver->resolveUiThemeKey();
        if (is_string($fromEmpresa) && $fromEmpresa !== '') {
            if (str_starts_with($fromEmpresa, 'paqsuite.')) {
                return $fromEmpresa;
            }
            $catalog = ThemeNormalizer::toCatalogCode($fromEmpresa);
            if ($catalog !== null) {
                return $catalog;
            }
        }

        return ThemeNormalizer::normalize($user->theme);
    }
}
