# Data

One JSON file per payout country, named by its two-letter code in small letters, such as `ke.json`.
`data/` is the original; `go/data/` and `rust/data/` are copies that CI keeps identical, because
the Go module and the Rust crate can't read files above their own folder once published. The
format is in docs/data-file.md.
