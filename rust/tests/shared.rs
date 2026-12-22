//! The shared case in e2e/countries.json, which PHP and Go answer too.

#[test]
fn countries_match_the_shared_case() {
    let text = std::fs::read_to_string(concat!(env!("CARGO_MANIFEST_DIR"), "/../e2e/countries.json")).unwrap();
    let cases: Vec<serde_json::Value> = serde_json::from_str(&text).unwrap();
    for case in cases {
        assert!(case.get("currency").is_none(), "currencies come with the data");
        let want: Vec<String> = serde_json::from_value(case["countries"].clone()).unwrap();
        assert_eq!(laravel_cash::countries(), want);
    }
}
