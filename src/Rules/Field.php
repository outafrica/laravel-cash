<?php

namespace Outafrica\Cash\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use InvalidArgumentException;
use Outafrica\Cash\Cash;

/**
 * One field of one cash pickup option, such as `new Field('ke.worldremit', 'phone')`, with the
 * sending country if the app knows it. Fails only when the check says the value isn't valid;
 * warnings never fail. Unfinished input isn't valid.
 */
class Field implements ValidationRule
{
    private readonly string $message;

    /**
     * @throws InvalidArgumentException for an unknown service or sending country, or a field the service hasn't on that route
     */
    public function __construct(
        private readonly string $service,
        private readonly string $field,
        private readonly ?string $from = null,
    ) {
        $kind = app(Cash::class)->kind($service, $field, $from);
        $this->message = 'cash::validation.'.$kind->value;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! app(Cash::class)->check($this->service, $this->field, $value, $this->from)->valid) {
            $fail($this->message)->translate();
        }
    }
}
