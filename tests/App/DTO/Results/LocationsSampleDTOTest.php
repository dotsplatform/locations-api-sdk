<?php

/**
 * Description of LocationsSampleDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\App\DTO\Results;

use Dots\Distance\Position;
use Dotsplatform\LocationsApiSdk\DTO\LocationSource;
use Dotsplatform\LocationsApiSdk\DTO\Results\LocationsSampleDTO;
use Tests\TestCase;

class LocationsSampleDTOTest extends TestCase
{
    public function testFromArrayExpectsLocationsAndLimitFlag(): void
    {
        $sample = LocationsSampleDTO::fromArray([
            'locations' => [$this->makeLocationRow()],
            'isLimitReached' => true,
        ]);

        $this->assertCount(1, $sample->getLocations());
        $this->assertSame('location-id', $sample->getLocations()->first()->getId());
        $this->assertTrue($sample->isLimitReached());
    }

    public function testFromArrayWithoutFlagExpectsLimitNotReached(): void
    {
        $sample = LocationsSampleDTO::fromArray(['locations' => [$this->makeLocationRow()]]);

        $this->assertFalse($sample->isLimitReached());
    }

    public function testEmptyExpectsNoLocations(): void
    {
        $sample = LocationsSampleDTO::empty();

        $this->assertCount(0, $sample->getLocations());
        $this->assertFalse($sample->isLimitReached());
    }

    private function makeLocationRow(): array
    {
        return [
            'id' => 'location-id',
            'searchKey' => 'search-key',
            'geoCityId' => 'geo-city-id',
            'address' => 'Київ, Хрещатик, 1',
            'searchAddress' => 'Киев, Крещатик, 1',
            'city' => 'Київ',
            'street' => 'Хрещатик',
            'number' => '1',
            'zip' => null,
            'source' => LocationSource::GOOGLE,
            'nameSource' => 'customer',
            'lang' => 'uk',
            'position' => Position::fromArray(['latitude' => 50.45, 'longitude' => 30.52]),
        ];
    }
}
