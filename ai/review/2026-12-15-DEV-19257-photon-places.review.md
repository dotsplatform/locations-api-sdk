# DEV-19257 SDK: `placeName` in address suggestions (reviewer summary)

Author: Yehor Herasymchuk <yehor@dotsplatform.com>

- `AutocompleteSuggestionDTO` reads and passes on `placeName` ('' for streets and houses). Additive; no breaking change.
- Without it clients-api drops the field. Proposed tag after review: **v1.24.0**, then a composer bump in clients-api
  (`^1.23` already allows it; only the lock file changes).
- phpunit 91 tests pass, phpstan level 9 and php-cs-fixer clean. No database, no performance impact.
