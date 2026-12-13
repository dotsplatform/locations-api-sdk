# DEV-19178 Photon reverse (SDK) — progress

- [x] 1. ProviderType::PHOTON, getReverseGeocodeProviderTypes().
- [x] 2. Account::reverseGeocodeProviderType.
- [x] 3. AccountTest: 3 new tests; suite 72 OK. phpstan 1.x cannot run on the local PHP 8.5 image (crashes inside
      phpstan.phar, unrelated to the change).
- [x] 4. Review, commit, push, PR.

## Summary
The SDK carries the new account setting between livesite and locations. toArray always sends the key (null when not
set), so locations stores exactly what livesite chose. Needs a release tag (v1.21.0) before livesite can use it.
