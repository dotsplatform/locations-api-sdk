# Review: DEV-19178 Photon reverse geocoding (locations-api-sdk)

Status: complete. Companion PRs: locations (#115, server side), livesite (admin select).

## Changes
- `ProviderType::PHOTON = 'photon'` and `ProviderType::getReverseGeocodeProviderTypes()` (photon, here, google,
  visicom). Not added to `getGeocodeProviderTypes()`, `getDistanceProviderTypes()`, `getAutocompleteProviderTypes()`.
- `Account::$reverseGeocodeProviderType` (`?ProviderType`, default null) + getter; `toArray()` always includes the key.

## Database / migrations
None (library).

## Breaking changes
None. Older locations versions ignore the unknown key. Note: a client on this SDK always sends the key, so for
locations "not sent" (= keep stored value / new-account default) only happens with older SDK versions.

## Performance
No impact (DTO fields only).

## Release
Needs tag `v1.21.0` after merge; livesite then runs `composer update dotsplatform/locations-api-sdk`.

## Tests
`tests/App/Entities/AccountTest.php`: 3 new tests; suite 72 tests OK. phpstan not runnable locally (phpstan 1.x on
PHP 8.5 crashes); php-cs-fixer clean on changed files.
