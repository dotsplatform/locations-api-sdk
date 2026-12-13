<?php
/**
 * Description of GeocodePrecision.php
 *
 * How precise a geocoded point is (DEV-19178). Below `house` the checkout asks the customer to put the delivery point
 * on the map. A result without a precision is unknown.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO;

enum GeocodePrecision: string
{
    case HOUSE = 'house';
    case STREET = 'street';
    case SETTLEMENT = 'settlement';
    case CITY_CENTRE = 'city_centre';

    public function isHouse(): bool
    {
        return $this === self::HOUSE;
    }
}
