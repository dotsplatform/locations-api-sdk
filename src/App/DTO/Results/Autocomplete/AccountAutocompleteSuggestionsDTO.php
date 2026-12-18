<?php
/**
 * Description of AccountAutocompleteSuggestionsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results\Autocomplete;

use Dotsplatform\LocationsApiSdk\DTO\ProviderType;

class AccountAutocompleteSuggestionsDTO
{
    /**
     * @param  AutocompleteSuggestionDTO[]  $suggestions
     */
    public function __construct(
        private readonly ?ProviderType $provider,
        private readonly ?ProviderType $source,
        private readonly bool $failed,
        private readonly array $suggestions,
    ) {
    }

    public static function failed(): self
    {
        return new self(null, null, true, []);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            self::parseProvider($data['provider'] ?? null),
            self::parseProvider($data['source'] ?? null),
            (bool) ($data['failed'] ?? false),
            self::parseSuggestions($data['suggestions'] ?? []),
        );
    }

    public function toArray(): array
    {
        $suggestions = [];
        foreach ($this->suggestions as $suggestion) {
            $suggestions[] = $suggestion->toArray();
        }

        return [
            'provider' => $this->getProvider()?->value,
            'source' => $this->getSource()?->value,
            'failed' => $this->isFailed(),
            'suggestions' => $suggestions,
        ];
    }

    public function getProvider(): ?ProviderType
    {
        return $this->provider;
    }

    public function getSource(): ?ProviderType
    {
        return $this->source;
    }

    public function isFailed(): bool
    {
        return $this->failed;
    }

    /**
     * @return AutocompleteSuggestionDTO[]
     */
    public function getSuggestions(): array
    {
        return $this->suggestions;
    }

    /**
     * A provider this SDK does not know yet is read as null, so a newer locations release never breaks the caller.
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

    /**
     * @return AutocompleteSuggestionDTO[]
     */
    private static function parseSuggestions(mixed $suggestionsData): array
    {
        if (! is_array($suggestionsData)) {
            return [];
        }

        $suggestions = [];
        foreach ($suggestionsData as $suggestionData) {
            if (! is_array($suggestionData)) {
                continue;
            }

            $suggestions[] = AutocompleteSuggestionDTO::fromArray($suggestionData);
        }

        return $suggestions;
    }
}
