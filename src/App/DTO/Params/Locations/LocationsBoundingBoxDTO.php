<?php

/**
 * Description of LocationsBoundingBoxDTO.php
 *
 * A rectangle in degrees: searching locations by it returns the rows inside it in no particular order, which is
 * cheap even in dense cities (the admin map's viewport).
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params\Locations;

use Dots\Data\DTO;

class LocationsBoundingBoxDTO extends DTO
{
    protected float $south;

    protected float $west;

    protected float $north;

    protected float $east;

    public function getSouth(): float
    {
        return $this->south;
    }

    public function getWest(): float
    {
        return $this->west;
    }

    public function getNorth(): float
    {
        return $this->north;
    }

    public function getEast(): float
    {
        return $this->east;
    }
}
