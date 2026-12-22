// Package cash lists cash pickup services and checks what is typed into their fields, with the
// same answers as Laravel Cash in PHP and Rust. See docs/answers.md.
package cash

import (
	"embed"
	"encoding/json"
	"fmt"
	"regexp"
	"slices"
	"sort"
	"strings"
	"sync"
	"time"
	"unicode"
	"unicode/utf8"

	countryutils "github.com/outafrica/laravel-country-utils/go"
)

// The country files, copies of the repository's data/. CI fails if the copies drift.
//
//go:embed data
var dataFiles embed.FS

// phoneSeparators is what a phone number may be written with, besides spaces.
const phoneSeparators = "-.()/"

// maxPhoneDigits is the longest national number in Google's phone data.
const maxPhoneDigits = 17

var (
	// What a name may hold: letters, marks, digits, spaces and '’-.,
	nameCharacters = regexp.MustCompile(`^[\p{L}\p{M}\p{Nd} '’\-.,]*$`)
	digit          = regexp.MustCompile(`\p{Nd}`)
	letter         = regexp.MustCompile(`\p{L}`)
	control        = regexp.MustCompile(`\p{Cc}`)
	phoneText      = regexp.MustCompile(`^\+?[0-9]*$`)
	// What an email address may hold before and after its @.
	emailLocal  = regexp.MustCompile("^[A-Za-z0-9.!#$%&'*+/=?^_`{|}~-]*$")
	emailDomain = regexp.MustCompile("^[A-Za-z0-9.-]*$")
)

type dataField struct {
	Name      string `json:"name"`
	Kind      Kind   `json:"kind"`
	Required  bool   `json:"required"`
	Label     string `json:"label"`
	MinLength *int   `json:"min_length"`
	MaxLength *int   `json:"max_length"`
	Mobile    bool   `json:"mobile"`
}

type dataRoute struct {
	From   []string    `json:"from"`
	Fields []dataField `json:"fields"`
	Source Source      `json:"source"`
}

type dataService struct {
	Service    string      `json:"service"`
	Network    string      `json:"network"`
	Name       string      `json:"name"`
	Provider   string      `json:"provider"`
	Currencies []string    `json:"currencies"`
	Partners   []string    `json:"partners"`
	Fields     []dataField `json:"fields"`
	Source     Source      `json:"source"`
	Routes     []dataRoute `json:"routes"`
}

type dataFile struct {
	Country  string        `json:"country"`
	Services []dataService `json:"services"`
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

// route gives the fields and source of a service, on the route from the sending country if it
// has one.
func (s dataService) route(from string) ([]Field, Source) {
	fields, source := s.Fields, s.Source
	for _, route := range s.Routes {
		if from != "" && slices.Contains(route.From, from) {
			fields, source = route.Fields, route.Source
		}
	}
	out := make([]Field, len(fields))
	for i, f := range fields {
		out[i] = Field(f)
	}
	return out, source
}

func currencyCode(currency string) (string, error) {
	code := strings.ToUpper(strings.TrimSpace(currency))
	if _, ok := countryutils.DecimalsOf(code); !ok {
		return "", fmt.Errorf("cash: there is no currency with the code %q", currency)
	}
	return code, nil
}

// sender gives the sending country's alpha-2 code, or "" when none is given.
func sender(from string) (string, error) {
	if from == "" {
		return "", nil
	}
	found, ok := countryutils.Find(from)
	if !ok {
		return "", fmt.Errorf("cash: there is no country with the code %q", from)
	}
	return found.ISO2, nil
}

// Options lists every cash pickup service that pays out cash in the currency, in the country.
// The countries are alpha-2 or alpha-3 codes, the currency an ISO 4217 code; from, the sending
// country, is "" when the app doesn't know it. An unknown country, currency or sending country is
// an error.
func Options(country, currency, from string) ([]PayoutOption, error) {
	found, ok := countryutils.Find(country)
	if !ok {
		return nil, fmt.Errorf("cash: there is no country with the code %q", country)
	}
	code, err := currencyCode(currency)
	if err != nil {
		return nil, err
	}
	from, err = sender(from)
	if err != nil {
		return nil, err
	}
	options := []PayoutOption{}
	for _, file := range files() {
		if file.Country != found.ISO2 {
			continue
		}
		for _, service := range file.Services {
			if !slices.Contains(service.Currencies, code) {
				continue
			}
			fields, source := service.route(from)
			options = append(options, PayoutOption{
				service.Service, service.Network, service.Name, service.Provider, found.ISO2, code,
				fields, slices.Clone(service.Partners), len(service.Routes) > 0, source,
			})
		}
	}
	return options, nil
}

// Countries gives the alpha-2 codes of the countries with at least one cash pickup service, in
// the currency unless it is "", in alphabetical order, to narrow laravel-country-utils' country
// list. An unknown currency is an error.
func Countries(currency string) ([]string, error) {
	code := ""
	if currency != "" {
		var err error
		if code, err = currencyCode(currency); err != nil {
			return nil, err
		}
	}
	countries := []string{}
	for _, file := range files() {
		for _, service := range file.Services {
			if code == "" || slices.Contains(service.Currencies, code) {
				countries = append(countries, file.Country)
				break
			}
		}
	}
	return countries, nil
}

// Stale lists the entries whose source was last checked more than a year before today, a
// YYYY-MM-DD date, in the order of the data files. A today that isn't such a date is an error.
func Stale(today string) ([]StaleEntry, error) {
	day, err := time.Parse(time.DateOnly, today)
	if err != nil || day.Format(time.DateOnly) != today {
		return nil, fmt.Errorf("cash: %q isn't a date written YYYY-MM-DD", today)
	}
	// A year before, with 29 February going back to the 28th.
	date := day.Day()
	if day.Month() == time.February && date == 29 {
		date = 28
	}
	cutoff := fmt.Sprintf("%04d-%02d-%02d", day.Year()-1, int(day.Month()), date)
	stale := []StaleEntry{}
	for _, file := range files() {
		for _, service := range file.Services {
			if service.Source.Date < cutoff {
				stale = append(stale, StaleEntry{service.Service, nil, service.Source.Date})
			}
			for _, route := range service.Routes {
				if route.Source.Date < cutoff {
					stale = append(stale, StaleEntry{service.Service, slices.Clone(route.From), route.Source.Date})
				}
			}
		}
	}
	return stale, nil
}

// Check checks what was typed into one field of one option. from is as for Options. An unknown
// service or sending country, or a field the service hasn't on that route, is an error.
func Check(service, field, value, from string) (Answer, error) {
	var country string
	var entry *dataService
	for _, file := range files() {
		for i := range file.Services {
			if file.Services[i].Service == service {
				country, entry = file.Country, &file.Services[i]
			}
		}
	}
	if entry == nil {
		return Answer{}, fmt.Errorf("cash: there is no cash pickup service %q", service)
	}
	from, err := sender(from)
	if err != nil {
		return Answer{}, err
	}
	fields, source := entry.route(from)
	var found *Field
	for i := range fields {
		if fields[i].Name == field {
			found = &fields[i]
		}
	}
	if found == nil {
		if from != "" {
			return Answer{}, fmt.Errorf("cash: %s has no field %q from %s", service, field, from)
		}
		return Answer{}, fmt.Errorf("cash: %s has no field %q", service, field)
	}
	base := Answer{Service: service, Field: field, Source: source}
	if from != "" {
		base.From = &from
	}

	if !utf8.ValidString(value) {
		return answer(base, false, false, false, "", ReasonBadCharacters), nil
	}
	var cleaned string
	if found.Kind == KindPhone || found.Kind == KindEmail {
		// Numbers and email addresses lose every space; words keep one between them.
		cleaned = strings.Map(func(r rune) rune {
			if unicode.IsSpace(r) || (found.Kind == KindPhone && strings.ContainsRune(phoneSeparators, r)) {
				return -1
			}
			return r
		}, value)
	} else {
		cleaned = strings.Join(strings.FieldsFunc(value, unicode.IsSpace), " ")
	}
	if cleaned == "" {
		if found.Required {
			return answer(base, false, false, true, "", ReasonEmpty), nil
		}
		return answer(base, true, true, true, ""), nil
	}
	switch found.Kind {
	case KindPhone:
		return checkPhone(base, *found, country, cleaned), nil
	case KindEmail:
		return checkEmail(base, cleaned), nil
	}
	return checkText(base, *found, cleaned), nil
}

func answer(base Answer, valid, complete, canComplete bool, formatted string, reasonAndWarnings ...any) Answer {
	base.Valid, base.Complete, base.CanComplete, base.Formatted = valid, complete, canComplete, formatted
	base.Warnings = []Warning{}
	for _, item := range reasonAndWarnings {
		switch v := item.(type) {
		case Reason:
			base.Reason = &v
		case Warning:
			base.Warnings = append(base.Warnings, v)
		}
	}
	return base
}

// checkText checks a name, an address or a city. See docs/answers.md.
func checkText(base Answer, field Field, cleaned string) Answer {
	allowed := !control.MatchString(cleaned)
	if field.Kind.IsName() {
		allowed = nameCharacters.MatchString(cleaned)
	}
	if !allowed {
		return answer(base, false, false, false, cleaned, ReasonBadCharacters)
	}
	length := utf8.RuneCountInString(cleaned)
	if field.MaxLength != nil && length > *field.MaxLength {
		return answer(base, false, false, false, cleaned, ReasonBadLength)
	}
	if field.MinLength != nil && length < *field.MinLength {
		return answer(base, false, false, true, cleaned)
	}
	if field.Kind.IsName() && (digit.MatchString(cleaned) || !letter.MatchString(cleaned)) {
		return answer(base, true, true, true, cleaned, WarningUnusualName)
	}
	return answer(base, true, true, true, cleaned)
}

// callingCodes is every calling code, without +.
var callingCodes = sync.OnceValue(func() []string {
	var codes []string
	for _, country := range countryutils.All() {
		code := strings.TrimPrefix(country.CallingCode, "+")
		if !slices.Contains(codes, code) {
			codes = append(codes, code)
		}
	}
	return codes
})

// canBeCallingCode reports whether the digits after a + start with a calling code, or could still.
func canBeCallingCode(digits string) bool {
	for _, code := range callingCodes() {
		if strings.HasPrefix(digits, code) || strings.HasPrefix(code, digits) {
			return true
		}
	}
	return false
}

// checkPhone checks a number that reaches the recipient: of the payout country, or of any country
// with +. country-utils knows every country here, so its errors can't happen.
func checkPhone(base Answer, field Field, country, cleaned string) Answer {
	if !phoneText.MatchString(cleaned) {
		return answer(base, false, false, false, cleaned, ReasonBadCharacters)
	}
	digits := strings.TrimPrefix(cleaned, "+")
	if cleaned[0] == '+' {
		if !canBeCallingCode(digits) {
			return answer(base, false, false, false, cleaned, ReasonInvalidNumber)
		}
		country = countryutils.CountryOfPhone(cleaned)
	}
	if country != "" {
		if valid, _ := countryutils.IsValidPhone(cleaned, country); valid {
			if mobile, _ := countryutils.IsMobilePhone(cleaned, country); field.Mobile && !mobile {
				return answer(base, false, false, false, cleaned, ReasonInvalidNumber)
			}
			formatted, _ := countryutils.FormatPhone(cleaned, country, countryutils.E164)
			return answer(base, true, true, true, formatted)
		}
	}
	if len(digits) > maxPhoneDigits {
		return answer(base, false, false, false, cleaned, ReasonInvalidNumber)
	}
	return answer(base, false, false, true, cleaned)
}

func isDigits(s string) bool {
	for _, r := range s {
		if r < '0' || r > '9' {
			return false
		}
	}
	return true
}

// checkEmail reads an email address the same as Laravel Momo: its characters, lengths and layout,
// and a domain with a dot. See docs/answers.md.
func checkEmail(base Answer, cleaned string) Answer {
	local, domain, at := strings.Cut(cleaned, "@")
	if !emailLocal.MatchString(local) || !emailDomain.MatchString(domain) {
		return answer(base, false, false, false, cleaned, ReasonBadCharacters)
	}
	parts := strings.Split(domain, ".")
	if len(cleaned) > 254 || len(local) > 64 || slices.ContainsFunc(parts, func(part string) bool { return len(part) > 63 }) {
		return answer(base, false, false, false, cleaned, ReasonBadLength)
	}
	parts, last := parts[:len(parts)-1], parts[len(parts)-1]
	badLocal := strings.HasPrefix(local, ".") || strings.Contains(local, "..") || (at && (local == "" || strings.HasSuffix(local, ".")))
	badPart := slices.ContainsFunc(parts, func(part string) bool {
		return part == "" || strings.HasPrefix(part, "-") || strings.HasSuffix(part, "-")
	})
	if badLocal || badPart || strings.HasPrefix(last, "-") {
		return answer(base, false, false, false, cleaned, ReasonBadFormat)
	}
	done := len(parts) > 0 && len(last) > 1 && !strings.HasSuffix(last, "-") && !isDigits(last)
	return answer(base, done, done, true, cleaned)
}
