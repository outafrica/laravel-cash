<?php

namespace Outafrica\Cash;

use RuntimeException;

/**
 * The country files in data/, read once. Go and Rust read copies of the same files.
 *
 * @internal
 */
final class Data
{
    /** @var array<string, array{country: string, services: list<array<string, mixed>>}>|null keyed by alpha-2 code, in order */
    private static ?array $files = null;

    /**
     * Every country's file, keyed by its alpha-2 code, in alphabetical order.
     *
     * @return array<string, array{country: string, services: list<array<string, mixed>>}>
     */
    public static function files(): array
    {
        if (self::$files === null) {
            $files = [];
            foreach (glob(__DIR__.'/../data/*.json') ?: [] as $path) {
                $data = json_decode((string) file_get_contents($path), true);
                if (! is_array($data) || ! is_string($data['country'] ?? null) || ! is_array($data['services'] ?? null)) {
                    throw new RuntimeException("Laravel Cash's data file {$path} can't be read.");
                }
                /** @var array{country: string, services: list<array<string, mixed>>} $data */
                $files[$data['country']] = $data;
            }
            ksort($files);
            self::$files = $files;
        }

        return self::$files;
    }
}
