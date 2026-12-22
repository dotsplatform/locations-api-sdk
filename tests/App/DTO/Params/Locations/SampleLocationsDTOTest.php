<?php

/**
 * Description of SampleLocationsDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\App\DTO\Params\Locations;

use Dotsplatform\LocationsApiSdk\DTO\LocationNameSource;
use Dotsplatform\LocationsApiSdk\DTO\LocationSource;
use Dotsplatform\LocationsApiSdk\DTO\Params\Locations\SampleLocationsDTO;
use Tests\TestCase;

class SampleLocationsDTOTest extends TestCase
{
    public function testRequestBodyExpectsBoundingBoxObjectAndFilterValues(): void
    {
        $dto = SampleLocationsDTO::fromArray([
            'geoCityId' => 'geo-city-id',
            'boundingBox' => ['south' => 50.4, 'west' => 30.4, 'north' => 50.5, 'east' => 30.6],
            'source' => LocationSource::GOOGLE,
            'nameSource' => LocationNameSource::CUSTOMER,
            'lang' => 'uk',
            'limit' => 1000,
        ]);

        $requestBody = json_decode(json_encode($dto->toArray()), true);

        $this->assertSame([
            'geoCityId' => 'geo-city-id',
            'boundingBox' => ['south' => 50.4, 'west' => 30.4, 'north' => 50.5, 'east' => 30.6],
            'source' => 'google',
            'nameSource' => 'customer',
            'lang' => 'uk',
            'limit' => 1000,
        ], $requestBody);
    }

    public function testWithoutFiltersExpectsNulls(): void
    {
        $dto = SampleLocationsDTO::fromArray([
            'geoCityId' => 'geo-city-id',
            'boundingBox' => ['south' => 50.4, 'west' => 30.4, 'north' => 50.5, 'east' => 30.6],
            'limit' => 1000,
        ]);

        $this->assertNull($dto->getSource());
        $this->assertNull($dto->getNameSource());
        $this->assertNull($dto->getLang());
        $this->assertSame(30.6, $dto->getBoundingBox()->getEast());
    }
}
