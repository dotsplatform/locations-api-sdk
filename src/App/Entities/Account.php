<?php
/**
 * Description of Account.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\Entities;

use Dots\Data\Entity;
use Dotsplatform\LocationsApiSdk\DTO\ProviderType;

class Account extends Entity
{
    protected string $id;

    protected string $name;

    protected string $region;

    protected ProviderType $geoPositionProviderType;

    protected ?ProviderType $autocompleteProviderType;

    protected ProviderType $routeDistancesProviderType;

    protected ?ProviderType $mergeDistancesProviderType = null;

    // null: reverse geocoding uses the geocode provider chain (as before the setting existed).
    protected ?ProviderType $reverseGeocodeProviderType = null;

    // Does the address book answer this account's geocode requests (DEV-19257)? null: the locations default, on where
    // the geocode chain starts with Photon; true / false: set by the account's admin.
    protected ?bool $addressBookAnswering = null;

    public static function fromArray(array $data): static
    {
        $data['geoPositionProviderType'] = ProviderType::from($data['geoPositionProviderType']);
        $data['routeDistancesProviderType'] = ProviderType::from($data['routeDistancesProviderType']);
        if (! empty($data['autocompleteProviderType'])) {
            $data['autocompleteProviderType'] = ProviderType::from($data['autocompleteProviderType']);
        }
        if (! empty($data['mergeDistancesProviderType'])) {
            $data['mergeDistancesProviderType'] = ProviderType::from($data['mergeDistancesProviderType']);
        }
        if (! empty($data['reverseGeocodeProviderType'])) {
            $data['reverseGeocodeProviderType'] = ProviderType::from($data['reverseGeocodeProviderType']);
        }

        return parent::fromArray($data);
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['geoPositionProviderType'] = $this->getGeoPositionProviderType()->value;
        $data['autocompleteProviderType'] = $this->getAutocompleteProviderType()?->value;
        $data['routeDistancesProviderType'] = $this->getRouteDistancesProviderType()->value;
        $data['mergeDistancesProviderType'] = $this->getMergeDistancesProviderType()?->value;
        $data['reverseGeocodeProviderType'] = $this->getReverseGeocodeProviderType()?->value;
        $data['addressBookAnswering'] = $this->getAddressBookAnswering();

        return $data;
    }

    public function getGeoPositionProviderType(): ProviderType
    {
        return $this->geoPositionProviderType;
    }

    public function getAutocompleteProviderType(): ?ProviderType
    {
        return $this->autocompleteProviderType;
    }

    public function getRouteDistancesProviderType(): ProviderType
    {
        return $this->routeDistancesProviderType;
    }

    public function getMergeDistancesProviderType(): ?ProviderType
    {
        return $this->mergeDistancesProviderType;
    }

    public function getReverseGeocodeProviderType(): ?ProviderType
    {
        return $this->reverseGeocodeProviderType;
    }

    public function getAddressBookAnswering(): ?bool
    {
        return $this->addressBookAnswering;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRegion(): string
    {
        return $this->region;
    }
}
