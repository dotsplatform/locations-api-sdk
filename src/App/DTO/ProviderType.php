<?php
/**
 * Description of ProviderType.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\LocationsApiSdk\DTO;

enum ProviderType: string
{
    case HERE = 'here';
    case GOOGLE = 'google';
    case VISICOM = 'visicom';
    case BY_AIR = 'by_air';
    case GRAPH_HOPPER = 'graph_hopper';
    case MANUAL = 'manual';

    // Our own Photon (OSM, Ukraine): reverse geocoding (point → address), the first forward geocode provider and,
    // since DEV-19257, address suggestions (autocomplete) served by the locations service itself.
    case PHOTON = 'photon';

    // A confirmed point of the locations address book (DEV-19222): a geocode result source only, like MANUAL.
    case ADDRESS_BOOK = 'address_book';

    public static function getGeocodeProviderTypes(): array
    {
        return [
            self::HERE,
            self::GOOGLE,
            self::VISICOM,
        ];
    }

    public static function getGeocodeResultProviderTypes(): array
    {
        return [
            self::HERE,
            self::GOOGLE,
            self::VISICOM,
            self::PHOTON,
            self::MANUAL,
            self::ADDRESS_BOOK,
        ];
    }

    public static function getDistanceProviderTypes(): array
    {
        return [
            self::HERE,
            self::GOOGLE,
            self::VISICOM,
            self::BY_AIR,
            self::GRAPH_HOPPER,
        ];
    }

    /**
     * What an account may choose for reverse geocoding: the geocode providers plus Photon.
     */
    public static function getReverseGeocodeProviderTypes(): array
    {
        return [
            self::PHOTON,
            self::HERE,
            self::GOOGLE,
            self::VISICOM,
        ];
    }

    /**
     * What an account may choose for address suggestions. Photon (DEV-19257): the locations service answers the
     * suggestions itself (LocationsAutocompleteClient); HERE / Google: the caller asks the provider with the keys of
     * autoCompleteData().
     */
    public static function getAutocompleteProviderTypes(): array
    {
        return [
            self::HERE,
            self::GOOGLE,
            self::PHOTON,
        ];
    }
}
