package cash

import (
	"encoding/json"
	"os"
	"slices"
	"testing"
)

// The shared case in e2e/countries.json, which PHP and Rust answer too.
func TestCountriesMatchTheSharedCase(t *testing.T) {
	data, err := os.ReadFile("../e2e/countries.json")
	if err != nil {
		t.Fatal(err)
	}
	var cases []struct {
		Currency  *string  `json:"currency"`
		Countries []string `json:"countries"`
	}
	if err := json.Unmarshal(data, &cases); err != nil {
		t.Fatal(err)
	}
	for _, c := range cases {
		if c.Currency != nil {
			t.Fatal("currencies come with the data")
		}
		if got := Countries(); !slices.Equal(got, c.Countries) {
			t.Fatalf("Countries() = %v, want %v", got, c.Countries)
		}
	}
}
