<?php
/**
 * Description of GeocodeResultDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results;

use Dots\Data\DTO;
use Dots\Distance\Position;
use Dotsplatform\LocationsApiSdk\DTO\GeocodePrecision;
use Dotsplatform\LocationsApiSdk\DTO\ProviderType;

class GeocodeResultDTO extends DTO
{
    protected ?ProviderType $provider;

    protected ?Position $position;

    protected ?int $geocodedTime = null;

    // How precise the point is; null when the locations service did not tell (an older release or an unknown value)
    protected ?GeocodePrecision $precision = null;

    public static function fromArray(array $data): static
    {
        $data['provider'] = self::parseProvider($data['provider'] ?? null);
        if (! empty($data['position'])) {
            $data['position'] = Position::fromArray($data['position']);
        }
        $data['precision'] = self::parsePrecision($data['precision'] ?? null);

        return parent::fromArray($data);
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['provider'] = $this->getProvider()?->value;
        $data['precision'] = $this->getPrecision()?->value;

        return $data;
    }

    /**
     * A provider this SDK does not know yet is read as unknown (null), like the precision: a newer locations release
     * that answers with a new source never breaks the caller.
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

    public function getProvider(): ?ProviderType
    {
        return $this->provider;
    }

    public function getPrecision(): ?GeocodePrecision
    {
        return $this->precision;
    }

    public function getGeocodedTime(): ?int
    {
        return $this->geocodedTime;
    }

    public function getLatitude(): ?float
    {
        return $this->getPosition()?->getLatitude();
    }

    public function getLongitude(): ?float
    {
        return $this->getPosition()?->getLongitude();
    }

    public function isValid(): bool
    {
        return (bool) $this->getPosition()?->isValid();
    }

    public function getPosition(): ?Position
    {
        return $this->position;
    }
}
