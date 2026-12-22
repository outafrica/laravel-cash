# The data files

One JSON file per payout country, in `data/`, named by the country's two-letter code in small letters, such as `ke.json`. The Go module and the Rust crate can't read files above their own folder once published, so `go/data/` and `rust/data/` hold copies, and CI fails if the copies differ.

The files hold only facts about cash pickup services. Countries, currencies and phone numbers are laravel-country-utils', and never appear here.

```json
{
    "country": "KE",
    "services": [
        {
            "service": "ke.western_union",
            "network": "western_union",
            "name": "Western Union",
            "provider": "Western Union",
            "currencies": ["KES", "USD"],
            "partners": [],
            "fields": [
                {"name": "first_name", "kind": "first_name", "required": true, "label": "First name"},
                {"name": "last_name", "kind": "last_name", "required": true, "label": "Last name"},
                {"name": "phone", "kind": "phone", "required": false, "label": "Phone number"}
            ],
            "source": {
                "name": "Western Union: send money to Kenya",
                "url": "https://www.westernunion.com/...",
                "date": "2026-12-22"
            },
            "routes": [
                {
                    "from": ["US"],
                    "fields": [],
                    "source": {"name": "...", "url": "https://...", "date": "2026-12-22"}
                }
            ]
        }
    ]
}
```

The example shows the shape only; its values aren't data.

| Key | Meaning |
|---|---|
| `country` | The two-letter country, the same as the file's name. |
| `services` | The country's cash pickup services, in the order options are listed. |
| `service` | The service's code: the country in small letters, a dot, and the network's code. Unique across all files. |
| `network` | The brand's code, small letters, digits and `_`, the same in every country where the brand pays out. |
| `name`, `provider` | As the provider writes them. |
| `currencies` | The ISO 4217 currencies the service pays out in cash in this country. |
| `partners` | The companies whose agents pay the cash, as the provider's pages name them. Empty when they name none, or when the provider's own agents pay. |
| `fields` | What the user types about the recipient, in order, as in [answers.md](answers.md). `min_length` and `max_length` are left out for a `phone` or `email` field, and left out otherwise means no limit. `mobile` is given, as true, only for a phone field the provider needs to be a mobile. Where the provider documents no exact rule, the loosest rule its documents allow, and the source's `name` says so. |
| `source` | Where the service and its fields come from. |
| `routes` | Left out, or the sending countries for which the provider's own pages show different recipient fields: each with `from`, a list of two-letter countries, the whole list of `fields` on that route, and its own `source`. |

A `date` is the day someone last checked the entry against that source, not the day the source was published.

## Checks on the files

Each language's tests read every file and fail when:

- a key is missing or unknown, or a code isn't one of [`e2e/codes.json`](../e2e/codes.json);
- the country, a currency or a route's sending country isn't laravel-country-utils', or the file's name doesn't match its country;
- a service code is repeated, or doesn't start with its country and end with its network;
- a field name is repeated within a service's or a route's fields, or a sending country is in two of a service's routes;
- a `phone` or `email` field has a length, a field other than `phone` has `mobile`, a length isn't a whole number from 1, or `min_length` is over `max_length`;
- a service has no required name: a `full_name`, or a `first_name` and a `last_name`;
- a source has no `name`, an `url` that isn't `https`, or a `date` that isn't a real day, not in the future.
