# Assurance case

This page argues why Laravel Cash meets its security requirements: what the package must guarantee, what it trusts, how the design meets each requirement, and the evidence. It grows with the package as countries are added before the first release.

## Claim

Whatever an app passes in, the package answers as [docs/answers.md](answers.md) says, or refuses a programming mistake, in each of the three languages alike. It never runs code, reads or writes a file named by its input, uses unbounded time or memory, sends anything over the network, or crashes the app because of that input, and it never refuses a real recipient because of a rule its provider didn't state.

## Security requirements

1. **Untrusted input can't harm the app.** What visitors type never runs code, reads files, uses unbounded time or memory, or crashes the app with an unexpected error.
2. **Nothing leaves the app.** The package makes no network call, so what users type stays where the app keeps it.
3. **Answers never claim more than was checked.** `valid` means well formed for the option, never that the recipient exists or that a name matches their ID.
4. **Our data never refuses a real recipient.** A name or phone number is invalid only for what the provider's own rules forbid.
5. **The same answer everywhere.** PHP, Rust and Go agree, so a value one app accepts isn't refused by another.
6. **The package can be trusted as shipped.** Every entry of the data has a source and a checked date, releases are signed, and the dependencies are checked.

## Trust boundaries

| Trusted | Not trusted |
| --- | --- |
| The app's code and its config | Everything a visitor types into a field |
| The package's code and its shipped files (`data/`) | Codes an app passes on from a request |

## How the design meets each requirement

- **1:** the data files are read from a fixed folder (PHP) or built into the library (Go's `embed`, Rust's `include_str!`); no input names a file, and a service or field is looked up in that data in memory. An unknown code, sending country or date is refused as a programming mistake. Input that isn't UTF-8 is refused with `bad_characters` (Rust's text is always UTF-8). Every check works on the cleaned text with anchored patterns that have no nested repetition, or with plain character checks. A phone number is read only by Google's libphonenumber, through laravel-country-utils, which refuses text over 250 characters. Fuzz tests in all three languages feed `check` damaged versions of every shared case, and every function damaged codes, and each answer must keep the contract's promises. They run for a minute on each change and an hour before each release.
- **2:** no language's library makes a network call.
- **3:** `valid` is only about format, as [docs/answers.md](answers.md) says: nothing checks that a phone number or email address exists, or that a name matches an ID.
- **4:** a name is refused only for characters no name has, in any script, and a digit only earns a warning. A phone number may be a landline or any country's, unless the provider asks for a mobile. Where a provider publishes no length or character rule, a field has none, and the Laravel rule fails only when `valid` is false.
- **5:** the three libraries share one set of data files, CI fails if the copies drift, and every language passes the same shared cases in [`e2e/`](../e2e/README.md).
- **6:** releases come only from the release workflow, after every test has passed, through the `release` environment that needs the maintainer's approval. Each release is signed with Sigstore, and its tags with gitsign, as [SECURITY.md](../SECURITY.md) says how to check. crates.io publishing uses trusted publishing, with no stored token. Dependencies are laravel-country-utils, for countries, currencies and phone numbers, in every language; Laravel's own packages in PHP; and `serde`, `serde_json` and `regex`, which laravel-country-utils already uses, in Rust. CI checks them with `composer audit`, `govulncheck` and `cargo audit` on every change and every week, scans the code with CodeQL and Semgrep, and OpenSSF Scorecard checks how the repository is kept. Every workflow action is pinned to a commit, and workflows get read-only permissions unless a job needs more.

## Evidence

- The tests in [`tests/`](../tests), [`go/`](../go) and [`rust/`](../rust), and the shared cases in [`e2e/`](../e2e/README.md)
- The CI workflows in [`.github/workflows`](../.github/workflows), and their results on each commit
- PHPStan at level 8, `go vet` and Clippy with warnings as errors
