<?php
/**
 * Description of CustomerPinDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook;

use Dots\Data\DTO;

/**
 * Where the customer put the pin at checkout for one delivered order (DEV-19257). The address is "<city>, <street>,
 * <house>", the same text the caller sends to geocode; near* is the centre of the order's city. One pin alone never
 * confirms an address in the locations address book: it needs a second agreeing pin or a courier stop.
 */
class CustomerPinDTO extends DTO
{
    protected string $orderId;

    protected string $accountId;

    protected string $address;

    protected float $nearLatitude;

    protected float $nearLongitude;

    protected float $latitude;

    protected float $longitude;

    protected int $deliveredAt;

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
            'deliveredAt' => $this->getDeliveredAt(),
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

    public function getDeliveredAt(): int
    {
        return $this->deliveredAt;
    }
}
