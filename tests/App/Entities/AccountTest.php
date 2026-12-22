<?php
/**
 * Description of AccountTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Tests\App\Entities;

use Dotsplatform\LocationsApiSdk\DTO\ProviderType;
use Dotsplatform\LocationsApiSdk\Entities\Account;
use Tests\TestCase;

class AccountTest extends TestCase
{
    public function testExpectsData(): void
    {
        $data = [
            'id' => $this->uuid(),
            'name' => $this->uuid(),
            'region' => $this->uuid(),
            'geoPositionProviderType' => ProviderType::HERE->value,
            'autocompleteProviderType' => ProviderType::GOOGLE->value,
            'routeDistancesProviderType' => ProviderType::GOOGLE->value,
        ];

        $dto = Account::fromArray($data);

        $this->assertEquals($data['id'], $dto->getId());
        $this->assertEquals($data['name'], $dto->getName());
        $this->assertEquals($data['region'], $dto->getRegion());
        $this->assertEquals($data['geoPositionProviderType'], $dto->getGeoPositionProviderType()->value);
        $this->assertEquals($data['autocompleteProviderType'], $dto->getAutocompleteProviderType()->value);
        $this->assertEquals($data['routeDistancesProviderType'], $dto->getRouteDistancesProviderType()->value);
    }

    public function testAutocompleteProviderTypeIsNullByDefault(): void
    {
        $data = [
            'id' => $this->uuid(),
            'name' => $this->uuid(),
            'region' => $this->uuid(),
            'geoPositionProviderType' => ProviderType::HERE->value,
            'routeDistancesProviderType' => ProviderType::GOOGLE->value,
        ];

        $dto = Account::fromArray($data);

        $this->assertNull($dto->getAutocompleteProviderType());
    }

    public function testCreateNewObjectFromSelf(): void
    {
        $data = [
            'id' => $this->uuid(),
            'name' => $this->uuid(),
            'region' => $this->uuid(),
            'geoPositionProviderType' => ProviderType::HERE->value,
            'autocompleteProviderType' => ProviderType::GOOGLE->value,
            'routeDistancesProviderType' => ProviderType::GOOGLE->value,
        ];

        $dto = Account::fromArray(
            Account::fromArray($data)->toArray(),
        );

        $this->assertEquals($data['id'], $dto->getId());
        $this->assertEquals($data['name'], $dto->getName());
        $this->assertEquals($data['region'], $dto->getRegion());
        $this->assertEquals($data['geoPositionProviderType'], $dto->getGeoPositionProviderType()->value);
        $this->assertEquals($data['autocompleteProviderType'], $dto->getAutocompleteProviderType()->value);
        $this->assertEquals($data['routeDistancesProviderType'], $dto->getRouteDistancesProviderType()->value);
    }

    public function testReverseGeocodeProviderTypeIsNullByDefault(): void
    {
        $dto = Account::fromArray([
            'id' => $this->uuid(),
            'name' => $this->uuid(),
            'region' => $this->uuid(),
            'geoPositionProviderType' => ProviderType::HERE->value,
            'routeDistancesProviderType' => ProviderType::GOOGLE->value,
        ]);

        $this->assertNull($dto->getReverseGeocodeProviderType());
        $this->assertArrayHasKey('reverseGeocodeProviderType', $dto->toArray());
        $this->assertNull($dto->toArray()['reverseGeocodeProviderType']);
    }

    public function testPhotonReverseGeocodeProviderTypeSurvivesToArray(): void
    {
        $data = [
            'id' => $this->uuid(),
            'name' => $this->uuid(),
            'region' => 'ua',
            'geoPositionProviderType' => ProviderType::HERE->value,
            'routeDistancesProviderType' => ProviderType::GOOGLE->value,
            'reverseGeocodeProviderType' => ProviderType::PHOTON->value,
        ];

        $dto = Account::fromArray(
            Account::fromArray($data)->toArray(),
        );

        $this->assertSame(ProviderType::PHOTON, $dto->getReverseGeocodeProviderType());
        $this->assertSame('photon', $dto->toArray()['reverseGeocodeProviderType']);
    }

    public function testAddressBookAnsweringIsNullByDefault(): void
    {
        $dto = Account::fromArray([
            'id' => $this->uuid(),
            'name' => $this->uuid(),
            'region' => 'ua',
            'geoPositionProviderType' => ProviderType::HERE->value,
            'routeDistancesProviderType' => ProviderType::GOOGLE->value,
        ]);

        $this->assertNull($dto->getAddressBookAnswering());
        $this->assertArrayHasKey('addressBookAnswering', $dto->toArray());
        $this->assertNull($dto->toArray()['addressBookAnswering']);
    }

    public function testAddressBookAnsweringSurvivesToArray(): void
    {
        foreach ([true, false] as $addressBookAnswering) {
            $data = [
                'id' => $this->uuid(),
                'name' => $this->uuid(),
                'region' => 'ua',
                'geoPositionProviderType' => ProviderType::HERE->value,
                'routeDistancesProviderType' => ProviderType::GOOGLE->value,
                'addressBookAnswering' => $addressBookAnswering,
            ];

            $dto = Account::fromArray(
                Account::fromArray($data)->toArray(),
            );

            $this->assertSame($addressBookAnswering, $dto->getAddressBookAnswering());
            $this->assertSame($addressBookAnswering, $dto->toArray()['addressBookAnswering']);
        }
    }

    public function testPhotonIsAReverseGeocodeAndAutocompleteProviderOnly(): void
    {
        $this->assertContains(ProviderType::PHOTON, ProviderType::getReverseGeocodeProviderTypes());
        // DEV-19257: the locations service answers the suggestions itself.
        $this->assertContains(ProviderType::PHOTON, ProviderType::getAutocompleteProviderTypes());
        $this->assertNotContains(ProviderType::PHOTON, ProviderType::getGeocodeProviderTypes());
        $this->assertNotContains(ProviderType::PHOTON, ProviderType::getDistanceProviderTypes());
    }

    public function testPhotonAutocompleteProviderExpectsRoundTrip(): void
    {
        $dto = Account::fromArray(Account::fromArray([
            'id' => $this->uuid(),
            'name' => 'Test account',
            'region' => 'ua',
            'geoPositionProviderType' => 'here',
            'autocompleteProviderType' => 'photon',
            'routeDistancesProviderType' => 'here',
        ])->toArray());

        $this->assertSame(ProviderType::PHOTON, $dto->getAutocompleteProviderType());
    }
}
