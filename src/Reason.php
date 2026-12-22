<?php

namespace Outafrica\Cash;

/**
 * Why a value isn't valid, or can't become valid.
 */
enum Reason: string
{
    case Empty = 'empty';
    case BadCharacters = 'bad_characters';
    case BadLength = 'bad_length';
    case BadFormat = 'bad_format';
    case InvalidNumber = 'invalid_number';
}
