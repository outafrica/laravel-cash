<?php

namespace Outafrica\Cash\Tests;

use Outafrica\Cash\Answer;
use Outafrica\Cash\Cash;
use Outafrica\Cash\Field;
use Outafrica\Cash\Kind;
use Outafrica\Cash\PayoutOption;
use Outafrica\Cash\Reason;
use Outafrica\Cash\Source;
use Outafrica\Cash\Warning;
use PHPUnit\Framework\Attributes\Test;

/**
 * e2e/codes.json, which Rust and Go must match too.
 */
class SharedCodesTest extends TestCase
{
    /** @var array<string, list<string>> */
    private array $codes;

    protected function setUp(): void
    {
        parent::setUp();
        $this->codes = json_decode((string) file_get_contents(__DIR__.'/../e2e/codes.json'), true);
    }

    #[Test]
    public function it_knows_exactly_the_shared_codes(): void
    {
        $this->assertSame($this->codes['kinds'], array_column(Kind::cases(), 'value'));
        $this->assertSame($this->codes['reasons'], array_column(Reason::cases(), 'value'));
        $this->assertSame($this->codes['warnings'], array_column(Warning::cases(), 'value'));
    }

    #[Test]
    public function an_option_has_exactly_the_shared_fields(): void
    {
        $option = new PayoutOption(
            service: 'ke.xoom',
            network: 'xoom',
            serviceName: 'Xoom',
            provider: 'PayPal',
            country: 'KE',
            currency: 'KES',
            fields: [new Field('phone', Kind::Phone, true, 'Phone number', mobile: true)],
            partners: ['Kenya Commercial Bank'],
            hasRouteRules: false,
            source: new Source('A page', 'https://example.com', '2026-12-22'),
        );

        $array = $option->toArray();

        $this->assertSame($this->codes['option'], array_keys($array));
        $this->assertSame($this->codes['field'], array_keys($array['fields'][0]));
        $this->assertSame($this->codes['source'], array_keys($array['source']));
        $this->assertSame('phone', $array['fields'][0]['kind']);
        $this->assertTrue($array['fields'][0]['mobile']);
        $this->assertSame($array, json_decode((string) json_encode($option), true));
    }

    #[Test]
    public function an_answer_has_exactly_the_shared_fields(): void
    {
        $answer = new Answer(
            service: 'ke.xoom',
            field: 'name',
            from: 'US',
            valid: true,
            complete: true,
            canComplete: true,
            formatted: 'Kamau 2',
            source: new Source('A page', 'https://example.com', '2026-12-22'),
            warnings: [Warning::UnusualName],
        );

        $array = $answer->toArray();

        $this->assertSame($this->codes['answer'], array_keys($array));
        $this->assertSame($this->codes['source'], array_keys($array['source']));
        $this->assertSame(['unusual_name'], $array['warnings']);
        $this->assertNull($array['reason']);
        $this->assertSame($array, json_decode((string) json_encode($answer), true));
    }

    #[Test]
    public function a_stale_entry_has_exactly_the_shared_fields(): void
    {
        $this->assertSame($this->codes['stale'], array_keys((new Cash)->stale('2030-01-01')[0]));
    }
}
