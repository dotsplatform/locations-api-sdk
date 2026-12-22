<?php

/**
 * Description of LocationsSampleDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results;

use Dots\Data\DTO;
use Dotsplatform\LocationsApiSdk\Entities\Locations\LocationsList;

class LocationsSampleDTO extends DTO
{
    protected LocationsList $locations;

    protected bool $isLimitReached = false;

    public static function fromArray(array $data): static
    {
        $locations = $data['locations'] ?? [];
        if (! is_array($locations)) {
            $locations = [];
        }

        return parent::fromArray([
            'locations' => LocationsList::fromArray($locations),
            'isLimitReached' => (bool) ($data['isLimitReached'] ?? false),
        ]);
    }

    public static function empty(): static
    {
        return static::fromArray([]);
    }

    public function getLocations(): LocationsList
    {
        return $this->locations;
    }

    public function isLimitReached(): bool
    {
        return $this->isLimitReached;
    }
}
