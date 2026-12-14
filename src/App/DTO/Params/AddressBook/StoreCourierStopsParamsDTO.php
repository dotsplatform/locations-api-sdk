<?php
/**
 * Description of StoreCourierStopsParamsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook;

/**
 * One batch of courier stops for POST /address-book/courier-stops: at most MAX_ITEMS (the locations service refuses
 * larger batches).
 */
class StoreCourierStopsParamsDTO
{
    public const int MAX_ITEMS = 500;

    /**
     * @param  CourierStopDTO[]  $courierStops
     */
    public function __construct(
        private readonly array $courierStops,
    ) {
    }

    /**
     * @return CourierStopDTO[]
     */
    public function getCourierStops(): array
    {
        return $this->courierStops;
    }

    public function toRequestData(): array
    {
        $items = [];
        foreach ($this->courierStops as $courierStop) {
            $items[] = $courierStop->toRequestData();
        }

        return [
            'items' => $items,
        ];
    }
}
