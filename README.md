# Laravel Cash

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/outafrica/laravel-cash/badge)](https://scorecard.dev/viewer/?uri=github.com/outafrica/laravel-cash)

The fields a cash pickup payout needs, such as the recipient's name exactly as on their ID, and checks for what users type into them, for Laravel apps in PHP, Rust and Go, with the same answers in all three.

This is a community package. It is not made or endorsed by Laravel or by any provider it lists.

## What it does

- **Options:** for the country and currency cash is paid out in, every cash pickup service that pays out there, global networks and services that pay out through partner agents alike, with the fields to ask about the recipient and the service's own labels.
- **Checks:** whether a value typed into one of those fields is right, as the user types it, so a form can react early.
- **Countries:** the countries with a cash pickup service, to narrow [laravel-country-utils](https://github.com/outafrica/laravel-country-utils)' country picker.

It works offline and never sends what users type anywhere. Every entry comes from the provider's own public pages, with its source and the day it was last checked.

It never handles amounts, compliance fields such as the sender's identity or the purpose of a payment, the pickup code a provider issues, or agent locations, and it never calls a provider or routes a payment. Compliance fields come with the integration rules of each payout corridor an app enables.

**Status:** in development. Only `countries()` exists so far, and no country has data yet. Options, checks and the data come before the first release; [docs/answers.md](docs/answers.md) is the contract.

## What you need

- **PHP:** 8.3 or later, and Laravel 12 or 13. `composer require outafrica/laravel-cash`
- **Rust:** 1.99 or later. `cargo add laravel-cash`
- **Go:** 1.27 or later. `go get github.com/outafrica/laravel-cash/go`

## Use

```php
use Outafrica\Cash\Facades\Cash;

Cash::countries();   // the countries with a cash pickup service, such as ['KE', 'NG']
```

```rust
let countries = laravel_cash::countries();
```

```go
countries := cash.Countries()
```

## More

- [docs/answers.md](docs/answers.md): every answer, the same in each language
- [docs/data-file.md](docs/data-file.md): the data files
- [CONTRIBUTING.md](CONTRIBUTING.md), [GOVERNANCE.md](GOVERNANCE.md), [SECURITY.md](SECURITY.md) and the [assurance case](docs/assurance-case.md)

## License

MIT. See [LICENSE](LICENSE).
