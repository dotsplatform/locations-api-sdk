<?php
/**
 * Description of ProviderKeyTestOperation.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO;

/**
 * What a provider API key is tested for: POST /accounts/{account}/providers/{type}/test-key.
 */
enum ProviderKeyTestOperation: string
{
    case GEOCODE = 'geocode';
    case REVERSE_GEOCODE = 'reverse_geocode';
    case DISTANCE = 'distance';
}
