<?php

namespace App\Services\ChatAssistant\Llm;

use App\Exceptions\ChatAssistantMessageException;
use App\Models\PqPedidoswebAsistenteIaCredencial;
use App\Models\User;
use App\Services\Llm\PedidosWebLlmProviderIdMapper;
use App\Support\ChatAssistantCredentialSelection;
use App\Support\ChatAssistantMessageErrorCodes;
use Illuminate\Support\Facades\Crypt;
use PaqSuite\LaravelCore\Llm\LlmCredentialResolver;
use PaqSuite\LaravelCore\Llm\LlmDomainException;

final class ChatAssistantCredentialResolver
{
    public function __construct(
        private readonly LlmCredentialResolver $gen16Resolver,
    ) {
    }

    public function resolve(
        User $user,
        ?int $credentialId = null,
        bool $requiresVision = false,
    ): ChatAssistantInvocationContext {
        $gen16 = $this->tryResolveGen16($user, $credentialId, $requiresVision);
        if ($gen16 !== null) {
            return $gen16;
        }

        $credencial = $this->resolveLegacyCredencial($user, $credentialId, $requiresVision);

        if ($credencial === null) {
            throw new ChatAssistantMessageException(
                ChatAssistantMessageErrorCodes::configurationRequired,
                'chatAssistant.configurationRequired',
            );
        }

        $encryptedApiKey = (string) $credencial->getRawOriginal('api_key_encrypted');

        if ($encryptedApiKey === '') {
            throw new ChatAssistantMessageException(
                ChatAssistantMessageErrorCodes::configurationRequired,
                'chatAssistant.configurationRequired',
            );
        }

        try {
            $apiKey = Crypt::decryptString($encryptedApiKey);
        } catch (\Throwable) {
            throw new ChatAssistantMessageException(
                ChatAssistantMessageErrorCodes::configurationRequired,
                'chatAssistant.configurationRequired',
            );
        }

        return new ChatAssistantInvocationContext(
            providerId: (string) $credencial->provider_id,
            modelId: (string) $credencial->model_id,
            baseUrl: trim((string) ($credencial->base_url ?? '')),
            apiKey: $apiKey,
            supportsVision: (bool) $credencial->supports_vision,
        );
    }

    private function tryResolveGen16(
        User $user,
        ?int $credentialId,
        bool $requiresVision,
    ): ?ChatAssistantInvocationContext {
        try {
            $context = $credentialId !== null
                ? $this->gen16Resolver->resolveSecret($credentialId, (int) $user->id)
                : $this->gen16Resolver->resolveActive((int) $user->id);
        } catch (LlmDomainException) {
            return null;
        }

        if ($context === null) {
            return null;
        }

        if ($requiresVision && ! $context->supportsVision) {
            if ($credentialId !== null) {
                return null;
            }

            return null;
        }

        return new ChatAssistantInvocationContext(
            providerId: PedidosWebLlmProviderIdMapper::toProviderId($context->provider),
            modelId: $context->model,
            baseUrl: trim((string) ($context->baseUrl ?? '')),
            apiKey: $context->secret(),
            supportsVision: $context->supportsVision,
        );
    }

    private function resolveLegacyCredencial(
        User $user,
        ?int $credentialId,
        bool $requiresVision,
    ): ?PqPedidoswebAsistenteIaCredencial {
        if ($credentialId !== null) {
            return PqPedidoswebAsistenteIaCredencial::query()
                ->where('user_id', $user->id)
                ->where('id_credencial', $credentialId)
                ->where('is_enabled', true)
                ->first();
        }

        $enabled = PqPedidoswebAsistenteIaCredencial::query()
            ->where('user_id', $user->id)
            ->where('is_enabled', true)
            ->get();

        return ChatAssistantCredentialSelection::pickDefault($enabled, $requiresVision);
    }
}
