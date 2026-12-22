<?php

namespace Outafrica\Cash;

use Illuminate\Support\ServiceProvider;

class CashServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Cash::class);
    }
}
