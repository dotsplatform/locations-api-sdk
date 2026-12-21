<?php

/**
 * Description of Location.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bogdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\Entities\Locations;

use Dots\Data\Entity;
use Dots\Distance\Position;
use Dotsplatform\LocationsApiSdk\DTO\LocationNameSource;
use Dotsplatform\LocationsApiSdk\DTO\LocationSource;

class Location extends Entity
{
    protected string $id;

    protected string $searchKey;

    protected string $geoCityId;

    protected string $address;

    protected string $city;

    protected string $street;

    protected ?string $number;

    protected ?string $zip;

    protected LocationSource $source;

    protected ?LocationNameSource $nameSource = null;

    protected ?string $searchAddress = null;

    protected string $lang = 'uk';

    protected Position $position;

    public static function fromArray(array $data): static
    {
        $data['nameSource'] = self::parseNameSource($data['nameSource'] ?? null);

        return parent::fromArray($data);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getSearchKey(): string
    {
        return $this->searchKey;
    }

    public function getGeoCityId(): string
    {
        return $this->geoCityId;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function getZip(): ?string
    {
        return $this->zip;
    }

    public function getSource(): LocationSource
    {
        return $this->source;
    }

    public function getNameSource(): ?LocationNameSource
    {
        return $this->nameSource;
    }

    public function getSearchAddress(): ?string
    {
        return $this->searchAddress;
    }

    public function getSearchText(): string
    {
        if ($this->searchAddress) {
            return $this->searchAddress;
        }

        return $this->address;
    }

    public function isNameTrusted(): bool
    {
        if ($this->nameSource === null) {
            return false;
        }

        return $this->nameSource->isTrusted();
    }

    public function getLang(): string
    {
        return $this->lang;
    }

    public function getPosition(): Position
    {
        return $this->position;
    }

    /**
     * A value this SDK does not know yet is read as unknown, so a newer locations release never breaks the caller.
     */
    private static function parseNameSource(mixed $nameSource): ?LocationNameSource
    {
        if ($nameSource instanceof LocationNameSource) {
            return $nameSource;
        }
        if (! is_string($nameSource)) {
            return null;
        }

        return LocationNameSource::tryFrom($nameSource);
    }
}
