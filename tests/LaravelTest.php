<?php

namespace Outafrica\Cash\Tests;

use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use Outafrica\Cash\Facades\Cash;
use Outafrica\Cash\Rules\Field;
use PHPUnit\Framework\Attributes\Test;

class LaravelTest extends TestCase
{
    #[Test]
    public function the_facade_answers(): void
    {
        $this->assertSame(['ke.western_union', 'ke.remitly', 'ke.worldremit', 'ke.xoom'], array_map(fn ($option) => $option->service, Cash::options('KE', 'KES')));
        $this->assertSame(['KE'], Cash::countries('KES'));
        $this->assertTrue(Cash::check('ke.xoom', 'phone', '0712 345678')->valid);
    }

    #[Test]
    public function the_rule_fails_only_when_not_valid(): void
    {
        $rules = ['name' => 'cash:ke.xoom,name', 'phone' => 'cash:ke.worldremit,phone,GB'];

        $this->assertTrue(Validator::make(['name' => 'Kamau 2', 'phone' => '0712 345678'], $rules)->passes(), 'a warning never fails');

        $validator = Validator::make(['name' => 'Kamau@', 'phone' => '020 2222222'], $rules);
        $this->assertFalse($validator->passes());
        $this->assertSame([
            'name' => ['The name must be a valid name.'],
            'phone' => ['The phone must be a valid phone number.'],
        ], $validator->errors()->toArray());

        $this->assertFalse(Validator::make(['phone' => '0712'], ['phone' => 'cash:ke.xoom,phone'])->passes(), 'unfinished');
        $this->assertFalse(Validator::make(['phone' => ['0712345678']], ['phone' => 'cash:ke.xoom,phone'])->passes(), 'not text');
    }

    #[Test]
    public function the_rule_object_works_the_same(): void
    {
        $rule = ['email' => [new Field('ke.worldremit', 'email', 'US')]];

        $this->assertTrue(Validator::make(['email' => 'wanjiru@example.com'], $rule)->passes());
        $validator = Validator::make(['email' => 'wanjiru@@example.com'], $rule);
        $this->assertFalse($validator->passes());
        $this->assertSame(['email' => ['The email must be a valid email address.']], $validator->errors()->toArray());
    }

    #[Test]
    public function a_rule_for_a_field_that_doesnt_exist_is_a_mistake(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Field('ke.worldremit', 'name');
    }

    #[Test]
    public function a_string_rule_without_a_field_is_a_mistake(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Validator::make(['x' => '1'], ['x' => 'cash:ke.xoom'])->passes();
    }

    #[Test]
    public function the_report_lists_stale_entries_and_never_fails(): void
    {
        $this->artisan('cash:report', ['--today' => '2026-12-22'])
            ->expectsOutputToContain('Every entry was checked against its source within the last year.')
            ->assertSuccessful();
        $stale = count(Cash::stale('2028-01-01'));
        $this->artisan('cash:report', ['--today' => '2028-01-01'])
            ->expectsOutputToContain("{$stale} entries were last checked over a year ago.")
            ->assertSuccessful();
    }
}
