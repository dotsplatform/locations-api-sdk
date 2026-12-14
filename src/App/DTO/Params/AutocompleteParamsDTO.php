<?php
/**
 * Description of AutocompleteParamsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params;

use Dots\Data\DTO;

/**
 * One address suggestions request (DEV-19257): the text the customer typed (without the city name), the answer
 * language and the centre of the customer's city (near*), which limits the suggestions to that city and its suburbs.
 */
class AutocompleteParamsDTO extends DTO
{
    protected string $accountId;

    protected string $query;

    protected string $lang = '';

    protected float $nearLatitude;

    protected float $nearLongitude;

    public function toRequestData(): array
    {
        return [
            'query' => $this->getQuery(),
            'lang' => $this->getLang(),
            'nearLatitude' => $this->getNearLatitude(),
            'nearLongitude' => $this->getNearLongitude(),
        ];
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getQuery(): string
    {
        return $this->query;
    }

    public function getLang(): string
    {
        return $this->lang;
    }

    public function getNearLatitude(): float
    {
        return $this->nearLatitude;
    }

    public function getNearLongitude(): float
    {
        return $this->nearLongitude;
    }
}
