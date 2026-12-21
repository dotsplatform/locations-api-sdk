<?php

/**
 * Description of LocationNameSourceTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\App\DTO;

use Dotsplatform\LocationsApiSdk\DTO\LocationNameSource;
use Tests\TestCase;

class LocationNameSourceTest extends TestCase
{
    public function testIsTrustedExpectsOnlyCustomerUntrusted(): void
    {
        $this->assertTrue(LocationNameSource::from('provider')->isTrusted());
        $this->assertTrue(LocationNameSource::from('photon')->isTrusted());
        $this->assertTrue(LocationNameSource::from('operator')->isTrusted());
        $this->assertFalse(LocationNameSource::from('customer')->isTrusted());
    }
}
