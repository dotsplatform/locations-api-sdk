<?php
/**
 * Description of LocationsHttpClientTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bogdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\App\Client;

use Dotsplatform\LocationsApiSdk\Client\LocationsHttpClient;
use Dotsplatform\LocationsApiSdk\DTO\Params\Locations\SampleLocationsDTO;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class LocationsHttpClientTest extends TestCase
{
    public function testCallsExpectOneGuzzleClientReused(): void
    {
        $locationsHttpClient = $this->makeClientWithMockedResponses([
            new Response(404),
            new Response(404),
            new Response(404),
        ]);

        $locationsHttpClient->findAccount($this->uuid());
        $locationsHttpClient->findAccount($this->uuid());
        $locationsHttpClient->findAccount($this->uuid());

        $this->assertSame(1, $locationsHttpClient->builtClientsCount);
        $this->assertSame(0, $locationsHttpClient->mockHandler->count());
    }

    public function testCurlOptionsExpectThePersistentShareWhenReuseIsEnabled(): void
    {
        if (! function_exists('curl_share_init_persistent')) {
            $this->markTestSkipped('The persistent curl share needs PHP 8.5+.');
        }

        $curlOptions = $this->makeClientWithConnectionReuse(true)->exposeCurlOptions();

        $this->assertInstanceOf(\CurlSharePersistentHandle::class, $curlOptions[CURLOPT_SHARE]);
        $this->assertSame(300, $curlOptions[CURLOPT_MAXLIFETIME_CONN]);
        $this->assertSame(32, $curlOptions[CURLOPT_MAXCONNECTS]);
    }

    public function testCurlOptionsExpectNothingWhenReuseIsDisabled(): void
    {
        $curlOptions = $this->makeClientWithConnectionReuse(false)->exposeCurlOptions();

        $this->assertSame([], $curlOptions);
    }

    public function testSampleLocationsExpectsLimitFlagParsed(): void
    {
        $locationsHttpClient = $this->makeClientWithMockedResponses([
            new Response(200, [], json_encode(['locations' => [], 'isLimitReached' => true])),
        ]);

        $sample = $locationsHttpClient->sampleLocations($this->makeSampleLocationsDTO());

        $this->assertCount(0, $sample->getLocations());
        $this->assertTrue($sample->isLimitReached());
    }

    public function testSampleLocationsWhenLocationsFailsExpectsEmptySample(): void
    {
        $locationsHttpClient = $this->makeClientWithMockedResponses([new Response(404)]);

        $sample = $locationsHttpClient->sampleLocations($this->makeSampleLocationsDTO());

        $this->assertCount(0, $sample->getLocations());
        $this->assertFalse($sample->isLimitReached());
    }

    private function makeSampleLocationsDTO(): SampleLocationsDTO
    {
        return SampleLocationsDTO::fromArray([
            'geoCityId' => 'geo-city-id',
            'boundingBox' => ['south' => 50.4, 'west' => 30.4, 'north' => 50.5, 'east' => 30.6],
            'limit' => 1000,
        ]);
    }

    private function makeClientWithConnectionReuse(bool $connectionReuseEnabled): LocationsHttpClient
    {
        return new class($connectionReuseEnabled) extends LocationsHttpClient {
            public function __construct(
                private readonly bool $connectionReuseEnabled,
            ) {
            }

            protected function isConnectionReuseEnabled(): bool
            {
                return $this->connectionReuseEnabled;
            }

            /**
             * @return array<int, mixed>
             */
            public function exposeCurlOptions(): array
            {
                return $this->buildCurlOptions();
            }
        };
    }

    /**
     * @param Response[] $responses
     */
    private function makeClientWithMockedResponses(array $responses): LocationsHttpClient
    {
        $mockHandler = new MockHandler($responses);

        return new class($mockHandler) extends LocationsHttpClient {
            public int $builtClientsCount = 0;

            public function __construct(
                public readonly MockHandler $mockHandler,
            ) {
            }

            protected function buildClient(): Client
            {
                $this->builtClientsCount++;

                return new Client([
                    'handler' => HandlerStack::create($this->mockHandler),
                    'http_errors' => false,
                ]);
            }
        };
    }
}
