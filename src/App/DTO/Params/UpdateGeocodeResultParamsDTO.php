<?php
/**
 * Description of UpdateGeocodeResultParamsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params;

use Dots\Data\DTO;
use Dots\Distance\Position;

class UpdateGeocodeResultParamsDTO extends DTO
{
    protected string $accountId;

    protected string $address;

    protected Position $position;

    /**
     * Centre of the city of the order. With it, a fix for one of two places with the same name (two villages
     * «Новосілки» in different regions) does not move the point of the other one. Both coordinates or none.
     */
    protected ?float $nearLatitude = null;

    protected ?float $nearLongitude = null;

    public static function fromArray(array $data): static
    {
        $data['position'] = Position::fromArray($data['position'] ?? []);

        return parent::fromArray($data);
    }

    public function toRequestData(): array
    {
        $requestData = [
            'address' => $this->getAddress(),
            'latitude' => $this->getPosition()->getLatitude(),
            'longitude' => $this->getPosition()->getLongitude(),
        ];

        if ($this->hasNearPosition()) {
            $requestData['nearLatitude'] = $this->getNearLatitude();
            $requestData['nearLongitude'] = $this->getNearLongitude();
        }

        return $requestData;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getPosition(): Position
    {
        return $this->position;
    }

    public function getNearLatitude(): ?float
    {
        return $this->nearLatitude;
    }

    public function getNearLongitude(): ?float
    {
        return $this->nearLongitude;
    }

    public function hasNearPosition(): bool
    {
        if ($this->nearLatitude === null) {
            return false;
        }

        return $this->nearLongitude !== null;
    }
}
