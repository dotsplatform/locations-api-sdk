<?php
/**
 * Description of GeocodeParamsDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Tests\App\DTO\Params;

use Dotsplatform\LocationsApiSdk\DTO\Params\GeocodeParamsDTO;
use Dotsplatform\LocationsApiSdk\DTO\ProviderType;
use Tests\TestCase;

class GeocodeParamsDTOTest extends TestCase
{
    public function testExpectsData(): void
    {
        $data = [
            'accountId' => $this->uuid(),
            'address' => $this->uuid(),
            'providerType' => ProviderType::HERE->value,
            'withoutCache' => true,
        ];

        $dto = GeocodeParamsDTO::fromArray($data);
        $this->assertEquals($data['accountId'], $dto->getAccountId());
        $this->assertEquals($data['address'], $dto->getAddress());
        $this->assertEquals($data['providerType'], $dto->getProviderType()->value);
        $this->assertEquals($data['withoutCache'], $dto->withoutCache());
    }

    public function testExpectsDefaultParamsFilled(): void
    {
        $data = [
            'accountId' => $this->uuid(),
            'address' => 'address',
        ];

        $dto = GeocodeParamsDTO::fromArray($data);
        $this->assertEquals($data['accountId'], $dto->getAccountId());
        $this->assertEquals($data['address'], $dto->getAddress());
        $this->assertNull($dto->getProviderType());
        $this->assertFalse($dto->withoutCache());
    }

    public function testToRequestDataExpectsData(): void
    {
        $data = [
            'accountId' => $this->uuid(),
            'address' => $this->uuid(),
            'providerType' => ProviderType::HERE->value,
            'withoutCache' => true,
        ];

        $dto = GeocodeParamsDTO::fromArray($data);
        $requestData = $dto->toRequestData();
        $this->assertEquals($data['withoutCache'], $requestData['withoutCache']);
        $this->assertEquals($data['address'], $requestData['address']);
        $this->assertEquals(ProviderType::HERE->value, $requestData['provider']);
    }

    public function testCreateNewObjectFromSelf(): void
    {
        $data = [
            'accountId' => $this->uuid(),
            'address' => $this->uuid(),
            'providerType' => ProviderType::HERE->value,
            'withoutCache' => true,
        ];

        $dto = GeocodeParamsDTO::fromArray($data);
        $dto = GeocodeParamsDTO::fromArray($dto->toArray());
        $this->assertEquals($data['accountId'], $dto->getAccountId());
        $this->assertEquals($data['address'], $dto->getAddress());
        $this->assertEquals($data['providerType'], $dto->getProviderType()->value);
        $this->assertEquals($data['withoutCache'], $dto->withoutCache());
    }

    public function testToRequestDataExpectsNearPositionWhenBothCoordinatesAreSet(): void
    {
        $dto = GeocodeParamsDTO::fromArray([
            'accountId' => $this->uuid(),
            'address' => 'с.Гатне, Новосілки Лісова, 3',
            'nearLatitude' => 50.3646,
            'nearLongitude' => 30.4237,
        ]);

        $requestData = $dto->toRequestData();
        $this->assertTrue($dto->hasNearPosition());
        $this->assertEquals(50.3646, $requestData['nearLatitude']);
        $this->assertEquals(30.4237, $requestData['nearLongitude']);
    }

    public function testToRequestDataExpectsNoNearPositionWhenOneCoordinateIsMissing(): void
    {
        $dto = GeocodeParamsDTO::fromArray([
            'accountId' => $this->uuid(),
            'address' => 'address',
            'nearLatitude' => 50.3646,
        ]);

        $requestData = $dto->toRequestData();
        $this->assertFalse($dto->hasNearPosition());
        $this->assertArrayNotHasKey('nearLatitude', $requestData);
        $this->assertArrayNotHasKey('nearLongitude', $requestData);
    }

    public function testCreateNewObjectFromSelfKeepsNearPosition(): void
    {
        $dto = GeocodeParamsDTO::fromArray([
            'accountId' => $this->uuid(),
            'address' => 'address',
            'nearLatitude' => 50.3646,
            'nearLongitude' => 30.4237,
        ]);

        $dto = GeocodeParamsDTO::fromArray($dto->toArray());
        $this->assertEquals(50.3646, $dto->getNearLatitude());
        $this->assertEquals(30.4237, $dto->getNearLongitude());
    }
}
