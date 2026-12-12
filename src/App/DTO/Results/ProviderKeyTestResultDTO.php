<?php
/**
 * Description of ProviderKeyTestResultDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results;

use Dots\Data\DTO;
use Dotsplatform\LocationsApiSdk\DTO\ProviderKeyTestOperation;

/**
 * The answer of the provider to one tested operation, as locations got it.
 * status is the provider's own status (Google: OK, REQUEST_DENIED, ...) or one of locations':
 * HTTP_<code>, TIMEOUT, CONNECTION_ERROR, EMPTY_RESPONSE, NOT_FOUND, UNSUPPORTED (the provider has no such
 * operation); the SDK adds LOCATIONS_UNAVAILABLE.
 *
 * Autocomplete: suggestionsCount, the first suggestion in address. Place details: rating, userRatingCount, the
 * place's name and address in address.
 */
class ProviderKeyTestResultDTO extends DTO
{
    public const string STATUS_LOCATIONS_UNAVAILABLE = 'LOCATIONS_UNAVAILABLE';

    protected ProviderKeyTestOperation $operation;

    protected bool $successful = false;

    protected string $status = '';

    protected ?string $message = null;

    protected ?int $durationMs = null;

    protected ?float $latitude = null;

    protected ?float $longitude = null;

    protected ?string $address = null;

    protected ?int $distanceMeters = null;

    protected ?int $durationSeconds = null;

    protected ?int $suggestionsCount = null;

    protected ?float $rating = null;

    protected ?int $userRatingCount = null;

    public static function fromArray(array $data): static
    {
        if (is_string($data['operation'] ?? null)) {
            $data['operation'] = ProviderKeyTestOperation::from($data['operation']);
        }
        $data['durationMs'] = self::toNullableInt($data['durationMs'] ?? null);
        $data['distanceMeters'] = self::toNullableInt($data['distanceMeters'] ?? null);
        $data['durationSeconds'] = self::toNullableInt($data['durationSeconds'] ?? null);
        $data['latitude'] = self::toNullableFloat($data['latitude'] ?? null);
        $data['longitude'] = self::toNullableFloat($data['longitude'] ?? null);
        $data['suggestionsCount'] = self::toNullableInt($data['suggestionsCount'] ?? null);
        $data['rating'] = self::toNullableFloat($data['rating'] ?? null);
        $data['userRatingCount'] = self::toNullableInt($data['userRatingCount'] ?? null);

        return parent::fromArray($data);
    }

    private static function toNullableInt(mixed $value): ?int
    {
        if (! is_numeric($value)) {
            return null;
        }

        return (int) round((float) $value);
    }

    private static function toNullableFloat(mixed $value): ?float
    {
        if (! is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }

    public static function locationsUnavailable(ProviderKeyTestOperation $operation): static
    {
        return static::fromArray([
            'operation' => $operation,
            'successful' => false,
            'status' => self::STATUS_LOCATIONS_UNAVAILABLE,
        ]);
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['operation'] = $this->getOperation()->value;

        return $data;
    }

    public function getOperation(): ProviderKeyTestOperation
    {
        return $this->operation;
    }

    public function isSuccessful(): bool
    {
        return $this->successful;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getDurationMs(): ?int
    {
        return $this->durationMs;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getDistanceMeters(): ?int
    {
        return $this->distanceMeters;
    }

    public function getDurationSeconds(): ?int
    {
        return $this->durationSeconds;
    }

    public function getSuggestionsCount(): ?int
    {
        return $this->suggestionsCount;
    }

    public function getRating(): ?float
    {
        return $this->rating;
    }

    public function getUserRatingCount(): ?int
    {
        return $this->userRatingCount;
    }
}
