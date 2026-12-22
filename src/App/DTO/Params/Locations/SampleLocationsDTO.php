<?php

/**
 * Description of SampleLocationsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params\Locations;

use Dots\Data\DTO;
use Dotsplatform\LocationsApiSdk\DTO\LocationNameSource;
use Dotsplatform\LocationsApiSdk\DTO\LocationSource;

class SampleLocationsDTO extends DTO
{
    protected string $geoCityId;

    protected LocationsBoundingBoxDTO $boundingBox;

    protected ?LocationSource $source = null;

    protected ?LocationNameSource $nameSource = null;

    protected ?string $lang = null;

    protected int $limit;

    public static function fromArray(array $data): static
    {
        if (isset($data['boundingBox']) && is_array($data['boundingBox'])) {
            $data['boundingBox'] = LocationsBoundingBoxDTO::fromArray($data['boundingBox']);
        }

        return parent::fromArray($data);
    }

    public function getGeoCityId(): string
    {
        return $this->geoCityId;
    }

    public function getBoundingBox(): LocationsBoundingBoxDTO
    {
        return $this->boundingBox;
    }

    public function getSource(): ?LocationSource
    {
        return $this->source;
    }

    public function getNameSource(): ?LocationNameSource
    {
        return $this->nameSource;
    }

    public function getLang(): ?string
    {
        return $this->lang;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }
}
