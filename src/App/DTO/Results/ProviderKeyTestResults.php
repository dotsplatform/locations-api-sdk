<?php
/**
 * Description of ProviderKeyTestResults.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Results;

use Dotsplatform\LocationsApiSdk\DTO\ProviderKeyTestOperation;
use Illuminate\Support\Collection;

/** @extends Collection<int, ProviderKeyTestResultDTO> */
class ProviderKeyTestResults extends Collection
{
    public static function fromArray(array $data): static
    {
        $items = [];
        foreach ($data as $item) {
            $items[] = ProviderKeyTestResultDTO::fromArray($item);
        }

        return new static($items);
    }

    /**
     * @param  ProviderKeyTestOperation[]  $operations
     */
    public static function locationsUnavailable(array $operations): static
    {
        $items = [];
        foreach ($operations as $operation) {
            $items[] = ProviderKeyTestResultDTO::locationsUnavailable($operation);
        }

        return new static($items);
    }

    public function findByOperation(ProviderKeyTestOperation $operation): ?ProviderKeyTestResultDTO
    {
        foreach ($this->items as $item) {
            if ($item->getOperation() === $operation) {
                return $item;
            }
        }

        return null;
    }
}
