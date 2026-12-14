<?php
/**
 * Description of GeocodeResultDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Tests\App\DTO\Result;

use Dotsplatform\LocationsApiSdk\DTO\GeocodePrecision;
use Dotsplatform\LocationsApiSdk\DTO\ProviderType;
use Dotsplatform\LocationsApiSdk\DTO\Results\GeocodeResultDTO;
use Tests\TestCase;

class GeocodeResultDTOTest extends TestCase
{
    public function testEmpty(): void
    {
        $dto = GeocodeResultDTO::empty();
        $this->assertNull($dto->getProvider());
        $this->assertNull($dto->getPosition());
        $this->assertNull($dto->getLatitude());
        $this->assertNull($dto->getLongitude());
        $this->assertFalse($dto->isValid());
    }

    public function testExpectsData(): void
    {
        $data = [
            'provider' => ProviderType::GOOGLE->value,
            'position' => [
                'latitude' => 1,
                'longitude' => 2,
            ],
        ];

        $dto = GeocodeResultDTO::fromArray($data);
        $this->assertEquals($data['provider'], $dto->getProvider()->value);
        $this->assertEquals($data['position']['latitude'], $dto->getPosition()->getLatitude());
        $this->assertEquals($data['position']['longitude'], $dto->getPosition()->getLongitude());
    }

    public function testExpectsInvalidIfEmptyLatitude(): void
    {
        $data = [
            'provider' => ProviderType::GOOGLE->value,
            'position' => [
                'latitude' => null,
                'longitude' => 2,
            ],
        ];

        $dto = GeocodeResultDTO::fromArray($data);
        $this->assertFalse($dto->isValid());
    }

    public function testExpectsInvalidIfEmptyLongitude(): void
    {
        $data = [
            'provider' => ProviderType::GOOGLE->value,
            'position' => [
                'latitude' => 1,
                'longitude' => null,
            ],
        ];

        $dto = GeocodeResultDTO::fromArray($data);
        $this->assertFalse($dto->isValid());
    }

    public function testCreateNewObjectFromSelf(): void
    {
        $data = [
            'provider' => ProviderType::GOOGLE->value,
            'position' => [
                'latitude' => 1,
                'longitude' => 2,
            ],
        ];

        $dto = GeocodeResultDTO::fromArray(
            GeocodeResultDTO::fromArray($data)->toArray(),
        );

        $this->assertEquals($data['provider'], $dto->getProvider()->value);
    }

    public function testReadsThePrecision(): void
    {
        $dto = GeocodeResultDTO::fromArray([
            'provider' => ProviderType::VISICOM->value,
            'position' => ['latitude' => 1, 'longitude' => 2],
            'precision' => 'street',
        ]);

        $this->assertSame(GeocodePrecision::STREET, $dto->getPrecision());
        $this->assertSame('street', $dto->toArray()['precision']);
        $this->assertSame(GeocodePrecision::STREET, GeocodeResultDTO::fromArray($dto->toArray())->getPrecision());
    }

    public function testMissingOrUnknownPrecisionIsNull(): void
    {
        $withoutPrecision = GeocodeResultDTO::fromArray([
            'provider' => ProviderType::GOOGLE->value,
            'position' => ['latitude' => 1, 'longitude' => 2],
        ]);
        $unknownPrecision = GeocodeResultDTO::fromArray([
            'provider' => ProviderType::GOOGLE->value,
            'position' => ['latitude' => 1, 'longitude' => 2],
            'precision' => 'building_entrance',
        ]);

        $this->assertNull($withoutPrecision->getPrecision());
        $this->assertNull($unknownPrecision->getPrecision());
        $this->assertNull(GeocodeResultDTO::empty()->getPrecision());
    }

    public function testReadsTheAddressBookProvider(): void
    {
        $dto = GeocodeResultDTO::fromArray([
            'provider' => 'address_book',
            'position' => ['latitude' => 1, 'longitude' => 2],
        ]);

        $this->assertSame(ProviderType::ADDRESS_BOOK, $dto->getProvider());
        $this->assertSame('address_book', $dto->toArray()['provider']);
    }

    public function testAnUnknownOrMissingProviderIsNull(): void
    {
        $unknownProvider = GeocodeResultDTO::fromArray([
            'provider' => 'some_future_source',
            'position' => ['latitude' => 1, 'longitude' => 2],
        ]);
        $withoutProvider = GeocodeResultDTO::fromArray([
            'position' => ['latitude' => 1, 'longitude' => 2],
        ]);

        $this->assertNull($unknownProvider->getProvider());
        $this->assertTrue($unknownProvider->isValid());
        $this->assertNull($withoutProvider->getProvider());
    }
}
