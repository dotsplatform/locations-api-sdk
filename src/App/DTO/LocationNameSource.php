<?php

/**
 * Description of LocationNameSource.php
 *
 * Where the display name of a stored location came from (DEV-19071). A name the customer typed is not trusted: it may
 * be in another language or misspelled, so it is never shown to other customers as a reverse geocode answer.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO;

enum LocationNameSource: string
{
    case PROVIDER = 'provider';
    case PHOTON = 'photon';
    case CUSTOMER = 'customer';
    case OPERATOR = 'operator';

    public function isTrusted(): bool
    {
        return $this !== self::CUSTOMER;
    }
}
