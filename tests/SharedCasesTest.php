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
        $want = json_decode((string) file_get_contents(__DIR__.'/../e2e/countries.json'), true);

        $this->assertSame($want, (new Cash)->countries());
    }
}
