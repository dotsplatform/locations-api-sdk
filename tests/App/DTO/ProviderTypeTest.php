<?php
/**
 * Description of ProviderTypeTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Tests\App\DTO;

use Dotsplatform\LocationsApiSdk\DTO\ProviderType;
use Tests\TestCase;

class ProviderTypeTest extends TestCase
{
    public function testGeocodeResultProviderTypesContainEverySourceOfAGeocodeResult(): void
    {
        $this->assertSame([
            ProviderType::HERE,
            ProviderType::GOOGLE,
            ProviderType::VISICOM,
            ProviderType::PHOTON,
            ProviderType::MANUAL,
            ProviderType::ADDRESS_BOOK,
        ], ProviderType::getGeocodeResultProviderTypes());
    }

    public function testGeocodeProviderTypesToChooseFromDoNotContainPhoton(): void
    {
        $this->assertNotContains(ProviderType::PHOTON, ProviderType::getGeocodeProviderTypes());
    }
}
