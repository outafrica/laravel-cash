// Package cash lists cash pickup services and checks what is typed into their fields, with the
// same answers as Laravel Cash in PHP and Rust. See docs/answers.md.
package cash

import (
	"embed"
	"encoding/json"
	"fmt"
	"sort"
	"strings"
	"sync"
)

//go:embed data
var dataFiles embed.FS

type dataFile struct {
	Country  string            `json:"country"`
	Services []json.RawMessage `json:"services"`
}

// files reads every country's file once, in alphabetical order of country code.
var files = sync.OnceValue(func() []dataFile {
	entries, err := dataFiles.ReadDir("data")
	if err != nil {
		panic(err)
	}
	var out []dataFile
	for _, entry := range entries {
		if !strings.HasSuffix(entry.Name(), ".json") {
			continue
		}
		data, err := dataFiles.ReadFile("data/" + entry.Name())
		if err != nil {
			panic(err)
		}
		var file dataFile
		if err := json.Unmarshal(data, &file); err != nil || file.Country == "" || file.Services == nil {
			panic(fmt.Sprintf("Laravel Cash's data file %s can't be read", entry.Name()))
		}
		out = append(out, file)
	}
	sort.Slice(out, func(i, j int) bool { return out[i].Country < out[j].Country })
	return out
})

// Countries returns the alpha-2 codes of the countries with at least one cash pickup service, in
// alphabetical order, to narrow laravel-country-utils' country list.
func Countries() []string {
	countries := []string{}
	for _, file := range files() {
		if len(file.Services) > 0 {
			countries = append(countries, file.Country)
		}
	}
	return countries
}
