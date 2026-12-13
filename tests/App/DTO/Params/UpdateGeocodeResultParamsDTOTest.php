<?php
/**
 * Description of UpdateGeocodeResultParamsDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Tests\App\DTO\Params;

use Dotsplatform\LocationsApiSdk\DTO\Params\UpdateGeocodeResultParamsDTO;
use Tests\TestCase;

class UpdateGeocodeResultParamsDTOTest extends TestCase
{
    public function testExpectsData(): void
    {
        $data = [
            'accountId' => $this->uuid(),
            'address' => $this->uuid(),
            'position' => [
                'latitude' => 1,
                'longitude' => 2,
            ],
        ];

        $dto = UpdateGeocodeResultParamsDTO::fromArray($data);
        $this->assertEquals($data['accountId'], $dto->getAccountId());
        $this->assertEquals($data['address'], $dto->getAddress());
        $this->assertEquals($data['position']['latitude'], $dto->getPosition()->getLatitude());
        $this->assertEquals($data['position']['longitude'], $dto->getPosition()->getLongitude());
    }

    public function testToRequestData(): void
    {
        $data = [
            'accountId' => $this->uuid(),
            'address' => $this->uuid(),
            'position' => [
                'latitude' => 1,
                'longitude' => 2,
            ],
        ];

        $dto = UpdateGeocodeResultParamsDTO::fromArray($data);
        $requestData = $dto->toRequestData();
        $this->assertEquals($data['address'], $requestData['address']);
        $this->assertEquals($data['position']['latitude'], $requestData['latitude']);
        $this->assertEquals($data['position']['longitude'], $requestData['longitude']);
    }

    public function testCreateNewObjectFromSelf(): void
    {
        $data = [
            'accountId' => $this->uuid(),
            'address' => $this->uuid(),
            'position' => [
                'latitude' => 1,
                'longitude' => 2,
            ],
        ];

        $dto = UpdateGeocodeResultParamsDTO::fromArray(
            UpdateGeocodeResultParamsDTO::fromArray($data)->toArray(),
        );

        $this->assertEquals($data['accountId'], $dto->getAccountId());
    }

    public function testToRequestDataExpectsNearPositionWhenBothCoordinatesAreSet(): void
    {
        $dto = UpdateGeocodeResultParamsDTO::fromArray([
            'accountId' => $this->uuid(),
            'address' => 'Новосілки, вул. Лісова, 3',
            'position' => [
                'latitude' => 50.4521,
                'longitude' => 30.2812,
            ],
            'nearLatitude' => 50.4501,
            'nearLongitude' => 30.5234,
        ]);

        $requestData = $dto->toRequestData();
        $this->assertTrue($dto->hasNearPosition());
        $this->assertEquals(50.4501, $requestData['nearLatitude']);
        $this->assertEquals(30.5234, $requestData['nearLongitude']);
    }

    public function testToRequestDataExpectsNoNearPositionWhenOneCoordinateIsMissing(): void
    {
        $dto = UpdateGeocodeResultParamsDTO::fromArray([
            'accountId' => $this->uuid(),
            'address' => 'address',
            'position' => [
                'latitude' => 1,
                'longitude' => 2,
            ],
            'nearLongitude' => 30.5234,
        ]);

        $requestData = $dto->toRequestData();
        $this->assertFalse($dto->hasNearPosition());
        $this->assertArrayNotHasKey('nearLatitude', $requestData);
        $this->assertArrayNotHasKey('nearLongitude', $requestData);
    }

    public function testCreateNewObjectFromSelfKeepsNearPosition(): void
    {
        $data = [
            'accountId' => $this->uuid(),
            'address' => 'address',
            'position' => [
                'latitude' => 1,
                'longitude' => 2,
            ],
            'nearLatitude' => 50.4501,
            'nearLongitude' => 30.5234,
        ];

        $dto = UpdateGeocodeResultParamsDTO::fromArray(
            UpdateGeocodeResultParamsDTO::fromArray($data)->toArray(),
        );

        $this->assertEquals(50.4501, $dto->getNearLatitude());
        $this->assertEquals(30.5234, $dto->getNearLongitude());
    }
}
