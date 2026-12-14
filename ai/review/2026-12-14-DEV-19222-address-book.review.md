# DEV-19222 Address book: SDK changes (reviewer summary)

## What changed
- `ProviderType::ADDRESS_BOOK` (`address_book`): a confirmed point of the locations address book; a geocode result
  source only (added to `getGeocodeResultProviderTypes()`, not to any list an account can choose).
- `GeocodeResultDTO::fromArray()` reads the provider with `tryFrom`: an unknown value is `null` instead of a
  `ValueError`, like the precision. A newer locations answer never breaks a caller again.
- New interface `LocationsAddressBookClient` with `storeAddressBookCourierStops(StoreCourierStopsParamsDTO)`, implemented
  by `LocationsHttpClient` (`POST /address-book/courier-stops`, at most 500 stops, 30 s timeout). Returns `null` when
  locations fails, so the caller resends the same batch later. Not added to `LocationsClient`: livesite's
  `TrackedLocationsClient` and service stubs implement that interface and would break.
- DTOs: `CourierStopDTO`, `StoreCourierStopsParamsDTO`, `StoreCourierStopsResultDTO`.

## Database changes / migrations
- None (SDK).

## Breaking changes
- None. Callers that compared `getProvider()` with `ProviderType::from()` results still work; an unknown provider is
  `null` instead of an exception.

## Release
- Not tagged. Proposed tag: v1.22.0, after review. livesite's address book PR needs it.

## Risks
- A caller that relied on the exception for an unknown provider (none found in livesite) now gets `null`.

## ⚠️ Performance
- One HTTP call per 500 courier stops, from an hourly livesite job. Impact: low.
