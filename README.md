# Laravel Cash

[![OpenSSF Best Practices](https://www.bestpractices.dev/projects/18595/badge)](https://www.bestpractices.dev/projects/18595)
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/outafrica/laravel-cash/badge)](https://scorecard.dev/viewer/?uri=github.com/outafrica/laravel-cash)

The fields a cash pickup payout needs, such as the recipient's name exactly as on their ID, and checks for what users type into them, for Laravel apps in PHP, Rust and Go, with the same answers in all three.

This is a community package. It is not made or endorsed by Laravel or by any provider it lists.

## What it does

- **Options:** for the country and currency cash is paid out in, every cash pickup service that pays out there, global networks and services that pay out through partner agents alike, with the fields to ask about the recipient and the service's own labels.
- **Checks:** whether a value typed into one of those fields is right, as the user types it, so a form can react early.
- **Countries:** the countries with a cash pickup service, to narrow [laravel-country-utils](https://github.com/outafrica/laravel-country-utils)' country picker.

It works offline and never sends what users type anywhere. Every entry comes from the provider's own public pages, with its source and the day it was last checked.

It never handles amounts, compliance fields such as the sender's identity or the purpose of a payment, the pickup code a provider issues, or agent locations, and it never calls a provider or routes a payment. Compliance fields come with the integration rules of each payout corridor an app enables.

**Coverage:** 193 countries have data from Western Union, Remitly, WorldRemit and Xoom; [docs/data-sources.md](docs/data-sources.md) names the places with none yet. [docs/answers.md](docs/answers.md) is the contract.

## What you need

- **PHP:** 8.3 or later, and Laravel 12 or 13. `composer require outafrica/laravel-cash`
- **Rust:** 1.99 or later. `cargo add laravel-cash`
- **Go:** 1.27 or later. `go get github.com/outafrica/laravel-cash/go`

## Use

```php
use Outafrica\Cash\Facades\Cash;
use Outafrica\Cash\Rules\Field;

Cash::countries('KES');                 // ['KE']
Cash::options('KE', 'KES', from: 'GB');  // Western Union, Remitly, WorldRemit and Xoom, with their fields
Cash::check('ke.worldremit', 'phone', '0712 345 678')->formatted;   // '+254712345678'

$request->validate([
    'first_name' => ['required', 'cash:ke.worldremit,first_name'],
    'phone' => ['required', new Field('ke.worldremit', 'phone', 'GB')],
]);
```

```rust
let options = laravel_cash::options("KE", "KES", Some("GB"))?;
let answer = laravel_cash::check("ke.worldremit", "phone", "0712 345 678", None)?;
```

```go
options, err := cash.Options("KE", "KES", "GB")
answer, err := cash.Check("ke.worldremit", "phone", "0712 345 678", "")
```

A check answers as the user types: `valid`, `complete`, `can_complete`, the value `formatted`, and a `reason` or `warnings`. A name is refused only for characters no name has, as names must match the recipient's ID in any script. A phone number may be a landline or any country's, written with `+`, unless the provider needs a mobile.

## Coverage

The services each country lists, read on the providers' own pages; [docs/data-sources.md](docs/data-sources.md) says where each comes from.

| Country | Services |
|---|---|
| Afghanistan | Western Union |
| Albania | Remitly |
| American Samoa | Western Union |
| Angola | Western Union, Remitly |
| Antigua and Barbuda | Western Union, Remitly, Xoom |
| Argentina | Western Union, Remitly, WorldRemit, Xoom |
| Armenia | Remitly |
| Aruba | Western Union |
| Australia | Western Union, Remitly, Xoom |
| Austria | Western Union, Xoom |
| Bahamas | Western Union, Remitly |
| Bahrain | Western Union, Remitly, Xoom |
| Bangladesh | Western Union, Remitly, WorldRemit, Xoom |
| Barbados | Western Union |
| Belgium | Western Union, Xoom |
| Belize | Western Union |
| Benin | Western Union, Remitly, WorldRemit, Xoom |
| Bhutan | Western Union, Remitly, Xoom |
| Bolivia | Western Union, Remitly, Xoom |
| Bosnia and Herzegovina | Western Union, Remitly, Xoom |
| Botswana | Western Union, Remitly, WorldRemit |
| Brazil | Western Union |
| British Virgin Islands | Western Union |
| Brunei | Western Union, Remitly |
| Burkina Faso | Western Union, Remitly, WorldRemit, Xoom |
| Burundi | Remitly, Xoom |
| Cabo Verde | Western Union, Remitly |
| Cambodia | Western Union, Remitly, WorldRemit |
| Cameroon | Western Union, Remitly, WorldRemit, Xoom |
| Canada | Western Union, Remitly, Xoom |
| Cayman Islands | Western Union |
| Central African Republic | Western Union |
| Chad | Western Union, Xoom |
| Chile | Western Union, Remitly, WorldRemit |
| China | Western Union |
| Colombia | Western Union, Remitly, WorldRemit, Xoom |
| Comoros | Western Union, Remitly, Xoom |
| Cook Islands | Western Union |
| Costa Rica | Remitly, WorldRemit |
| Croatia | Western Union |
| Cyprus | Western Union, Remitly |
| Czechia | Western Union, Remitly |
| Côte d'Ivoire | Western Union, Remitly, WorldRemit, Xoom |
| Democratic Republic of the Congo | Western Union, Remitly, Xoom |
| Denmark | Western Union, Remitly, Xoom |
| Djibouti | Western Union, Remitly |
| Dominica | Western Union |
| Dominican Republic | Western Union, Remitly, WorldRemit |
| Ecuador | Western Union, Remitly, WorldRemit, Xoom |
| Egypt | Remitly |
| El Salvador | Western Union, Remitly, WorldRemit, Xoom |
| Equatorial Guinea | Western Union, Remitly |
| Eritrea | Western Union, Remitly, Xoom |
| Estonia | Western Union, Remitly |
| Ethiopia | Western Union, Remitly, WorldRemit, Xoom |
| Fiji | Western Union, Remitly, Xoom |
| Finland | Western Union, Remitly, Xoom |
| France | Western Union, Remitly, Xoom |
| French Guiana | Western Union, Xoom |
| Gabon | Western Union, Remitly, Xoom |
| Gambia | Western Union, Remitly, WorldRemit, Xoom |
| Georgia | Remitly |
| Germany | Western Union, Remitly, Xoom |
| Ghana | Western Union, Remitly, WorldRemit, Xoom |
| Gibraltar | Western Union |
| Greece | Western Union, Remitly, Xoom |
| Grenada | Western Union |
| Guam | Western Union |
| Guatemala | Western Union, Remitly, WorldRemit |
| Guinea | Western Union, Remitly, WorldRemit, Xoom |
| Guinea-Bissau | Western Union, Remitly, Xoom |
| Guyana | Western Union, Remitly, Xoom |
| Haiti | Western Union, Remitly, WorldRemit |
| Honduras | Western Union, Remitly, WorldRemit |
| Hong Kong | Remitly, Xoom |
| Hungary | Western Union |
| India | Western Union, Remitly, Xoom |
| Indonesia | Western Union, Remitly, WorldRemit, Xoom |
| Iraq | Western Union |
| Ireland | Western Union, Remitly, Xoom |
| Israel | Remitly |
| Italy | Western Union, Remitly, Xoom |
| Jamaica | Western Union, Remitly, WorldRemit |
| Japan | Western Union, Remitly |
| Jordan | Western Union, Remitly |
| Kenya | Western Union, Remitly, WorldRemit, Xoom |
| Kosovo | Western Union, Remitly |
| Kuwait | Western Union |
| Kyrgyzstan | Western Union, Remitly |
| Laos | Western Union, Remitly, Xoom |
| Latvia | Western Union |
| Lebanon | Western Union, Remitly, WorldRemit |
| Lesotho | Western Union, Remitly |
| Liberia | Western Union, Remitly, Xoom |
| Liechtenstein | Western Union |
| Lithuania | Western Union, Remitly |
| Luxembourg | Western Union, Remitly, Xoom |
| Macao | Western Union |
| Madagascar | Western Union, Remitly, Xoom |
| Malawi | Western Union, Remitly, WorldRemit, Xoom |
| Malaysia | Western Union, Remitly, Xoom |
| Maldives | Western Union |
| Mali | Western Union, Remitly, Xoom |
| Malta | Western Union |
| Marshall Islands | Western Union |
| Martinique | Xoom |
| Mauritania | Remitly |
| Mauritius | Western Union, Remitly, Xoom |
| Mayotte | Xoom |
| Mexico | Western Union, Remitly, WorldRemit, Xoom |
| Micronesia | Western Union |
| Moldova | Remitly |
| Mongolia | Remitly, Xoom |
| Montenegro | Western Union, Remitly, Xoom |
| Montserrat | Western Union |
| Morocco | Western Union, Remitly, WorldRemit, Xoom |
| Mozambique | Western Union, Remitly |
| Myanmar | Western Union, Remitly |
| Namibia | Western Union |
| Nauru | Western Union |
| Nepal | Western Union, Remitly, WorldRemit, Xoom |
| Netherlands | Western Union, Remitly, Xoom |
| New Zealand | Western Union, Xoom |
| Nicaragua | Western Union, Remitly, WorldRemit, Xoom |
| Niger | Western Union, Remitly, Xoom |
| Nigeria | Western Union, Remitly, Xoom |
| Niue | Western Union |
| North Macedonia | Remitly |
| Northern Mariana Islands | Western Union |
| Norway | Western Union, Xoom |
| Oman | Western Union, Remitly, Xoom |
| Pakistan | Western Union, Remitly, WorldRemit, Xoom |
| Palau | Western Union |
| Panama | Western Union, Remitly, WorldRemit |
| Papua New Guinea | Western Union |
| Paraguay | Remitly, WorldRemit |
| Peru | Western Union, Remitly, WorldRemit |
| Philippines | Western Union, Remitly, WorldRemit |
| Poland | Western Union, Remitly, Xoom |
| Portugal | Western Union, Remitly, Xoom |
| Puerto Rico | Western Union, Remitly, Xoom |
| Qatar | Western Union, Remitly, WorldRemit, Xoom |
| Republic of the Congo | Western Union, Remitly, WorldRemit |
| Romania | Remitly |
| Rwanda | Remitly, WorldRemit, Xoom |
| Réunion | Xoom |
| Saint Kitts and Nevis | Remitly, Xoom |
| Saint Lucia | Western Union |
| Saint Vincent and the Grenadines | Western Union |
| Samoa | Western Union, Remitly |
| Saudi Arabia | Western Union |
| Senegal | Western Union, Remitly, WorldRemit, Xoom |
| Serbia | Remitly, Xoom |
| Seychelles | Western Union, Remitly, Xoom |
| Sierra Leone | Western Union, Remitly, WorldRemit |
| Singapore | Western Union, Xoom |
| Slovakia | Western Union |
| Slovenia | Western Union |
| Solomon Islands | Western Union |
| Somalia | Remitly, WorldRemit |
| South Africa | Western Union, Remitly, WorldRemit |
| South Korea | Western Union |
| Spain | Western Union, Remitly, Xoom |
| Sri Lanka | Western Union, Remitly, WorldRemit |
| Sudan | Western Union |
| Suriname | Western Union, Remitly |
| Sweden | Western Union, Xoom |
| Switzerland | Western Union, Xoom |
| Taiwan | Western Union |
| Tajikistan | Western Union |
| Tanzania | Western Union, Remitly, WorldRemit, Xoom |
| Thailand | Western Union, Remitly, Xoom |
| Timor-Leste | Remitly |
| Togo | Western Union, Remitly, Xoom |
| Tonga | Western Union, Remitly, Xoom |
| Trinidad and Tobago | Western Union, Remitly, Xoom |
| Tunisia | Western Union, Remitly, WorldRemit, Xoom |
| Turkey | Remitly, WorldRemit |
| Turkmenistan | Western Union |
| Turks and Caicos Islands | Western Union |
| US Virgin Islands | Xoom |
| Uganda | Western Union, Remitly, WorldRemit, Xoom |
| Ukraine | Western Union, Remitly |
| United Arab Emirates | Western Union, Remitly, Xoom |
| United Kingdom | Remitly, Xoom |
| United States | Xoom |
| Uruguay | Remitly |
| Uzbekistan | Western Union, Remitly |
| Vanuatu | Western Union, Remitly |
| Vietnam | Western Union, Remitly |
| Yemen | Western Union |
| Zambia | Western Union, Remitly, Xoom |
| Zimbabwe | Western Union, Remitly, WorldRemit, Xoom |

## More

- [docs/answers.md](docs/answers.md): every answer, the same in each language
- [docs/data-file.md](docs/data-file.md): the data files, and [docs/data-sources.md](docs/data-sources.md): where each entry comes from
- [CONTRIBUTING.md](CONTRIBUTING.md), [GOVERNANCE.md](GOVERNANCE.md), [SECURITY.md](SECURITY.md) and the [assurance case](docs/assurance-case.md)

## License

MIT. See [LICENSE](LICENSE).
