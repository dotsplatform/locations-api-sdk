<?php
/**
 * Description of LocationsAddressBookClient.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\Client;

use Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook\StoreCourierStopsParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook\StoreCustomerPinsParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\AddressBook\StoreCourierStopsResultDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\AddressBook\StoreCustomerPinsResultDTO;

/**
 * The address book of the locations service (DEV-19222). A separate interface (like LocationsProviderKeysClient), so
 * the services that implement LocationsClient themselves (livesite's TrackedLocationsClient, stubs) do not break on
 * this SDK version.
 */
interface LocationsAddressBookClient
{
    /**
     * Sends up to StoreCourierStopsParamsDTO::MAX_ITEMS courier stops. Sending the same stops again stores nothing new.
     *
     * @return StoreCourierStopsResultDTO|null null when locations could not be reached or refused the batch: the caller
     *                                         should send the same batch again later
     */
    public function storeAddressBookCourierStops(StoreCourierStopsParamsDTO $dto): ?StoreCourierStopsResultDTO;

    /**
     * Sends up to StoreCustomerPinsParamsDTO::MAX_ITEMS customer pins of delivered orders (DEV-19257). Sending the
     * same pins again stores nothing new.
     *
     * @return StoreCustomerPinsResultDTO|null null when locations could not be reached or refused the batch: the caller
     *                                         should send the same batch again later
     */
    public function storeAddressBookCustomerPins(StoreCustomerPinsParamsDTO $dto): ?StoreCustomerPinsResultDTO;
}
