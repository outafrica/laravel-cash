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
	var want []string
	if err := json.Unmarshal(data, &want); err != nil {
		t.Fatal(err)
	}
	if got := Countries(); !slices.Equal(got, want) {
		t.Fatalf("Countries() = %v, want %v", got, want)
	}
}
