<?php

namespace Outafrica\Cash\Tests;

use InvalidArgumentException;
use Outafrica\Cash\Cash;
use Outafrica\Cash\PayoutOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * The cases in e2e/, which Go and Rust answer too.
 */
class SharedCasesTest extends TestCase
{
    /**
     * @return array<string, array{array<string, mixed>}>
     */
    private static function cases(string $file): array
    {
        /** @var list<array<string, mixed>> $cases */
        $cases = json_decode((string) file_get_contents(__DIR__."/../e2e/{$file}.json"), true);
        $named = [];
        foreach ($cases as $i => $case) {
            $named[sprintf('%s %d: %s', $file, $i, json_encode(array_diff_key($case, ['why' => 0, 'options' => 0, 'source' => 0])))] = [$case];
        }

        return $named;
    }

    public static function optionsCases(): array
    {
        return self::cases('options');
    }

    public static function countriesCases(): array
    {
        return self::cases('countries');
    }

    public static function staleCases(): array
    {
        return self::cases('stale');
    }

    public static function checksCases(): array
    {
        return self::cases('checks');
    }

    /** @param array<string, mixed> $case */
    #[Test]
    #[DataProvider('optionsCases')]
    public function options_list_the_shared_cases(array $case): void
    {
        if ($case['error'] ?? false) {
            $this->expectException(InvalidArgumentException::class);
        }
        $options = (new Cash)->options($case['country'], $case['currency'], $case['from'] ?? null);

        if (array_key_exists('options', $case)) {
            $got = json_decode((string) json_encode($options), true);
            // A null in the case's list stands for an option it doesn't spell out.
            foreach ($case['options'] as $i => $option) {
                if ($option === null) {
                    $got[$i] = null;
                }
            }
            $this->assertSame($case['options'], $got);
        } else {
            $this->assertSame($case['services'], array_map(fn (PayoutOption $option) => $option->service, $options));
        }
    }

    /** @param array<string, mixed> $case */
    #[Test]
    #[DataProvider('countriesCases')]
    public function countries_list_the_shared_cases(array $case): void
    {
        if ($case['error'] ?? false) {
            $this->expectException(InvalidArgumentException::class);
        }
        $countries = (new Cash)->countries($case['currency'] ?? null);
        $this->assertSame($case['countries'], $countries);
    }

    /** @param array<string, mixed> $case */
    #[Test]
    #[DataProvider('staleCases')]
    public function stale_lists_the_shared_cases(array $case): void
    {
        if ($case['error'] ?? false) {
            $this->expectException(InvalidArgumentException::class);
        }
        $stale = (new Cash)->stale($case['today']);
        $this->assertSame($case['stale'], $stale);
    }

    /** @param array<string, mixed> $case */
    #[Test]
    #[DataProvider('checksCases')]
    public function checks_answer_the_shared_cases(array $case): void
    {
        if ($case['error'] ?? false) {
            $this->expectException(InvalidArgumentException::class);
        }
        $answer = (new Cash)->check($case['service'], $case['field'], $case['value'], $case['from'] ?? null)->toArray();

        $want = array_diff_key($case, ['value' => 0, 'why' => 0, 'answer_from' => 0])
            + ['from' => null, 'reason' => null, 'warnings' => []];
        if (array_key_exists('answer_from', $case)) {
            $want['from'] = $case['answer_from'];
        }
        $got = array_intersect_key($answer, $want);
        ksort($want);
        ksort($got);
        $this->assertSame($want, $got);
    }
}
