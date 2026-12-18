<?php
/**
 * Description of AccountAutocompleteSuggestionsDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\App\DTO\Result;

use Dotsplatform\LocationsApiSdk\DTO\GeocodePrecision;
use Dotsplatform\LocationsApiSdk\DTO\ProviderType;
use Dotsplatform\LocationsApiSdk\DTO\Results\Autocomplete\AccountAutocompleteSuggestionsDTO;
use Tests\TestCase;

class AccountAutocompleteSuggestionsDTOTest extends TestCase
{
    public function testFailedExpectsNoProviderNoSourceAndNoSuggestions(): void
    {
        $dto = AccountAutocompleteSuggestionsDTO::failed();

        $this->assertTrue($dto->isFailed());
        $this->assertNull($dto->getProvider());
        $this->assertNull($dto->getSource());
        $this->assertSame([], $dto->getSuggestions());
    }

    public function testFromArrayExpectsRoundTrip(): void
    {
        $data = [
            'provider' => 'photon',
            'source' => 'here',
            'failed' => false,
            'suggestions' => [
                [
                    'title' => 'вулиця Тестова, 10, Тестове',
                    'street' => 'вулиця Тестова',
                    'houseNumber' => '10',
                    'locality' => 'Тестове',
                    'latitude' => 50.441,
                    'longitude' => 30.522,
                    'precision' => 'house',
                    'placeName' => 'Ліцей № 15',
                ],
            ],
        ];

        $dto = AccountAutocompleteSuggestionsDTO::fromArray(
            AccountAutocompleteSuggestionsDTO::fromArray($data)->toArray()
        );

        $this->assertSame(ProviderType::PHOTON, $dto->getProvider());
        $this->assertSame(ProviderType::HERE, $dto->getSource());
        $this->assertFalse($dto->isFailed());
        $this->assertCount(1, $dto->getSuggestions());
        $suggestion = $dto->getSuggestions()[0];
        $this->assertSame('вулиця Тестова', $suggestion->getStreet());
        $this->assertSame('10', $suggestion->getHouseNumber());
        $this->assertSame(GeocodePrecision::HOUSE, $suggestion->getPrecision());
        $this->assertSame('Ліцей № 15', $suggestion->getPlaceName());
    }

    public function testToArrayExpectsWireKeys(): void
    {
        $dto = AccountAutocompleteSuggestionsDTO::fromArray([
            'provider' => 'google',
            'source' => null,
            'failed' => true,
            'suggestions' => [],
        ]);

        $this->assertSame([
            'provider' => 'google',
            'source' => null,
            'failed' => true,
            'suggestions' => [],
        ], $dto->toArray());
    }

    public function testUnknownProviderAndSourceExpectNullInsteadOfAnError(): void
    {
        $dto = AccountAutocompleteSuggestionsDTO::fromArray([
            'provider' => 'mapbox',
            'source' => '',
            'failed' => false,
            'suggestions' => [],
        ]);

        $this->assertNull($dto->getProvider());
        $this->assertNull($dto->getSource());
    }

    public function testMalformedSuggestionsExpectSkipped(): void
    {
        $dto = AccountAutocompleteSuggestionsDTO::fromArray([
            'provider' => 'photon',
            'source' => 'photon',
            'failed' => false,
            'suggestions' => [
                'not-a-suggestion',
                ['title' => 'вулиця Тестова', 'street' => 'вулиця Тестова'],
            ],
        ]);

        $this->assertCount(1, $dto->getSuggestions());
        $this->assertSame('вулиця Тестова', $dto->getSuggestions()[0]->getStreet());
    }

    public function testSuggestionsThatAreNotAListExpectEmpty(): void
    {
        $dto = AccountAutocompleteSuggestionsDTO::fromArray([
            'provider' => 'photon',
            'suggestions' => 'broken',
        ]);

        $this->assertSame([], $dto->getSuggestions());
        $this->assertFalse($dto->isFailed());
    }
}
