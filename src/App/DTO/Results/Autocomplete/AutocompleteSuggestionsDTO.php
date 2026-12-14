<?php
/**
 * Description of AutocompleteSuggestionsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results\Autocomplete;

/**
 * The answer of GET /accounts/{account}/autocomplete (DEV-19257). failed: locations or Photon did not answer (down,
 * timed out, breaker open, locations unreachable): the caller may ask the account's paid fallback provider. Not failed
 * and no suggestions: Photon found nothing, and the paid provider is not asked.
 */
class AutocompleteSuggestionsDTO
{
    /**
     * @param  AutocompleteSuggestionDTO[]  $suggestions
     */
    public function __construct(
        private readonly array $suggestions,
        private readonly bool $failed,
    ) {
    }

    public static function failed(): self
    {
        return new self([], true);
    }

    public static function fromArray(array $data): self
    {
        $suggestions = [];
        $suggestionsData = $data['suggestions'] ?? [];
        if (! is_array($suggestionsData)) {
            $suggestionsData = [];
        }
        foreach ($suggestionsData as $suggestionData) {
            if (! is_array($suggestionData)) {
                continue;
            }
            $suggestions[] = AutocompleteSuggestionDTO::fromArray($suggestionData);
        }

        return new self($suggestions, (bool) ($data['failed'] ?? false));
    }

    public function toArray(): array
    {
        $suggestions = [];
        foreach ($this->suggestions as $suggestion) {
            $suggestions[] = $suggestion->toArray();
        }

        return [
            'suggestions' => $suggestions,
            'failed' => $this->isFailed(),
        ];
    }

    /**
     * @return AutocompleteSuggestionDTO[]
     */
    public function getSuggestions(): array
    {
        return $this->suggestions;
    }

    public function isFailed(): bool
    {
        return $this->failed;
    }
}
