<?php

namespace Outafrica\Cash;

/**
 * What a field holds.
 */
enum Kind: string
{
    case FullName = 'full_name';
    case FirstName = 'first_name';
    case MiddleName = 'middle_name';
    case LastName = 'last_name';
    case Phone = 'phone';
    case Email = 'email';
    case Address = 'address';
    case City = 'city';

    /**
     * Whether the field holds a name, or a part of one.
     */
    public function isName(): bool
    {
        return in_array($this, [self::FullName, self::FirstName, self::MiddleName, self::LastName], true);
    }
}
