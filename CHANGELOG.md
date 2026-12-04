# Changelog

## [0.3.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`StripeSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.2.0] — 2026-12-03

Regenerated with sdk-generator 1.19.0 on `sdk-generator/sdk-runtime` `^1.16.0`: the 1,698 anyOf/oneOf classes say which branch a value belongs to by its marks (JSON type, required members, members with a few fixed values such as `object` or `deleted`) instead of carrying the schemas of every model they reach. The package's PHP goes from 336 MB to 13.5 MB and no class is over 200 KB. Measured (PHP 8.4, median of 9 fresh processes): first call of `GET /v1/customers/{id}` 14.4 → 4.9 ms without OPcache and 3.8 → 1.6 ms with its file cache, memory 6.3 → 1.3 MB; a list of 100 charges 40 → 8 ms on the first call. The same branches are picked as before. `Customer` and `Deleted\Customer` (and every `deleted_*` model) stay separate classes. Fix: a nullable union such as `charge.application = null` is read as null instead of refusing the whole list of charges.

## [0.1.2] — 2026-12-03

New package name: `sdk-generator/stripe-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/stripe-sdk`. The package declares `replace: dmorenof/stripe-sdk`, and `dmorenof/stripe-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.1] — 2026-11-25

Regenerated with sdk-generator 1.15.4: every collection and map says what it holds in its PHPDoc, so static analysis knows the type of each item (iterating a collection no longer gives `mixed` at PHPStan max). Requires `dmorenof/sdk-runtime` `^1.14.1`. Nothing changes at run time.

## [0.1.0] — 2026-11-25

First version, generated with sdk-generator 1.15.2 on sdk-runtime 1.13.0 from the contract in `contract/`. Checked against the contract (generation, PHPStan at the maximum level, serialization of requests); not exercised against the live service.
