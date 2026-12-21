<?php

/**
 * Description of SearchLocationsDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\App\DTO\Params\Locations;

use Dotsplatform\LocationsApiSdk\DTO\LocationNameSource;
use Dotsplatform\LocationsApiSdk\DTO\Params\Locations\SearchLocationsDTO;
use Tests\TestCase;

class SearchLocationsDTOTest extends TestCase
{
    public function testNameSourceExpectsSentAsItsValue(): void
    {
        $dto = SearchLocationsDTO::fromArray([
            'geoCityId' => 'geo-city-id',
            'nameSource' => LocationNameSource::CUSTOMER,
        ]);

        $this->assertSame(LocationNameSource::CUSTOMER, $dto->getNameSource());
        $requestBody = json_decode(json_encode($dto->toArray()), true);
        $this->assertSame('customer', $requestBody['nameSource']);
    }

    public function testWithoutNameSourceExpectsNull(): void
    {
        $dto = SearchLocationsDTO::fromArray(['geoCityId' => 'geo-city-id']);

        $this->assertNull($dto->getNameSource());
        $this->assertNull($dto->toArray()['nameSource']);
    }

    public function testBoundingBoxExpectsSentAsObject(): void
    {
        $dto = SearchLocationsDTO::fromArray([
            'geoCityId' => 'geo-city-id',
            'boundingBox' => ['south' => 50.4, 'west' => 30.4, 'north' => 50.5, 'east' => 30.6],
        ]);

        $this->assertSame(50.5, $dto->getBoundingBox()->getNorth());
        $requestBody = json_decode(json_encode($dto->toArray()), true);
        $this->assertSame(
            ['south' => 50.4, 'west' => 30.4, 'north' => 50.5, 'east' => 30.6],
            $requestBody['boundingBox'],
        );
    }

    public function testWithoutBoundingBoxExpectsNull(): void
    {
        $dto = SearchLocationsDTO::fromArray(['geoCityId' => 'geo-city-id']);

        $this->assertNull($dto->getBoundingBox());
        $this->assertNull($dto->toArray()['boundingBox']);
    }
}
