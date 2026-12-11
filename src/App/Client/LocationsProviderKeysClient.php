<?php
/**
 * Description of LocationsProviderKeysClient.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\Client;

use Dotsplatform\LocationsApiSdk\DTO\Params\TestProviderKeyParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\ProviderKeyTestResults;

/**
 * A separate interface (like LocationsPlacesClient), so the services that implement LocationsClient in their own
 * stubs (clients-api, deliveries) do not break on this SDK version.
 */
interface LocationsProviderKeysClient
{
    /**
     * Calls the provider with the given key only (not the account's provider chain) and returns one result per
     * requested operation. When locations cannot be reached, every result has status LOCATIONS_UNAVAILABLE.
     */
    public function testProviderKey(TestProviderKeyParamsDTO $dto): ProviderKeyTestResults;
}
