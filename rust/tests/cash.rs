//! The cases in e2e/, which PHP and Go answer too.

use laravel_cash::{check, countries, options, stale};
use serde_json::{Value, json};

fn cases(name: &str) -> Vec<Value> {
    let path = format!("{}/../e2e/{name}", env!("CARGO_MANIFEST_DIR"));
    let Ok(text) = std::fs::read_to_string(path) else { return Vec::new() };
    serde_json::from_str(&text).unwrap()
}

fn text<'a>(case: &'a Value, key: &str) -> &'a str {
    case[key].as_str().unwrap()
}

fn optional<'a>(case: &'a Value, key: &str) -> Option<&'a str> {
    case.get(key).and_then(Value::as_str)
}

fn is_error(case: &Value) -> bool {
    case["error"] == json!(true)
}

#[test]
fn options_answer_the_shared_cases() {
    for case in cases("options.json") {
        let result = options(text(&case, "country"), text(&case, "currency"), optional(&case, "from"));
        if is_error(&case) {
            assert!(result.is_err(), "{case}");
            continue;
        }
        let mut got = serde_json::to_value(result.unwrap()).unwrap();
        if let Some(want) = case.get("options") {
            // A null in the case's list stands for an option it doesn't spell out.
            for (i, option) in want.as_array().unwrap().iter().enumerate() {
                if option.is_null() && i < got.as_array().unwrap().len() {
                    got[i] = Value::Null;
                }
            }
            assert_eq!(&got, want, "{case}");
        } else {
            let services: Vec<Value> = got.as_array().unwrap().iter().map(|o| o["service"].clone()).collect();
            assert_eq!(Value::Array(services), case["services"], "{case}");
        }
    }
}

#[test]
fn countries_answer_the_shared_cases() {
    for case in cases("countries.json") {
        let result = countries(optional(&case, "currency"));
        if is_error(&case) {
            assert!(result.is_err(), "{case}");
            continue;
        }
        assert_eq!(serde_json::to_value(result.unwrap()).unwrap(), case["countries"], "{case}");
    }
}

#[test]
fn stale_answers_the_shared_cases() {
    for case in cases("stale.json") {
        let result = stale(text(&case, "today"));
        if is_error(&case) {
            assert!(result.is_err(), "{case}");
            continue;
        }
        assert_eq!(serde_json::to_value(result.unwrap()).unwrap(), case["stale"], "{case}");
    }
}

#[test]
fn checks_answer_the_shared_cases() {
    let mut failures = Vec::new();
    for case in cases("checks.json") {
        let result = check(text(&case, "service"), text(&case, "field"), text(&case, "value"), optional(&case, "from"));
        if is_error(&case) {
            assert!(result.is_err(), "{case}");
            continue;
        }
        let got = serde_json::to_value(result.unwrap()).unwrap();
        let mut want = json!({"from": null, "reason": null, "warnings": []});
        for (key, value) in case.as_object().unwrap() {
            if key != "value" && key != "why" && key != "answer_from" {
                want[key] = value.clone();
            }
        }
        if let Some(from) = case.get("answer_from") {
            want["from"] = from.clone();
        }
        for (key, value) in want.as_object().unwrap() {
            if &got[key] != value {
                failures.push(format!("{:?}: {key} is {}, want {value}", case["value"], got[key]));
            }
        }
    }
    assert!(failures.is_empty(), "{}", failures.join("\n"));
}
