<?php

namespace Outafrica\Cash\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Outafrica\Cash\CashServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [CashServiceProvider::class];
    }
}
