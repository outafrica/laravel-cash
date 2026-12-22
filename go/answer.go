package cash

import "encoding/json"

// Kind is what a field holds.
type Kind string

const (
	KindFullName   Kind = "full_name"
	KindFirstName  Kind = "first_name"
	KindMiddleName Kind = "middle_name"
	KindLastName   Kind = "last_name"
	KindPhone      Kind = "phone"
	KindEmail      Kind = "email"
	KindAddress    Kind = "address"
	KindCity       Kind = "city"
)

// Kinds is every kind, in the order of docs/answers.md.
var Kinds = []Kind{KindFullName, KindFirstName, KindMiddleName, KindLastName, KindPhone, KindEmail, KindAddress, KindCity}

// IsName reports whether the field holds a name, or a part of one.
func (k Kind) IsName() bool {
	return k == KindFullName || k == KindFirstName || k == KindMiddleName || k == KindLastName
}

// Reason is why a value isn't valid, or can't become valid.
type Reason string

const (
	ReasonEmpty         Reason = "empty"
	ReasonBadCharacters Reason = "bad_characters"
	ReasonBadLength     Reason = "bad_length"
	ReasonBadFormat     Reason = "bad_format"
	ReasonInvalidNumber Reason = "invalid_number"
)

// Reasons is every reason, in the order of docs/answers.md.
var Reasons = []Reason{ReasonEmpty, ReasonBadCharacters, ReasonBadLength, ReasonBadFormat, ReasonInvalidNumber}

// Warning is something to tell the user without stopping them.
type Warning string

// WarningUnusualName means the name has a digit, or no letter.
const WarningUnusualName Warning = "unusual_name"

// Warnings is every warning, in the order of docs/answers.md.
var Warnings = []Warning{WarningUnusualName}

// Source is where an entry comes from, and the day it was last checked against it (YYYY-MM-DD).
type Source struct {
	Name string `json:"name"`
	URL  string `json:"url"`
	Date string `json:"date"`
}

// Field is one thing the user types about the recipient. A nil length means no limit.
type Field struct {
	Name      string `json:"name"`
	Kind      Kind   `json:"kind"`
	Required  bool   `json:"required"`
	Label     string `json:"label"`
	MinLength *int   `json:"min_length"`
	MaxLength *int   `json:"max_length"`
	Mobile    bool   `json:"mobile"`
}

// PayoutOption is a cash pickup service that can pay out the cash. The same in PHP, Rust and Go:
// see docs/answers.md.
type PayoutOption struct {
	Service       string   `json:"service"`
	Network       string   `json:"network"`
	ServiceName   string   `json:"service_name"`
	Provider      string   `json:"provider"`
	Country       string   `json:"country"`
	Currency      string   `json:"currency"`
	Fields        []Field  `json:"fields"`
	Partners      []string `json:"partners"`
	HasRouteRules bool     `json:"has_route_rules"`
	Source        Source   `json:"source"`
}

// MarshalJSON writes no fields or partners as empty lists, as PHP and Rust do, rather than null.
func (o PayoutOption) MarshalJSON() ([]byte, error) {
	type plain PayoutOption
	if o.Fields == nil {
		o.Fields = []Field{}
	}
	if o.Partners == nil {
		o.Partners = []string{}
	}
	return json.Marshal(plain(o))
}

// Answer is what a check says about a value. The same in PHP, Rust and Go: see docs/answers.md.
type Answer struct {
	Service     string    `json:"service"`
	Field       string    `json:"field"`
	From        *string   `json:"from"`
	Valid       bool      `json:"valid"`
	Complete    bool      `json:"complete"`
	CanComplete bool      `json:"can_complete"`
	Formatted   string    `json:"formatted"`
	Source      Source    `json:"source"`
	Reason      *Reason   `json:"reason"`
	Warnings    []Warning `json:"warnings"`
}

// MarshalJSON writes no warnings as an empty list, as PHP and Rust do, rather than null.
func (a Answer) MarshalJSON() ([]byte, error) {
	type plain Answer
	if a.Warnings == nil {
		a.Warnings = []Warning{}
	}
	return json.Marshal(plain(a))
}

// StaleEntry is an entry whose source was last checked long ago: a service's own fields, with a
// nil From, or one of its routes.
type StaleEntry struct {
	Service string   `json:"service"`
	From    []string `json:"from"`
	Date    string   `json:"date"`
}
