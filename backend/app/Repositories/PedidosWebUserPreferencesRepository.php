<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpLlmCredentialRepository;
use App\Support\LocaleNormalizer;
use PaqSuite\LaravelCore\Security\UserPreferencesRepository;

/**
 * Puente GEN-21 hasta SP unificado de preferencias (plan adopción SDK).
 * Locale / openInNewTab: mismo modelo que UserPreferencesController.
 */
final class PedidosWebUserPreferencesRepository implements UserPreferencesRepository
{
    public function __construct(
        private readonly PedidosWebSpLlmCredentialRepository $llmRepository,
    ) {
    }

    public function getForUser(int $userId): array
    {
        $user = User::query()->find($userId);
        if ($user === null) {
            return [
                'locale' => null,
                'openInNewTab' => false,
                'activeLlmCredentialId' => null,
            ];
        }

        return [
            'locale' => LocaleNormalizer::normalize($user->locale),
            'openInNewTab' => $user->resolveOpenInNewTab(),
            'activeLlmCredentialId' => $this->llmRepository->getActiveCredentialId($userId),
        ];
    }

    public function patchForUser(int $userId, array $partial): array
    {
        $user = User::query()->find($userId);
        if ($user !== null) {
            if (array_key_exists('locale', $partial)) {
                $user->locale = $partial['locale'];
            }
            if (array_key_exists('openInNewTab', $partial)) {
                $user->menu_abrir_nueva_pestana = (bool) $partial['openInNewTab'];
            }
            if (array_key_exists('locale', $partial) || array_key_exists('openInNewTab', $partial)) {
                $user->save();
            }
        }

        if (array_key_exists('activeLlmCredentialId', $partial)) {
            $this->llmRepository->setActiveCredentialId($userId, $partial['activeLlmCredentialId']);
        }

        return $this->getForUser($userId);
    }
}