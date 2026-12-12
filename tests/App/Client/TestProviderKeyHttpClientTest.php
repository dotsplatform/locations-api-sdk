<?php
/**
 * Description of TestProviderKeyHttpClientTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Tests\App\Client;

use Dotsplatform\LocationsApiSdk\Client\LocationsHttpClient;
use Dotsplatform\LocationsApiSdk\DTO\Params\TestProviderKeyParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\ProviderKeyTestOperation;
use Dotsplatform\LocationsApiSdk\DTO\Results\ProviderKeyTestResultDTO;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class TestProviderKeyHttpClientTest extends TestCase
{
    private array $requestsHistory = [];

    public function testTestProviderKeyExpectsKeyInBodyAndResultsParsed(): void
    {
        $accountId = $this->uuid();
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode([
                'results' => [
                    [
                        'operation' => 'geocode',
                        'successful' => false,
                        'status' => 'REQUEST_DENIED',
                        'message' => 'This API is not activated on your API project.',
                        'durationMs' => 120.6,
                    ],
                    [
                        'operation' => 'distance',
                        'successful' => true,
                        'status' => 'OK',
                        'durationMs' => 80,
                        'distanceMeters' => 1988,
                        'durationSeconds' => 325,
                    ],
                ],
            ])),
        ]);

        $results = $client->testProviderKey($this->makeParams($accountId, ['geocode', 'distance']));

        $request = $this->requestsHistory[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame("/accounts/$accountId/providers/google/test-key", $request->getUri()->getPath());
        $this->assertStringNotContainsString('secret-key', (string) $request->getUri());
        $body = json_decode((string) $request->getBody(), true);
        $this->assertSame('secret-key', $body['apiKey']);
        $this->assertSame(['geocode', 'distance'], $body['operations']);
        $this->assertSame('Київ, Хрещатик, 1', $body['address']);
        $this->assertSame(50.4474, $body['originLatitude']);
        $this->assertArrayNotHasKey('latitude', $body);

        $geocode = $results->findByOperation(ProviderKeyTestOperation::GEOCODE);
        $this->assertFalse($geocode->isSuccessful());
        $this->assertSame('REQUEST_DENIED', $geocode->getStatus());
        $this->assertSame('This API is not activated on your API project.', $geocode->getMessage());
        $this->assertSame(121, $geocode->getDurationMs());

        $distance = $results->findByOperation(ProviderKeyTestOperation::DISTANCE);
        $this->assertTrue($distance->isSuccessful());
        $this->assertSame(1988, $distance->getDistanceMeters());
        $this->assertSame(325, $distance->getDurationSeconds());
    }

    public function testTestProviderKeyExpectsAutocompleteAndPlaceDetailsInputsAndResults(): void
    {
        $accountId = $this->uuid();
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode([
                'results' => [
                    [
                        'operation' => 'autocomplete',
                        'successful' => true,
                        'status' => 'OK',
                        'address' => 'вулиця Хрещатик, 1, Київ',
                        'suggestionsCount' => 5,
                    ],
                    [
                        'operation' => 'place_details',
                        'successful' => true,
                        'status' => 'OK',
                        'address' => 'Google Sydney, 48 Pirrama Rd',
                        'rating' => 4.2,
                        'userRatingCount' => 1035,
                    ],
                ],
            ])),
        ]);
        $params = TestProviderKeyParamsDTO::fromArray([
            'accountId' => $accountId,
            'providerType' => 'google',
            'apiKey' => 'secret-key',
            'operations' => ['autocomplete', 'place_details'],
            'autocompleteQuery' => 'Хрещатик 1',
            'lang' => 'ua',
            'placeId' => 'ChIJN1t_tDeuEmsRUsoyG83frY4',
        ]);

        $results = $client->testProviderKey($params);

        $body = json_decode((string) $this->requestsHistory[0]['request']->getBody(), true);
        $this->assertSame(['autocomplete', 'place_details'], $body['operations']);
        $this->assertSame('Хрещатик 1', $body['autocompleteQuery']);
        $this->assertSame('ua', $body['lang']);
        $this->assertSame('ChIJN1t_tDeuEmsRUsoyG83frY4', $body['placeId']);
        $this->assertArrayNotHasKey('address', $body);
        $this->assertArrayNotHasKey('originLatitude', $body);

        $autocomplete = $results->findByOperation(ProviderKeyTestOperation::AUTOCOMPLETE);
        $this->assertSame(5, $autocomplete->getSuggestionsCount());
        $this->assertSame('вулиця Хрещатик, 1, Київ', $autocomplete->getAddress());

        $placeDetails = $results->findByOperation(ProviderKeyTestOperation::PLACE_DETAILS);
        $this->assertSame(4.2, $placeDetails->getRating());
        $this->assertSame(1035, $placeDetails->getUserRatingCount());
    }

    public function testTestProviderKeyExpectsLocationsUnavailableOnServerError(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(500),
        ]);

        $results = $client->testProviderKey($this->makeParams($this->uuid(), ['geocode', 'reverse_geocode']));

        $this->assertCount(2, $results);
        foreach ($results as $result) {
            $this->assertFalse($result->isSuccessful());
            $this->assertSame(ProviderKeyTestResultDTO::STATUS_LOCATIONS_UNAVAILABLE, $result->getStatus());
        }
    }

    private function makeParams(string $accountId, array $operations): TestProviderKeyParamsDTO
    {
        return TestProviderKeyParamsDTO::fromArray([
            'accountId' => $accountId,
            'providerType' => 'google',
            'apiKey' => 'secret-key',
            'operations' => $operations,
            'address' => 'Київ, Хрещатик, 1',
            'latitude' => 50.4501,
            'longitude' => 30.5234,
            'originLatitude' => 50.4474,
            'originLongitude' => 30.5223,
            'destinationLatitude' => 50.4501,
            'destinationLongitude' => 30.5234,
        ]);
    }

    /**
     * @param  Response[]  $responses
     */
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
