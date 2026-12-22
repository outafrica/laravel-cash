# Data sources

Where each entry of the data comes from. Every service is listed in a country only when its provider's own public pages say it pays out cash there, in that currency, and its fields come from those pages or from the provider's public developer documentation. Comparison sites, payment gateways and a provider's signed-in send flow are never used. Phone numbers, countries and currencies aren't sourced here: they come from [laravel-country-utils](https://github.com/outafrica/laravel-country-utils), which takes phone data from Google's libphonenumber.

Rules the maintainer set on 2026-12-22:

- Where a provider's pages publish no lengths or character rules for a field, the field gets none, and the source's `name` says so.
- Every option has a required name, as the recipient collects with ID, even where the provider's page doesn't list it. A page that splits the name into first and last gives two fields; otherwise one `full_name`.
- The recipient's address, city and email are recipient fields where the provider asks for them. Compliance details, such as the reason for sending, are left to each corridor's integration rules.
- A pickup location the sender chooses in the provider's own flow is never a field. The locations the provider's pages name are listed in `partners`, for information.
- A page that says the recipient's details are "such as" some fields makes none of them required.

Rules for the world run, the same for every provider (2026-12-22):

- A currency is listed when the page ties it to cash pickup, or it is the only payout currency the page's calculator shows. Where the calculator offers several and the page doesn't say which one cash is paid in, the service is left out of that country, and the country's section says so.
- Western Union's pages for most countries share one text that lists the same ways to receive everywhere, mobile wallets in Australia included, so that text alone doesn't prove cash pickup: such a country is listed only when Western Union's agent locator also lists locations there. Those entries ask only for the receiver's name, as the shared text names no receiver details for cash pickup. Western Union's own pages for some 35 countries say more, and their entries follow them.
- The pages read are the providers' pages for sending from the United States. A provider's fields from another sending country are the same unless a route says otherwise.
- A page that shows a currency no longer in use (Bulgaria's lev, the Netherlands Antilles guilder) proves nothing for today's currency, so the service is left out there.

## Afghanistan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `af.western_union` Western Union | AFN | `name` (required) | none named for cash | [Send money to Afghanistan](https://www.westernunion.com/us/en/send-money-to-afghanistan.html) |

## Albania

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `al.remitly` Remitly | ALL | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Albania](https://www.remitly.com/us/en/money-transfer/send-money-to-albania) |

- **Western Union** isn't listed: its calculator offers ALL, EUR and the page doesn't say which is paid out in cash.

## American Samoa

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `as.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to American Samoa](https://www.westernunion.com/us/en/send-money-to-american-samoa.html) |

## Angola

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ao.western_union` Western Union | AOA | `name` (required) | none named for cash | [Send money to Angola](https://www.westernunion.com/us/en/send-money-to-angola.html) |
| `ao.remitly` Remitly | AOA | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Angola](https://www.remitly.com/us/en/money-transfer/send-money-to-angola) |

## Antigua and Barbuda

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ag.western_union` Western Union | XCD | `name` (required) | none named for cash | [Send money to Antigua and Barbuda](https://www.westernunion.com/us/en/send-money-to-antigua-and-barbuda.html) |
| `ag.remitly` Remitly | XCD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Antigua and Barbuda](https://www.remitly.com/us/en/money-transfer/send-money-to-antigua-and-barbuda) |
| `ag.xoom` Xoom | XCD | `name`, `address`, `phone` (required) | Laparkan | [Send money to Antigua and Barbuda](https://www.xoom.com/antigua-and-barbuda/send-money) |

## Argentina

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ar.western_union` Western Union | ARS | `name` (required) | none named for cash | [Send money to Argentina](https://www.westernunion.com/us/en/send-money-to-argentina.html) |
| `ar.remitly` Remitly | ARS | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Argentina](https://www.remitly.com/us/en/money-transfer/send-money-to-argentina) |
| `ar.worldremit` WorldRemit | ARS | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | More Money (Garmey) | [Cash pickup in Argentina](https://www.worldremit.com/en/argentina/cash-pickup) |
| `ar.xoom` Xoom | ARS | `name`, `address`, `phone` (required) | Giros Express | [Send money to Argentina](https://www.xoom.com/argentina/send-money) |

## Armenia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `am.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Armenia](https://www.remitly.com/us/en/money-transfer/send-money-to-armenia) |

- **Xoom** isn't listed: its calculator from the US offers AMD, EUR, USD and the page doesn't say which is paid out in cash.

## Aruba

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `aw.western_union` Western Union | AWG | `name` (required) | none named for cash | [Send money to Aruba](https://www.westernunion.com/us/en/send-money-to-aruba.html) |

## Australia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `au.western_union` Western Union | AUD | `name` (required) | none named for cash | [Send money to Australia](https://www.westernunion.com/us/en/send-money-to-australia.html) |
| `au.remitly` Remitly | AUD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Australia](https://www.remitly.com/us/en/money-transfer/send-money-to-australia) |
| `au.xoom` Xoom | AUD | `name`, `address`, `phone` (required) | Ria | [Send money to Australia](https://www.xoom.com/australia/send-money) |

## Austria

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `at.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Austria](https://www.westernunion.com/us/en/send-money-to-austria.html) |
| `at.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Austria](https://www.xoom.com/austria/send-money) |

## Bahamas

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bs.western_union` Western Union | BSD | `name` (required) | none named for cash | [Send money to Bahamas](https://www.westernunion.com/us/en/send-money-to-bahamas.html) |
| `bs.remitly` Remitly | BSD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Bahamas](https://www.remitly.com/us/en/money-transfer/send-money-to-bahamas) |

## Bahrain

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bh.western_union` Western Union | BHD | `name` (required) | none named for cash | [Send money to Bahrain](https://www.westernunion.com/us/en/send-money-to-bahrain.html) |
| `bh.remitly` Remitly | BHD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Bahrain](https://www.remitly.com/us/en/money-transfer/send-money-to-bahrain) |
| `bh.xoom` Xoom | BHD | `name`, `address`, `phone` (required) | Zenjex | [Send money to Bahrain](https://www.xoom.com/bahrain/send-money) |

## Bangladesh

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bd.western_union` Western Union | BDT | `name` (required) | none named for cash | [Send money to Bangladesh](https://www.westernunion.com/us/en/send-money-to-bangladesh.html) |
| `bd.remitly` Remitly | BDT | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Bangladesh](https://www.remitly.com/us/en/money-transfer/send-money-to-bangladesh) |
| `bd.worldremit` WorldRemit | BDT | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Dutch-Bangla Bank | [Cash pickup in Bangladesh](https://www.worldremit.com/en/bangladesh/cash-pickup) |
| `bd.xoom` Xoom | BDT | `name`, `address`, `phone` (required) | Prabhu, Dutch-Bangla Bank | [Send money to Bangladesh](https://www.xoom.com/bangladesh/send-money) |

## Barbados

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bb.western_union` Western Union | BBD | `name` (required) | none named for cash | [Send money to Barbados](https://www.westernunion.com/us/en/send-money-to-barbados.html) |

## Belgium

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `be.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Belgium](https://www.westernunion.com/us/en/send-money-to-belgium.html) |
| `be.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Belgium](https://www.xoom.com/belgium/send-money) |

## Belize

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bz.western_union` Western Union | BZD | `name` (required) | none named for cash | [Send money to Belize](https://www.westernunion.com/us/en/send-money-to-belize.html) |

## Benin

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bj.western_union` Western Union | XOF | `name` (required) | none named for cash | [Send money to Benin](https://www.westernunion.com/us/en/send-money-to-benin.html) |
| `bj.remitly` Remitly | XOF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Benin](https://www.remitly.com/us/en/money-transfer/send-money-to-benin) |
| `bj.worldremit` WorldRemit | XOF | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | UBA | [Cash pickup in Benin](https://www.worldremit.com/en/benin/cash-pickup) |
| `bj.xoom` Xoom | XOF | `name`, `address`, `phone` (required) | Orabank, Banque Atlantique, La Poste Du Benin | [Send money to Benin](https://www.xoom.com/benin/send-money) |

## Bhutan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bt.western_union` Western Union | BTN | `name` (required) | none named for cash | [Send money to Bhutan](https://www.westernunion.com/us/en/send-money-to-bhutan.html) |
| `bt.remitly` Remitly | BTN | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Bhutan](https://www.remitly.com/us/en/money-transfer/send-money-to-bhutan) |
| `bt.xoom` Xoom | BTN | `name`, `address`, `phone` (required) | none named for cash | [Send money to Bhutan](https://www.xoom.com/bhutan/send-money) |

## Bolivia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bo.western_union` Western Union | BOB | `name` (required) | none named for cash | [Send money to Bolivia](https://www.westernunion.com/us/en/send-money-to-bolivia.html) |
| `bo.remitly` Remitly | BOB | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Bolivia](https://www.remitly.com/us/en/money-transfer/send-money-to-bolivia) |
| `bo.xoom` Xoom | BOB | `name`, `address`, `phone` (required) | ServiRed, Banco Fie | [Send money to Bolivia](https://www.xoom.com/bolivia/send-money) |

## Bosnia and Herzegovina

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ba.western_union` Western Union | BAM | `name` (required) | none named for cash | [Send money to Bosnia and Herzegovina](https://www.westernunion.com/us/en/send-money-to-bosnia-and-herzegovina.html) |
| `ba.remitly` Remitly | BAM | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Bosnia and Herzegovina](https://www.remitly.com/us/en/money-transfer/send-money-to-bosnia-and-herzegovina) |
| `ba.xoom` Xoom | BAM | `name`, `address`, `phone` (required) | Novabanka (Post Office), Nova Banka AD Banja Luka | [Send money to Bosnia and Herzegovina](https://www.xoom.com/bosnia-and-herzegovina/send-money) |

## Botswana

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bw.western_union` Western Union | BWP | `name` (required) | none named for cash | [Send money to Botswana](https://www.westernunion.com/us/en/send-money-to-botswana.html) |
| `bw.remitly` Remitly | BWP | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Botswana](https://www.remitly.com/us/en/money-transfer/send-money-to-botswana) |
| `bw.worldremit` WorldRemit | BWP | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | UAE Exchange | [Cash pickup in Botswana](https://www.worldremit.com/en/botswana/cash-pickup) |

## Brazil

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `br.western_union` Western Union | BRL | `name` (required) | none named for cash | [Send money to Brazil](https://www.westernunion.com/us/en/send-money-to-brazil.html) |

## British Virgin Islands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `vg.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to the British Virgin Islands](https://www.westernunion.com/us/en/send-money-to-british-virgin-islands.html) |

## Brunei

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bn.western_union` Western Union | BND | `name` (required) | none named for cash | [Send money to Brunei](https://www.westernunion.com/us/en/send-money-to-brunei-darussalam.html) |
| `bn.remitly` Remitly | BND | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Brunei](https://www.remitly.com/us/en/money-transfer/send-money-to-brunei-darussalam) |

## Burkina Faso

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bf.western_union` Western Union | XOF | `name` (required) | none named for cash | [Send money to Burkina Faso](https://www.westernunion.com/us/en/send-money-to-burkina-faso.html) |
| `bf.remitly` Remitly | XOF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Burkina Faso](https://www.remitly.com/us/en/money-transfer/send-money-to-burkina-faso) |
| `bf.worldremit` WorldRemit | XOF | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Coris Bank | [Cash pickup in Burkina Faso](https://www.worldremit.com/en/burkina-faso/cash-pickup) |
| `bf.xoom` Xoom | XOF | `name`, `address`, `phone` (required) | Coris Bank, SONAPOST, Ecobank | [Send money to Burkina Faso](https://www.xoom.com/burkina-faso/send-money) |

## Burundi

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `bi.remitly` Remitly | BIF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Burundi](https://www.remitly.com/us/en/money-transfer/send-money-to-burundi) |
| `bi.xoom` Xoom | BIF | `name`, `address`, `phone` (required) | Regie Nationale des Postes, Mutec | [Send money to Burundi](https://www.xoom.com/burundi/send-money) |

- **Western Union** isn't listed: its calculator offers BIF, USD and the page doesn't say which is paid out in cash.

## Cabo Verde

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cv.western_union` Western Union | CVE | `name` (required) | none named for cash | [Send money to Cabo Verde](https://www.westernunion.com/us/en/send-money-to-cape-verde.html) |
| `cv.remitly` Remitly | CVE | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Cabo Verde](https://www.remitly.com/us/en/money-transfer/send-money-to-cabo-verde) |

## Cambodia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `kh.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Cambodia](https://www.westernunion.com/us/en/send-money-to-cambodia.html) |
| `kh.remitly` Remitly | KHR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Cambodia](https://www.remitly.com/us/en/money-transfer/send-money-to-cambodia) |
| `kh.worldremit` WorldRemit | KHR | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Wing Xpress | [Cash pickup in Cambodia](https://www.worldremit.com/en/cambodia/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers KHR, USD and the page doesn't say which is paid out in cash.

## Cameroon

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cm.western_union` Western Union | XAF | `name` (required) | none named for cash | [Send money to Cameroon](https://www.westernunion.com/us/en/send-money-to-cameroon.html) |
| `cm.remitly` Remitly | XAF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Cameroon](https://www.remitly.com/us/en/money-transfer/send-money-to-cameroon) |
| `cm.worldremit` WorldRemit | XAF | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Wafacash, UBA | [Cash pickup in Cameroon](https://www.worldremit.com/en/cameroon/cash-pickup) |
| `cm.xoom` Xoom | XAF | `name`, `address`, `phone` (required) | Banque Atlantique, First Trust, ECPC Credit Populaire | [Send money to Cameroon](https://www.xoom.com/cameroon/send-money) |

## Canada

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ca.western_union` Western Union | CAD | `name` (required) | none named for cash | [Send money to Canada](https://www.westernunion.com/us/en/send-money-to-canada.html) |
| `ca.remitly` Remitly | CAD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Canada](https://www.remitly.com/us/en/money-transfer/send-money-to-canada) |
| `ca.xoom` Xoom | CAD | `name`, `address`, `phone` (required) | Ria | [Send money to Canada](https://www.xoom.com/canada/send-money) |

## Cayman Islands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ky.western_union` Western Union | KYD | `name` (required) | none named for cash | [Send money to Cayman Islands](https://www.westernunion.com/us/en/send-money-to-cayman-islands.html) |

## Central African Republic

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cf.western_union` Western Union | XAF | `name` (required) | none named for cash | [Send money to Central African Republic](https://www.westernunion.com/us/en/send-money-to-central-african-republic.html) |

## Chad

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `td.western_union` Western Union | XAF | `name` (required) | none named for cash | [Send money to Chad](https://www.westernunion.com/us/en/send-money-to-chad.html) |
| `td.xoom` Xoom | XAF | `name`, `address`, `phone` (required) | Orabank Chad, Express Union SA, United Bank For Africa Tchad | [Send money to Chad](https://www.xoom.com/chad/send-money) |

## Chile

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cl.western_union` Western Union | CLP | `name` (required) | none named for cash | [Send money to Chile](https://www.westernunion.com/us/en/send-money-to-chile.html) |
| `cl.remitly` Remitly | CLP | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Chile](https://www.remitly.com/us/en/money-transfer/send-money-to-chile) |
| `cl.worldremit` WorldRemit | CLP | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Interservice | [Cash pickup in Chile](https://www.worldremit.com/en/chile/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers CLP, USD and the page doesn't say which is paid out in cash.

## China

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cn.western_union` Western Union | CNY | `name` (required) | none named for cash | [Send money to China](https://www.westernunion.com/us/en/send-money-to-china.html) |

## Colombia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `co.western_union` Western Union | COP | `name` (required) | none named for cash | [Send money to Colombia](https://www.westernunion.com/us/en/send-money-to-colombia.html) |
| `co.remitly` Remitly | COP | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Colombia](https://www.remitly.com/us/en/money-transfer/send-money-to-colombia) |
| `co.worldremit` WorldRemit | COP | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Davivienda, Bancolombia, Banco W, Super Giros, Banco BBVA Colombia | [Cash pickup in Colombia](https://www.worldremit.com/en/colombia/cash-pickup) |
| `co.xoom` Xoom | COP | `name`, `address`, `phone` (required) | Éxito, Bancolombia | [Send money to Colombia](https://www.xoom.com/colombia/send-money) |

## Comoros

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `km.western_union` Western Union | KMF | `name` (required) | none named for cash | [Send money to Comoros](https://www.westernunion.com/us/en/send-money-to-comoros.html) |
| `km.remitly` Remitly | KMF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Comoros](https://www.remitly.com/us/en/money-transfer/send-money-to-comoros) |
| `km.xoom` Xoom | KMF | `name`, `address`, `phone` (required) | Union Regionale Des Sanduk, Umecto, Comores Assistance | [Send money to Comoros](https://www.xoom.com/comoros/send-money) |

## Cook Islands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ck.western_union` Western Union | NZD | `name` (required) | none named for cash | [Send money to Cook Islands](https://www.westernunion.com/us/en/send-money-to-cook-islands.html) |

## Costa Rica

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cr.remitly` Remitly | CRC | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Costa Rica](https://www.remitly.com/us/en/money-transfer/send-money-to-costa-rica) |
| `cr.worldremit` WorldRemit | CRC, USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Teledolar | [Cash pickup in Costa Rica](https://www.worldremit.com/en/costa-rica/cash-pickup) |

- **Western Union** isn't listed: its calculator offers CRC, USD and the page doesn't say which is paid out in cash.
- **Xoom** isn't listed: its calculator from the US offers CRC, USD and the page doesn't say which is paid out in cash.

## Croatia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `hr.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Croatia](https://www.westernunion.com/us/en/send-money-to-croatia.html) |

## Cyprus

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cy.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Cyprus](https://www.westernunion.com/us/en/send-money-to-cyprus.html) |
| `cy.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Cyprus](https://www.remitly.com/us/en/money-transfer/send-money-to-cyprus) |

- **Xoom** isn't listed: its calculator from the US offers EUR, USD and the page doesn't say which is paid out in cash.

## Czechia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cz.western_union` Western Union | CZK | `name` (required) | none named for cash | [Send money to Czechia](https://www.westernunion.com/us/en/send-money-to-czech-republic.html) |
| `cz.remitly` Remitly | CZK | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Czechia](https://www.remitly.com/us/en/money-transfer/send-money-to-czech-republic) |

- **Xoom** isn't listed: its calculator from the US offers CZK, EUR, USD and the page doesn't say which is paid out in cash.

## Côte d'Ivoire

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ci.western_union` Western Union | XOF | `name` (required) | none named for cash | [Send money to Côte d'Ivoire](https://www.westernunion.com/us/en/send-money-to-ivory-coast.html) |
| `ci.remitly` Remitly | XOF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Côte d'Ivoire](https://www.remitly.com/us/en/money-transfer/send-money-to-cote-d-ivoire) |
| `ci.worldremit` WorldRemit | XOF | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Guaranty Trust Bank (GT Bank) | [Cash pickup in Côte d'Ivoire](https://www.worldremit.com/en/ivory-coast/cash-pickup) |
| `ci.xoom` Xoom | XOF | `name`, `address`, `phone` (required) | Banque Atlantique, Ecobank, Caisse D'Epargne, NSIA Bank, Orabank, BNI, Banque De L'Habitat, Coris Bank, BSIC, UBA, GT Bank | [Send money to Côte d'Ivoire](https://www.xoom.com/ivory-coast/send-money) |

## Democratic Republic of the Congo

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cd.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to the Democratic Republic of the Congo](https://www.westernunion.com/us/en/send-money-to-democratic-republic-of-congo.html) |
| `cd.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to the Democratic Republic of the Congo](https://www.remitly.com/us/en/money-transfer/send-money-to-dr-congo) |
| `cd.xoom` Xoom | USD | `name`, `address`, `phone` (required) | Sofibanque, Malu Transfert | [Send money to the Democratic Republic of the Congo](https://www.xoom.com/democratic-republic-of-the-congo/send-money) |

## Denmark

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `dk.western_union` Western Union | DKK | `name` (required) | none named for cash | [Send money to Denmark](https://www.westernunion.com/us/en/send-money-to-denmark.html) |
| `dk.remitly` Remitly | DKK | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Denmark](https://www.remitly.com/us/en/money-transfer/send-money-to-denmark) |
| `dk.xoom` Xoom | DKK | `name`, `address`, `phone` (required) | Ria | [Send money to Denmark](https://www.xoom.com/denmark/send-money) |

## Djibouti

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `dj.western_union` Western Union | DJF | `name` (required) | none named for cash | [Send money to Djibouti](https://www.westernunion.com/us/en/send-money-to-djibouti.html) |
| `dj.remitly` Remitly | DJF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Djibouti](https://www.remitly.com/us/en/money-transfer/send-money-to-djibouti) |

- **Xoom** isn't listed: its calculator from the US offers DJF, USD and the page doesn't say which is paid out in cash.

## Dominica

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `dm.western_union` Western Union | XCD | `name` (required) | none named for cash | [Send money to Dominica](https://www.westernunion.com/us/en/send-money-to-dominica.html) |

## Dominican Republic

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `do.western_union` Western Union | DOP | `name` (required) | none named for cash | [Send money to Dominican Republic](https://www.westernunion.com/us/en/send-money-to-dominican-republic.html) |
| `do.remitly` Remitly | DOP | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Dominican Republic](https://www.remitly.com/us/en/money-transfer/send-money-to-dominican-republic) |
| `do.worldremit` WorldRemit | DOP, USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Banco BHD León, Banco Adopem, Banfondesa, Banco Ademi, Banco Promerica, Banco De Reservas, Banco Unión, Banco Del Progreso, Caribe Express | [Cash pickup in Dominican Republic](https://www.worldremit.com/en/dominican-republic/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers DOP, USD and the page doesn't say which is paid out in cash.

## Ecuador

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ec.western_union` Western Union | USD | `name`, `address`, `email`, `phone` (required) | none named for cash | [Send money to Ecuador](https://www.westernunion.com/us/en/send-money-to-ecuador.html) |
| `ec.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Ecuador](https://www.remitly.com/us/en/money-transfer/send-money-to-ecuador) |
| `ec.worldremit` WorldRemit | USD | `first_name`, `last_name`, `phone` mobile (required); `email` (optional) | Banco del Austro, Banco del Barrio, Banco Internacional, Servipagos, Banco Bolivariano | [Cash pickup in Ecuador](https://www.worldremit.com/en/ecuador/cash-pickup) |
| `ec.xoom` Xoom | USD | `name`, `address`, `phone` (required) | Banco Pichincha, Banco Guayaquil | [Send money to Ecuador](https://www.xoom.com/ecuador/send-money) |

## Egypt

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `eg.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Egypt](https://www.remitly.com/us/en/money-transfer/send-money-to-egypt) |

- **Western Union** isn't listed: its calculator offers USD, EGP and the page doesn't say which is paid out in cash.
- **Xoom** isn't listed: its calculator from the US offers EGP, USD and the page doesn't say which is paid out in cash.

## El Salvador

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sv.western_union` Western Union | USD | `name`, `address` (required) | none named for cash | [Send money to El Salvador](https://www.westernunion.com/us/en/send-money-to-el-salvador.html) |
| `sv.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to El Salvador](https://www.remitly.com/us/en/money-transfer/send-money-to-el-salvador) |
| `sv.worldremit` WorldRemit | USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Banco Agrícola, Credomatic El Salvador, Banco Azteca El Salvador, Fedecredito, Fedecaces, Davivienda El Salvador | [Cash pickup in El Salvador](https://www.worldremit.com/en/el-salvador/cash-pickup) |
| `sv.xoom` Xoom | USD | `name`, `address`, `phone` (required) | Super Selectos, Banco Agricola | [Send money to El Salvador](https://www.xoom.com/el-salvador/send-money) |

## Equatorial Guinea

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gq.western_union` Western Union | XAF | `name` (required) | none named for cash | [Send money to Equatorial Guinea](https://www.westernunion.com/us/en/send-money-to-equatorial-guinea.html) |
| `gq.remitly` Remitly | XAF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Equatorial Guinea](https://www.remitly.com/us/en/money-transfer/send-money-to-equatorial-guinea) |

## Eritrea

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `er.western_union` Western Union | ERN | `name` (required) | none named for cash | [Send money to Eritrea](https://www.westernunion.com/us/en/send-money-to-eritrea.html) |
| `er.remitly` Remitly | ERN | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Eritrea](https://www.remitly.com/us/en/money-transfer/send-money-to-eritrea) |
| `er.xoom` Xoom | ERN | `name`, `address`, `phone` (required) | Himbol | [Send money to Eritrea](https://www.xoom.com/eritrea/send-money) |

## Estonia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ee.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Estonia](https://www.westernunion.com/us/en/send-money-to-estonia.html) |
| `ee.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Estonia](https://www.remitly.com/us/en/money-transfer/send-money-to-estonia) |

## Ethiopia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `et.western_union` Western Union | ETB | `name`, `email`, `phone` (required) | none named for cash | [Send money to Ethiopia](https://www.westernunion.com/us/en/send-money-to-ethiopia.html) |
| `et.remitly` Remitly | ETB | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Ethiopia](https://www.remitly.com/us/en/money-transfer/send-money-to-ethiopia) |
| `et.worldremit` WorldRemit | ETB | `first_name`, `last_name`, `address`, `phone` mobile (required); `email` (optional) | Commercial Bank of Ethiopia, Dashen Bank, Awash Bank, Bank of Abyssinia | [Cash pickup in Ethiopia](https://www.worldremit.com/en/ethiopia/cash-pickup) |
| `et.xoom` Xoom | ETB | `name`, `address`, `phone` (required) | Atlantic International, Dashen Bank | [Send money to Ethiopia](https://www.xoom.com/ethiopia/send-money) |

## Fiji

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `fj.western_union` Western Union | FJD | `name` (required) | none named for cash | [Send money to Fiji](https://www.westernunion.com/us/en/send-money-to-fiji.html) |
| `fj.remitly` Remitly | FJD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Fiji](https://www.remitly.com/us/en/money-transfer/send-money-to-fiji) |
| `fj.xoom` Xoom | FJD | `name`, `address`, `phone` (required) | Exchange World (Fiji) Pte Limited, Real Forex Proprietary (Fiji) Pte Limited | [Send money to Fiji](https://www.xoom.com/fiji/send-money) |

## Finland

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `fi.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Finland](https://www.westernunion.com/us/en/send-money-to-finland.html) |
| `fi.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Finland](https://www.remitly.com/us/en/money-transfer/send-money-to-finland) |
| `fi.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Finland](https://www.xoom.com/finland/send-money) |

## France

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `fr.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to France](https://www.westernunion.com/us/en/send-money-to-france.html) |
| `fr.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to France](https://www.remitly.com/us/en/money-transfer/send-money-to-france) |
| `fr.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to France](https://www.xoom.com/france/send-money) |

## French Guiana

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gf.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to French Guiana](https://www.westernunion.com/us/en/send-money-to-french-guiana.html) |
| `gf.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | none named for cash | [Send money to French Guiana](https://www.xoom.com/french-guiana/send-money) |

## Gabon

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ga.western_union` Western Union | XAF | `name` (required) | none named for cash | [Send money to Gabon](https://www.westernunion.com/us/en/send-money-to-gabon.html) |
| `ga.remitly` Remitly | XAF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Gabon](https://www.remitly.com/us/en/money-transfer/send-money-to-gabon) |
| `ga.xoom` Xoom | XAF | `name`, `address`, `phone` (required) | Orabank | [Send money to Gabon](https://www.xoom.com/gabon/send-money) |

## Gambia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gm.western_union` Western Union | GMD | `name` (required) | none named for cash | [Send money to Gambia](https://www.westernunion.com/us/en/send-money-to-gambia.html) |
| `gm.remitly` Remitly | GMD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Gambia](https://www.remitly.com/us/en/money-transfer/send-money-to-gambia) |
| `gm.worldremit` WorldRemit | GMD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | MJ Financial Services, Easy Financial Services, Guaranty Trust Bank (GTBank), TC Bureau de Change, First International Bank, OG Financial Services | [Cash pickup in Gambia](https://www.worldremit.com/en/gambia/cash-pickup) |
| `gm.xoom` Xoom | GMD | `name`, `address`, `phone` (required) | Zenith Bank, AGIB Bank, Skye Bank | [Send money to Gambia](https://www.xoom.com/gambia/send-money) |

## Georgia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ge.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Georgia](https://www.remitly.com/us/en/money-transfer/send-money-to-georgia) |

- **Western Union** isn't listed: its calculator offers GEL, USD and the page doesn't say which is paid out in cash.
- **Xoom** isn't listed: its calculator from the US offers GEL, EUR, USD and the page doesn't say which is paid out in cash.

## Germany

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `de.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Germany](https://www.westernunion.com/us/en/send-money-to-germany.html) |
| `de.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Germany](https://www.remitly.com/us/en/money-transfer/send-money-to-germany) |
| `de.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Germany](https://www.xoom.com/germany/send-money) |

## Ghana

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gh.western_union` Western Union | GHS | `name` (required) | none named for cash | [Send money to Ghana](https://www.westernunion.com/us/en/send-money-to-ghana.html) |
| `gh.remitly` Remitly | GHS | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Ghana](https://www.remitly.com/us/en/money-transfer/send-money-to-ghana) |
| `gh.worldremit` WorldRemit | GHS | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Access Bank (Gh) Ltd, ADB Bank Gh Ltd, Apex Bank Gh Ltd, Consolidated Bank Ghana Ltd, Ecobank (Gh) Ltd, FBNBank Ghana Ltd, Fidelity Bank Ghana Ltd, First Atlantic Bank Ltd, GCB Bank Ltd, Golden Link, Guaranty Trust (Gh) Ltd, Omnibank Ghana Ltd, Prudential Bank Ltd, Republic Bank (Gh) Ltd, Sinapi Aba, United Bank for Africa, Universal Merchant Bank, Zenith Bank Limited | [Cash pickup in Ghana](https://www.worldremit.com/en/ghana/cash-pickup) |
| `gh.xoom` Xoom | GHS | `name`, `address`, `phone` (required) | Ecobank, Unibank, Access | [Send money to Ghana](https://www.xoom.com/ghana/send-money) |

## Gibraltar

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gi.western_union` Western Union | GBP | `name` (required) | none named for cash | [Send money to Gibraltar](https://www.westernunion.com/us/en/send-money-to-gibraltar.html) |

## Greece

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gr.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Greece](https://www.westernunion.com/us/en/send-money-to-greece.html) |
| `gr.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Greece](https://www.remitly.com/us/en/money-transfer/send-money-to-greece) |
| `gr.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Smart Pay Services S.A. Payment Institution, Easypay AD | [Send money to Greece](https://www.xoom.com/greece/send-money) |

## Grenada

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gd.western_union` Western Union | XCD | `name` (required) | none named for cash | [Send money to Grenada](https://www.westernunion.com/us/en/send-money-to-grenada.html) |

## Guam

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gu.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Guam](https://www.westernunion.com/us/en/send-money-to-guam.html) |

## Guatemala

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gt.western_union` Western Union | GTQ | `name` (required) | none named for cash | [Send money to Guatemala](https://www.westernunion.com/us/en/send-money-to-guatemala.html) |
| `gt.remitly` Remitly | GTQ | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Guatemala](https://www.remitly.com/us/en/money-transfer/send-money-to-guatemala) |
| `gt.worldremit` WorldRemit | GTQ | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Banco Desarrollo Rural, Banco Elektra, Banco GYT Continental, Fenacoac, Banco Industrial de Guatemala | [Cash pickup in Guatemala](https://www.worldremit.com/en/guatemala/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers GTQ, USD and the page doesn't say which is paid out in cash.

## Guinea

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gn.western_union` Western Union | GNF | `name` (required) | none named for cash | [Send money to Guinea](https://www.westernunion.com/us/en/send-money-to-guinea.html) |
| `gn.remitly` Remitly | GNF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Guinea](https://www.remitly.com/us/en/money-transfer/send-money-to-guinea) |
| `gn.worldremit` WorldRemit | GNF | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Afro International | [Cash pickup in Guinea](https://www.worldremit.com/en/guinea-conakry/cash-pickup) |
| `gn.xoom` Xoom | GNF | `name`, `address`, `phone` (required) | Jalloh, Wely Transfert, Afro International | [Send money to Guinea](https://www.xoom.com/guinea/send-money) |

## Guinea-Bissau

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gw.western_union` Western Union | XOF | `name` (required) | none named for cash | [Send money to Guinea-Bissau](https://www.westernunion.com/us/en/send-money-to-guinea-bissau.html) |
| `gw.remitly` Remitly | XOF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Guinea-Bissau](https://www.remitly.com/us/en/money-transfer/send-money-to-guinea-bissau) |
| `gw.xoom` Xoom | XOF | `name`, `address`, `phone` (required) | Orabank | [Send money to Guinea-Bissau](https://www.xoom.com/guinea-bissau/send-money) |

## Guyana

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gy.western_union` Western Union | GYD | `name` (required) | none named for cash | [Send money to Guyana](https://www.westernunion.com/us/en/send-money-to-guyana.html) |
| `gy.remitly` Remitly | GYD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Guyana](https://www.remitly.com/us/en/money-transfer/send-money-to-guyana) |
| `gy.xoom` Xoom | GYD | `name`, `address`, `phone` (required) | Laparkan, Guyanese post office | [Send money to Guyana](https://www.xoom.com/guyana/send-money) |

## Haiti

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ht.western_union` Western Union | HTG | `name` (required) | none named for cash | [Send money to Haiti](https://www.westernunion.com/us/en/send-money-to-haiti.html) |
| `ht.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Haiti](https://www.remitly.com/us/en/money-transfer/send-money-to-haiti) |
| `ht.worldremit` WorldRemit | USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Unitransfer | [Cash pickup in Haiti](https://www.worldremit.com/en/haiti/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers HTG, USD and the page doesn't say which is paid out in cash.

## Honduras

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `hn.western_union` Western Union | HNL | `name` (required) | none named for cash | [Send money to Honduras](https://www.westernunion.com/us/en/send-money-to-honduras.html) |
| `hn.remitly` Remitly | HNL | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Honduras](https://www.remitly.com/us/en/money-transfer/send-money-to-honduras) |
| `hn.worldremit` WorldRemit | HNL | `first_name`, `last_name`, `phone` mobile (required); `email` (optional) | Elektra-B Azteca, Banco Ficohsa, Banco Atlántida, Davivienda Honduras | [Cash pickup in Honduras](https://www.worldremit.com/en/honduras/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers HNL, USD and the page doesn't say which is paid out in cash.

## Hong Kong

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `hk.remitly` Remitly | HKD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Hong Kong](https://www.remitly.com/us/en/money-transfer/send-money-to-hong-kong) |
| `hk.xoom` Xoom | HKD | `name`, `address`, `phone` (required) | Lulu Financial Services (Hong Kong) Limited | [Send money to Hong Kong](https://www.xoom.com/hong-kong/send-money) |

- **Western Union** isn't listed: its calculator offers HKD, USD and the page doesn't say which is paid out in cash.

## Hungary

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `hu.western_union` Western Union | HUF | `name` (required) | none named for cash | [Send money to Hungary](https://www.westernunion.com/us/en/send-money-to-hungary.html) |

## India

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `in.western_union` Western Union | INR | `name` (required) | none named for cash | [Send money to India](https://www.westernunion.com/us/en/send-money-to-india.html) |
| `in.remitly` Remitly | INR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to India](https://www.remitly.com/us/en/money-transfer/send-money-to-india) |
| `in.xoom` Xoom | INR | `name`, `address`, `phone` (required) | Muthoot Finance, Manappuram Finance | [Send money to India](https://www.xoom.com/india/send-money) |

## Indonesia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `id.western_union` Western Union | IDR | `name` (required) | none named for cash | [Send money to Indonesia](https://www.westernunion.com/us/en/send-money-to-indonesia.html) |
| `id.remitly` Remitly | IDR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Indonesia](https://www.remitly.com/us/en/money-transfer/send-money-to-indonesia) |
| `id.worldremit` WorldRemit | IDR | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | PT POS, Pegadaian, Alfamart, Bank Negara Indonesia (BNI) | [Cash pickup in Indonesia](https://www.worldremit.com/en/indonesia/cash-pickup) |
| `id.xoom` Xoom | IDR | `name`, `address`, `phone` (required) | PT Bank | [Send money to Indonesia](https://www.xoom.com/indonesia/send-money) |

## Iraq

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `iq.western_union` Western Union | IQD | `name` (required) | none named for cash | [Send money to Iraq](https://www.westernunion.com/us/en/send-money-to-iraq.html) |

## Ireland

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ie.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Ireland](https://www.westernunion.com/us/en/send-money-to-ireland.html) |
| `ie.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Ireland](https://www.remitly.com/us/en/money-transfer/send-money-to-ireland) |
| `ie.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Ireland](https://www.xoom.com/ireland/send-money) |

## Israel

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `il.remitly` Remitly | ILS | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Israel](https://www.remitly.com/us/en/money-transfer/send-money-to-israel) |

- **Western Union** isn't listed: its calculator offers ILS, USD and the page doesn't say which is paid out in cash.
- **Xoom** isn't listed: its calculator from the US offers ILS, EUR, USD and the page doesn't say which is paid out in cash.

## Italy

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `it.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Italy](https://www.westernunion.com/us/en/send-money-to-italy.html) |
| `it.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Italy](https://www.remitly.com/us/en/money-transfer/send-money-to-italy) |
| `it.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Italy](https://www.xoom.com/italy/send-money) |

## Jamaica

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `jm.western_union` Western Union | JMD | `name` (required) | none named for cash | [Send money to Jamaica](https://www.westernunion.com/us/en/send-money-to-jamaica.html) |
| `jm.remitly` Remitly | JMD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Jamaica](https://www.remitly.com/us/en/money-transfer/send-money-to-jamaica) |
| `jm.worldremit` WorldRemit | JMD | `first_name`, `last_name`, `address`, `phone` mobile (required); `email` (optional) | JMMB Money Transfer, Victoria Mutual | [Cash pickup in Jamaica](https://www.worldremit.com/en/jamaica/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers JMD, USD and the page doesn't say which is paid out in cash.

## Japan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `jp.western_union` Western Union | JPY | `name` (required) | none named for cash | [Send money to Japan](https://www.westernunion.com/us/en/send-money-to-japan.html) |
| `jp.remitly` Remitly | JPY | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Japan](https://www.remitly.com/us/en/money-transfer/send-money-to-japan) |

## Jordan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `jo.western_union` Western Union | JOD | `name` (required) | none named for cash | [Send money to Jordan](https://www.westernunion.com/us/en/send-money-to-jordan.html) |
| `jo.remitly` Remitly | JOD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Jordan](https://www.remitly.com/us/en/money-transfer/send-money-to-jordan) |

- **Xoom** isn't listed: its calculator from the US offers JOD, USD and the page doesn't say which is paid out in cash.

## Kenya

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ke.western_union` Western Union | KES, the only currency its calculator offers for Kenya | `name` full name (required); `address`, `phone`, `city` "City or state" (optional: "such as address, phone number, city or state") | none named for cash; the page's partners are wallets | [Send money to Kenya](https://www.westernunion.com/us/en/send-money-to-kenya.html): cash "at more than 6,900 agent locations in Kenya" |
| `ke.remitly` Remitly | KES | `name` "as it appears on their ID" (required); `address`, `phone` (optional: details "may include") | none named for cash | [Send money to Kenya](https://www.remitly.com/us/en/money-transfer/send-money-to-kenya): a pickup location is chosen in Remitly's flow |
| `ke.worldremit` WorldRemit | "Kenyan Shillings (KES) only" | `first_name`, `last_name` ("first and last name", matching a photo ID), `city`, `phone` mobile (for the SMS with the reference number), all required; `email` "(optional)" | none named ("many cash pickup partners") | [Cash pickup in Kenya](https://www.worldremit.com/en/kenya/cash-pickup) |
| `ke.xoom` Xoom, by PayPal | KES, from USD, CAD, GBP, EUR and AUD | `name`, `address`, `phone`, all required: "Provide your recipient's name, address, and phone number." | Kenya Commercial Bank, Kenya Post Office Savings Bank | [Send money to Kenya](https://www.xoom.com/kenya/send-money) |

- **WorldRemit** also asks for a sending reason, left out as a compliance detail. Its limits change with the sending country, but its recipient fields don't, so it has no routes.
- **Xoom** shows Ria's logo on the page, but doesn't say Ria pays its cash in Kenya, so Ria isn't a partner.
- **Not listed yet:** MoneyGram, Ria, Mukuru and LemFi refused automated reading (HTTP 403); Sendwave's Kenya pages weren't found; Small World's domain no longer serves the provider; Sigue says it no longer operates. Taptap Send and Afriex list only wallets and banks for Kenya, and Intermex only Latin America.
## Kosovo

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `xk.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Kosovo](https://www.westernunion.com/us/en/send-money-to-kosovo.html) |
| `xk.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Kosovo](https://www.remitly.com/us/en/money-transfer/send-money-to-kosovo) |

## Kuwait

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `kw.western_union` Western Union | KWD | `name` (required) | none named for cash | [Send money to Kuwait](https://www.westernunion.com/us/en/send-money-to-kuwait.html) |

## Kyrgyzstan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `kg.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Kyrgyzstan](https://www.westernunion.com/us/en/send-money-to-kyrghyz-republic.html) |
| `kg.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Kyrgyzstan](https://www.remitly.com/us/en/money-transfer/send-money-to-kyrgyzstan) |

- **Xoom** isn't listed: its calculator from the US offers EUR, USD and the page doesn't say which is paid out in cash.

## Laos

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `la.western_union` Western Union | LAK | `name` (required) | none named for cash | [Send money to Laos](https://www.westernunion.com/us/en/send-money-to-laos.html) |
| `la.remitly` Remitly | LAK | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Laos](https://www.remitly.com/us/en/money-transfer/send-money-to-laos) |
| `la.xoom` Xoom | USD | `name`, `address`, `phone` (required) | Saigon Thuong Tin Bank Lao Co., Ltd. | [Send money to Laos](https://www.xoom.com/laos/send-money) |

## Latvia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `lv.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Latvia](https://www.westernunion.com/us/en/send-money-to-latvia.html) |

## Lebanon

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `lb.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Lebanon](https://www.westernunion.com/us/en/send-money-to-lebanon.html) |
| `lb.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Lebanon](https://www.remitly.com/us/en/money-transfer/send-money-to-lebanon) |
| `lb.worldremit` WorldRemit | USD | `first_name`, `last_name`, `phone` mobile (required); `email` (optional) | Cash Plus | [Cash pickup in Lebanon](https://www.worldremit.com/en/lebanon/cash-pickup) |

## Lesotho

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ls.western_union` Western Union | LSL | `name` (required) | none named for cash | [Send money to Lesotho](https://www.westernunion.com/us/en/send-money-to-lesotho.html) |
| `ls.remitly` Remitly | LSL | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Lesotho](https://www.remitly.com/us/en/money-transfer/send-money-to-lesotho) |

## Liberia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `lr.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Liberia](https://www.westernunion.com/us/en/send-money-to-liberia.html) |
| `lr.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Liberia](https://www.remitly.com/us/en/money-transfer/send-money-to-liberia) |
| `lr.xoom` Xoom | USD | `name`, `address`, `phone` (required) | Ecobank, International Bank Liberia, Access Bank | [Send money to Liberia](https://www.xoom.com/liberia/send-money) |

## Liechtenstein

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `li.western_union` Western Union | CHF | `name` (required) | none named for cash | [Send money to Liechtenstein](https://www.westernunion.com/us/en/send-money-to-liechtenstein.html) |

## Lithuania

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `lt.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Lithuania](https://www.westernunion.com/us/en/send-money-to-lithuania.html) |
| `lt.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Lithuania](https://www.remitly.com/us/en/money-transfer/send-money-to-lithuania) |

- **Xoom** isn't listed: its calculator from the US offers EUR, USD and the page doesn't say which is paid out in cash.

## Luxembourg

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `lu.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Luxembourg](https://www.westernunion.com/us/en/send-money-to-luxembourg.html) |
| `lu.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Luxembourg](https://www.remitly.com/us/en/money-transfer/send-money-to-luxembourg) |
| `lu.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | ING, BGL BNP Paribas | [Send money to Luxembourg](https://www.xoom.com/luxembourg/send-money) |

## Macao

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mo.western_union` Western Union | MOP | `name` (required) | none named for cash | [Send money to Macao](https://www.westernunion.com/us/en/send-money-to-macau.html) |

## Madagascar

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mg.western_union` Western Union | MGA | `name` (required) | none named for cash | [Send money to Madagascar](https://www.westernunion.com/us/en/send-money-to-madagascar.html) |
| `mg.remitly` Remitly | MGA | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Madagascar](https://www.remitly.com/us/en/money-transfer/send-money-to-madagascar) |
| `mg.xoom` Xoom | MGA | `name`, `address`, `phone` (required) | SIPEM, Banque Des Mascareignes | [Send money to Madagascar](https://www.xoom.com/madagascar/send-money) |

## Malawi

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mw.western_union` Western Union | MWK | `name` (required) | none named for cash | [Send money to Malawi](https://www.westernunion.com/us/en/send-money-to-malawi.html) |
| `mw.remitly` Remitly | MWK | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Malawi](https://www.remitly.com/us/en/money-transfer/send-money-to-malawi) |
| `mw.worldremit` WorldRemit | MWK | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Victoria Forex, Malawi Post | [Cash pickup in Malawi](https://www.worldremit.com/en/malawi/cash-pickup) |
| `mw.xoom` Xoom | MWK | `name`, `address`, `phone` (required) | First Merchant Bank | [Send money to Malawi](https://www.xoom.com/malawi/send-money) |

## Malaysia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `my.western_union` Western Union | MYR | `name` (required) | none named for cash | [Send money to Malaysia](https://www.westernunion.com/us/en/send-money-to-malaysia.html) |
| `my.remitly` Remitly | MYR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Malaysia](https://www.remitly.com/us/en/money-transfer/send-money-to-malaysia) |
| `my.xoom` Xoom | MYR | `name`, `address`, `phone` (required) | IME - Ria | [Send money to Malaysia](https://www.xoom.com/malaysia/send-money) |

## Maldives

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mv.western_union` Western Union | MVR | `name` (required) | none named for cash | [Send money to Maldives](https://www.westernunion.com/us/en/send-money-to-maldives.html) |

## Mali

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ml.western_union` Western Union | XOF | `name` (required) | none named for cash | [Send money to Mali](https://www.westernunion.com/us/en/send-money-to-mali.html) |
| `ml.remitly` Remitly | XOF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Mali](https://www.remitly.com/us/en/money-transfer/send-money-to-mali) |
| `ml.xoom` Xoom | XOF | `name`, `address`, `phone` (required) | Banque Atlantique, Ecobank, Orabank, BMS | [Send money to Mali](https://www.xoom.com/mali/send-money) |

## Malta

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mt.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Malta](https://www.westernunion.com/us/en/send-money-to-malta.html) |

## Marshall Islands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mh.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Marshall Islands](https://www.westernunion.com/us/en/send-money-to-marshall-islands.html) |

## Martinique

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mq.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Business Informatique Communication Internet, Video Game Online De Valmer V G O De Valmer, Founajuice | [Send money to Martinique](https://www.xoom.com/martinique/send-money) |

- **Western Union** isn't listed: its agent locator lists no locations there.

## Mauritania

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mr.remitly` Remitly | MRU | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Mauritania](https://www.remitly.com/us/en/money-transfer/send-money-to-mauritania) |

## Mauritius

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mu.western_union` Western Union | MUR | `name` (required) | none named for cash | [Send money to Mauritius](https://www.westernunion.com/us/en/send-money-to-mauritius.html) |
| `mu.remitly` Remitly | MUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Mauritius](https://www.remitly.com/us/en/money-transfer/send-money-to-mauritius) |
| `mu.xoom` Xoom | MUR | `name`, `address`, `phone` (required) | Mauritius Post Foreign Exchange Co Ltd | [Send money to Mauritius](https://www.xoom.com/mauritius/send-money) |

## Mayotte

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `yt.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | none named for cash | [Send money to Mayotte](https://www.xoom.com/mayotte/send-money) |

- **Western Union** isn't listed: its agent locator lists no locations there.

## Mexico

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mx.western_union` Western Union | MXN | `name` (required) | none named for cash | [Send money to Mexico](https://www.westernunion.com/us/en/send-money-to-mexico.html) |
| `mx.remitly` Remitly | MXN | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Mexico](https://www.remitly.com/us/en/money-transfer/send-money-to-mexico) |
| `mx.worldremit` WorldRemit | MXN | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Farmacias Guadalajara, Walmart, Banorte, Banco Azteca, BBVA Bancomer, Bancoppel, Telecomm Telegrafos, Pagos Intermex, Chedraui, Farmapronto, Soriana, Bodegas Aurrera, Walmart Superama, Waldos | [Cash pickup in Mexico](https://www.worldremit.com/en/mexico/cash-pickup) |
| `mx.xoom` Xoom | MXN | `name`, `address`, `phone` (required) | Oxxo, Elektra, BanCoppel | [Send money to Mexico](https://www.xoom.com/mexico/send-money) |

## Micronesia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `fm.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Micronesia](https://www.westernunion.com/us/en/send-money-to-micronesia.html) |

## Moldova

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `md.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Moldova](https://www.remitly.com/us/en/money-transfer/send-money-to-moldova) |

- **Western Union** isn't listed: its calculator offers MDL, USD, EUR and the page doesn't say which is paid out in cash.
- **Xoom** isn't listed: its calculator from the US offers EUR, USD and the page doesn't say which is paid out in cash.

## Mongolia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mn.remitly` Remitly | MNT | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Mongolia](https://www.remitly.com/us/en/money-transfer/send-money-to-mongolia) |
| `mn.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Blue Diamond | [Send money to Mongolia](https://www.xoom.com/mongolia/send-money) |

- **Western Union** isn't listed: its calculator offers MNT, USD and the page doesn't say which is paid out in cash.

## Montenegro

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `me.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Montenegro](https://www.westernunion.com/us/en/send-money-to-montenegro.html) |
| `me.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Montenegro](https://www.remitly.com/us/en/money-transfer/send-money-to-montenegro) |
| `me.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Capital Transfer | [Send money to Montenegro](https://www.xoom.com/montenegro/send-money) |

## Montserrat

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ms.western_union` Western Union | XCD | `name` (required) | none named for cash | [Send money to Montserrat](https://www.westernunion.com/us/en/send-money-to-montserrat.html) |

## Morocco

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ma.western_union` Western Union | MAD | `name`, `address` (required) | none named for cash | [Send money to Morocco](https://www.westernunion.com/us/en/send-money-to-morocco.html) |
| `ma.remitly` Remitly | MAD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Morocco](https://www.remitly.com/us/en/money-transfer/send-money-to-morocco) |
| `ma.worldremit` WorldRemit | MAD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Al Barid Bank, Cash Plus, Damane Cash | [Cash pickup in Morocco](https://www.worldremit.com/en/morocco/cash-pickup) |
| `ma.xoom` Xoom | MAD | `name`, `address`, `phone` (required) | WafaCash, Banque Populaire, CashPlus | [Send money to Morocco](https://www.xoom.com/morocco/send-money) |

## Mozambique

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mz.western_union` Western Union | MZN | `name` (required) | none named for cash | [Send money to Mozambique](https://www.westernunion.com/us/en/send-money-to-mozambique.html) |
| `mz.remitly` Remitly | MZN | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Mozambique](https://www.remitly.com/us/en/money-transfer/send-money-to-mozambique) |

- **Xoom** isn't listed: its calculator from the US offers MZN, USD and the page doesn't say which is paid out in cash.

## Myanmar

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mm.western_union` Western Union | MMK | `name` (required) | none named for cash | [Send money to Myanmar](https://www.westernunion.com/us/en/send-money-to-myanmar.html) |
| `mm.remitly` Remitly | MMK | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Myanmar](https://www.remitly.com/us/en/money-transfer/send-money-to-myanmar) |

## Namibia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `na.western_union` Western Union | NAD | `name` (required) | none named for cash | [Send money to Namibia](https://www.westernunion.com/us/en/send-money-to-namibia.html) |

## Nauru

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `nr.western_union` Western Union | AUD | `name` (required) | none named for cash | [Send money to Nauru](https://www.westernunion.com/us/en/send-money-to-nauru.html) |

## Nepal

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `np.western_union` Western Union | NPR | `name`, `phone` (required) | none named for cash | [Send money to Nepal](https://www.westernunion.com/us/en/send-money-to-nepal.html) |
| `np.remitly` Remitly | NPR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Nepal](https://www.remitly.com/us/en/money-transfer/send-money-to-nepal) |
| `np.worldremit` WorldRemit | NPR | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Citizen's Bank, NIC Asia Bank, Samsara | [Cash pickup in Nepal](https://www.worldremit.com/en/nepal/cash-pickup) |
| `np.xoom` Xoom | NPR | `name`, `address`, `phone` (required) | Prabhu, Ria | [Send money to Nepal](https://www.xoom.com/nepal/send-money) |

## Netherlands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `nl.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Netherlands](https://www.westernunion.com/us/en/send-money-to-netherlands.html) |
| `nl.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Netherlands](https://www.remitly.com/us/en/money-transfer/send-money-to-netherlands) |
| `nl.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Netherlands](https://www.xoom.com/netherlands/send-money) |

## New Zealand

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `nz.western_union` Western Union | NZD | `name` (required) | none named for cash | [Send money to New Zealand](https://www.westernunion.com/us/en/send-money-to-new-zealand.html) |
| `nz.xoom` Xoom | NZD | `name`, `address`, `phone` (required) | Caltex Queenstown, Ceylon Exchange, Imex Money Transfer | [Send money to New Zealand](https://www.xoom.com/new-zealand/send-money) |

## Nicaragua

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ni.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Nicaragua](https://www.westernunion.com/us/en/send-money-to-nicaragua.html) |
| `ni.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Nicaragua](https://www.remitly.com/us/en/money-transfer/send-money-to-nicaragua) |
| `ni.worldremit` WorldRemit | USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Banpro, Banco Credomatic Nicaragua, Bancentro | [Cash pickup in Nicaragua](https://www.worldremit.com/en/nicaragua/cash-pickup) |
| `ni.xoom` Xoom | USD | `name`, `address`, `phone` (required) | BAC Credomatic | [Send money to Nicaragua](https://www.xoom.com/nicaragua/send-money) |

## Niger

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ne.western_union` Western Union | XOF | `name` (required) | none named for cash | [Send money to Niger](https://www.westernunion.com/us/en/send-money-to-niger.html) |
| `ne.remitly` Remitly | XOF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Niger](https://www.remitly.com/us/en/money-transfer/send-money-to-niger) |
| `ne.xoom` Xoom | XOF | `name`, `address`, `phone` (required) | Banque Atlantique, BSIC, Orabank | [Send money to Niger](https://www.xoom.com/niger/send-money) |

## Nigeria

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ng.western_union` Western Union | NGN | `name`, `address` (required) | none named for cash | [Send money to Nigeria](https://www.westernunion.com/us/en/send-money-to-nigeria.html) |
| `ng.remitly` Remitly | NGN | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Nigeria](https://www.remitly.com/us/en/money-transfer/send-money-to-nigeria) |
| `ng.xoom` Xoom | NGN | `name`, `address`, `phone` (required) | First Bank, Ecobank, Skye Bank | [Send money to Nigeria](https://www.xoom.com/nigeria/send-money) |

## Niue

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `nu.western_union` Western Union | NZD | `name` (required) | none named for cash | [Send money to Niue](https://www.westernunion.com/us/en/send-money-to-niue.html) |

## North Macedonia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mk.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to North Macedonia](https://www.remitly.com/us/en/money-transfer/send-money-to-north-macedonia) |

- **Western Union** isn't listed: its calculator offers MKD, EUR and the page doesn't say which is paid out in cash.
- **Xoom** isn't listed: its calculator from the US offers EUR, USD and the page doesn't say which is paid out in cash.

## Northern Mariana Islands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `mp.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Northern Mariana Islands](https://www.westernunion.com/us/en/send-money-to-northern-mariana-islands.html) |

## Norway

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `no.western_union` Western Union | NOK | `name` (required) | none named for cash | [Send money to Norway](https://www.westernunion.com/us/en/send-money-to-norway.html) |
| `no.xoom` Xoom | NOK | `name`, `address`, `phone` (required) | DNB Bank, Sparebank | [Send money to Norway](https://www.xoom.com/norway/send-money) |

## Oman

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `om.western_union` Western Union | OMR | `name` (required) | none named for cash | [Send money to Oman](https://www.westernunion.com/us/en/send-money-to-oman.html) |
| `om.remitly` Remitly | OMR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Oman](https://www.remitly.com/us/en/money-transfer/send-money-to-oman) |
| `om.xoom` Xoom | OMR | `name`, `address`, `phone` (required) | Al Jadeed Exchange | [Send money to Oman](https://www.xoom.com/oman/send-money) |

## Pakistan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `pk.western_union` Western Union | PKR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Pakistan](https://www.westernunion.com/us/en/send-money-to-pakistan.html) |
| `pk.remitly` Remitly | PKR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Pakistan](https://www.remitly.com/us/en/money-transfer/send-money-to-pakistan) |
| `pk.worldremit` WorldRemit | PKR | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Allied Bank, Bank Al Habib, U Microfinance Bank, MCB, National Bank of Pakistan, The Bank of Punjab | [Cash pickup in Pakistan](https://www.worldremit.com/en/pakistan/cash-pickup) |
| `pk.xoom` Xoom | PKR | `name`, `address`, `phone` (required) | Bank Alfalah, UBL, MCB, Allied Bank | [Send money to Pakistan](https://www.xoom.com/pakistan/send-money) |

## Palau

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `pw.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Palau](https://www.westernunion.com/us/en/send-money-to-palau.html) |

## Panama

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `pa.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Panama](https://www.westernunion.com/us/en/send-money-to-panama.html) |
| `pa.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Panama](https://www.remitly.com/us/en/money-transfer/send-money-to-panama) |
| `pa.worldremit` WorldRemit | USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Elektra | [Cash pickup in Panama](https://www.worldremit.com/en/panama/cash-pickup) |

## Papua New Guinea

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `pg.western_union` Western Union | PGK | `name` (required) | none named for cash | [Send money to Papua New Guinea](https://www.westernunion.com/us/en/send-money-to-papua-new-guinea.html) |

## Paraguay

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `py.remitly` Remitly | PYG | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Paraguay](https://www.remitly.com/us/en/money-transfer/send-money-to-paraguay) |
| `py.worldremit` WorldRemit | USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | More Money Transfers, Banco BBVA | [Cash pickup in Paraguay](https://www.worldremit.com/en/paraguay/cash-pickup) |

- **Western Union** isn't listed: its calculator offers PYG, USD and the page doesn't say which is paid out in cash.
- **Xoom** isn't listed: its calculator from the US offers PYG, USD and the page doesn't say which is paid out in cash.

## Peru

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `pe.western_union` Western Union | PEN, USD | `name`, `address` (required) | none named for cash | [Send money to Peru](https://www.westernunion.com/us/en/send-money-to-peru.html) |
| `pe.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Peru](https://www.remitly.com/us/en/money-transfer/send-money-to-peru) |
| `pe.worldremit` WorldRemit | USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Banco Continental, Elektra Peru, Banco de Crédito | [Cash pickup in Peru](https://www.worldremit.com/en/peru/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers PEN, USD and the page doesn't say which is paid out in cash.

## Philippines

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ph.western_union` Western Union | PHP | `name` (required) | none named for cash | [Send money to Philippines](https://www.westernunion.com/us/en/send-money-to-philippines.html) |
| `ph.remitly` Remitly | PHP | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Philippines](https://www.remitly.com/us/en/money-transfer/send-money-to-philippines) |
| `ph.worldremit` WorldRemit | PHP, USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Metrobank, Pera Hub, PSBank, BDO Unibank, SM Department Stores, SM Business Services, Waltermart Malls, Servicio, BDO Network Bank, RD Pawnshop, Villarica Pawnshop, M. Lhuillier, Palawan Pawnshop, LBC, Cebuana Lhuillier, TrueMoney | [Cash pickup in Philippines](https://www.worldremit.com/en/philippines/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers PHP, USD and the page doesn't say which is paid out in cash.

## Poland

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `pl.western_union` Western Union | PLN | `name` (required) | none named for cash | [Send money to Poland](https://www.westernunion.com/us/en/send-money-to-poland.html) |
| `pl.remitly` Remitly | PLN | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Poland](https://www.remitly.com/us/en/money-transfer/send-money-to-poland) |
| `pl.xoom` Xoom | PLN | `name`, `address`, `phone` (required) | Poczta Polska | [Send money to Poland](https://www.xoom.com/poland/send-money) |

## Portugal

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `pt.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Portugal](https://www.westernunion.com/us/en/send-money-to-portugal.html) |
| `pt.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Portugal](https://www.remitly.com/us/en/money-transfer/send-money-to-portugal) |
| `pt.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Portugal](https://www.xoom.com/portugal/send-money) |

## Puerto Rico

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `pr.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Puerto Rico](https://www.westernunion.com/us/en/send-money-to-puerto-rico.html) |
| `pr.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Puerto Rico](https://www.remitly.com/us/en/money-transfer/send-money-to-puerto-rico) |
| `pr.xoom` Xoom | USD | `name`, `address`, `phone` (required) | Ria | [Send money to Puerto Rico](https://www.xoom.com/puerto-rico/send-money) |

## Qatar

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `qa.western_union` Western Union | QAR | `name` (required) | none named for cash | [Send money to Qatar](https://www.westernunion.com/us/en/send-money-to-qatar.html) |
| `qa.remitly` Remitly | QAR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Qatar](https://www.remitly.com/us/en/money-transfer/send-money-to-qatar) |
| `qa.worldremit` WorldRemit | QAR | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Xpress Money | [Cash pickup in Qatar](https://www.worldremit.com/en/qatar/cash-pickup) |
| `qa.xoom` Xoom | QAR | `name`, `address`, `phone` (required) | IME - Ria | [Send money to Qatar](https://www.xoom.com/qatar/send-money) |

## Republic of the Congo

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `cg.western_union` Western Union | XAF | `name` (required) | none named for cash | [Send money to the Republic of the Congo](https://www.westernunion.com/us/en/send-money-to-congo-brazzaville.html) |
| `cg.remitly` Remitly | XAF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to the Republic of the Congo](https://www.remitly.com/us/en/money-transfer/send-money-to-congo-brazzaville) |
| `cg.worldremit` WorldRemit | XAF | `first_name`, `last_name`, `city` (required); `email` (optional) | CAPPED, Express Union | [Cash pickup in the Republic of the Congo](https://www.worldremit.com/en/congo-brazzaville/cash-pickup) |

## Romania

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ro.remitly` Remitly | RON | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Romania](https://www.remitly.com/us/en/money-transfer/send-money-to-romania) |

- **Western Union** isn't listed: its calculator offers RON, EUR and the page doesn't say which is paid out in cash.

## Rwanda

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `rw.remitly` Remitly | RWF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Rwanda](https://www.remitly.com/us/en/money-transfer/send-money-to-rwanda) |
| `rw.worldremit` WorldRemit | RWF | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Unimoni, GTBank Rwanda, KCB, Amasezerano Community Banking | [Cash pickup in Rwanda](https://www.worldremit.com/en/rwanda/cash-pickup) |
| `rw.xoom` Xoom | RWF | `name`, `address`, `phone` (required) | none named for cash | [Send money to Rwanda](https://www.xoom.com/rwanda/send-money) |

- **Western Union** isn't listed: its calculator offers RWF, USD and the page doesn't say which is paid out in cash.

## Réunion

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `re.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | none named for cash | [Send money to Réunion](https://www.xoom.com/reunion/send-money) |

## Saint Kitts and Nevis

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `kn.remitly` Remitly | XCD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Saint Kitts and Nevis](https://www.remitly.com/us/en/money-transfer/send-money-to-saint-kitts-and-nevis) |
| `kn.xoom` Xoom | XCD | `name`, `address`, `phone` (required) | Easy Money Transfer Limited | [Send money to Saint Kitts and Nevis](https://www.xoom.com/saint-kitts-and-nevis/send-money) |

## Saint Lucia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `lc.western_union` Western Union | XCD | `name` (required) | none named for cash | [Send money to Saint Lucia](https://www.westernunion.com/us/en/send-money-to-saint-lucia.html) |

## Saint Vincent and the Grenadines

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `vc.western_union` Western Union | XCD | `name` (required) | none named for cash | [Send money to Saint Vincent and the Grenadines](https://www.westernunion.com/us/en/send-money-to-saint-vincent-and-the-grenadines.html) |

## Samoa

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ws.western_union` Western Union | WST | `name` (required) | none named for cash | [Send money to Samoa](https://www.westernunion.com/us/en/send-money-to-samoa.html) |
| `ws.remitly` Remitly | WST | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Samoa](https://www.remitly.com/us/en/money-transfer/send-money-to-samoa) |

## Saudi Arabia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sa.western_union` Western Union | SAR | `name` (required) | none named for cash | [Send money to Saudi Arabia](https://www.westernunion.com/us/en/send-money-to-saudi-arabia.html) |

## Senegal

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sn.western_union` Western Union | XOF | `name` (required) | none named for cash | [Send money to Senegal](https://www.westernunion.com/us/en/send-money-to-senegal.html) |
| `sn.remitly` Remitly | XOF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Senegal](https://www.remitly.com/us/en/money-transfer/send-money-to-senegal) |
| `sn.worldremit` WorldRemit | XOF | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | ATPS, Joni Joni, CPS, Wizall, Cofina, Wafacash, OraBank, Banque Regionale De Marches, FDEA, Coopec Microfinance | [Cash pickup in Senegal](https://www.worldremit.com/en/senegal/cash-pickup) |
| `sn.xoom` Xoom | XOF | `name`, `address`, `phone` (required) | Ecobank, UBA, Credit Agricole | [Send money to Senegal](https://www.xoom.com/senegal/send-money) |

## Serbia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `rs.remitly` Remitly | RSD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Serbia](https://www.remitly.com/us/en/money-transfer/send-money-to-serbia) |
| `rs.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | PaySpot, Komercijalna Banka, Banka Postanska Stedionica, AIK Banka, Transfernova | [Send money to Serbia](https://www.xoom.com/serbia/send-money) |

## Seychelles

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sc.western_union` Western Union | SCR | `name` (required) | none named for cash | [Send money to Seychelles](https://www.westernunion.com/us/en/send-money-to-seychelles.html) |
| `sc.remitly` Remitly | SCR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Seychelles](https://www.remitly.com/us/en/money-transfer/send-money-to-seychelles) |
| `sc.xoom` Xoom | SCR | `name`, `address`, `phone` (required) | Cash Plus, Double Click Exchange | [Send money to Seychelles](https://www.xoom.com/seychelles/send-money) |

## Sierra Leone

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sl.western_union` Western Union | SLE | `name` (required) | none named for cash | [Send money to Sierra Leone](https://www.westernunion.com/us/en/send-money-to-sierra-leone.html) |
| `sl.remitly` Remitly | SLE | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Sierra Leone](https://www.remitly.com/us/en/money-transfer/send-money-to-sierra-leone) |
| `sl.worldremit` WorldRemit | SLE | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Afro International | [Cash pickup in Sierra Leone](https://www.worldremit.com/en/sierra-leone/cash-pickup) |

## Singapore

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sg.western_union` Western Union | SGD | `name` (required) | none named for cash | [Send money to Singapore](https://www.westernunion.com/us/en/send-money-to-singapore.html) |
| `sg.xoom` Xoom | SGD | `name`, `address`, `phone` (required) | BKK Forex, Ameertech, Mass Express and Remittance and Exchange | [Send money to Singapore](https://www.xoom.com/singapore/send-money) |

## Slovakia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sk.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Slovakia](https://www.westernunion.com/us/en/send-money-to-slovakia.html) |

## Slovenia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `si.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Slovenia](https://www.westernunion.com/us/en/send-money-to-slovenia.html) |

## Solomon Islands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sb.western_union` Western Union | SBD | `name` (required) | none named for cash | [Send money to Solomon Islands](https://www.westernunion.com/us/en/send-money-to-solomon-islands.html) |

## Somalia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `so.remitly` Remitly | SOS | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Somalia](https://www.remitly.com/us/en/money-transfer/send-money-to-somalia) |
| `so.worldremit` WorldRemit | USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Juba Express | [Cash pickup in Somalia](https://www.worldremit.com/en/somalia/cash-pickup) |

## South Africa

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `za.western_union` Western Union | ZAR | `name`, `address` (required) | none named for cash | [Send money to South Africa](https://www.westernunion.com/us/en/send-money-to-south-africa.html) |
| `za.remitly` Remitly | ZAR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to South Africa](https://www.remitly.com/us/en/money-transfer/send-money-to-south-africa) |
| `za.worldremit` WorldRemit | ZAR | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Sikhona, Mukuru | [Cash pickup in South Africa](https://www.worldremit.com/en/south-africa/cash-pickup) |

## South Korea

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `kr.western_union` Western Union | KRW | `name` (required); `address`, `phone`, `city` (optional) | none named for cash | [Send money to South Korea](https://www.westernunion.com/us/en/send-money-to-south-korea.html) |

## Spain

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `es.western_union` Western Union | EUR | `name` (required) | none named for cash | [Send money to Spain](https://www.westernunion.com/us/en/send-money-to-spain.html) |
| `es.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Spain](https://www.remitly.com/us/en/money-transfer/send-money-to-spain) |
| `es.xoom` Xoom | EUR | `name`, `address`, `phone` (required) | Ria | [Send money to Spain](https://www.xoom.com/spain/send-money) |

## Sri Lanka

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `lk.western_union` Western Union | LKR | `name` (required) | none named for cash | [Send money to Sri Lanka](https://www.westernunion.com/us/en/send-money-to-sri-lanka.html) |
| `lk.remitly` Remitly | LKR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Sri Lanka](https://www.remitly.com/us/en/money-transfer/send-money-to-sri-lanka) |
| `lk.worldremit` WorldRemit | LKR | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Hatton National Bank, Cargills Bank | [Cash pickup in Sri Lanka](https://www.worldremit.com/en/sri-lanka/cash-pickup) |

- **Xoom** isn't listed: its calculator from the US offers LKR, USD and the page doesn't say which is paid out in cash.

## Sudan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sd.western_union` Western Union | SDG | `name` (required) | none named for cash | [Send money to Sudan](https://www.westernunion.com/us/en/send-money-to-sudan.html) |

## Suriname

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `sr.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Suriname](https://www.westernunion.com/us/en/send-money-to-suriname.html) |
| `sr.remitly` Remitly | EUR | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Suriname](https://www.remitly.com/us/en/money-transfer/send-money-to-suriname) |

## Sweden

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `se.western_union` Western Union | SEK | `name` (required) | none named for cash | [Send money to Sweden](https://www.westernunion.com/us/en/send-money-to-sweden.html) |
| `se.xoom` Xoom | SEK | `name`, `address`, `phone` (required) | Ria | [Send money to Sweden](https://www.xoom.com/sweden/send-money) |

## Switzerland

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ch.western_union` Western Union | CHF | `name` (required) | none named for cash | [Send money to Switzerland](https://www.westernunion.com/us/en/send-money-to-switzerland.html) |
| `ch.xoom` Xoom | CHF | `name`, `address`, `phone` (required) | Ria | [Send money to Switzerland](https://www.xoom.com/switzerland/send-money) |

## Taiwan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tw.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Taiwan](https://www.westernunion.com/us/en/send-money-to-taiwan.html) |

## Tajikistan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tj.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Tajikistan](https://www.westernunion.com/us/en/send-money-to-tajikistan.html) |

## Tanzania

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tz.western_union` Western Union | TZS | `name` (required) | none named for cash | [Send money to Tanzania](https://www.westernunion.com/us/en/send-money-to-tanzania.html) |
| `tz.remitly` Remitly | TZS | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Tanzania](https://www.remitly.com/us/en/money-transfer/send-money-to-tanzania) |
| `tz.worldremit` WorldRemit | TZS | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | The People's Bank of Zanzibar, CRDB Bank | [Cash pickup in Tanzania](https://www.worldremit.com/en/tanzania/cash-pickup) |
| `tz.xoom` Xoom | TZS | `name`, `address`, `phone` (required) | Ecobank, CRDB Bank, ICB | [Send money to Tanzania](https://www.xoom.com/tanzania/send-money) |
## Thailand

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `th.western_union` Western Union | THB | `name` (required) | none named for cash | [Send money to Thailand](https://www.westernunion.com/us/en/send-money-to-thailand.html) |
| `th.remitly` Remitly | THB | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Thailand](https://www.remitly.com/us/en/money-transfer/send-money-to-thailand) |
| `th.xoom` Xoom | THB | `name`, `address`, `phone` (required) | Government Savings Bank, Kiatnakin Bank | [Send money to Thailand](https://www.xoom.com/thailand/send-money) |

## Timor-Leste

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tl.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Timor-Leste](https://www.remitly.com/us/en/money-transfer/send-money-to-timor-leste) |

## Togo

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tg.western_union` Western Union | XOF | `name` (required) | none named for cash | [Send money to Togo](https://www.westernunion.com/us/en/send-money-to-togo.html) |
| `tg.remitly` Remitly | XOF | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Togo](https://www.remitly.com/us/en/money-transfer/send-money-to-togo) |
| `tg.xoom` Xoom | XOF | `name`, `address`, `phone` (required) | Banque Atlantique, La POSTE, Orabank | [Send money to Togo](https://www.xoom.com/togo/send-money) |

## Tonga

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `to.western_union` Western Union | TOP | `name` (required) | none named for cash | [Send money to Tonga](https://www.westernunion.com/us/en/send-money-to-tonga.html) |
| `to.remitly` Remitly | TOP | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Tonga](https://www.remitly.com/us/en/money-transfer/send-money-to-tonga) |
| `to.xoom` Xoom | TOP | `name`, `address`, `phone` (required) | Rowena Financial Services | [Send money to Tonga](https://www.xoom.com/tonga/send-money) |

## Trinidad and Tobago

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tt.western_union` Western Union | TTD | `name` (required) | none named for cash | [Send money to Trinidad and Tobago](https://www.westernunion.com/us/en/send-money-to-trinidad-and-tobago.html) |
| `tt.remitly` Remitly | TTD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Trinidad and Tobago](https://www.remitly.com/us/en/money-transfer/send-money-to-trinidad-and-tobago) |
| `tt.xoom` Xoom | TTD | `name`, `address`, `phone` (required) | Laparkan | [Send money to Trinidad and Tobago](https://www.xoom.com/trinidad-and-tobago/send-money) |

## Tunisia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tn.western_union` Western Union | TND | `name` (required) | none named for cash | [Send money to Tunisia](https://www.westernunion.com/us/en/send-money-to-tunisia.html) |
| `tn.remitly` Remitly | TND | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Tunisia](https://www.remitly.com/us/en/money-transfer/send-money-to-tunisia) |
| `tn.worldremit` WorldRemit | TND | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Swared, Banque de l'Habitat | [Cash pickup in Tunisia](https://www.worldremit.com/en/tunisia/cash-pickup) |
| `tn.xoom` Xoom | TND | `name`, `address`, `phone` (required) | Banque De L'Habitat | [Send money to Tunisia](https://www.xoom.com/tunisia/send-money) |

## Turkey

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tr.remitly` Remitly | TRY | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Turkey](https://www.remitly.com/us/en/money-transfer/send-money-to-turkey) |
| `tr.worldremit` WorldRemit | USD, EUR | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Turkish Post office, More Post Office | [Cash pickup in Turkey](https://www.worldremit.com/en/turkey/cash-pickup) |

- **Western Union** isn't listed: its calculator offers TRY, USD and the page doesn't say which is paid out in cash.

## Turkmenistan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tm.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Turkmenistan](https://www.westernunion.com/us/en/send-money-to-turkmenistan.html) |

## Turks and Caicos Islands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `tc.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Turks and Caicos Islands](https://www.westernunion.com/us/en/send-money-to-turks-and-caicos-islands.html) |

## US Virgin Islands

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `vi.xoom` Xoom | USD | `name`, `address`, `phone` (required) | Ria | [Send money to the US Virgin Islands](https://www.xoom.com/us-virgin-islands/send-money) |

## Uganda

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ug.western_union` Western Union | UGX | `name` (required) | none named for cash | [Send money to Uganda](https://www.westernunion.com/us/en/send-money-to-uganda.html) |
| `ug.remitly` Remitly | UGX | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Uganda](https://www.remitly.com/us/en/money-transfer/send-money-to-uganda) |
| `ug.worldremit` WorldRemit | UGX | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Shumuk Forex Bureau, La-Cedri Bureau de Change, City Forex Bureau, Finca, Pride Microfinance, Diamond Trust Bank, Guild Frank Forex Bureau, DFCU Bank, Finance Trust Bank | [Cash pickup in Uganda](https://www.worldremit.com/en/uganda/cash-pickup) |
| `ug.xoom` Xoom | UGX | `name`, `address`, `phone` (required) | Cairo International Bank, Pay Uganda | [Send money to Uganda](https://www.xoom.com/uganda/send-money) |
## Ukraine

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ua.western_union` Western Union | UAH | `name` (required) | none named for cash | [Send money to Ukraine](https://www.westernunion.com/us/en/send-money-to-ukraine.html) |
| `ua.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Ukraine](https://www.remitly.com/us/en/money-transfer/send-money-to-ukraine) |

- **Xoom** isn't listed: its calculator from the US offers UAH, EUR, USD and the page doesn't say which is paid out in cash.

## United Arab Emirates

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ae.western_union` Western Union | AED | `name` (required); `address` (optional) | none named for cash | [Send money to United Arab Emirates](https://www.westernunion.com/us/en/send-money-to-uae.html) |
| `ae.remitly` Remitly | AED | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to United Arab Emirates](https://www.remitly.com/us/en/money-transfer/send-money-to-united-arab-emirates) |
| `ae.xoom` Xoom | AED | `name`, `address`, `phone` (required) | IME - Ria | [Send money to United Arab Emirates](https://www.xoom.com/united-arab-emirates/send-money) |

## United Kingdom

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `gb.remitly` Remitly | GBP | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to the United Kingdom](https://www.remitly.com/us/en/money-transfer/send-money-to-united-kingdom) |
| `gb.xoom` Xoom | GBP | `name`, `address`, `phone` (required) | Ria | [Send money to the United Kingdom](https://www.xoom.com/united-kingdom/send-money) |

## United States

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `us.xoom` Xoom | USD | `name`, `address`, `phone` (required) | Walmart, Ria | [Send money to the United States](https://www.xoom.com/united-states/send-money) |

## Uruguay

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `uy.remitly` Remitly | UYU | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Uruguay](https://www.remitly.com/us/en/money-transfer/send-money-to-uruguay) |

- **Western Union** isn't listed: its calculator offers UYU, USD and the page doesn't say which is paid out in cash.
- **Xoom** isn't listed: its calculator from the US offers UYU, USD and the page doesn't say which is paid out in cash.

## Uzbekistan

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `uz.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Uzbekistan](https://www.westernunion.com/us/en/send-money-to-uzbekistan.html) |
| `uz.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Uzbekistan](https://www.remitly.com/us/en/money-transfer/send-money-to-uzbekistan) |

- **Xoom** isn't listed: its calculator from the US offers UZS, EUR, USD and the page doesn't say which is paid out in cash.

## Vanuatu

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `vu.western_union` Western Union | VUV | `name` (required) | none named for cash | [Send money to Vanuatu](https://www.westernunion.com/us/en/send-money-to-vanuatu.html) |
| `vu.remitly` Remitly | VUV | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Vanuatu](https://www.remitly.com/us/en/money-transfer/send-money-to-vanuatu) |

## Vietnam

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `vn.western_union` Western Union | VND | `name` (required) | none named for cash | [Send money to Vietnam](https://www.westernunion.com/us/en/send-money-to-vietnam.html) |
| `vn.remitly` Remitly | VND | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Vietnam](https://www.remitly.com/us/en/money-transfer/send-money-to-vietnam) |

- **Xoom** isn't listed: its calculator from the US offers VND, USD and the page doesn't say which is paid out in cash.

## Yemen

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `ye.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Yemen](https://www.westernunion.com/us/en/send-money-to-yemen.html) |

## Zambia

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `zm.western_union` Western Union | ZMW | `name` (required) | none named for cash | [Send money to Zambia](https://www.westernunion.com/us/en/send-money-to-zambia.html) |
| `zm.remitly` Remitly | ZMW | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Zambia](https://www.remitly.com/us/en/money-transfer/send-money-to-zambia) |
| `zm.xoom` Xoom | ZMW | `name`, `address`, `phone` (required) | Ecobank, Ab Bank | [Send money to Zambia](https://www.xoom.com/zambia/send-money) |
## Zimbabwe

**Status:** read on the providers' sites on 2026-12-22, for the maintainer's approval with the pull request that adds them. Why each field is required or optional is in the entry's source `name`.

| Service | Currency | Fields | Partners | Source |
|---|---|---|---|---|
| `zw.western_union` Western Union | USD | `name` (required) | none named for cash | [Send money to Zimbabwe](https://www.westernunion.com/us/en/send-money-to-zimbabwe.html) |
| `zw.remitly` Remitly | USD | `name` (required); `address`, `phone` (optional) | none named for cash | [Send money to Zimbabwe](https://www.remitly.com/us/en/money-transfer/send-money-to-zimbabwe) |
| `zw.worldremit` WorldRemit | USD | `first_name`, `last_name`, `city`, `phone` mobile (required); `email` (optional) | Steward Bank, HelloPaisa, CBZ, ZB Bank, Quest Financial Services, BancABC, Conticash, Mukuru | [Cash pickup in Zimbabwe](https://www.worldremit.com/en/zimbabwe/cash-pickup) |
| `zw.xoom` Xoom | USD | `name`, `address`, `phone` (required) | none named for cash | [Send money to Zimbabwe](https://www.xoom.com/zimbabwe/send-money) |

## Not listed

The world run read Western Union, Remitly, WorldRemit and Xoom, the providers whose public pages can be read. MoneyGram, Ria, Mukuru and LemFi refused automated reading in the Kenya run (HTTP 403) and weren't tried again; Sendwave's country pages weren't found; Small World's domain no longer serves the provider; Sigue says it no longer operates; Intermex pays out only in Latin America and wasn't read in this run. Regional services are for a later run.

## No service yet

The places country-utils lists where no service is listed, and why. A place may still have cash pickup from a provider not read here.

- Algeria: none of the providers read has a page offering cash pickup there.
- Andorra: Western Union: its agent locator lists no locations there.
- Anguilla: Western Union: its calculator offers USD, XCD and the page doesn't say which is paid out in cash.
- Ascension Island: none of the providers read has a page offering cash pickup there.
- Azerbaijan: Western Union: its calculator offers AZN, USD and the page doesn't say which is paid out in cash.
- Belarus: none of the providers read has a page offering cash pickup there.
- Bermuda: none of the providers read has a page offering cash pickup there.
- Bonaire, Sint Eustatius and Saba: none of the providers read has a page offering cash pickup there.
- British Indian Ocean Territory: none of the providers read has a page offering cash pickup there.
- Bulgaria: Remitly: its page shows BGN, a currency no longer in use; Western Union: its calculator offers EUR, BGN and the page doesn't say which is paid out in cash; Xoom: its calculator from the US offers EUR, USD and the page doesn't say which is paid out in cash.
- Christmas Island: none of the providers read has a page offering cash pickup there.
- Cocos (Keeling) Islands: none of the providers read has a page offering cash pickup there.
- Cuba: none of the providers read has a page offering cash pickup there.
- Curaçao: Western Union: its page shows ANG, a currency no longer in use.
- Eswatini: none of the providers read has a page offering cash pickup there.
- Falkland Islands (Malvinas): none of the providers read has a page offering cash pickup there.
- Faroe Islands: none of the providers read has a page offering cash pickup there.
- French Polynesia: none of the providers read has a page offering cash pickup there.
- Greenland: none of the providers read has a page offering cash pickup there.
- Guadeloupe: Western Union: its agent locator lists no locations there.
- Guernsey: none of the providers read has a page offering cash pickup there.
- Holy See: none of the providers read has a page offering cash pickup there.
- Iceland: Western Union: its calculator offers ISK, EUR and the page doesn't say which is paid out in cash.
- Iran: none of the providers read has a page offering cash pickup there.
- Isle of Man: none of the providers read has a page offering cash pickup there.
- Jersey: none of the providers read has a page offering cash pickup there.
- Kazakhstan: Western Union: its calculator offers KZT, USD and the page doesn't say which is paid out in cash.
- Kiribati: none of the providers read has a page offering cash pickup there.
- Libya: none of the providers read has a page offering cash pickup there.
- Monaco: none of the providers read has a page offering cash pickup there.
- New Caledonia: none of the providers read has a page offering cash pickup there.
- Norfolk Island: none of the providers read has a page offering cash pickup there.
- North Korea: none of the providers read has a page offering cash pickup there.
- Palestine: none of the providers read has a page offering cash pickup there.
- Russian Federation: none of the providers read has a page offering cash pickup there.
- Saint Barthélemy: none of the providers read has a page offering cash pickup there.
- Saint Helena, Ascension and Tristan da Cunha: none of the providers read has a page offering cash pickup there.
- Saint Martin (French part): none of the providers read has a page offering cash pickup there.
- Saint Pierre and Miquelon: none of the providers read has a page offering cash pickup there.
- San Marino: none of the providers read has a page offering cash pickup there.
- Sao Tome and Principe: none of the providers read has a page offering cash pickup there.
- Sint Maarten (Dutch part): Western Union: its calculator offers ANG, USD and the page doesn't say which is paid out in cash.
- South Sudan: none of the providers read has a page offering cash pickup there.
- Svalbard and Jan Mayen: none of the providers read has a page offering cash pickup there.
- Syrian Arab Republic: none of the providers read has a page offering cash pickup there.
- Tokelau: none of the providers read has a page offering cash pickup there.
- Tristan da Cunha: none of the providers read has a page offering cash pickup there.
- Tuvalu: none of the providers read has a page offering cash pickup there.
- Venezuela: Western Union: its calculator shows no currency, and Venezuela pays out in more than one.
- Wallis and Futuna: none of the providers read has a page offering cash pickup there.
- Western Sahara: none of the providers read has a page offering cash pickup there.
- Åland Islands: none of the providers read has a page offering cash pickup there.
