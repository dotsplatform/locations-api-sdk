# DEV-19257 Photon address autocomplete: SDK changes (reviewer summary)

Author: Yehor Herasymchuk <yehor@dotsplatform.com>. Plan: locations `ai/2026-12/DEV-19257-photon-autocomplete/`.

## What changed
- `ProviderType::getAutocompleteProviderTypes()` now includes `PHOTON`: an account may choose our own Photon for
  address suggestions (the per-account rollout switch).
- `AutocompleteResponseDTO` (autocomplete-data): reads `provider` with `tryFrom` (unknown → `null`, no `ValueError`),
  and has two new optional fields `fallbackProvider` / `fallbackApiKeys`: for a Photon account, the paid provider the
  caller asks only when Photon failed. Empty for HERE / Google accounts.
- `ReverseGeocodeResultDTO` reads the provider with `tryFrom` too (same rule as `GeocodeResultDTO` since v1.22).
- New interface `LocationsAutocompleteClient::autocomplete(AutocompleteParamsDTO): AutocompleteSuggestionsDTO`
  (`GET /accounts/{account}/autocomplete?query&lang&nearLatitude&nearLongitude`, timeout 1.5 s, connect 0.5 s),
  implemented by `LocationsHttpClient`. Never throws: locations unreachable / non-JSON / 5xx → `failed()`.
  A separate interface, so `TrackedLocationsClient` and stubs that implement `LocationsClient` do not break.
- `LocationsAddressBookClient::storeAddressBookCustomerPins(StoreCustomerPinsParamsDTO)` (`POST /address-book/customer-pins`,
  ≤ 500 pins, 30 s): the customer pins of delivered orders. Only `LocationsHttpClient` implements this interface.
- DTOs: `AutocompleteParamsDTO`, `Autocomplete\AutocompleteSuggestionDTO` (title, street, houseNumber, locality,
  latitude, longitude, precision street|house), `Autocomplete\AutocompleteSuggestionsDTO` (suggestions, failed),
  `AddressBook\CustomerPinDTO`, `AddressBook\StoreCustomerPinsParamsDTO`, `AddressBook\StoreCustomerPinsResultDTO`.

## Database changes / migrations
- None (SDK).

## Breaking changes
- `LocationsAddressBookClient` has a new method. Only `LocationsHttpClient` (and livesite's
  `ConfiguredLocationsHttpClient`, which extends it) implements it; no stub implements it (checked livesite and
  clients-api).
- `AutocompleteResponseDTO::toArray()` has two more keys (`fallbackProvider`, `fallbackApiKeys`). clients-api builds its
  own DTO from that array and ignores unknown keys.

## Release
- NOT tagged (per instructions). Proposed tag: **v1.23.0** after review. clients-api and livesite DEV-19257 PRs need it;
  their branches point at `dev-feature/DEV-19257-photon-autocomplete` for staging only and must be switched to
  `^1.23` before merge.

## Tests / checks
- phpunit: 90 tests green (new: `AutocompleteHttpClientTest`, customer pins in `AddressBookHttpClientTest`, fallback
  and unknown-provider cases in `AutocompleteResponseDTOTest`, `ReverseGeocodeResultDTOTest`, `AccountTest`).
- PHPStan level 9 (PHP 8.3): no errors. php-cs-fixer: clean on changed files.

## Risks
- A caller that relied on the exception for an unknown reverse-geocode / autocomplete provider now gets `null` (none
  found).

## ⚠️ Performance
- `autocomplete()`: one HTTP call per typed query (after the caller's 600 ms debounce and ≥ 3 characters), capped at
  1.5 s, no retries. Impact: low (the paid provider call it replaces has the same shape).
- Customer pins: one HTTP call per ≤ 500 pins from an hourly livesite job. Impact: low.
