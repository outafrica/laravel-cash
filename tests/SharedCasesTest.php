<?php

namespace Outafrica\Cash\Tests;

use Outafrica\Cash\Cash;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/** The shared cases in e2e/, which Go and Rust answer too. */
class SharedCasesTest extends TestCase
{
    #[Test]
    public function countries_match_the_shared_case(): void
    {
        /** @var list<array{countries: list<string>, currency?: string}> $cases */
        $cases = json_decode((string) file_get_contents(__DIR__.'/../e2e/countries.json'), true);

        foreach ($cases as $case) {
            $this->assertArrayNotHasKey('currency', $case, 'currencies come with the data');
            $this->assertSame($case['countries'], (new Cash)->countries());
        }
    }
}
