<?php

namespace Outafrica\Cash\Tests;

use Outafrica\Cash\Cash;
use Outafrica\Cash\Facades\Cash as CashFacade;
use PHPUnit\Framework\Attributes\Test;

class LaravelTest extends TestCase
{
    #[Test]
    public function the_facade_and_the_container_give_the_same_answer(): void
    {
        $this->assertSame($this->app->make(Cash::class)->countries(), CashFacade::countries());
    }
}
