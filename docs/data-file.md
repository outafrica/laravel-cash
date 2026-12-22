# The data files

One JSON file per payout country, in `data/`, named by the country's two-letter code in small letters, such as `ke.json`. The Go module and the Rust crate can't read files above their own folder once published, so `go/data/` and `rust/data/` hold copies, and CI fails if the copies differ.

The files hold only facts about cash pickup services. Countries, currencies and phone numbers are laravel-country-utils', and never appear here.

```json
{
    "country": "KE",
    "services": []
}
```

| Field | Meaning |
|---|---|
| `country` | The country's two-letter code, in capitals. |
| `services` | The cash pickup services that pay out in this country, in the order options list them. |

What a service holds (its network, currencies, fields, payout partners and source) is added here as it is built.
