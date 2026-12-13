# DEV-19178 L6: geocode precision (locations-api-sdk)

Branch `feature/DEV-19178-geocode-precision`, based on `feature/DEV-19178-place-key`.

## What changes

- New enum `Dotsplatform\LocationsApiSdk\DTO\GeocodePrecision` with the values `house`, `street`, `settlement`, `city_centre`.
- `GeocodeResultDTO` gets `getPrecision(): ?GeocodePrecision`, read from the `precision` key of the locations geocode
  answer. `toArray()` writes the value back.
- A missing key or an unknown value gives null. A newer locations release with a new value can never break livesite.

## Database / migrations

None.

## Breaking changes

None. The change only adds a field. The answer of an older locations release has no key, so the precision is null.

## Performance

No change: one more key is read from the same answer.

## Tests

- 2 new tests in `GeocodeResultDTOTest`. Full suite: 66 tests OK (deprecation notices only).
- Run with a fresh `composer install --ignore-platform-reqs` in the worktree, because the shared vendor of the main
  checkout is stale.
- PHPStan level 9: no errors. The run used PHPStan 2.1 with the same rules, because the locked PHPStan 1.10 crashes on
  PHP 8.5.

## Release

After merge, tag a new version so livesite can require it. Livesite's branch reads the field from `toArray()` (null with an older SDK)
, so livesite can also merge first.
