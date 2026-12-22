//! The codes and shapes in e2e/codes.json, which PHP and Go must match too.

use laravel_cash::{Answer, Field, Kind, PayoutOption, Reason, Source, Warning, stale};
use serde::Deserialize;
use serde_json::{Value, json};
use std::collections::HashMap;

fn read<T: for<'de> Deserialize<'de>>(name: &str) -> Option<T> {
    let path = format!("{}/../e2e/{name}", env!("CARGO_MANIFEST_DIR"));
    // Only the repository has e2e/; a published crate doesn't.
    let text = std::fs::read_to_string(path).ok()?;
    Some(serde_json::from_str(&text).unwrap())
}

type Codes = HashMap<String, Vec<String>>;

fn codes<T: serde::Serialize>(values: &[T]) -> Vec<String> {
    values.iter().map(|value| serde_json::to_value(value).unwrap().as_str().unwrap().to_owned()).collect()
}

fn keys(value: &Value) -> Vec<String> {
    value.as_object().unwrap().keys().cloned().collect()
}

fn source() -> Source {
    Source { name: "A page".into(), url: "https://example.com".into(), date: "2026-12-22".into() }
}

#[test]
fn it_knows_exactly_the_shared_codes() {
    let Some(want) = read::<Codes>("codes.json") else { return };
    assert_eq!(codes(Kind::ALL), want["kinds"]);
    assert_eq!(codes(Reason::ALL), want["reasons"]);
    assert_eq!(codes(Warning::ALL), want["warnings"]);
}

#[test]
fn an_option_has_exactly_the_shared_fields() {
    let Some(want) = read::<Codes>("codes.json") else { return };
    let option = PayoutOption {
        service: "ke.xoom".into(),
        network: "xoom".into(),
        service_name: "Xoom".into(),
        provider: "PayPal".into(),
        country: "KE".into(),
        currency: "KES".into(),
        fields: vec![Field {
            name: "phone".into(),
            kind: Kind::Phone,
            required: true,
            label: "Phone number".into(),
            min_length: None,
            max_length: None,
            mobile: true,
        }],
        partners: vec!["Kenya Commercial Bank".into()],
        has_route_rules: false,
        source: source(),
    };
    let value = serde_json::to_value(&option).unwrap();
    assert_eq!(keys(&value), want["option"]);
    assert_eq!(keys(&value["fields"][0]), want["field"]);
    assert_eq!(keys(&value["source"]), want["source"]);
    assert_eq!(value["fields"][0]["kind"], "phone");
}

#[test]
fn an_answer_has_exactly_the_shared_fields() {
    let Some(want) = read::<Codes>("codes.json") else { return };
    let answer = Answer {
        service: "ke.xoom".into(),
        field: "name".into(),
        from: Some("US".into()),
        valid: true,
        complete: true,
        can_complete: true,
        formatted: "Kamau 2".into(),
        source: source(),
        reason: None,
        warnings: vec![Warning::UnusualName],
    };
    let value = serde_json::to_value(&answer).unwrap();
    assert_eq!(keys(&value), want["answer"]);
    assert_eq!(keys(&value["source"]), want["source"]);
    assert_eq!(value["reason"], Value::Null);
    assert_eq!(value["warnings"], json!(["unusual_name"]));
}

#[test]
fn a_stale_entry_has_exactly_the_shared_fields() {
    let Some(want) = read::<Codes>("codes.json") else { return };
    let entries = stale("2030-01-01").unwrap();
    assert_eq!(keys(&serde_json::to_value(&entries[0]).unwrap()), want["stale"]);
}
