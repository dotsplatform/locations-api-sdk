<?php
/**
 * Description of TestProviderKeyParamsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO\Params;

use Dots\Data\DTO;
use Dotsplatform\LocationsApiSdk\DTO\ProviderKeyTestOperation;
use Dotsplatform\LocationsApiSdk\DTO\ProviderType;

/**
 * One API key of one provider, tested with the values the admin typed (or the defaults).
 * The key goes only into the request body, never into the URL, so it does not land in access logs.
 */
class TestProviderKeyParamsDTO extends DTO
{
    protected string $accountId;

    protected ProviderType $providerType;

    protected string $apiKey;

    /**
     * @var ProviderKeyTestOperation[]
     */
    protected array $operations = [];

    protected string $address = '';

    protected ?float $latitude = null;

    protected ?float $longitude = null;

    protected string $lang = '';

    protected ?float $originLatitude = null;

    protected ?float $originLongitude = null;

    protected ?float $destinationLatitude = null;

    protected ?float $destinationLongitude = null;

    protected string $autocompleteQuery = '';

    protected string $placeId = '';

    public static function fromArray(array $data): static
    {
        if (is_string($data['providerType'] ?? null)) {
            $data['providerType'] = ProviderType::from($data['providerType']);
        }
        $data['operations'] = self::makeOperations($data['operations'] ?? []);

        return parent::fromArray($data);
    }

    /**
     * @return ProviderKeyTestOperation[]
     */
    private static function makeOperations(array $operations): array
    {
        $result = [];
        foreach ($operations as $operation) {
            if ($operation instanceof ProviderKeyTestOperation) {
                $result[] = $operation;
                continue;
            }
            $result[] = ProviderKeyTestOperation::from($operation);
        }

        return $result;
    }

    public function toRequestData(): array
    {
        $data = [
            'apiKey' => $this->getApiKey(),
            'operations' => $this->getOperationValues(),
        ];
        if ($this->hasOperation(ProviderKeyTestOperation::GEOCODE)) {
            $data['address'] = $this->getAddress();
        }
        if ($this->hasOperation(ProviderKeyTestOperation::REVERSE_GEOCODE)) {
            $data['latitude'] = $this->getLatitude();
            $data['longitude'] = $this->getLongitude();
            $data['lang'] = $this->getLang();
        }
        if ($this->hasOperation(ProviderKeyTestOperation::DISTANCE)) {
            $data['originLatitude'] = $this->getOriginLatitude();
            $data['originLongitude'] = $this->getOriginLongitude();
            $data['destinationLatitude'] = $this->getDestinationLatitude();
            $data['destinationLongitude'] = $this->getDestinationLongitude();
        }
        if ($this->hasOperation(ProviderKeyTestOperation::AUTOCOMPLETE)) {
            $data['autocompleteQuery'] = $this->getAutocompleteQuery();
            $data['lang'] = $this->getLang();
        }
        if ($this->hasOperation(ProviderKeyTestOperation::PLACE_DETAILS)) {
            $data['placeId'] = $this->getPlaceId();
        }

        return $data;
    }

    /**
     * @return string[]
     */
    public function getOperationValues(): array
    {
        $values = [];
        foreach ($this->getOperations() as $operation) {
            $values[] = $operation->value;
        }

        return $values;
    }

    public function hasOperation(ProviderKeyTestOperation $operation): bool
    {
        return in_array($operation, $this->getOperations(), true);
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getProviderType(): ProviderType
    {
        return $this->providerType;
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    /**
     * @return ProviderKeyTestOperation[]
     */
    public function getOperations(): array
    {
        return $this->operations;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function getLang(): string
    {
        return $this->lang;
    }

    public function getOriginLatitude(): ?float
    {
        return $this->originLatitude;
    }

    public function getOriginLongitude(): ?float
    {
        return $this->originLongitude;
    }

    public function getDestinationLatitude(): ?float
    {
        return $this->destinationLatitude;
    }

    public function getDestinationLongitude(): ?float
    {
        return $this->destinationLongitude;
    }

    public function getAutocompleteQuery(): string
    {
        return $this->autocompleteQuery;
    }

    public function getPlaceId(): string
    {
        return $this->placeId;
    }
}
