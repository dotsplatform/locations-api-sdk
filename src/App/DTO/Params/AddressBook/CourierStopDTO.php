<?php
/**
 * Description of CourierStopDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook;

use Dots\Data\DTO;

/**
 * Where the courier stopped when delivering one order. The address is "<city>, <street>, <house>", the same text the
 * caller sends to geocode; near* is the centre of the order's city.
 */
class CourierStopDTO extends DTO
{
    protected string $orderId;

    protected string $accountId;

    protected string $address;

    protected float $nearLatitude;

    protected float $nearLongitude;

    protected float $latitude;

    protected float $longitude;

    protected int $completedAt;

    public function toRequestData(): array
    {
        return [
            'orderId' => $this->getOrderId(),
            'accountId' => $this->getAccountId(),
            'address' => $this->getAddress(),
            'nearLatitude' => $this->getNearLatitude(),
            'nearLongitude' => $this->getNearLongitude(),
            'latitude' => $this->getLatitude(),
            'longitude' => $this->getLongitude(),
            'completedAt' => $this->getCompletedAt(),
        ];
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getNearLatitude(): float
    {
        return $this->nearLatitude;
    }

    public function getNearLongitude(): float
    {
        return $this->nearLongitude;
    }

    public function getLatitude(): float
    {
        return $this->latitude;
    }

    public function getLongitude(): float
    {
        return $this->longitude;
    }

    public function getCompletedAt(): int
    {
        return $this->completedAt;
    }
}
