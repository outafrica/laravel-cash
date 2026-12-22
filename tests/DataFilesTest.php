<?php

namespace Outafrica\Cash\Tests;

use Outafrica\CountryUtils\Countries;
use PHPUnit\Framework\Attributes\Test;

/**
 * The checks of docs/data-file.md, on every file in data/. Go and Rust make the same checks on
 * their copies.
 */
class DataFilesTest extends TestCase
{
    private const SERVICE_KEYS = ['service', 'network', 'name', 'provider', 'currencies', 'partners', 'fields', 'source'];

    private const ROUTE_KEYS = ['from', 'fields', 'source'];

    private const FIELD_KEYS = ['name', 'kind', 'required', 'label', 'min_length', 'max_length', 'mobile'];

    /** @var array<string, list<string>> */
    private array $codes;

    private Countries $countries;

    protected function setUp(): void
    {
        parent::setUp();
        $this->codes = json_decode((string) file_get_contents(__DIR__.'/../e2e/codes.json'), true);
        $this->countries = new Countries;
    }

    #[Test]
    public function every_data_file_is_well_formed_and_sourced(): void
    {
        $files = glob(__DIR__.'/../data/*.json') ?: [];
        $this->assertNotEmpty($files);
        $services = [];

        foreach ($files as $path) {
            $data = json_decode((string) file_get_contents($path), true);
            $this->assertIsArray($data, basename($path));
            $this->assertSame([], $this->problems($data, basename($path), $services), basename($path));
        }
    }

    #[Test]
    public function a_broken_file_gives_the_shared_problems(): void
    {
        $data = json_decode((string) file_get_contents(__DIR__.'/../e2e/bad-data/ke.json'), true);
        $want = json_decode((string) file_get_contents(__DIR__.'/../e2e/bad-data/problems.json'), true);
        $services = [];

        $this->assertSame($want, $this->problems($data, 'ke.json', $services));
    }

    /**
     * What's wrong with a data file, as one line per problem.
     *
     * @param  array<mixed>  $data
     * @param  array<string, true>  $services  service codes seen in earlier files
     * @return list<string>
     */
    private function problems(array $data, string $file, array &$services): array
    {
        $problems = [];
        $country = is_string($data['country'] ?? null) ? $data['country'] : '';

        if (array_keys($data) !== ['country', 'services']) {
            $problems[] = 'keys '.implode(', ', array_keys($data)).', want country, services';
        }
        if ($this->countries->find($country)?->iso2 !== $country) {
            $problems[] = "unknown country {$country}";
        }
        if ($file !== strtolower($country).'.json') {
            $problems[] = "the file for {$country} is {$file}";
        }

        foreach ((array) ($data['services'] ?? []) as $service) {
            $service = (array) $service;
            $code = (string) ($service['service'] ?? '');
            $network = is_string($service['network'] ?? null) ? $service['network'] : '';
            $keys = array_keys($service);
            if ($keys !== self::SERVICE_KEYS && $keys !== [...self::SERVICE_KEYS, 'routes']) {
                $problems[] = "{$code}: keys ".implode(', ', $keys);
            }
            if (preg_match('/^[a-z0-9_]+$/', $network) !== 1) {
                $problems[] = "{$code}: a network is small letters, digits and _";
            }
            if ($code !== strtolower($country).'.'.$network) {
                $problems[] = "{$code}: a service code is the country, a dot and the network";
            }
            if (isset($services[$code])) {
                $problems[] = "{$code}: repeated";
            }
            $services[$code] = true;
            foreach (['name', 'provider'] as $key) {
                if (! is_string($service[$key] ?? null) || $service[$key] === '') {
                    $problems[] = "{$code}: no {$key}";
                }
            }
            if (($service['currencies'] ?? []) === []) {
                $problems[] = "{$code}: no currency";
            }
            foreach ((array) ($service['currencies'] ?? []) as $currency) {
                if (! is_string($currency) || $currency !== strtoupper($currency) || $this->countries->decimalsOf($currency) === null) {
                    $problems[] = "{$code}: unknown currency ".(is_string($currency) ? $currency : json_encode($currency));
                }
            }
            if (! is_array($service['partners'] ?? null)) {
                $problems[] = "{$code}: partners is a list";
            }
            foreach ((array) ($service['partners'] ?? []) as $partner) {
                if (! is_string($partner) || $partner === '') {
                    $problems[] = "{$code}: a partner isn't a name";
                }
            }
            array_push($problems, ...$this->entryProblems($code, $service));

            $seen = [];
            foreach ((array) ($service['routes'] ?? []) as $route) {
                $route = (array) $route;
                $from = array_map('strval', (array) ($route['from'] ?? []));
                $at = "{$code} from ".implode(',', $from);
                if (array_keys($route) !== self::ROUTE_KEYS) {
                    $problems[] = "{$at}: keys ".implode(', ', array_keys($route));
                }
                if ($from === []) {
                    $problems[] = "{$at}: no sending country";
                }
                foreach ($from as $sender) {
                    if ($this->countries->find($sender)?->iso2 !== $sender) {
                        $problems[] = "{$at}: unknown sending country {$sender}";
                    }
                    if (isset($seen[$sender])) {
                        $problems[] = "{$at}: {$sender} is in two routes";
                    }
                    $seen[$sender] = true;
                }
                array_push($problems, ...$this->entryProblems($at, $route));
            }
        }

        return $problems;
    }

    /**
     * The fields and source of a service, or of one of its routes.
     *
     * @param  array<mixed>  $entry
     * @return list<string>
     */
    private function entryProblems(string $at, array $entry): array
    {
        $problems = [];
        $fields = (array) ($entry['fields'] ?? []);
        if ($fields === []) {
            $problems[] = "{$at}: no field";
        }
        $names = [];
        $required = [];
        foreach ($fields as $field) {
            $field = (array) $field;
            $name = (string) ($field['name'] ?? '');
            if (isset($names[$name])) {
                $problems[] = "{$at}: field {$name} twice";
            }
            $names[$name] = true;
            if (($field['required'] ?? false) === true) {
                $required[] = $field['kind'] ?? null;
            }
            array_push($problems, ...$this->fieldProblems("{$at} {$name}", $field));
        }
        if (! in_array('full_name', $required, true) && ! (in_array('first_name', $required, true) && in_array('last_name', $required, true))) {
            $problems[] = "{$at}: no required name";
        }

        $source = (array) ($entry['source'] ?? []);
        if (array_keys($source) !== ['name', 'url', 'date']) {
            $problems[] = "{$at}: source keys ".implode(', ', array_keys($source)).', want name, url, date';
        }
        if (! is_string($source['name'] ?? null) || $source['name'] === '') {
            $problems[] = "{$at}: source has no name";
        }
        if (! is_string($source['url'] ?? null) || ! str_starts_with($source['url'], 'https://')) {
            $problems[] = "{$at}: source url must be https";
        }
        $date = is_string($source['date'] ?? null) ? $source['date'] : '';
        $day = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($day === false || $day->format('Y-m-d') !== $date || $date > date('Y-m-d')) {
            $problems[] = "{$at}: source date \"{$date}\" is not a real day in the past";
        }

        return $problems;
    }

    /**
     * @param  array<mixed>  $field
     * @return list<string>
     */
    private function fieldProblems(string $at, array $field): array
    {
        $problems = [];
        $keys = array_keys($field);
        if (array_slice($keys, 0, 4) !== ['name', 'kind', 'required', 'label'] || array_diff($keys, self::FIELD_KEYS) !== []) {
            $problems[] = "{$at}: keys ".implode(', ', $keys);
        }
        if (! is_string($field['name'] ?? null) || preg_match('/^[a-z][a-z0-9_]*$/', $field['name']) !== 1) {
            $problems[] = "{$at}: a field name is small letters, digits and _";
        }
        $kind = $field['kind'] ?? null;
        if (! in_array($kind, $this->codes['kinds'], true)) {
            $problems[] = "{$at}: unknown kind";
        }
        if (! is_bool($field['required'] ?? null)) {
            $problems[] = "{$at}: required is true or false";
        }
        if (! is_string($field['label'] ?? null) || $field['label'] === '') {
            $problems[] = "{$at}: no label";
        }
        if (in_array($kind, ['phone', 'email'], true) && array_intersect($keys, ['min_length', 'max_length']) !== []) {
            $problems[] = "{$at}: a {$kind} field has no lengths";
        }
        if (array_key_exists('mobile', $field) && ($kind !== 'phone' || $field['mobile'] !== true)) {
            $problems[] = "{$at}: mobile is given, as true, only for a phone field";
        }
        foreach (['min_length', 'max_length'] as $key) {
            if (array_key_exists($key, $field) && (! is_int($field[$key]) || $field[$key] < 1)) {
                $problems[] = "{$at}: {$key} is a whole number from 1";
            }
        }
        if (is_int($field['min_length'] ?? null) && is_int($field['max_length'] ?? null) && $field['min_length'] > $field['max_length']) {
            $problems[] = "{$at}: min_length is over max_length";
        }

        return $problems;
    }
}
