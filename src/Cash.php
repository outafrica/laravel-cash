<?php

namespace Outafrica\Cash;

use DateTimeImmutable;
use InvalidArgumentException;
use Outafrica\CountryUtils\Countries;
use Outafrica\CountryUtils\Phone;

/**
 * Cash pickup services, and checks of what is typed into their fields. Go and Rust give the same
 * answers. See docs/answers.md.
 */
class Cash
{
    /** Spaces: Unicode's White_Space characters. */
    private const SPACES = '[\p{Z}\t\n\x0B\f\r\x{85}]';

    /** What a phone number may be written with, besides spaces. */
    private const PHONE_SEPARATORS = '\-.()\/';

    /** The longest national number in Google's phone data. */
    private const MAX_PHONE_DIGITS = 17;

    private readonly Countries $countries;

    private readonly Phone $phone;

    /** @var list<string>|null every calling code, without + */
    private ?array $callingCodes = null;

    public function __construct(?Countries $countries = null)
    {
        $this->countries = $countries ?? new Countries;
        $this->phone = new Phone($this->countries);
    }

    /**
     * Every cash pickup service that pays out cash in the currency, in the country.
     *
     * @param  string  $country  an alpha-2 or alpha-3 code
     * @param  string  $currency  an ISO 4217 code
     * @param  string|null  $from  the sending country, an alpha-2 or alpha-3 code, if the app knows it
     * @return list<PayoutOption>
     *
     * @throws InvalidArgumentException for an unknown country, currency or sending country
     */
    public function options(string $country, string $currency, ?string $from = null): array
    {
        $found = $this->countries->find($country) ?? throw new InvalidArgumentException("There is no country with the code `{$country}`.");
        $code = $this->currency($currency);
        $from = $this->from($from);

        $options = [];
        foreach (Data::files()[$found->iso2]['services'] ?? [] as $service) {
            /** @var list<string> $currencies */
            $currencies = $service['currencies'];
            if (! in_array($code, $currencies, true)) {
                continue;
            }
            [$fields, $source] = Data::route($service, $from);
            /** @var list<string> $partners */
            $partners = $service['partners'];
            $options[] = new PayoutOption(
                (string) $service['service'],
                (string) $service['network'],
                (string) $service['name'],
                (string) $service['provider'],
                $found->iso2,
                $code,
                $fields,
                $partners,
                ($service['routes'] ?? []) !== [],
                $source,
            );
        }

        return $options;
    }

    /**
     * The alpha-2 codes of the countries with at least one cash pickup service, in the currency if
     * one is given, in alphabetical order, to narrow laravel-country-utils' country list.
     *
     * @return list<string>
     *
     * @throws InvalidArgumentException for an unknown currency
     */
    public function countries(?string $currency = null): array
    {
        $code = $currency === null ? null : $this->currency($currency);
        $countries = [];
        foreach (Data::files() as $country => $file) {
            foreach ($file['services'] as $service) {
                /** @var list<string> $currencies */
                $currencies = $service['currencies'];
                if ($code === null || in_array($code, $currencies, true)) {
                    $countries[] = $country;
                    break;
                }
            }
        }

        return $countries;
    }

    /**
     * Checks what was typed into one field of one option.
     *
     * @param  string|null  $from  the sending country, an alpha-2 or alpha-3 code, if the app knows it
     *
     * @throws InvalidArgumentException for an unknown service or sending country, or a field the service hasn't on that route
     */
    public function check(string $service, string $field, string $value, ?string $from = null): Answer
    {
        [$country, $found, $source, $from] = $this->find($service, $field, $from);
        $answer = new Answer($service, $field, $from, false, false, true, '', $source);

        $spaces = $found->kind === Kind::Phone ? '/['.substr(self::SPACES, 1, -1).self::PHONE_SEPARATORS.']+/u' : '/'.self::SPACES.'+/u';
        // Words keep one space between them; numbers and email addresses lose every space.
        $cleaned = in_array($found->kind, [Kind::Phone, Kind::Email], true)
            ? preg_replace($spaces, '', $value)
            : preg_replace($spaces, ' ', $value);
        $cleaned = $cleaned === null ? null : trim($cleaned, ' ');
        if ($cleaned === null) {
            return self::answer($answer, false, false, false, '', Reason::BadCharacters);
        }
        if ($cleaned === '') {
            return $found->required ? self::answer($answer, false, false, true, '', Reason::Empty) : self::answer($answer, true, true, true, '');
        }

        return match ($found->kind) {
            Kind::Phone => $this->phone($answer, $found, $country, $cleaned),
            Kind::Email => self::email($answer, $cleaned),
            default => self::text($answer, $found, $cleaned),
        };
    }

    /**
     * The entries whose source was last checked more than a year before the day, in the order of
     * the data files.
     *
     * @param  string|null  $today  YYYY-MM-DD; today if null
     * @return list<array{service: string, from: list<string>|null, date: string}>
     *
     * @throws InvalidArgumentException if today isn't a date
     */
    public function stale(?string $today = null): array
    {
        $today ??= date('Y-m-d');
        $day = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $today) === 1 ? DateTimeImmutable::createFromFormat('!Y-m-d', $today) : false;
        if ($day === false || $day->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException("`{$today}` isn't a date written YYYY-MM-DD.");
        }
        // A year before, with 29 February going back to the 28th.
        [$year, $month, $date] = array_map('intval', explode('-', $today));
        $cutoff = sprintf('%04d-%02d-%02d', $year - 1, $month, $month === 2 && $date === 29 ? 28 : $date);

        $stale = [];
        foreach (Data::files() as $file) {
            foreach ($file['services'] as $service) {
                /** @var list<array{from: list<string>, source: array{date: string}}> $routes */
                $routes = $service['routes'] ?? [];
                /** @var array{from: null, source: array{date: string}} $own */
                $own = ['from' => null, 'source' => $service['source']];
                foreach ([$own, ...$routes] as $entry) {
                    if ($entry['source']['date'] < $cutoff) {
                        $stale[] = ['service' => (string) $service['service'], 'from' => $entry['from'], 'date' => $entry['source']['date']];
                    }
                }
            }
        }

        return $stale;
    }

    /**
     * The kind of a field, for the validation rule's message.
     *
     * @internal
     *
     * @throws InvalidArgumentException for an unknown service or sending country, or a field the service hasn't on that route
     */
    public function kind(string $service, string $field, ?string $from = null): Kind
    {
        return $this->find($service, $field, $from)[1]->kind;
    }

    /**
     * A service's country, the field, its source, and the sending country's alpha-2 code.
     *
     * @return array{0: string, 1: Field, 2: Source, 3: ?string}
     *
     * @throws InvalidArgumentException for an unknown service or sending country, or a field the service hasn't on that route
     */
    private function find(string $service, string $field, ?string $from): array
    {
        [$country, $entry] = Data::service($service) ?? throw new InvalidArgumentException("There is no cash pickup service `{$service}`.");
        $from = $this->from($from);
        [$fields, $source] = Data::route($entry, $from);
        foreach ($fields as $candidate) {
            if ($candidate->name === $field) {
                return [$country, $candidate, $source, $from];
            }
        }

        throw new InvalidArgumentException("`{$service}` has no field `{$field}`".($from === null ? '.' : " from {$from}."));
    }

    private function currency(string $currency): string
    {
        $code = strtoupper(trim($currency));
        if ($this->countries->decimalsOf($code) === null) {
            throw new InvalidArgumentException("There is no currency with the code `{$currency}`.");
        }

        return $code;
    }

    private function from(?string $from): ?string
    {
        if ($from === null) {
            return null;
        }

        return $this->countries->find($from)->iso2 ?? throw new InvalidArgumentException("There is no country with the code `{$from}`.");
    }

    /**
     * @param  list<Warning>  $warnings
     */
    private static function answer(Answer $base, bool $valid, bool $complete, bool $canComplete, string $formatted, ?Reason $reason = null, array $warnings = []): Answer
    {
        return new Answer($base->service, $base->field, $base->from, $valid, $complete, $canComplete, $formatted, $base->source, $reason, $warnings);
    }

    /**
     * A name, an address or a city. See docs/answers.md.
     *
     * @param  Answer  $answer  the service, field and source to answer for
     */
    private static function text(Answer $answer, Field $field, string $cleaned): Answer
    {
        $allowed = $field->kind->isName()
            ? preg_match('/^[\p{L}\p{M}\p{Nd} \'’\-.,]*\z/u', $cleaned) === 1
            : preg_match('/\p{Cc}/u', $cleaned) === 0;
        if (! $allowed) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadCharacters);
        }
        $length = mb_strlen($cleaned, 'UTF-8');
        if ($field->maxLength !== null && $length > $field->maxLength) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadLength);
        }
        if ($field->minLength !== null && $length < $field->minLength) {
            return self::answer($answer, false, false, true, $cleaned);
        }
        $unusual = $field->kind->isName() && (preg_match('/\p{Nd}/u', $cleaned) === 1 || preg_match('/\p{L}/u', $cleaned) === 0);

        return self::answer($answer, true, true, true, $cleaned, null, $unusual ? [Warning::UnusualName] : []);
    }

    /**
     * A number that reaches the recipient: of the payout country, or of any country with +.
     *
     * @param  Answer  $answer  the service, field and source to answer for
     */
    private function phone(Answer $answer, Field $field, string $country, string $cleaned): Answer
    {
        if (preg_match('/^\+?[0-9]*\z/', $cleaned) !== 1) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadCharacters);
        }
        $digits = ltrim($cleaned, '+');
        if ($cleaned[0] === '+') {
            if (! $this->canBeCallingCode($digits)) {
                return self::answer($answer, false, false, false, $cleaned, Reason::InvalidNumber);
            }
            $country = $this->phone->countryOf($cleaned);
        }

        if ($country !== null && $this->phone->isValid($cleaned, $country)) {
            if ($field->mobile && ! $this->phone->isMobile($cleaned, $country)) {
                return self::answer($answer, false, false, false, $cleaned, Reason::InvalidNumber);
            }

            return self::answer($answer, true, true, true, (string) $this->phone->format($cleaned, $country, 'E164'));
        }
        if (strlen($digits) > self::MAX_PHONE_DIGITS) {
            return self::answer($answer, false, false, false, $cleaned, Reason::InvalidNumber);
        }

        return self::answer($answer, false, false, true, $cleaned);
    }

    /**
     * Whether the digits after a + start with a calling code, or could still.
     */
    private function canBeCallingCode(string $digits): bool
    {
        $this->callingCodes ??= array_values(array_unique(array_map(
            fn ($country) => ltrim($country->callingCode, '+'),
            array_values($this->countries->all()),
        )));
        foreach ($this->callingCodes as $code) {
            if (str_starts_with($digits, $code) || str_starts_with($code, $digits)) {
                return true;
            }
        }

        return false;
    }

    /**
     * An email address, read the same as Laravel Momo's: its characters, lengths and layout, and a
     * domain with a dot. See docs/answers.md.
     *
     * @param  Answer  $answer  the service, field and source to answer for
     */
    private static function email(Answer $answer, string $cleaned): Answer
    {
        $halves = explode('@', $cleaned, 2);
        $local = $halves[0];
        $domain = $halves[1] ?? null;
        if (preg_match('/^[A-Za-z0-9.!#$%&\'*+\/=?^_`{|}~-]*\z/', $local) !== 1 || preg_match('/^[A-Za-z0-9.-]*\z/', $domain ?? '') !== 1) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadCharacters);
        }
        $parts = explode('.', $domain ?? '');
        if (strlen($cleaned) > 254 || strlen($local) > 64 || max(array_map('strlen', $parts)) > 63) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadLength);
        }
        $last = array_pop($parts);
        $badLocal = str_starts_with($local, '.') || str_contains($local, '..') || ($domain !== null && ($local === '' || str_ends_with($local, '.')));
        $badParts = array_filter($parts, fn (string $part) => $part === '' || $part[0] === '-' || str_ends_with($part, '-'));
        if ($badLocal || $badParts !== [] || str_starts_with($last, '-')) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadFormat);
        }
        $done = $parts !== [] && strlen($last) > 1 && ! str_ends_with($last, '-') && ! ctype_digit($last);

        return self::answer($answer, $done, $done, true, $cleaned);
    }
}
