//! The fields a cash pickup payout needs, and checks for them, with the same answers as the PHP
//! and Go packages. See docs/answers.md.

mod answer;
mod cash;

pub use answer::{Answer, Field, Kind, PayoutOption, Reason, Source, StaleEntry, Warning};
pub use cash::{Error, check, countries, options, stale};

#[cfg(test)]
mod tests {
    #[test]
    fn every_data_file_is_compiled_in() {
        let dir = concat!(env!("CARGO_MANIFEST_DIR"), "/data");
        let files = std::fs::read_dir(dir)
            .unwrap()
            .filter(|entry| entry.as_ref().unwrap().path().extension().is_some_and(|ext| ext == "json"))
            .count();
        assert_eq!(files, crate::cash::FILES.len(), "list every file of data/ in cash::FILES");
    }
}
