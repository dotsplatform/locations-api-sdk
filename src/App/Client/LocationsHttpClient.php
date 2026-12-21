<?php
/**
 * Description of LocationsHttpClient.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\Client;

use Dotsplatform\LocationsApiSdk\DTO\Params\Locations\SampleLocationsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\LocationsSampleDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook\StoreCourierStopsParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook\StoreCustomerPinsParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\AutocompleteParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\CheckPositionInPolygonParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\FilterPolygonsForPositionParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\GeocodeParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\GetBatchDistanceDataParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\GetDistanceDataParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\Locations\SearchLocationsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\Locations\StoreLocationDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\RequestReports\RequestReportsFilterParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\RequestReports\RequestReportsSummaryParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\ReverseGeocodeParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\StoreProviderDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\TestProviderKeyParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\UpdateGeocodeResultParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\ProviderType;
use Dotsplatform\LocationsApiSdk\DTO\Results\AddressBook\StoreCourierStopsResultDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\AddressBook\StoreCustomerPinsResultDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\Autocomplete\AccountAutocompleteSuggestionsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\Autocomplete\AutocompleteSuggestionsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\AutocompleteResponseDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\BatchDistanceResults;
use Dotsplatform\LocationsApiSdk\DTO\Results\DistanceResults;
use Dotsplatform\LocationsApiSdk\DTO\Results\GeocodeResultDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\PlaceDetailsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Results\ProviderKeyTestResults;
use Dotsplatform\LocationsApiSdk\DTO\Results\ReverseGeocodeResultDTO;
use Dotsplatform\LocationsApiSdk\Entities\Account;
use Dotsplatform\LocationsApiSdk\Entities\City;
use Dotsplatform\LocationsApiSdk\Entities\GeoCity;
use Dotsplatform\LocationsApiSdk\Entities\GoogleProvider;
use Dotsplatform\LocationsApiSdk\Entities\HereProvider;
use Dotsplatform\LocationsApiSdk\Entities\Locations\Location;
use Dotsplatform\LocationsApiSdk\Entities\Locations\LocationsList;
use Dotsplatform\LocationsApiSdk\Entities\Provider;
use Dotsplatform\LocationsApiSdk\Entities\VisicomProvider;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

class LocationsHttpClient implements LocationsClient, LocationsPlacesClient, LocationsProviderKeysClient, LocationsAddressBookClient, LocationsAutocompleteClient, LocationsAccountAutocompleteClient, LocationsSamplesClient
{
    private const INTERNAL_GATEWAY_TOKEN_HEADER = 'X-Internal-Gateway-Token';

    private const SHOW_ACCOUNT_URL_TEMPLATE = '/accounts/%s';

    private const STORE_ACCOUNT_URL_TEMPLATE = '/accounts';

    private const STORE_GEO_CITY_URL_TEMPLATE = '/geo-cities';

    private const SEARCH_LOCATIONS_URL_TEMPLATE = '/locations';

    private const string SAMPLE_LOCATIONS_URL_TEMPLATE = '/location-samples';

    private const SHOW_LOCATION_URL_TEMPLATE = '/locations/%s';

    private const CREATE_LOCATIONS_URL_TEMPLATE = '/locations';

    private const UPDATE_LOCATIONS_URL_TEMPLATE = '/locations/%s';

    private const DELETE_LOCATIONS_URL_TEMPLATE = '/locations/%s';

    private const STORE_CITY_URL_TEMPLATE = '/accounts/%s/cities';

    private const DELETE_CITY_URL_TEMPLATE = '/accounts/%s/cities/%s';

    private const SHOW_PROVIDER_URL_TEMPLATE = '/accounts/%s/providers/%s';

    private const SHOW_AUTOCOMPLETE_DATA = '/accounts/%s/providers/autocomplete-data';

    private const AUTOCOMPLETE_URL_TEMPLATE = '/accounts/%s/autocomplete';

    /**
     * A suggestion is asked while the customer types: locations gives Photon ~0.4 s, so a slower answer is dropped
     * and the caller may ask the paid fallback provider instead of making the customer wait.
     */
    private const AUTOCOMPLETE_TIMEOUT_SECONDS = 1.5;

    private const AUTOCOMPLETE_CONNECT_TIMEOUT_SECONDS = 0.5;

    private const string ACCOUNT_AUTOCOMPLETE_URL_TEMPLATE = '/accounts/%s/address-suggestions';

    /**
     * Longer than AUTOCOMPLETE_TIMEOUT_SECONDS: locations may answer from a paid provider (Google / HERE), which is
     * slower than our own Photon.
     */
    private const float ACCOUNT_AUTOCOMPLETE_TIMEOUT_SECONDS = 3.0;

    private const float ACCOUNT_AUTOCOMPLETE_CONNECT_TIMEOUT_SECONDS = 0.5;

    private const STORE_PROVIDER_URL_TEMPLATE = '/accounts/%s/providers/%s';

    private const TEST_PROVIDER_KEY_URL_TEMPLATE = '/accounts/%s/providers/%s/test-key';

    /**
     * Up to three provider calls, each with locations' own provider timeout.
     */
    private const TEST_PROVIDER_KEY_TIMEOUT_SECONDS = 30;

    private const PLACE_DETAILS_URL_TEMPLATE = '/accounts/%s/places/%s';

    private const GEOCODE_URL_TEMPLATE = '/accounts/%s/geocode';

    private const REVERSE_GEOCODE_URL_TEMPLATE = '/accounts/%s/reverse-geocode';

    private const UPDATE_GEOCODE_RESULTS_URL_TEMPLATE = '/accounts/%s/geocode';

    private const DISTANCE_DATA_URL_TEMPLATE = '/accounts/%s/distance';

    private const BATCH_DISTANCE_DATA_URL_TEMPLATE = '/accounts/%s/distance/batch';

    private const CHECK_COORDINATES_IN_POLYGON_URL_TEMPLATE = '/accounts/%s/coordinates-for-polygon';

    private const FILTER_SUITABLE_POLYGONS_URL_TEMPLATE = '/accounts/%s/filter-polygons';

    private const REQUEST_REPORTS_URL = '/request-reports';

    private const REQUEST_REPORTS_SUMMARY_URL = '/request-reports/summary';

    private const STORE_ADDRESS_BOOK_COURIER_STOPS_URL = '/address-book/courier-stops';

    private const STORE_ADDRESS_BOOK_CUSTOMER_PINS_URL = '/address-book/customer-pins';

    /**
     * A batch of 500 stops (or customer pins) is a few indexed queries on the locations side; the default timeout is
     * the same as for every other call.
     */
    private const STORE_ADDRESS_BOOK_COURIER_STOPS_TIMEOUT_SECONDS = 30;

    /**
     * A shared connection is replaced at least this often, so a rotated API Gateway IP is picked up.
     */
    private const MAX_CONNECTION_LIFETIME_SECONDS = 300;

    /**
     * How many idle connections the shared pool keeps (all hosts together). curl's default is 5 and the share has one
     * pool for the whole worker, so with more than 5 hosts called (livesite, notifications, cashback, payments, ...)
     * every call closed the oldest connection and the pool kept almost nothing. The host apps use the same number.
     */
    private const MAX_CACHED_CONNECTIONS = 32;

    /**
     * Built on the first call and reused: curl keeps the connection to locations open, so later calls (and later
     * requests of a long-running worker, e.g. Octane, with the client bound as a singleton) skip the TCP + TLS
     * handshake, about 15 ms per call measured from a Lambda in the same region.
     */
    private ?Client $client = null;

    public function storeAccount(Account $account): void
    {
        $url = $this->generateUrl(self::STORE_ACCOUNT_URL_TEMPLATE);
        try {
            $this->makeClient()->post($url, [
                'json' => $account->toArray(),
            ]);
        } catch (Exception|GuzzleException) {
            return;
        }
    }

    public function findAccount(string $accountId): ?Account
    {
        $url = $this->generateUrl(self::SHOW_ACCOUNT_URL_TEMPLATE, [
            $accountId,
        ]);

        try {
            $response = $this->makeClient()->get($url, [
            ]);
        } catch (Exception|GuzzleException) {
            return null;
        }
        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return null;
        }

        return Account::fromArray($data);
    }

    public function storeGeoCity(GeoCity $geoCity): void
    {
        $url = $this->generateUrl(self::STORE_GEO_CITY_URL_TEMPLATE);
        try {
            $this->makeClient()->post($url, [
                'json' => $geoCity->toArray(),
            ]);
        } catch (Exception|GuzzleException) {
            return;
        }
    }

    public function searchLocations(SearchLocationsDTO $dto): LocationsList
    {
        $url = $this->generateUrl(self::SEARCH_LOCATIONS_URL_TEMPLATE);
        try {
            $response = $this->makeClient()->get($url, [
                'json' => $dto->toArray(),
            ]);
        } catch (Exception|GuzzleException) {
            return LocationsList::empty();
        }

        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return LocationsList::empty();
        }

        return LocationsList::fromArray($data);
    }

    public function sampleLocations(SampleLocationsDTO $dto): LocationsSampleDTO
    {
        try {
            $response = $this->makeClient()->get(self::SAMPLE_LOCATIONS_URL_TEMPLATE, [
                'json' => $dto->toArray(),
            ]);
        } catch (Exception|GuzzleException) {
            return LocationsSampleDTO::empty();
        }

        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return LocationsSampleDTO::empty();
        }

        return LocationsSampleDTO::fromArray($data);
    }

    public function findLocation(string $id): ?Location
    {
        $url = $this->generateUrl(self::SHOW_LOCATION_URL_TEMPLATE, [
            $id,
        ]);
        try {
            $response = $this->makeClient()->get($url);
        } catch (Exception|GuzzleException) {
            return null;
        }

        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return null;
        }

        return Location::fromArray($data);
    }

    public function createLocation(StoreLocationDTO $dto): ?string
    {
        $url = $this->generateUrl(self::CREATE_LOCATIONS_URL_TEMPLATE);
        try {
            $response = $this->makeClient()->post($url, [
                'json' => $dto->toArray(),
            ]);
        } catch (Exception|GuzzleException) {
            return null;
        }
        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return null;
        }

        return $data['id'] ?? null;
    }

    public function updateLocation(string $id, StoreLocationDTO $dto): ?string
    {
        $url = $this->generateUrl(self::UPDATE_LOCATIONS_URL_TEMPLATE, [
            $id,
        ]);
        try {
            $response = $this->makeClient()->put($url, [
                'json' => $dto->toArray(),
            ]);
        } catch (Exception|GuzzleException) {
            return null;
        }

        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return null;
        }

        return $data['id'] ?? null;
    }

    public function deleteLocation(string $id): void
    {
        $url = $this->generateUrl(self::DELETE_LOCATIONS_URL_TEMPLATE, [
            $id,
        ]);
        try {
            $this->makeClient()->delete($url);
        } catch (Exception|GuzzleException) {
            return;
        }
    }

    public function storeCity(City $city): void
    {
        $url = $this->generateUrl(self::STORE_CITY_URL_TEMPLATE, [
            $city->getAccountId(),
        ]);
        try {
            $this->makeClient()->post($url, [
                'json' => $city->toArray(),
            ]);
        } catch (Exception|GuzzleException) {
            return;
        }
    }

    public function deleteCity(string $accountId, string $id): void
    {
        $url = $this->generateUrl(self::DELETE_CITY_URL_TEMPLATE, [
            $accountId,
            $id,
        ]);
        try {
            $this->makeClient()->delete($url);
        } catch (Exception|GuzzleException) {
            return;
        }
    }

    public function storeProvider(StoreProviderDTO $dto): void
    {
        $url = $this->generateUrl(self::STORE_PROVIDER_URL_TEMPLATE, [
            $dto->getAccountId(),
            $dto->getProviderType()->value,
        ]);
        try {
            $this->makeClient()->post($url, [
                'json' => $dto->toArray(),
            ]);
        } catch (Exception|GuzzleException) {
            return;
        }
    }

    public function findHereProvider(string $accountId): ?HereProvider
    {
        $provider = $this->findProvider($accountId, ProviderType::HERE->value);
        if (! $provider) {
            return null;
        }

        return HereProvider::fromProvider($provider);
    }

    public function findGoogleProvider(string $accountId): ?GoogleProvider
    {
        $provider = $this->findProvider($accountId, ProviderType::GOOGLE->value);
        if (! $provider) {
            return null;
        }

        return GoogleProvider::fromProvider($provider);
    }

    public function findVisicomProvider(string $accountId): ?VisicomProvider
    {
        $provider = $this->findProvider($accountId, ProviderType::VISICOM->value);
        if (! $provider) {
            return null;
        }

        return VisicomProvider::fromProvider($provider);
    }

    public function findProvider(string $accountId, string $providerType): ?Provider
    {
        $url = $this->generateUrl(self::SHOW_PROVIDER_URL_TEMPLATE, [
            $accountId,
            $providerType,
        ]);
        try {
            $response = $this->makeClient()->get($url);
        } catch (Exception|GuzzleException) {
            return null;
        }
        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return null;
        }

        return Provider::fromArray($data);
    }

    public function testProviderKey(TestProviderKeyParamsDTO $dto): ProviderKeyTestResults
    {
        $url = $this->generateUrl(self::TEST_PROVIDER_KEY_URL_TEMPLATE, [
            $dto->getAccountId(),
            $dto->getProviderType()->value,
        ]);
        try {
            $response = $this->makeClient()->post($url, [
                'json' => $dto->toRequestData(),
                'timeout' => self::TEST_PROVIDER_KEY_TIMEOUT_SECONDS,
            ]);
        } catch (Exception|GuzzleException) {
            return ProviderKeyTestResults::locationsUnavailable($dto->getOperations());
        }

        $data = $this->decodeResponse($response);
        if (empty($data['results']) || ! is_array($data['results'])) {
            return ProviderKeyTestResults::locationsUnavailable($dto->getOperations());
        }

        return ProviderKeyTestResults::fromArray($data['results']);
    }

    public function autoCompleteData(string $accountId): AutocompleteResponseDTO
    {
        $url = $this->generateUrl(self::SHOW_AUTOCOMPLETE_DATA, [
            $accountId,
        ]);
        try {
            $response = $this->makeClient()->get($url);
        } catch (Exception|GuzzleException) {
            return AutocompleteResponseDTO::empty();
        }
        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return AutocompleteResponseDTO::empty();
        }

        return AutocompleteResponseDTO::fromArray($data);
    }

    public function autocomplete(AutocompleteParamsDTO $dto): AutocompleteSuggestionsDTO
    {
        $url = $this->generateUrl(self::AUTOCOMPLETE_URL_TEMPLATE, [
            $dto->getAccountId(),
        ]);
        try {
            $response = $this->makeClient()->get($url, [
                'query' => $dto->toRequestData(),
                'timeout' => self::AUTOCOMPLETE_TIMEOUT_SECONDS,
                'connect_timeout' => self::AUTOCOMPLETE_CONNECT_TIMEOUT_SECONDS,
            ]);
        } catch (Exception|GuzzleException) {
            return AutocompleteSuggestionsDTO::failed();
        }

        $data = $this->decodeResponse($response);
        if (! array_key_exists('suggestions', $data)) {
            return AutocompleteSuggestionsDTO::failed();
        }

        return AutocompleteSuggestionsDTO::fromArray($data);
    }

    public function accountAutocomplete(AutocompleteParamsDTO $dto): AccountAutocompleteSuggestionsDTO
    {
        $url = $this->generateUrl(self::ACCOUNT_AUTOCOMPLETE_URL_TEMPLATE, [
            $dto->getAccountId(),
        ]);
        try {
            $response = $this->makeClient()->get($url, [
                'query' => $dto->toRequestData(),
                'timeout' => self::ACCOUNT_AUTOCOMPLETE_TIMEOUT_SECONDS,
                'connect_timeout' => self::ACCOUNT_AUTOCOMPLETE_CONNECT_TIMEOUT_SECONDS,
            ]);
        } catch (Exception|GuzzleException) {
            return AccountAutocompleteSuggestionsDTO::failed();
        }

        $data = $this->decodeResponse($response);
        if (! array_key_exists('suggestions', $data)) {
            return AccountAutocompleteSuggestionsDTO::failed();
        }

        return AccountAutocompleteSuggestionsDTO::fromArray($data);
    }

    public function placeDetails(string $accountId, string $placeId): PlaceDetailsDTO
    {
        $url = $this->generateUrl(self::PLACE_DETAILS_URL_TEMPLATE, [
            $accountId,
            rawurlencode($placeId),
        ]);
        try {
            $response = $this->makeClient()->get($url);
        } catch (Exception|GuzzleException) {
            return PlaceDetailsDTO::empty();
        }
        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return PlaceDetailsDTO::empty();
        }

        return PlaceDetailsDTO::fromArray($data);
    }

    public function geocode(GeocodeParamsDTO $dto): GeocodeResultDTO
    {
        $url = $this->generateUrl(self::GEOCODE_URL_TEMPLATE, [
            $dto->getAccountId(),
        ]);

        try {
            $response = $this->makeClient()->get($url, [
                'json' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
            return GeocodeResultDTO::empty();
        }

        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return GeocodeResultDTO::empty();
        }

        $data['position'] = [
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
        ];

        return GeocodeResultDTO::fromArray($data);
    }

    public function reverseGeocode(ReverseGeocodeParamsDTO $dto): ReverseGeocodeResultDTO
    {
        $url = $this->generateUrl(self::REVERSE_GEOCODE_URL_TEMPLATE, [
            $dto->getAccountId(),
        ]);

        try {
            $response = $this->makeClient()->get($url, [
                'json' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
            return ReverseGeocodeResultDTO::empty();
        }

        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return ReverseGeocodeResultDTO::empty();
        }

        return ReverseGeocodeResultDTO::fromArray($data);
    }

    public function updateGeocodeResults(UpdateGeocodeResultParamsDTO $dto): void
    {
        $url = $this->generateUrl(self::UPDATE_GEOCODE_RESULTS_URL_TEMPLATE, [
            $dto->getAccountId(),
        ]);

        try {
            $this->makeClient()->put($url, [
                'json' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
        }
    }

    public function storeAddressBookCourierStops(StoreCourierStopsParamsDTO $dto): ?StoreCourierStopsResultDTO
    {
        $url = $this->generateUrl(self::STORE_ADDRESS_BOOK_COURIER_STOPS_URL);
        try {
            $response = $this->makeClient()->post($url, [
                'json' => $dto->toRequestData(),
                'timeout' => self::STORE_ADDRESS_BOOK_COURIER_STOPS_TIMEOUT_SECONDS,
            ]);
        } catch (Exception|GuzzleException) {
            return null;
        }

        $data = $this->decodeResponse($response);
        if (! isset($data['received'])) {
            return null;
        }

        return StoreCourierStopsResultDTO::fromArray([
            'received' => (int) $data['received'],
            'stored' => (int) ($data['stored'] ?? 0),
            'skipped' => (int) ($data['skipped'] ?? 0),
        ]);
    }

    public function storeAddressBookCustomerPins(StoreCustomerPinsParamsDTO $dto): ?StoreCustomerPinsResultDTO
    {
        $url = $this->generateUrl(self::STORE_ADDRESS_BOOK_CUSTOMER_PINS_URL);
        try {
            $response = $this->makeClient()->post($url, [
                'json' => $dto->toRequestData(),
                'timeout' => self::STORE_ADDRESS_BOOK_COURIER_STOPS_TIMEOUT_SECONDS,
            ]);
        } catch (Exception|GuzzleException) {
            return null;
        }

        $data = $this->decodeResponse($response);
        if (! isset($data['received'])) {
            return null;
        }

        return StoreCustomerPinsResultDTO::fromArray([
            'received' => (int) $data['received'],
            'stored' => (int) ($data['stored'] ?? 0),
            'skipped' => (int) ($data['skipped'] ?? 0),
        ]);
    }

    public function distanceData(string $accountId, GetDistanceDataParamsDTO $dto): DistanceResults
    {
        $url = $this->generateUrl(self::DISTANCE_DATA_URL_TEMPLATE, [
            $accountId,
        ]);

        try {
            $response = $this->makeClient()->get($url, [
                'json' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
            return DistanceResults::empty();
        }

        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return DistanceResults::empty();
        }

        return DistanceResults::fromArray($data);
    }

    public function batchDistanceData(GetBatchDistanceDataParamsDTO $dto): BatchDistanceResults
    {
        $url = $this->generateUrl(self::BATCH_DISTANCE_DATA_URL_TEMPLATE, [
            $dto->getAccountId(),
        ]);

        try {
            $response = $this->makeClient()->post($url, [
                'json' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
            return BatchDistanceResults::empty();
        }

        $data = $this->decodeResponse($response);
        if (empty($data)) {
            return BatchDistanceResults::empty();
        }

        return BatchDistanceResults::fromArray($data);
    }

    public function isPositionInPolygon(CheckPositionInPolygonParamsDTO $dto): bool
    {
        $url = $this->generateUrl(self::CHECK_COORDINATES_IN_POLYGON_URL_TEMPLATE, [
            $dto->getAccountId(),
        ]);

        try {
            $response = $this->makeClient()->get($url, [
                'json' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
            return false;
        }

        $data = $this->decodeResponse($response);
        if (empty($data['valid'])) {
            return false;
        }

        return (bool) $data['valid'];
    }

    public function filterSuitablePolygons(FilterPolygonsForPositionParamsDTO $dto): array
    {
        $url = $this->generateUrl(self::FILTER_SUITABLE_POLYGONS_URL_TEMPLATE, [
            $dto->getAccountId(),
        ]);

        try {
            $response = $this->makeClient()->get($url, [
                'json' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
            return [];
        }

        return $this->decodeResponse($response);
    }

    public function getRequestReports(RequestReportsFilterParamsDTO $dto): array
    {
        $url = $this->generateUrl(self::REQUEST_REPORTS_URL);
        try {
            $response = $this->makeClient()->get($url, [
                'query' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
            return [];
        }

        $data = $this->decodeResponse($response);

        return $data['data'] ?? [];
    }

    public function getRequestReportsSummary(RequestReportsSummaryParamsDTO $dto): array
    {
        $url = $this->generateUrl(self::REQUEST_REPORTS_SUMMARY_URL);
        try {
            $response = $this->makeClient()->get($url, [
                'query' => $dto->toRequestData(),
            ]);
        } catch (Exception|GuzzleException) {
            return [];
        }

        $data = $this->decodeResponse($response);

        return $data['data'] ?? [];
    }

    private function generateUrl(string $template, array $params = []): string
    {
        return sprintf($template, ...$params);
    }

    private function getInternalGatewayToken(): string
    {
        $token = config('locations-api-sdk.locations-server.token');
        if (! is_string($token)) {
            return '';
        }

        return $token;
    }

    private function makeClient(): Client
    {
        if ($this->client) {
            return $this->client;
        }

        $this->client = $this->buildClient();

        return $this->client;
    }

    protected function buildClient(): Client
    {
        return new Client(
            [
                'base_uri' => config('locations-api-sdk.locations-server.host'),
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    self::INTERNAL_GATEWAY_TOKEN_HEADER => $this->getInternalGatewayToken(),
                ],
                'curl' => $this->buildCurlOptions(),
            ],
        );
    }

    /**
     * With the worker's persistent curl share (PHP 8.5+), a client built in a later request or job (Octane keeps a
     * singleton only for one request unless it is warmed) reuses the connection to locations an earlier one opened,
     * instead of a new TCP + TLS handshake. Only DNS, connections and TLS sessions are shared, never cookies; the
     * headers go with every request. Empty (the behaviour before) on PHP < 8.5 or when the host turned it off.
     *
     * @return array<int, mixed>
     */
    protected function buildCurlOptions(): array
    {
        $curlShare = $this->makeCurlConnectionShare();
        if ($curlShare === null) {
            return [];
        }

        $curlOptions = [
            CURLOPT_SHARE => $curlShare,
            CURLOPT_MAXCONNECTS => self::MAX_CACHED_CONNECTIONS,
        ];
        // Defined by PHP built with curl 7.80+.
        if (defined('CURLOPT_MAXLIFETIME_CONN')) {
            $curlOptions[CURLOPT_MAXLIFETIME_CONN] = self::MAX_CONNECTION_LIFETIME_SECONDS;
        }

        return $curlOptions;
    }

    /**
     * PHP keeps one persistent share per process and options, so every call gives the same share.
     */
    protected function makeCurlConnectionShare(): ?object
    {
        if (! $this->isConnectionReuseEnabled()) {
            return null;
        }

        if (! function_exists('curl_share_init_persistent')) {
            return null;
        }

        return curl_share_init_persistent([
            CURL_LOCK_DATA_DNS,
            CURL_LOCK_DATA_CONNECT,
            CURL_LOCK_DATA_SSL_SESSION,
        ]);
    }

    /**
     * The platform's kill switch for shared HTTP connections: config/http-connections.php of the host app (livesite,
     * clients-api), env HTTP_CONNECTION_REUSE_ENABLED. A host without that config keeps the behaviour before.
     */
    protected function isConnectionReuseEnabled(): bool
    {
        return (bool) config('http-connections.reuse_enabled', false);
    }

    private function decodeResponse(ResponseInterface $response): array
    {
        $responseBody = (string) $response->getBody();
        $data = json_decode($responseBody, true);
        if (! is_array($data)) {
            return [];
        }

        return $data;
    }
}
