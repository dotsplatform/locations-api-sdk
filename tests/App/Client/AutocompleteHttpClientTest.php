<?php
/**
 * Description of AutocompleteHttpClientTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Tests\App\Client;

use Dotsplatform\LocationsApiSdk\Client\LocationsHttpClient;
use Dotsplatform\LocationsApiSdk\DTO\GeocodePrecision;
use Dotsplatform\LocationsApiSdk\DTO\Params\AutocompleteParamsDTO;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

/**
 * DEV-19257: address suggestions from the locations service (Photon). Streets and points are synthetic.
 */
class AutocompleteHttpClientTest extends TestCase
{
    private array $requestsHistory = [];

    public function testAutocompleteExpectsQueryParamsAndSuggestionsParsed(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode([
                'suggestions' => [
                    [
                        'title' => 'вулиця Тестова, Тестове',
                        'street' => 'вулиця Тестова',
                        'houseNumber' => '',
                        'locality' => 'Тестове',
                        'latitude' => 50.441,
                        'longitude' => 30.522,
                        'precision' => 'street',
                    ],
                    [
                        'title' => 'вулиця Тестова, 12, Тестове',
                        'street' => 'вулиця Тестова',
                        'houseNumber' => '12',
                        'locality' => 'Тестове',
                        'latitude' => 50.442,
                        'longitude' => 30.523,
                        'precision' => 'house',
                    ],
                ],
                'failed' => false,
            ])),
        ]);

        $result = $client->autocomplete($this->makeParams());

        $request = $this->requestsHistory[0]['request'];
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/accounts/account-1/autocomplete', $request->getUri()->getPath());
        parse_str($request->getUri()->getQuery(), $query);
        $this->assertSame([
            'query' => 'Тестова',
            'lang' => 'uk',
            'nearLatitude' => '50.45',
            'nearLongitude' => '30.52',
        ], $query);
        $this->assertFalse($result->isFailed());
        $this->assertCount(2, $result->getSuggestions());
        $street = $result->getSuggestions()[0];
        $this->assertSame('вулиця Тестова', $street->getStreet());
        $this->assertSame('', $street->getHouseNumber());
        $this->assertSame('Тестове', $street->getLocality());
        $this->assertSame(GeocodePrecision::STREET, $street->getPrecision());
        $house = $result->getSuggestions()[1];
        $this->assertSame('12', $house->getHouseNumber());
        $this->assertSame(50.442, $house->getLatitude());
        $this->assertSame(GeocodePrecision::HOUSE, $house->getPrecision());
    }

    public function testAutocompleteExpectsPlaceNameKeptApartFromTheStreet(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode([
                'suggestions' => [
                    [
                        'title' => 'Ліцей № 15, вулиця Тестова, Тестове',
                        'street' => 'вулиця Тестова',
                        'houseNumber' => '',
                        'locality' => 'Тестове',
                        'latitude' => 50.441,
                        'longitude' => 30.522,
                        'precision' => 'house',
                        'placeName' => 'Ліцей № 15',
                    ],
                    [
                        'title' => 'вулиця Тестова, Тестове',
                        'street' => 'вулиця Тестова',
                        'houseNumber' => '',
                        'locality' => 'Тестове',
                        'latitude' => 50.442,
                        'longitude' => 30.523,
                        'precision' => 'street',
                    ],
                ],
                'failed' => false,
            ])),
        ]);

        $result = $client->autocomplete($this->makeParams());

        $place = $result->getSuggestions()[0];
        $this->assertSame('Ліцей № 15', $place->getPlaceName());
        $this->assertSame('вулиця Тестова', $place->getStreet());
        $this->assertSame('', $place->getHouseNumber());
        $this->assertSame('Ліцей № 15', $place->toArray()['placeName']);
        $this->assertSame('', $result->getSuggestions()[1]->getPlaceName());
    }

    public function testAutocompleteExpectsNotFailedEmptyAnswerWhenNothingFound(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode(['suggestions' => [], 'failed' => false])),
        ]);

        $result = $client->autocomplete($this->makeParams());

        $this->assertFalse($result->isFailed());
        $this->assertSame([], $result->getSuggestions());
    }

    public function testAutocompleteExpectsFailedWhenPhotonFailed(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode(['suggestions' => [], 'failed' => true])),
        ]);

        $result = $client->autocomplete($this->makeParams());

        $this->assertTrue($result->isFailed());
    }

    public function testAutocompleteExpectsFailedWhenLocationsAnswersAnError(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(500, [], 'error'),
        ]);

        $result = $client->autocomplete($this->makeParams());

        $this->assertTrue($result->isFailed());
        $this->assertSame([], $result->getSuggestions());
    }

    public function testAutocompleteExpectsFailedWhenLocationsIsUnreachable(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new ConnectException('timed out', new Request('GET', '/accounts/account-1/autocomplete')),
        ]);

        $result = $client->autocomplete($this->makeParams());

        $this->assertTrue($result->isFailed());
    }

    public function testAutocompleteExpectsUnknownPrecisionReadAsNull(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode([
                'suggestions' => [
                    ['title' => 'вулиця Тестова', 'street' => 'вулиця Тестова', 'precision' => 'entrance'],
                ],
                'failed' => false,
            ])),
        ]);

        $result = $client->autocomplete($this->makeParams());

        $this->assertNull($result->getSuggestions()[0]->getPrecision());
    }

    private function makeParams(): AutocompleteParamsDTO
    {
        return AutocompleteParamsDTO::fromArray([
            'accountId' => 'account-1',
            'query' => 'Тестова',
            'lang' => 'uk',
            'nearLatitude' => 50.45,
            'nearLongitude' => 30.52,
        ]);
    }

    private function makeClientWithMockedResponses(array $responses): LocationsHttpClient
    {
        $handlerStack = HandlerStack::create(new MockHandler($responses));
        $handlerStack->push(Middleware::history($this->requestsHistory));

        return new class($handlerStack) extends LocationsHttpClient {
            public function __construct(
                private readonly HandlerStack $handlerStack,
            ) {
            }

            protected function buildClient(): Client
            {
                return new Client([
                    'handler' => $this->handlerStack,
                ]);
            }
        };
    }
}
