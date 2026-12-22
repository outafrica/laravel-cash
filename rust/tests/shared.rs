//! The shared case in e2e/countries.json, which PHP and Go answer too.

#[test]
fn countries_match_the_shared_case() {
    let text = std::fs::read_to_string(concat!(env!("CARGO_MANIFEST_DIR"), "/../e2e/countries.json")).unwrap();
    let want: Vec<String> = serde_json::from_str(&text).unwrap();
    assert_eq!(laravel_cash::countries(), want);
}
