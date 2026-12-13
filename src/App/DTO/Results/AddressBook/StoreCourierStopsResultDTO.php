<?php
/**
 * Description of StoreCourierStopsResultDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results\AddressBook;

use Dots\Data\DTO;

/**
 * received: stops in the batch; stored: new ones (a stop sent again is not stored twice); skipped: stops without a
 * usable address (no house, no city centre) or far from the city centre.
 */
class StoreCourierStopsResultDTO extends DTO
{
    protected int $received = 0;

    protected int $stored = 0;

    protected int $skipped = 0;

    public function getReceived(): int
    {
        return $this->received;
    }

    public function getStored(): int
    {
        return $this->stored;
    }

    public function getSkipped(): int
    {
        return $this->skipped;
    }
}
