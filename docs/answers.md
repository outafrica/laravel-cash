# Answers

Laravel Cash answers two questions, in PHP, Rust and Go alike: which cash pickup services can pay out cash in a country and currency, and whether what a user typed into one of their fields is right. This page is the contract: the shared cases in [`e2e/`](../e2e/README.md) check every language against it.

In JSON, and in the shared cases, names are written in `snake_case`. Each language spells them its own way: `canComplete` in PHP, `CanComplete` in Go, `can_complete` in Rust. Codes, such as `full_name`, are the same everywhere.

| | PHP (`Outafrica\Cash`) | Go (`cash`) | Rust (`laravel_cash`) |
|---|---|---|---|
| An option | `PayoutOption` | `PayoutOption` | `PayoutOption` |
| An answer | `Answer` | `Answer` | `Answer` |
| A field, a source | `Field`, `Source` | `Field`, `Source` | `Field`, `Source` |
| A code, such as `full_name` | an enum case, `Kind::FullName` | a constant, `KindFullName` | an enum variant, `Kind::FullName` |
| Every code of a list | `Kind::cases()` | `Kinds` | `Kind::ALL` |
| A field's name in JSON, `min_length` | `minLength` | `MinLength` | `min_length` |

## Options

`options(country, currency, from)` lists every cash pickup service that pays out cash in that currency, in that country. The country and currency are where, and in what, the recipient collects the cash. `from`, the sending country, is optional: give it when the app knows it, and it changes the answer only for a service whose recipient fields differ on that route (see *Routes*).

- An unknown country, currency or sending country is a programming mistake, and throws (PHP), returns an error (Go) or `Err` (Rust). Countries and currencies are laravel-country-utils'.
- A known country and currency with no service gives an empty list, so an app can offer something else, such as a bank or a wallet.
- Global networks and services that pay out through partner agents come back in one list, in the order of the data file.

Each option has these fields:

| Field | Type | Meaning |
|---|---|---|
| `service` | text | The service's code: the country in small letters, a dot, and a name, such as `ke.western_union`. |
| `network` | text | The brand's code, the same in every country, such as `western_union`, so an app can group one brand's options. |
| `service_name` | text | Its name as the provider writes it, such as `Western Union`. |
| `provider` | text | Who runs it, such as `Western Union`. |
| `country` | text | The two-letter payout country. |
| `currency` | text | The currency asked for. |
| `fields` | list of objects | What the user types about the recipient, in order. See below. |
| `partners` | list of text | The companies whose agents pay the cash, where the provider's pages name them, for information. Empty when they don't, or when the provider's own agents pay. |
| `has_route_rules` | true or false | Some sending countries change this service's fields. When true and `from` wasn't given, the fields are those of every other route; give `from` to be sure. |
| `source` | object | Where the entry comes from: `name`, `url` and `date` (`YYYY-MM-DD`), the day it was last checked against the source. |

### Fields of an option

| Field | Type | Meaning |
|---|---|---|
| `name` | text | The field's code, unique in the option, such as `first_name`. |
| `kind` | text | What it holds. One code from the list below. |
| `required` | true or false | Whether the user must fill it. |
| `label` | text | The service's own label, such as `Receiver's first name`. |
| `min_length` | number or null | The fewest characters, once spaces are made single. |
| `max_length` | number or null | The most characters, counted the same way. |
| `mobile` | true or false | For a phone field, whether the provider needs a mobile number, such as one it sends a text message to. False for every other field. |

Phone and email fields have no lengths: the country's phone rules, and those of email addresses, decide.

### Routes

A service's entry may hold fields for named sending countries, each with its own source, only where the provider's own pages show the recipient's fields changing with the sending country. With `from` one of those countries, that route's fields and source are given; otherwise the entry's own. Nothing else about an option depends on the sending country: whether a service sends from a country at all is the app's to know from its corridors.

## Countries

`countries(currency)`, where the currency is optional, gives the two-letter codes of the countries with at least one cash pickup service, in alphabetical order. With a currency, only those where a service pays out in it. An app uses it to narrow laravel-country-utils' country list; Laravel Cash keeps no list of its own. An unknown currency is a programming mistake, as above.

## Checks

`check(service, field, value, from)` checks what was typed into one field of one option. `from` is as for options. An unknown service or sending country, or a field the service hasn't on that route, is a programming mistake, as above. The answer has the same shape as Laravel Momo's and laravel-bank's, so an app can handle them all the same way:

| Field | Type | Meaning |
|---|---|---|
| `service` | text | The service checked. |
| `field` | text | The field checked. |
| `from` | text or null | The sending country given, as its two-letter code. |
| `valid` | true or false | The value is complete and right. |
| `complete` | true or false | Nothing more needs typing. |
| `can_complete` | true or false | What is typed can still become valid. False as soon as it can't, so a form can say so early. |
| `formatted` | text | The value as it is usually written, so far. A valid phone number is in E.164, such as `+254712345678`. |
| `source` | object | As for options: where the field's rule comes from. |
| `reason` | text or null | Why it isn't valid, or can't become valid. One code from the list below. |
| `warnings` | list of text | Things to tell the user without stopping them. Codes from the list below. |

A form should stop the user only when `valid` is false. Laravel validation rules fail only then.

### How a value is read

- Spaces are Unicode's White_Space characters, such as the no-break space that copying from a page brings. Names, addresses and cities keep one space wherever there were spaces between words, and lose those at the start and end. Phone numbers and email addresses lose them all.
- **Nothing left:** for a required field, `valid` and `complete` are false, `can_complete` is true and the reason is `empty`. For an optional field, the answer is valid and complete.
- `formatted` is the value so cleaned, unless a rule below says otherwise.

### Names

A recipient's name must match the ID they show when they collect, and names are written in every script, with accents, apostrophes, hyphens and several parts. So a name is refused only for what can't be in one:

1. A control character, or a character that is neither a letter, a combining mark, a digit, a space, nor one of `'’-.,`: `bad_characters`, and it can't complete.
2. Over `max_length`: `bad_length`, and it can't complete. Under `min_length`: not complete yet, with no reason.
3. Otherwise it is complete and valid. A name with a digit, or with no letter at all, is still valid, with the warning `unusual_name`, since it is more likely a mistake than a name.

### Addresses and cities

The recipient's address, or the city where they live, as they write it. Anything but a control character is allowed: `bad_characters` otherwise, and it can't complete. Lengths are as for names. Otherwise it is complete and valid, with no warning.

### Phone numbers

A cash recipient's phone is a contact number, not an account, so any number that can reach them is right: mobile or landline, of the payout country or, written with `+` and its calling code, of any other. laravel-country-utils (Google's libphonenumber) decides. A field whose `mobile` is true needs a mobile number: there, a valid number that isn't one is `invalid_number`, and it can't complete.

1. Hyphens, dots, brackets and slashes are removed too. A `+` is allowed only first. Any other character but a digit: `bad_characters`, and it can't complete.
2. Without `+`, the number is read as the payout country's. With `+`, as the country its calling code names. While what follows `+` is still the start of some calling code, it can complete. Once it can't be: `invalid_number`, and it can't complete.
3. A valid number of that country, of any type, is valid and complete, in E.164.
4. Not valid yet: it isn't complete, with no reason, while it has 17 digits or fewer, the longest a number has in Google's data. More: `invalid_number`, and it can't complete. Google's data has no longest number of every type per country, so a wrong number isn't refused early; it simply never becomes valid.

`formatted` is E.164 once valid, and the cleaned value (digits, and `+` if typed) before.

### Email addresses

An email address follows these rules, in this order, the same as Laravel Momo's. They cover the addresses people have, not every one the standards allow:

1. Before the `@`: a to z, A to Z, 0 to 9 and ``.!#$%&'*+/=?^_`{|}~-``. After it: a to z, A to Z, 0 to 9, `.` and `-`. Anything else, such as a second `@`: `bad_characters`, and it can't complete.
2. At most 254 characters in all, 64 before the `@`, and 63 in each part between dots after it. More: `bad_length`, and it can't complete.
3. `bad_format`, and it can't complete: nothing before the `@`; a dot at either end of what is before it; two dots together; or a part after it that starts with a dot or hyphen, or ends with a hyphen before a dot.
4. It is complete and valid once it has an `@`, a dot after it, and a last part of two characters or more that isn't all digits and doesn't end with a hyphen. Until then it isn't complete, with no reason.

`formatted` is the address as typed, without spaces. Nothing checks that it exists.

### The age of the data

The age of the data is for developers, not end users, so answers never warn about it. Instead, `stale(today)` lists the entries whose source was last checked more than a year before `today` (a `YYYY-MM-DD` date): each with its `service`, `from` (a route's sending countries, or null for the entry's own fields) and `date`, in the order of the data files. It's `Cash::stale()` and `php artisan cash:report` in PHP, `Stale` in Go and `stale` in Rust. CI prints the report on every run without failing.

## Codes

### Field kinds

| Code | Meaning |
|---|---|
| `full_name` | The recipient's whole name in one field, exactly as on their ID. |
| `first_name` | The recipient's first or given names. |
| `middle_name` | The recipient's middle names. |
| `last_name` | The recipient's last name or surname. |
| `phone` | A number that reaches the recipient, checked with laravel-country-utils. |
| `email` | The recipient's email address. |
| `address` | The recipient's address. |
| `city` | The city where the recipient lives. |

### Reasons

| Code | Meaning |
|---|---|
| `empty` | Nothing was given for a required field. |
| `bad_characters` | A character the field never allows. |
| `bad_length` | Too long for the field. |
| `bad_format` | An email address's characters in a layout it can't have. |
| `invalid_number` | Not a phone number of the country and more digits can't make it one, or not a mobile number where one is needed. |

Unfinished input has no reason while it can still complete.

### Warnings

| Code | Meaning |
|---|---|
| `unusual_name` | The name has a digit, or no letter. It is valid, but worth a second look. |

With a warning, `valid` is true.

### Coming with the data

These are added, with their rules and shared cases, when the first entry needs them, and not before: field kinds for a second last name, the ID the recipient will show, and the city, region or partner where they will collect, each with the provider's list of choices; a rule that a name be in Latin letters; and a rule that a phone number be the payout country's. A pickup location chosen in the provider's own flow is never a field: the locations its pages name are in `partners`. Each comes only from a provider's own pages.

The fields and codes are listed for machines in [`e2e/codes.json`](../e2e/codes.json). Each language's tests check that its answers have exactly these fields, in this order, and that it knows exactly these codes.
