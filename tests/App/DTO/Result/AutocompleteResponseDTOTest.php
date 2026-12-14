<?php
/**
 * Description of AutocompleteResponseDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Tests\App\DTO\Result;


use Dotsplatform\LocationsApiSdk\DTO\ProviderType;
use Dotsplatform\LocationsApiSdk\DTO\Results\AutocompleteResponseDTO;
use Tests\TestCase;

class AutocompleteResponseDTOTest extends TestCase
{
    public function testExpectsEmpty(): void
    {
        $dto = AutocompleteResponseDTO::empty();

        $this->assertFalse($dto->isActive());
        $this->assertNull($dto->getProvider());
        $this->assertEmpty($dto->getApiKeys());
    }

    public function testCreateNewObjectFromSelf(): void
    {
        $data = [
            'active' => true,
            'provider' => ProviderType::GOOGLE->value,
            'apiKeys' => [
                $this->uuid(),
                $this->uuid(),
            ],
        ];
        $dto = AutocompleteResponseDTO::fromArray(
            AutocompleteResponseDTO::fromArray($data)->toArray()
        );

        $this->assertTrue($dto->isActive());
        $this->assertEquals(ProviderType::GOOGLE, $dto->getProvider());
        $this->assertEquals($data['apiKeys'], $dto->getApiKeys());
    }

    public function testPhotonWithFallbackExpectsRoundTrip(): void
    {
        $dto = AutocompleteResponseDTO::fromArray(AutocompleteResponseDTO::fromArray([
            'active' => true,
            'provider' => 'photon',
            'apiKeys' => [],
            'fallbackProvider' => 'here',
            'fallbackApiKeys' => ['key-1'],
        ])->toArray());

        $this->assertSame(ProviderType::PHOTON, $dto->getProvider());
        $this->assertSame(ProviderType::HERE, $dto->getFallbackProvider());
        $this->assertSame(['key-1'], $dto->getFallbackApiKeys());
    }

    public function testUnknownProviderExpectsNullInsteadOfAnError(): void
    {
        $dto = AutocompleteResponseDTO::fromArray([
            'active' => true,
            'provider' => 'some_future_provider',
            'fallbackProvider' => 'another_future_provider',
        ]);

        $this->assertNull($dto->getProvider());
        $this->assertNull($dto->getFallbackProvider());
    }

    public function testWithoutFallbackExpectsEmptyFallback(): void
    {
        $dto = AutocompleteResponseDTO::fromArray([
            'active' => true,
            'provider' => 'google',
            'apiKeys' => ['key-1'],
        ]);

        $this->assertNull($dto->getFallbackProvider());
        $this->assertSame([], $dto->getFallbackApiKeys());
    }
}
