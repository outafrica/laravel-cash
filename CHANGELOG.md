# Changelog

## Unreleased

- `countries(currency)` gives the countries with at least one cash pickup service, in the currency if one is given, in PHP, Go and Rust, to narrow laravel-country-utils' country picker.
- `options(country, currency, from)` lists the cash pickup services that pay out in a country and currency, with the fields to ask about the recipient.
- `check(service, field, value, from)` checks a recipient's name, address, city, phone number or email address as it is typed, with the same answers in PHP, Go and Rust, and the Laravel rule `cash:<service>,<field>` and `Rules\Field` fail only when it isn't valid.
- `stale(today)` and `php artisan cash:report` list the entries not checked against their source for over a year.
- Benin: Western Union, Remitly, WorldRemit and Xoom.
- Botswana: Western Union, Remitly and WorldRemit.
- Burkina Faso: Western Union, Remitly, WorldRemit and Xoom.
- Burundi: Remitly and Xoom.
- Cameroon: Western Union, Remitly, WorldRemit and Xoom.
- Central African Republic: Western Union.
- Chad: Western Union and Xoom.
- Comoros: Western Union, Remitly and Xoom.
- Côte d'Ivoire: Western Union, Remitly, WorldRemit and Xoom.
- Democratic Republic of the Congo: Western Union, Remitly and Xoom.
- Equatorial Guinea: Western Union and Remitly.
- Ethiopia: Western Union, Remitly, WorldRemit and Xoom.
- Gabon: Western Union, Remitly and Xoom.
- Gambia: Western Union, Remitly, WorldRemit and Xoom.
- Ghana: Western Union, Remitly, WorldRemit and Xoom.
- Guinea: Western Union, Remitly, WorldRemit and Xoom.
- Kenya: Western Union, Remitly, WorldRemit and Xoom.
- Lesotho: Western Union and Remitly.
- Liberia: Western Union, Remitly and Xoom.
- Madagascar: Western Union, Remitly and Xoom.
- Mali: Western Union, Remitly and Xoom.
- Mozambique: Western Union and Remitly.
- Niger: Western Union, Remitly and Xoom.
- Republic of the Congo: Western Union, Remitly and WorldRemit.
- Rwanda: Remitly, WorldRemit and Xoom.
- Senegal: Western Union, Remitly, WorldRemit and Xoom.
- Sierra Leone: Western Union, Remitly and WorldRemit.
- Somalia: Remitly and WorldRemit.
- Tanzania: Western Union, Remitly, WorldRemit and Xoom.
- Uganda: Western Union, Remitly, WorldRemit and Xoom.
- Zambia: Western Union, Remitly and Xoom.
- Zimbabwe: Western Union, Remitly, WorldRemit and Xoom.
