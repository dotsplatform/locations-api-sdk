<?php
/**
 * Description of StoreCustomerPinsParamsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook;

/**
 * One batch of customer pins for POST /address-book/customer-pins: at most MAX_ITEMS (the locations service refuses
 * larger batches).
 */
class StoreCustomerPinsParamsDTO
{
    public const int MAX_ITEMS = 500;

    /**
     * @param  CustomerPinDTO[]  $customerPins
     */
    public function __construct(
        private readonly array $customerPins,
    ) {
    }

    /**
     * @return CustomerPinDTO[]
     */
    public function getCustomerPins(): array
    {
        return $this->customerPins;
    }

    public function toRequestData(): array
    {
        $items = [];
        foreach ($this->customerPins as $customerPin) {
            $items[] = $customerPin->toRequestData();
        }

        return [
            'items' => $items,
        ];
    }
}
