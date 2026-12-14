<?php
/**
 * Description of LocationsAutocompleteClient.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\Client;

use Dotsplatform\LocationsApiSdk\DTO\Params\AutocompleteParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\Autocomplete\AutocompleteSuggestionsDTO;

/**
 * Address suggestions answered by the locations service itself, from our own Photon (DEV-19257), for the accounts
 * whose autocompleteProviderType is photon. A separate interface (like LocationsAddressBookClient), so the services
 * that implement LocationsClient themselves (livesite's TrackedLocationsClient, stubs) do not break on this version.
 */
interface LocationsAutocompleteClient
{
    /**
     * Never throws. When locations or Photon could not answer, the result is failed (isFailed()): the caller may ask
     * the account's fallback provider (AutocompleteResponseDTO::getFallbackProvider()) for this query. An answer
     * without suggestions that is not failed means "Photon found nothing": no paid fallback then.
     */
    public function autocomplete(AutocompleteParamsDTO $dto): AutocompleteSuggestionsDTO;
}
