# Answers

Laravel Cash answers the same in PHP, Rust and Go. This page is the contract: the shared cases in [`e2e/`](../e2e/README.md) check every language against it.

In JSON, and in the shared cases, names are written in `snake_case`. Each language spells them its own way:

| | PHP (`Outafrica\Cash`) | Go (`cash`) | Rust (`laravel_cash`) |
|---|---|---|---|
| A function, such as `countries` | `Cash::countries()` | `cash.Countries()` | `laravel_cash::countries()` |

## Countries

`countries()` gives the two-letter codes of the countries with at least one cash pickup service, in alphabetical order. An app uses it to narrow laravel-country-utils' country list; Laravel Cash never keeps a country list of its own.

## Still to come

Listing a country's cash pickup options, with the fields each needs, and checking what is typed into those fields, are described here as they are built.
