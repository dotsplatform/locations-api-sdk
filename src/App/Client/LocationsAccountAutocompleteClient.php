<?php
/**
 * Description of LocationsAccountAutocompleteClient.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\Client;

use Dotsplatform\LocationsApiSdk\DTO\Params\AutocompleteParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\Autocomplete\AccountAutocompleteSuggestionsDTO;

/**
 * A separate interface, so the services that implement LocationsClient themselves (livesite's TrackedLocationsClient,
 * stubs) do not break on this version.
 */
interface LocationsAccountAutocompleteClient
{
    /**
     * Never throws: when locations cannot answer, the result is failed (isFailed()).
     */
    public function accountAutocomplete(AutocompleteParamsDTO $dto): AccountAutocompleteSuggestionsDTO;
}
