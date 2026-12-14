<?php
/**
 * Description of AddressBookHttpClientTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Tests\App\Client;

use Dotsplatform\LocationsApiSdk\Client\LocationsHttpClient;
use Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook\CourierStopDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook\StoreCourierStopsParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook\CustomerPinDTO;
use Dotsplatform\LocationsApiSdk\DTO\Params\AddressBook\StoreCustomerPinsParamsDTO;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

/**
 * DEV-19222: courier stops for the locations address book. Addresses and points are synthetic.
 */
class AddressBookHttpClientTest extends TestCase
{
    private array $requestsHistory = [];

    public function testStoreCourierStopsExpectsItemsInBodyAndCountsParsed(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode(['received' => 2, 'stored' => 1, 'skipped' => 1])),
        ]);

        $result = $client->storeAddressBookCourierStops(new StoreCourierStopsParamsDTO([
            $this->makeCourierStop('order-1'),
            $this->makeCourierStop('order-2'),
        ]));

        $request = $this->requestsHistory[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/address-book/courier-stops', $request->getUri()->getPath());
        $body = json_decode((string) $request->getBody(), true);
        $this->assertCount(2, $body['items']);
        $this->assertSame([
            'orderId' => 'order-1',
            'accountId' => 'account-1',
            'address' => 'Тестове, вулиця Тестова, 12',
            'nearLatitude' => 50.45,
            'nearLongitude' => 30.52,
            'latitude' => 50.441,
            'longitude' => 30.522,
            'completedAt' => 1800000000,
        ], $body['items'][0]);
        $this->assertSame(2, $result->getReceived());
        $this->assertSame(1, $result->getStored());
        $this->assertSame(1, $result->getSkipped());
    }

    public function testStoreCourierStopsExpectsNullWhenLocationsFails(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(500, [], 'error'),
        ]);

        $result = $client->storeAddressBookCourierStops(new StoreCourierStopsParamsDTO([
            $this->makeCourierStop('order-1'),
        ]));

        $this->assertNull($result);
    }

    public function testStoreCourierStopsExpectsNullForAnUnexpectedAnswer(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode(['message' => 'ok'])),
        ]);

        $result = $client->storeAddressBookCourierStops(new StoreCourierStopsParamsDTO([
            $this->makeCourierStop('order-1'),
        ]));

        $this->assertNull($result);
    }

    public function testStoreCustomerPinsExpectsItemsInBodyAndCountsParsed(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode(['received' => 1, 'stored' => 1, 'skipped' => 0])),
        ]);

        $result = $client->storeAddressBookCustomerPins(new StoreCustomerPinsParamsDTO([
            CustomerPinDTO::fromArray([
                'orderId' => 'order-1',
                'accountId' => 'account-1',
                'address' => 'Тестове, вулиця Тестова, 12',
                'nearLatitude' => 50.45,
                'nearLongitude' => 30.52,
                'latitude' => 50.441,
                'longitude' => 30.522,
                'deliveredAt' => 1800000000,
            ]),
        ]));

        $request = $this->requestsHistory[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/address-book/customer-pins', $request->getUri()->getPath());
        $body = json_decode((string) $request->getBody(), true);
        $this->assertSame([
            'orderId' => 'order-1',
            'accountId' => 'account-1',
            'address' => 'Тестове, вулиця Тестова, 12',
            'nearLatitude' => 50.45,
            'nearLongitude' => 30.52,
            'latitude' => 50.441,
            'longitude' => 30.522,
            'deliveredAt' => 1800000000,
        ], $body['items'][0]);
        $this->assertSame(1, $result->getReceived());
        $this->assertSame(1, $result->getStored());
    }

    public function testStoreCustomerPinsExpectsNullWhenLocationsFails(): void
    {
        $client = $this->makeClientWithMockedResponses([
            new Response(500, [], 'error'),
        ]);

        $result = $client->storeAddressBookCustomerPins(new StoreCustomerPinsParamsDTO([]));

        $this->assertNull($result);
    }

    private function makeCourierStop(string $orderId): CourierStopDTO
    {
        return CourierStopDTO::fromArray([
            'orderId' => $orderId,
            'accountId' => 'account-1',
            'address' => 'Тестове, вулиця Тестова, 12',
            'nearLatitude' => 50.45,
            'nearLongitude' => 30.52,
            'latitude' => 50.441,
            'longitude' => 30.522,
            'completedAt' => 1800000000,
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
