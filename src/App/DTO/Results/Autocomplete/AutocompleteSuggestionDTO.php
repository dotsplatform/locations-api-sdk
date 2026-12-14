<?php
/**
 * Description of AutocompleteSuggestionDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results\Autocomplete;

use Dots\Data\DTO;
use Dotsplatform\LocationsApiSdk\DTO\GeocodePrecision;

/**
 * One address suggestion (DEV-19257): a street (precision street, houseNumber empty) or a house (precision house).
 * locality is the settlement of the street (a suburb village keeps its own name), latitude / longitude its point: the
 * checkout centres the pin map on it, it is never used as the delivery point by itself.
 */
class AutocompleteSuggestionDTO extends DTO
{
    protected string $title = '';

    protected string $street = '';

    protected string $houseNumber = '';

    protected string $locality = '';

    protected ?float $latitude = null;

    protected ?float $longitude = null;

    protected ?GeocodePrecision $precision = null;

    public static function fromArray(array $data): static
    {
        $data['precision'] = self::parsePrecision($data['precision'] ?? null);

        return parent::fromArray($data);
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['precision'] = $this->getPrecision()?->value;

        return $data;
    }

    /**
     * A value this SDK does not know yet is read as unknown, so a newer locations release never breaks the caller.
     */
    private static function parsePrecision(mixed $precision): ?GeocodePrecision
    {
        if ($precision instanceof GeocodePrecision) {
            return $precision;
        }
        if (! is_string($precision)) {
            return null;
        }

        return GeocodePrecision::tryFrom($precision);
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function getHouseNumber(): string
    {
        return $this->houseNumber;
    }

    public function getLocality(): string
    {
        return $this->locality;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function getPrecision(): ?GeocodePrecision
    {
        return $this->precision;
    }
}
