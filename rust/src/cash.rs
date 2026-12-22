//! Cash pickup services, read from the country files in data/.

use serde::Deserialize;
use std::sync::LazyLock;

/// Every country's file, one `include_str!` each. A test checks that none of data/ is missing.
pub(crate) const FILES: &[&str] = &[];

#[derive(Deserialize)]
struct DataFile {
    country: String,
    services: Vec<serde_json::Value>,
}

/// Every country's file, read once, in alphabetical order of country code.
static DATA: LazyLock<Vec<DataFile>> = LazyLock::new(|| {
    let mut files: Vec<DataFile> =
        FILES.iter().map(|text| serde_json::from_str(text).expect("Laravel Cash's data files can be read")).collect();
    files.sort_by(|a, b| a.country.cmp(&b.country));
    files
});

/// The alpha-2 codes of the countries with at least one cash pickup service, in alphabetical order,
/// to narrow laravel-country-utils' country list.
pub fn countries() -> Vec<&'static str> {
    DATA.iter().filter(|file| !file.services.is_empty()).map(|file| file.country.as_str()).collect()
}
