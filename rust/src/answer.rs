//! What options and checks answer. The same in PHP, Rust and Go: see docs/answers.md.

use serde::{Deserialize, Serialize};

/// Declares a code enum and `ALL`, its values in the order of e2e/codes.json.
macro_rules! codes {
    ($(#[$doc:meta])* $name:ident { $($(#[$vdoc:meta])* $variant:ident),+ $(,)? }) => {
        $(#[$doc])*
        #[derive(Clone, Copy, Debug, PartialEq, Eq, Hash, Serialize, Deserialize)]
        #[serde(rename_all = "snake_case")]
        pub enum $name {
            $($(#[$vdoc])* $variant),+
        }

        impl $name {
            /// Every value, in the order of e2e/codes.json.
            pub const ALL: &[$name] = &[$($name::$variant),+];
        }
    };
}

codes! {
    /// What a field holds.
    Kind {
        /// The recipient's whole name in one field, exactly as on their ID.
        FullName,
        FirstName,
        MiddleName,
        LastName,
        /// A number that reaches the recipient.
        Phone,
        Email,
        Address,
        /// The city where the recipient lives.
        City,
    }
}

impl Kind {
    /// Whether the field holds a name, or a part of one.
    #[must_use]
    pub fn is_name(self) -> bool {
        matches!(self, Kind::FullName | Kind::FirstName | Kind::MiddleName | Kind::LastName)
    }
}

codes! {
    /// Why a value isn't valid, or can't become valid.
    Reason {
        Empty,
        BadCharacters,
        BadLength,
        BadFormat,
        /// Not a phone number of the country, or not a mobile number where one is needed.
        InvalidNumber,
    }
}

codes! {
    /// Something to tell the user without stopping them.
    Warning {
        /// The name has a digit, or no letter. It is valid, but worth a second look.
        UnusualName,
    }
}

/// Where an entry comes from, and the day it was last checked against it (YYYY-MM-DD).
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct Source {
    pub name: String,
    pub url: String,
    pub date: String,
}

/// One thing the user types about the recipient. `None` for a length means no limit.
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct Field {
    pub name: String,
    pub kind: Kind,
    pub required: bool,
    pub label: String,
    pub min_length: Option<usize>,
    pub max_length: Option<usize>,
    /// For a phone field, whether the provider needs a mobile number.
    pub mobile: bool,
}

/// A cash pickup service that can pay out the cash.
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct PayoutOption {
    pub service: String,
    pub network: String,
    pub service_name: String,
    pub provider: String,
    pub country: String,
    pub currency: String,
    pub fields: Vec<Field>,
    pub partners: Vec<String>,
    pub has_route_rules: bool,
    pub source: Source,
}

/// What a check says about a value.
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct Answer {
    pub service: String,
    pub field: String,
    /// The sending country given, as its alpha-2 code.
    pub from: Option<String>,
    pub valid: bool,
    pub complete: bool,
    pub can_complete: bool,
    pub formatted: String,
    pub source: Source,
    pub reason: Option<Reason>,
    pub warnings: Vec<Warning>,
}

/// An entry whose source was last checked long ago: a service's own fields, with no `from`, or one
/// of its routes.
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct StaleEntry {
    pub service: String,
    pub from: Option<Vec<String>>,
    pub date: String,
}
