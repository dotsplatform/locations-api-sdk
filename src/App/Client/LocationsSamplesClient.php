<?php
/**
 * Description of LocationsSamplesClient.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\Client;

use Dotsplatform\LocationsApiSdk\DTO\Params\Locations\SampleLocationsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\LocationsSampleDTO;

/**
 * A separate interface, so the services that implement LocationsClient themselves (livesite's TrackedLocationsClient,
 * clients-api and livesite stubs) do not break on this version.
 */
interface LocationsSamplesClient
{
    /**
     * Never throws: when locations cannot answer, the sample is empty.
     */
    public function sampleLocations(SampleLocationsDTO $dto): LocationsSampleDTO;
}
