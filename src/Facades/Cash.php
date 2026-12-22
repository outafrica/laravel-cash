<?php

namespace Outafrica\Cash\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static list<string> countries()
 *
 * @see \Outafrica\Cash\Cash
 */
class Cash extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Outafrica\Cash\Cash::class;
    }
}
