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

    // Our own Photon (OSM, Ukraine): reverse geocoding (point → address) only.
    case PHOTON = 'photon';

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
            self::MANUAL,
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

    public static function getAutocompleteProviderTypes(): array
    {
        return [
            self::HERE,
            self::GOOGLE,
        ];
    }
}
