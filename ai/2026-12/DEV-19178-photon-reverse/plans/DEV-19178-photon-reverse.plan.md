# DEV-19178 Photon reverse geocoding per account (locations-api-sdk)

Task id: 2026-12-13-DEV-19178-photon-reverse.

1. `ProviderType::PHOTON` + `getReverseGeocodeProviderTypes()` (photon, here, google, visicom); Photon stays out of
   the geocode / distance / autocomplete lists.
2. `Account::reverseGeocodeProviderType` (nullable, default null), fromArray / toArray / getter.
3. Tests in AccountTest; phpunit.
4. Review file, commit, push, PR.
