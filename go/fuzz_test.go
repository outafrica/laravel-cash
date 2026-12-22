package cash

import (
	"encoding/json"
	"os"
	"regexp"
	"strings"
	"testing"
	"unicode"
	"unicode/utf8"
)

// Fuzz tests, as tests/RandomInputTest.php does in PHP: whatever comes in, nothing panics, answers
// keep the promises of docs/answers.md, and a code is either answered or refused as a programming
// mistake. Each corpus starts from the cases in e2e/. A plain go test runs only those; to fuzz one:
//
//	go test -run '^$' -fuzz '^FuzzCheck$' -fuzztime 60s .

type fieldOf struct{ service, field, from string }

// fieldsOf gives every field of the shared cases, to fuzz what is typed into each.
func fieldsOf(f *testing.F) ([]fieldOf, []string) {
	f.Helper()
	data, err := os.ReadFile("../e2e/checks.json")
	if err != nil {
		f.Skip("only the repository has e2e/checks.json")
	}
	var cases []struct {
		Service, Field, Value, From string
		Error                       bool
	}
	if err := json.Unmarshal(data, &cases); err != nil {
		f.Fatal(err)
	}
	var fields []fieldOf
	var values []string
	seen := map[fieldOf]bool{}
	for _, c := range cases {
		if c.Error {
			continue
		}
		key := fieldOf{c.Service, c.Field, c.From}
		if !seen[key] {
			seen[key] = true
			fields = append(fields, key)
		}
		values = append(values, c.Value)
	}
	return fields, values
}

// validE164 sets no shortest length: E.164 sets none, and Google's data has valid numbers as short
// as +43 1 114 in Vienna. The longest is a calling code and the 17 digits docs/answers.md allows.
var validE164 = regexp.MustCompile(`^\+[1-9][0-9]{1,19}$`)

// kindOf gives the kind of a field, from the service's options in its first currency.
func kindOf(t *testing.T, at fieldOf) Kind {
	t.Helper()
	country, _, _ := strings.Cut(at.service, ".")
	for _, file := range files() {
		for _, service := range file.Services {
			if service.Service != at.service {
				continue
			}
			options, err := Options(strings.ToUpper(country), service.Currencies[0], at.from)
			if err != nil {
				t.Fatal(err)
			}
			for _, option := range options {
				for _, field := range option.Fields {
					if option.Service == at.service && field.Name == at.field {
						return field.Kind
					}
				}
			}
		}
	}
	t.Fatalf("%v has no kind", at)
	return ""
}

func FuzzCheck(f *testing.F) {
	fields, values := fieldsOf(f)
	for i, value := range values {
		f.Add(uint8(i), value)
	}
	f.Fuzz(func(t *testing.T, which uint8, value string) {
		at := fields[int(which)%len(fields)]
		answer, err := Check(at.service, at.field, value, at.from)
		if err != nil {
			t.Fatalf("%v %q: %v", at, value, err)
		}
		kind := kindOf(t, at)
		fail := func(promise string) { t.Fatalf("%v %q: %s: %+v", at, value, promise, answer) }
		if !utf8.ValidString(answer.Formatted) {
			fail("formatted is UTF-8")
		}
		if kind != KindPhone && kind != KindEmail {
			// Words keep single spaces between them, and none at either end.
			if answer.Formatted != strings.Join(strings.FieldsFunc(answer.Formatted, unicode.IsSpace), " ") {
				fail("words have single spaces between them")
			}
		} else if strings.IndexFunc(answer.Formatted, unicode.IsSpace) >= 0 {
			fail("formatted has no spaces")
		}
		if answer.Valid && (!answer.Complete || !answer.CanComplete || answer.Reason != nil) {
			fail("valid is complete, with no reason")
		}
		if !answer.Valid && answer.Reason == nil && (!answer.CanComplete || answer.Complete) {
			fail("no reason only while it can still complete")
		}
		if !answer.CanComplete && answer.Reason == nil {
			fail("what can't complete says why")
		}
		if answer.Reason != nil && *answer.Reason == ReasonEmpty && answer.Formatted != "" {
			fail("empty formats as nothing")
		}
		if len(answer.Warnings) > 1 || (len(answer.Warnings) == 1 && (!answer.Valid || !kind.IsName())) {
			fail("one warning at most, only on valid names")
		}
		if answer.Valid && kind == KindPhone && answer.Formatted != "" && !validE164.MatchString(answer.Formatted) {
			fail("a valid number is in E.164")
		}
	})
}

func FuzzCodes(f *testing.F) {
	codes := []string{"KE", "KEN", "ke", " KE ", "US", "XX", "KES", "USD", "ke.xoom", "ke.worldremit", "name", "phone", "email", "2027-12-23", "2028-02-29", ""}
	for i := range codes {
		f.Add(codes[i], codes[(i+1)%len(codes)], codes[(i+2)%len(codes)], codes[(i+3)%len(codes)])
	}
	f.Fuzz(func(t *testing.T, a, b, c, d string) {
		// Each either answers or returns an error; none may panic.
		_, _ = Options(a, b, c)
		_, _ = Countries(a)
		_, _ = Check(a, b, c, d)
		_, _ = Stale(a)
	})
}
