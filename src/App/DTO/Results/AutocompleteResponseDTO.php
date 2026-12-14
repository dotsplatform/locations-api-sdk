<?php
/**
 * Description of AutocompleteResponseDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results;

use Dots\Data\DTO;
use Dotsplatform\LocationsApiSdk\DTO\ProviderType;

/**
 * The account's address suggestions setting. For provider photon (DEV-19257) apiKeys is empty: the suggestions come
 * from LocationsAutocompleteClient::autocomplete(), and fallbackProvider / fallbackApiKeys name the paid provider the
 * caller asks only when that call failed (Photon down, timed out or its breaker open). Both are empty for HERE / Google.
 */
class AutocompleteResponseDTO extends DTO
{
    protected bool $active = false;

    protected ?ProviderType $provider;

    protected array $apiKeys = [];

    protected ?ProviderType $fallbackProvider = null;

    protected array $fallbackApiKeys = [];

    public static function fromArray(array $data): static
    {
        $data['provider'] = self::parseProvider($data['provider'] ?? null);
        $data['fallbackProvider'] = self::parseProvider($data['fallbackProvider'] ?? null);

        return parent::fromArray($data);
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['provider'] = $this->getProvider()?->value;
        $data['fallbackProvider'] = $this->getFallbackProvider()?->value;

        return $data;
    }

    /**
     * A provider this SDK does not know yet is read as unknown (null), so a newer locations release never breaks the
     * caller (the caller then shows no suggestions, as for an account without autocomplete).
     */
    private static function parseProvider(mixed $provider): ?ProviderType
    {
        if ($provider instanceof ProviderType) {
            return $provider;
        }
        if (! is_string($provider) || $provider === '') {
            return null;
        }

        return ProviderType::tryFrom($provider);
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function getProvider(): ?ProviderType
    {
        return $this->provider;
    }

    public function getApiKeys(): array
    {
        return $this->apiKeys;
    }

    public function getFallbackProvider(): ?ProviderType
    {
        return $this->fallbackProvider;
    }

    public function getFallbackApiKeys(): array
    {
        return $this->fallbackApiKeys;
    }
}
