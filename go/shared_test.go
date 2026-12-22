package cash

import (
	"bytes"
	"encoding/json"
	"fmt"
	"os"
	"reflect"
	"testing"
)

// The cases in e2e/, which PHP and Rust answer too.

func readCases(t *testing.T, name string, into any) {
	t.Helper()
	data, err := os.ReadFile("../e2e/" + name)
	if err != nil {
		t.Skip("only the repository has e2e/" + name)
	}
	if err := json.Unmarshal(data, into); err != nil {
		t.Fatal(err)
	}
}

func asStrings[T ~string](values []T) []string {
	out := make([]string, len(values))
	for i, v := range values {
		out[i] = string(v)
	}
	return out
}

// asJSON gives a value as plain JSON values, to compare with a case.
func asJSON(t *testing.T, value any) any {
	t.Helper()
	data, err := json.Marshal(value)
	if err != nil {
		t.Fatal(err)
	}
	var plain any
	if err := json.Unmarshal(data, &plain); err != nil {
		t.Fatal(err)
	}
	return plain
}

// text gives a case's value as a string, or "" when the case leaves it out.
func text(c map[string]any, key string) string {
	s, _ := c[key].(string)
	return s
}

func TestItKnowsExactlyTheSharedCodes(t *testing.T) {
	var want map[string][]string
	readCases(t, "codes.json", &want)
	for name, got := range map[string][]string{
		"kinds":    asStrings(Kinds),
		"reasons":  asStrings(Reasons),
		"warnings": asStrings(Warnings),
	} {
		if !reflect.DeepEqual(got, want[name]) {
			t.Errorf("%s: %v, want %v", name, got, want[name])
		}
	}
}

// keys gives an object's keys in the order the JSON has them.
func keys(t *testing.T, data []byte) []string {
	t.Helper()
	decoder := json.NewDecoder(bytes.NewReader(data))
	if _, err := decoder.Token(); err != nil {
		t.Fatal(err)
	}
	var out []string
	for decoder.More() {
		key, err := decoder.Token()
		if err != nil {
			t.Fatal(err)
		}
		out = append(out, key.(string))
		var skip json.RawMessage
		if err := decoder.Decode(&skip); err != nil {
			t.Fatal(err)
		}
	}
	return out
}

var source = Source{Name: "A page", URL: "https://example.com", Date: "2026-12-22"}

func TestAnOptionHasExactlyTheSharedFields(t *testing.T) {
	var want map[string][]string
	readCases(t, "codes.json", &want)
	option := PayoutOption{
		Service: "ke.xoom", Network: "xoom", ServiceName: "Xoom", Provider: "PayPal", Country: "KE", Currency: "KES",
		Fields:   []Field{{Name: "phone", Kind: KindPhone, Required: true, Label: "Phone number", Mobile: true}},
		Partners: []string{"Kenya Commercial Bank"}, Source: source,
	}
	data, err := json.Marshal(option)
	if err != nil {
		t.Fatal(err)
	}
	if got := keys(t, data); !reflect.DeepEqual(got, want["option"]) {
		t.Errorf("option %v, want %v", got, want["option"])
	}
	var decoded struct {
		Fields []json.RawMessage `json:"fields"`
		Source json.RawMessage   `json:"source"`
	}
	if err := json.Unmarshal(data, &decoded); err != nil {
		t.Fatal(err)
	}
	if got := keys(t, decoded.Fields[0]); !reflect.DeepEqual(got, want["field"]) {
		t.Errorf("field %v, want %v", got, want["field"])
	}
	if got := keys(t, decoded.Source); !reflect.DeepEqual(got, want["source"]) {
		t.Errorf("source %v, want %v", got, want["source"])
	}
	// No fields or partners are empty lists, as in PHP and Rust, not null.
	data, _ = json.Marshal(PayoutOption{})
	var empty struct{ Fields, Partners []any }
	_ = json.Unmarshal(data, &empty)
	if empty.Fields == nil || empty.Partners == nil {
		t.Errorf("a list is null in %s", data)
	}
}

func TestAnAnswerHasExactlyTheSharedFields(t *testing.T) {
	var want map[string][]string
	readCases(t, "codes.json", &want)
	from := "US"
	answer := Answer{
		Service: "ke.xoom", Field: "name", From: &from, Valid: true, Complete: true,
		CanComplete: true, Formatted: "Kamau 2", Source: source, Warnings: []Warning{WarningUnusualName},
	}
	data, err := json.Marshal(answer)
	if err != nil {
		t.Fatal(err)
	}
	if got := keys(t, data); !reflect.DeepEqual(got, want["answer"]) {
		t.Errorf("answer %v, want %v", got, want["answer"])
	}
	data, _ = json.Marshal(Answer{})
	var empty struct{ Warnings []string }
	_ = json.Unmarshal(data, &empty)
	if empty.Warnings == nil {
		t.Errorf("warnings is null in %s", data)
	}
}

func TestAStaleEntryHasExactlyTheSharedFields(t *testing.T) {
	var want map[string][]string
	readCases(t, "codes.json", &want)
	stale, err := Stale("2030-01-01")
	if err != nil || len(stale) == 0 {
		t.Fatal(stale, err)
	}
	data, _ := json.Marshal(stale[0])
	if got := keys(t, data); !reflect.DeepEqual(got, want["stale"]) {
		t.Errorf("stale %v, want %v", got, want["stale"])
	}
}

func TestOptionsAnswerTheSharedCases(t *testing.T) {
	var cases []map[string]any
	readCases(t, "options.json", &cases)
	for i, c := range cases {
		t.Run(fmt.Sprint(i), func(t *testing.T) {
			options, err := Options(text(c, "country"), text(c, "currency"), text(c, "from"))
			if c["error"] == true {
				if err == nil {
					t.Fatalf("%v: want an error", c)
				}
				return
			}
			if err != nil {
				t.Fatal(err)
			}
			if want, ok := c["options"].([]any); ok {
				got, _ := asJSON(t, options).([]any)
				// A null in the case's list stands for an option it doesn't spell out.
				for i := range want {
					if want[i] == nil && i < len(got) {
						got[i] = nil
					}
				}
				if !reflect.DeepEqual(got, want) {
					t.Errorf("%v:\ngot  %v\nwant %v", c, got, want)
				}
				return
			}
			got := []any{}
			for _, option := range options {
				got = append(got, option.Service)
			}
			if !reflect.DeepEqual(got, c["services"]) {
				t.Errorf("%v: got %v", c, got)
			}
		})
	}
}

func TestCountriesAnswerTheSharedCases(t *testing.T) {
	var cases []map[string]any
	readCases(t, "countries.json", &cases)
	for _, c := range cases {
		countries, err := Countries(text(c, "currency"))
		if c["error"] == true {
			if err == nil {
				t.Errorf("%v: want an error", c)
			}
			continue
		}
		if err != nil || !reflect.DeepEqual(asJSON(t, countries), c["countries"]) {
			t.Errorf("%v: got %v, %v", c, countries, err)
		}
	}
}

func TestStaleAnswersTheSharedCases(t *testing.T) {
	var cases []map[string]any
	readCases(t, "stale.json", &cases)
	for _, c := range cases {
		stale, err := Stale(text(c, "today"))
		if c["error"] == true {
			if err == nil {
				t.Errorf("%v: want an error", c)
			}
			continue
		}
		if err != nil || !reflect.DeepEqual(asJSON(t, stale), c["stale"]) {
			t.Errorf("%v: got %v, %v", c, stale, err)
		}
	}
}

func TestChecksAnswerTheSharedCases(t *testing.T) {
	var cases []map[string]any
	readCases(t, "checks.json", &cases)
	for i, c := range cases {
		t.Run(fmt.Sprint(i), func(t *testing.T) {
			answer, err := Check(text(c, "service"), text(c, "field"), text(c, "value"), text(c, "from"))
			if c["error"] == true {
				if err == nil {
					t.Fatalf("%v: want an error", c)
				}
				return
			}
			if err != nil {
				t.Fatal(err)
			}
			got := asJSON(t, answer).(map[string]any)
			want := map[string]any{"from": nil, "reason": nil, "warnings": []any{}}
			for key, value := range c {
				if key != "value" && key != "why" && key != "answer_from" {
					want[key] = value
				}
			}
			if from, ok := c["answer_from"]; ok {
				want["from"] = from
			}
			for key, value := range want {
				if !reflect.DeepEqual(got[key], value) {
					t.Errorf("%q: %s is %v, want %v", c["value"], key, got[key], value)
				}
			}
		})
	}
}
