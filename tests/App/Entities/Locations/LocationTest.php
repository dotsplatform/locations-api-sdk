<?php

/**
 * Description of LocationTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\App\Entities\Locations;

use Dots\Distance\Position;
use Dotsplatform\LocationsApiSdk\DTO\LocationNameSource;
use Dotsplatform\LocationsApiSdk\DTO\LocationSource;
use Dotsplatform\LocationsApiSdk\Entities\Locations\Location;
use Tests\TestCase;

class LocationTest extends TestCase
{
    public function testFromArrayExpectsNameSourceAndSearchAddress(): void
    {
        $location = $this->makeLocation([
            'nameSource' => 'photon',
            'searchAddress' => 'Чернигов, ул. Шевченко, 1',
        ]);

        $this->assertSame(LocationNameSource::PHOTON, $location->getNameSource());
        $this->assertSame('Чернигов, ул. Шевченко, 1', $location->getSearchAddress());
        $this->assertSame('Чернигов, ул. Шевченко, 1', $location->getSearchText());
        $this->assertTrue($location->isNameTrusted());
    }

    public function testFromArrayWithoutNewFieldsExpectsAddressAsSearchTextAndUntrustedName(): void
    {
        $location = $this->makeLocation([]);

        $this->assertNull($location->getNameSource());
        $this->assertNull($location->getSearchAddress());
        $this->assertSame('Чернігів, вулиця Шевченка, 1', $location->getSearchText());
        $this->assertFalse($location->isNameTrusted());
    }

    public function testFromArrayWithUnknownNameSourceExpectsNull(): void
    {
        $location = $this->makeLocation(['nameSource' => 'future_source']);

        $this->assertNull($location->getNameSource());
        $this->assertFalse($location->isNameTrusted());
    }

    public function testCustomerNameExpectsUntrusted(): void
    {
        $location = $this->makeLocation(['nameSource' => 'customer']);

        $this->assertSame(LocationNameSource::CUSTOMER, $location->getNameSource());
        $this->assertFalse($location->isNameTrusted());
    }

    private function makeLocation(array $newFields): Location
    {
        return Location::fromArray(array_merge([
            'id' => '0193f1d2-0000-7000-8000-000000000001',
            'searchKey' => 'search-key',
            'geoCityId' => 'geo-city-id',
            'address' => 'Чернігів, вулиця Шевченка, 1',
            'city' => 'Чернігів',
            'street' => 'вулиця Шевченка',
            'number' => '1',
            'zip' => null,
            'source' => LocationSource::HERE,
            'lang' => 'uk',
            'position' => Position::fromArray(['latitude' => 51.4935, 'longitude' => 31.2948]),
        ], $newFields));
    }
}
