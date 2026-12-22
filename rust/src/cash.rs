//! Options, checks, countries and the stale report. The same in PHP, Rust and Go: see
//! docs/answers.md.

use crate::answer::{Answer, Field, Kind, PayoutOption, Reason, Source, StaleEntry, Warning};
use laravel_country_utils::{all, find, money::decimals_of, phone};
use regex::Regex;
use serde::Deserialize;
use std::sync::LazyLock;

/// What a phone number may be written with, besides spaces.
const PHONE_SEPARATORS: &str = "-.()/";

/// The longest national number in Google's phone data.
const MAX_PHONE_DIGITS: usize = 17;

/// The country files, copies of the repository's data/. CI fails if the copies drift, and a test
/// fails if a file is missing here.
pub(crate) const FILES: &[&str] = &[
    include_str!("../data/ae.json"),
    include_str!("../data/af.json"),
    include_str!("../data/ag.json"),
    include_str!("../data/al.json"),
    include_str!("../data/am.json"),
    include_str!("../data/ao.json"),
    include_str!("../data/ar.json"),
    include_str!("../data/as.json"),
    include_str!("../data/at.json"),
    include_str!("../data/au.json"),
    include_str!("../data/aw.json"),
    include_str!("../data/ba.json"),
    include_str!("../data/bb.json"),
    include_str!("../data/bd.json"),
    include_str!("../data/be.json"),
    include_str!("../data/bf.json"),
    include_str!("../data/bh.json"),
    include_str!("../data/bi.json"),
    include_str!("../data/bj.json"),
    include_str!("../data/bn.json"),
    include_str!("../data/bo.json"),
    include_str!("../data/br.json"),
    include_str!("../data/bs.json"),
    include_str!("../data/bt.json"),
    include_str!("../data/bw.json"),
    include_str!("../data/bz.json"),
    include_str!("../data/ca.json"),
    include_str!("../data/cd.json"),
    include_str!("../data/cf.json"),
    include_str!("../data/cg.json"),
    include_str!("../data/ch.json"),
    include_str!("../data/ci.json"),
    include_str!("../data/ck.json"),
    include_str!("../data/cl.json"),
    include_str!("../data/cm.json"),
    include_str!("../data/cn.json"),
    include_str!("../data/co.json"),
    include_str!("../data/cr.json"),
    include_str!("../data/cv.json"),
    include_str!("../data/cy.json"),
    include_str!("../data/cz.json"),
    include_str!("../data/de.json"),
    include_str!("../data/dj.json"),
    include_str!("../data/dk.json"),
    include_str!("../data/dm.json"),
    include_str!("../data/do.json"),
    include_str!("../data/ec.json"),
    include_str!("../data/ee.json"),
    include_str!("../data/eg.json"),
    include_str!("../data/er.json"),
    include_str!("../data/es.json"),
    include_str!("../data/et.json"),
    include_str!("../data/fi.json"),
    include_str!("../data/fj.json"),
    include_str!("../data/fm.json"),
    include_str!("../data/fr.json"),
    include_str!("../data/ga.json"),
    include_str!("../data/gb.json"),
    include_str!("../data/gd.json"),
    include_str!("../data/ge.json"),
    include_str!("../data/gf.json"),
    include_str!("../data/gh.json"),
    include_str!("../data/gi.json"),
    include_str!("../data/gm.json"),
    include_str!("../data/gn.json"),
    include_str!("../data/gq.json"),
    include_str!("../data/gr.json"),
    include_str!("../data/gt.json"),
    include_str!("../data/gu.json"),
    include_str!("../data/gw.json"),
    include_str!("../data/gy.json"),
    include_str!("../data/hk.json"),
    include_str!("../data/hn.json"),
    include_str!("../data/hr.json"),
    include_str!("../data/ht.json"),
    include_str!("../data/hu.json"),
    include_str!("../data/id.json"),
    include_str!("../data/ie.json"),
    include_str!("../data/il.json"),
    include_str!("../data/in.json"),
    include_str!("../data/iq.json"),
    include_str!("../data/it.json"),
    include_str!("../data/jm.json"),
    include_str!("../data/jo.json"),
    include_str!("../data/jp.json"),
    include_str!("../data/ke.json"),
    include_str!("../data/kg.json"),
    include_str!("../data/kh.json"),
    include_str!("../data/km.json"),
    include_str!("../data/kn.json"),
    include_str!("../data/kr.json"),
    include_str!("../data/kw.json"),
    include_str!("../data/ky.json"),
    include_str!("../data/la.json"),
    include_str!("../data/lb.json"),
    include_str!("../data/lc.json"),
    include_str!("../data/li.json"),
    include_str!("../data/lk.json"),
    include_str!("../data/lr.json"),
    include_str!("../data/ls.json"),
    include_str!("../data/lt.json"),
    include_str!("../data/lu.json"),
    include_str!("../data/lv.json"),
    include_str!("../data/ma.json"),
    include_str!("../data/md.json"),
    include_str!("../data/me.json"),
    include_str!("../data/mg.json"),
    include_str!("../data/mh.json"),
    include_str!("../data/mk.json"),
    include_str!("../data/ml.json"),
    include_str!("../data/mm.json"),
    include_str!("../data/mn.json"),
    include_str!("../data/mo.json"),
    include_str!("../data/mp.json"),
    include_str!("../data/mq.json"),
    include_str!("../data/mr.json"),
    include_str!("../data/ms.json"),
    include_str!("../data/mt.json"),
    include_str!("../data/mu.json"),
    include_str!("../data/mv.json"),
    include_str!("../data/mw.json"),
    include_str!("../data/mx.json"),
    include_str!("../data/my.json"),
    include_str!("../data/mz.json"),
    include_str!("../data/na.json"),
    include_str!("../data/ne.json"),
    include_str!("../data/ng.json"),
    include_str!("../data/ni.json"),
    include_str!("../data/nl.json"),
    include_str!("../data/no.json"),
    include_str!("../data/np.json"),
    include_str!("../data/nr.json"),
    include_str!("../data/nu.json"),
    include_str!("../data/nz.json"),
    include_str!("../data/om.json"),
    include_str!("../data/pa.json"),
    include_str!("../data/pe.json"),
    include_str!("../data/pg.json"),
    include_str!("../data/ph.json"),
    include_str!("../data/pk.json"),
    include_str!("../data/pl.json"),
    include_str!("../data/pr.json"),
    include_str!("../data/pt.json"),
    include_str!("../data/pw.json"),
    include_str!("../data/py.json"),
    include_str!("../data/qa.json"),
    include_str!("../data/re.json"),
    include_str!("../data/ro.json"),
    include_str!("../data/rs.json"),
    include_str!("../data/rw.json"),
    include_str!("../data/sa.json"),
    include_str!("../data/sb.json"),
    include_str!("../data/sc.json"),
    include_str!("../data/sd.json"),
    include_str!("../data/se.json"),
    include_str!("../data/sg.json"),
    include_str!("../data/si.json"),
    include_str!("../data/sk.json"),
    include_str!("../data/sl.json"),
    include_str!("../data/sn.json"),
    include_str!("../data/so.json"),
    include_str!("../data/sr.json"),
    include_str!("../data/sv.json"),
    include_str!("../data/tc.json"),
    include_str!("../data/td.json"),
    include_str!("../data/tg.json"),
    include_str!("../data/th.json"),
    include_str!("../data/tj.json"),
    include_str!("../data/tl.json"),
    include_str!("../data/tm.json"),
    include_str!("../data/tn.json"),
    include_str!("../data/to.json"),
    include_str!("../data/tr.json"),
    include_str!("../data/tt.json"),
    include_str!("../data/tw.json"),
    include_str!("../data/tz.json"),
    include_str!("../data/ua.json"),
    include_str!("../data/ug.json"),
    include_str!("../data/us.json"),
    include_str!("../data/uy.json"),
    include_str!("../data/uz.json"),
    include_str!("../data/vc.json"),
    include_str!("../data/vg.json"),
    include_str!("../data/vi.json"),
    include_str!("../data/vn.json"),
    include_str!("../data/vu.json"),
    include_str!("../data/ws.json"),
    include_str!("../data/xk.json"),
    include_str!("../data/ye.json"),
    include_str!("../data/yt.json"),
    include_str!("../data/za.json"),
    include_str!("../data/zm.json"),
    include_str!("../data/zw.json"),
];

/// What a name may hold: letters, marks, digits, spaces and `'’-.,`.
static NAME_CHARACTERS: LazyLock<Regex> =
    LazyLock::new(|| Regex::new(r"^[\p{L}\p{M}\p{Nd} '’\-.,]*$").expect("a valid pattern"));
static DIGIT: LazyLock<Regex> = LazyLock::new(|| Regex::new(r"\p{Nd}").expect("a valid pattern"));
static LETTER: LazyLock<Regex> = LazyLock::new(|| Regex::new(r"\p{L}").expect("a valid pattern"));

/// A programming mistake: an unknown country, currency, service or field, or a day that isn't a
/// date.
#[derive(Clone, Debug, PartialEq, Eq)]
pub struct Error(String);

impl std::fmt::Display for Error {
    fn fmt(&self, f: &mut std::fmt::Formatter<'_>) -> std::fmt::Result {
        f.write_str(&self.0)
    }
}

impl std::error::Error for Error {}

#[derive(Deserialize)]
struct DataField {
    name: String,
    kind: Kind,
    required: bool,
    label: String,
    min_length: Option<usize>,
    max_length: Option<usize>,
    #[serde(default)]
    mobile: bool,
}

impl DataField {
    fn field(&self) -> Field {
        Field {
            name: self.name.clone(),
            kind: self.kind,
            required: self.required,
            label: self.label.clone(),
            min_length: self.min_length,
            max_length: self.max_length,
            mobile: self.mobile,
        }
    }
}

#[derive(Deserialize)]
struct DataSource {
    name: String,
    url: String,
    date: String,
}

impl DataSource {
    fn source(&self) -> Source {
        Source { name: self.name.clone(), url: self.url.clone(), date: self.date.clone() }
    }
}

#[derive(Deserialize)]
struct DataRoute {
    from: Vec<String>,
    fields: Vec<DataField>,
    source: DataSource,
}

#[derive(Deserialize)]
struct DataService {
    service: String,
    network: String,
    name: String,
    provider: String,
    currencies: Vec<String>,
    partners: Vec<String>,
    fields: Vec<DataField>,
    source: DataSource,
    #[serde(default)]
    routes: Vec<DataRoute>,
}

impl DataService {
    /// The fields and source of the service, on the route from the sending country if it has one.
    fn route(&self, from: Option<&str>) -> (&[DataField], &DataSource) {
        let mut entry = (self.fields.as_slice(), &self.source);
        for route in &self.routes {
            if from.is_some_and(|from| route.from.iter().any(|sender| sender == from)) {
                entry = (route.fields.as_slice(), &route.source);
            }
        }
        entry
    }
}

#[derive(Deserialize)]
struct DataFile {
    country: String,
    services: Vec<DataService>,
}

/// Every country's file, read once, in alphabetical order of country code.
static DATA: LazyLock<Vec<DataFile>> = LazyLock::new(|| {
    let mut files: Vec<DataFile> =
        FILES.iter().map(|text| serde_json::from_str(text).expect("Laravel Cash's data files can be read")).collect();
    files.sort_by(|a, b| a.country.cmp(&b.country));
    files
});

fn currency_code(currency: &str) -> Result<String, Error> {
    let code = currency.trim().to_ascii_uppercase();
    if decimals_of(&code).is_none() {
        return Err(Error(format!("There is no currency with the code `{currency}`.")));
    }
    Ok(code)
}

/// The sending country's alpha-2 code, if one is given.
fn sender(from: Option<&str>) -> Result<Option<String>, Error> {
    from.map(|from| {
        find(from)
            .map(|found| found.iso2.clone())
            .ok_or_else(|| Error(format!("There is no country with the code `{from}`.")))
    })
    .transpose()
}

/// Every cash pickup service that pays out cash in the currency, in the country. The countries are
/// alpha-2 or alpha-3 codes, the currency an ISO 4217 code; `from` is the sending country, if the
/// app knows it.
///
/// # Errors
///
/// An unknown country, currency or sending country.
pub fn options(country: &str, currency: &str, from: Option<&str>) -> Result<Vec<PayoutOption>, Error> {
    let found = find(country).ok_or_else(|| Error(format!("There is no country with the code `{country}`.")))?;
    let code = currency_code(currency)?;
    let from = sender(from)?;
    let mut options = Vec::new();
    for file in DATA.iter().filter(|file| file.country == found.iso2) {
        for service in file.services.iter().filter(|service| service.currencies.contains(&code)) {
            let (fields, source) = service.route(from.as_deref());
            options.push(PayoutOption {
                service: service.service.clone(),
                network: service.network.clone(),
                service_name: service.name.clone(),
                provider: service.provider.clone(),
                country: found.iso2.clone(),
                currency: code.clone(),
                fields: fields.iter().map(DataField::field).collect(),
                partners: service.partners.clone(),
                has_route_rules: !service.routes.is_empty(),
                source: source.source(),
            });
        }
    }
    Ok(options)
}

/// The alpha-2 codes of the countries with at least one cash pickup service, in the currency if one
/// is given, in alphabetical order, to narrow laravel-country-utils' country list.
///
/// # Errors
///
/// An unknown currency.
pub fn countries(currency: Option<&str>) -> Result<Vec<String>, Error> {
    let code = currency.map(currency_code).transpose()?;
    Ok(DATA
        .iter()
        .filter(|file| {
            file.services.iter().any(|service| code.as_ref().is_none_or(|code| service.currencies.contains(code)))
        })
        .map(|file| file.country.clone())
        .collect())
}

/// Whether a date is a real day, written YYYY-MM-DD, as (year, month, day).
fn date_parts(date: &str) -> Option<(u32, u32, u32)> {
    let bytes = date.as_bytes();
    if bytes.len() != 10 || bytes[4] != b'-' || bytes[7] != b'-' {
        return None;
    }
    let number = |part: &str| part.bytes().all(|b| b.is_ascii_digit()).then(|| part.parse().ok()).flatten();
    let (year, month, day) = (number(&date[..4])?, number(&date[5..7])?, number(&date[8..])?);
    let leap = (year % 4 == 0 && year % 100 != 0) || year % 400 == 0;
    let days = [31, if leap { 29 } else { 28 }, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    ((1..=12).contains(&month) && (1..=days[month as usize - 1]).contains(&day)).then_some((year, month, day))
}

/// The entries whose source was last checked more than a year before `today`, a YYYY-MM-DD date,
/// in the order of the data files.
///
/// # Errors
///
/// A `today` that isn't such a date.
pub fn stale(today: &str) -> Result<Vec<StaleEntry>, Error> {
    let (year, month, day) =
        date_parts(today).ok_or_else(|| Error(format!("`{today}` isn't a date written YYYY-MM-DD.")))?;
    // A year before, with 29 February going back to the 28th.
    let day = if month == 2 && day == 29 { 28 } else { day };
    let cutoff = format!("{:04}-{month:02}-{day:02}", year.saturating_sub(1));
    let mut stale = Vec::new();
    for file in DATA.iter() {
        for service in &file.services {
            let routes = service.routes.iter().map(|route| (Some(&route.from), &route.source));
            for (from, source) in std::iter::once((None, &service.source)).chain(routes) {
                if source.date < cutoff {
                    stale.push(StaleEntry {
                        service: service.service.clone(),
                        from: from.cloned(),
                        date: source.date.clone(),
                    });
                }
            }
        }
    }
    Ok(stale)
}

/// Checks what was typed into one field of one option. `from` is as for [`options`].
///
/// # Errors
///
/// An unknown service or sending country, or a field the service hasn't on that route.
pub fn check(service: &str, field: &str, value: &str, from: Option<&str>) -> Result<Answer, Error> {
    let (country, entry) = DATA
        .iter()
        .find_map(|file| file.services.iter().find(|s| s.service == service).map(|s| (file.country.as_str(), s)))
        .ok_or_else(|| Error(format!("There is no cash pickup service `{service}`.")))?;
    let from = sender(from)?;
    let (fields, source) = entry.route(from.as_deref());
    let found = fields.iter().find(|f| f.name == field).map(DataField::field).ok_or_else(|| {
        Error(match &from {
            Some(from) => format!("`{service}` has no field `{field}` from {from}."),
            None => format!("`{service}` has no field `{field}`."),
        })
    })?;
    let base = Answer {
        service: service.to_owned(),
        field: field.to_owned(),
        from,
        valid: false,
        complete: false,
        can_complete: true,
        formatted: String::new(),
        source: source.source(),
        reason: None,
        warnings: Vec::new(),
    };

    // Numbers and email addresses lose every space; words keep one between them.
    let cleaned: String = if matches!(found.kind, Kind::Phone | Kind::Email) {
        let is_phone = found.kind == Kind::Phone;
        value.chars().filter(|c| !c.is_whitespace() && !(is_phone && PHONE_SEPARATORS.contains(*c))).collect()
    } else {
        value.split_whitespace().collect::<Vec<_>>().join(" ")
    };
    if cleaned.is_empty() {
        return Ok(if found.required {
            answer(base, false, false, true, String::new(), Some(Reason::Empty), None)
        } else {
            answer(base, true, true, true, String::new(), None, None)
        });
    }
    Ok(match found.kind {
        Kind::Phone => check_phone(base, &found, country, cleaned),
        Kind::Email => check_email(base, cleaned),
        _ => check_text(base, &found, cleaned),
    })
}

fn answer(
    base: Answer,
    valid: bool,
    complete: bool,
    can_complete: bool,
    formatted: String,
    reason: Option<Reason>,
    warning: Option<Warning>,
) -> Answer {
    Answer { valid, complete, can_complete, formatted, reason, warnings: warning.into_iter().collect(), ..base }
}

/// A name, an address or a city. See docs/answers.md.
fn check_text(base: Answer, field: &Field, cleaned: String) -> Answer {
    let allowed =
        if field.kind.is_name() { NAME_CHARACTERS.is_match(&cleaned) } else { !cleaned.chars().any(char::is_control) };
    if !allowed {
        return answer(base, false, false, false, cleaned, Some(Reason::BadCharacters), None);
    }
    let length = cleaned.chars().count();
    if field.max_length.is_some_and(|max| length > max) {
        return answer(base, false, false, false, cleaned, Some(Reason::BadLength), None);
    }
    if field.min_length.is_some_and(|min| length < min) {
        return answer(base, false, false, true, cleaned, None, None);
    }
    let unusual = field.kind.is_name() && (DIGIT.is_match(&cleaned) || !LETTER.is_match(&cleaned));
    answer(base, true, true, true, cleaned, None, unusual.then_some(Warning::UnusualName))
}

/// Every calling code, without +.
static CALLING_CODES: LazyLock<Vec<String>> = LazyLock::new(|| {
    let mut codes: Vec<String> = Vec::new();
    for country in all() {
        let code = country.calling_code.trim_start_matches('+').to_owned();
        if !codes.contains(&code) {
            codes.push(code);
        }
    }
    codes
});

/// Whether the digits after a + start with a calling code, or could still.
fn can_be_calling_code(digits: &str) -> bool {
    CALLING_CODES.iter().any(|code| digits.starts_with(code.as_str()) || code.starts_with(digits))
}

/// A number that reaches the recipient: of the payout country, or of any country with +.
/// country-utils knows every country here, so its errors can't happen.
fn check_phone(base: Answer, field: &Field, country: &str, cleaned: String) -> Answer {
    let digits = cleaned.strip_prefix('+').unwrap_or(&cleaned);
    if !digits.bytes().all(|b| b.is_ascii_digit()) {
        return answer(base, false, false, false, cleaned, Some(Reason::BadCharacters), None);
    }
    let digit_count = digits.len();
    let country = if cleaned.starts_with('+') {
        if !can_be_calling_code(digits) {
            return answer(base, false, false, false, cleaned, Some(Reason::InvalidNumber), None);
        }
        phone::country_of(&cleaned)
    } else {
        Some(country.to_owned())
    };
    if let Some(country) = country
        && phone::is_valid(&cleaned, Some(&country)).unwrap_or(false)
    {
        if field.mobile && !phone::is_mobile(&cleaned, Some(&country)).unwrap_or(false) {
            return answer(base, false, false, false, cleaned, Some(Reason::InvalidNumber), None);
        }
        let formatted = phone::format(&cleaned, Some(&country), phone::Format::E164).ok().flatten().unwrap_or_default();
        return answer(base, true, true, true, formatted, None, None);
    }
    if digit_count > MAX_PHONE_DIGITS {
        return answer(base, false, false, false, cleaned, Some(Reason::InvalidNumber), None);
    }
    answer(base, false, false, true, cleaned, None, None)
}

/// An email address, read the same as Laravel Momo's: its characters, lengths and layout, and a
/// domain with a dot. See docs/answers.md.
fn check_email(base: Answer, cleaned: String) -> Answer {
    let (local, domain) = cleaned.split_once('@').map_or((cleaned.as_str(), None), |(l, d)| (l, Some(d)));
    let mut parts: Vec<&str> = domain.unwrap_or_default().split('.').collect();
    let reason = if !local.chars().all(|c| c.is_ascii_alphanumeric() || ".!#$%&'*+/=?^_`{|}~-".contains(c))
        || !parts.iter().all(|part| part.chars().all(|c| c.is_ascii_alphanumeric() || c == '-'))
    {
        Some(Reason::BadCharacters)
    } else if cleaned.len() > 254 || local.len() > 64 || parts.iter().any(|part| part.len() > 63) {
        Some(Reason::BadLength)
    } else {
        None
    };
    if reason.is_some() {
        return answer(base, false, false, false, cleaned, reason, None);
    }
    let last = parts.pop().unwrap_or_default();
    if local.starts_with('.')
        || local.contains("..")
        || (domain.is_some() && (local.is_empty() || local.ends_with('.')))
        || parts.iter().any(|part| part.is_empty() || part.starts_with('-') || part.ends_with('-'))
        || last.starts_with('-')
    {
        return answer(base, false, false, false, cleaned, Some(Reason::BadFormat), None);
    }
    let done = !parts.is_empty() && last.len() > 1 && !last.ends_with('-') && !last.bytes().all(|b| b.is_ascii_digit());
    answer(base, done, done, true, cleaned, None, None)
}
