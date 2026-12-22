<?php

namespace Outafrica\Cash;

use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;

/**
 * What a check says about a value. The same in PHP, Rust and Go: see docs/answers.md.
 *
 * @implements Arrayable<string, mixed>
 */
final readonly class Answer implements Arrayable, JsonSerializable
{
    /**
     * @param  list<Warning>  $warnings
     */
    public function __construct(
        public string $service,
        public string $field,
        public ?string $from,
        public bool $valid,
        public bool $complete,
        public bool $canComplete,
        public string $formatted,
        public Source $source,
        public ?Reason $reason = null,
        public array $warnings = [],
    ) {}

    /**
     * @return array{service: string, field: string, from: ?string, valid: bool, complete: bool, can_complete: bool, formatted: string, source: array{name: string, url: string, date: string}, reason: ?string, warnings: list<string>}
     */
    public function toArray(): array
    {
        return [
            'service' => $this->service,
            'field' => $this->field,
            'from' => $this->from,
            'valid' => $this->valid,
            'complete' => $this->complete,
            'can_complete' => $this->canComplete,
            'formatted' => $this->formatted,
            'source' => $this->source->toArray(),
            'reason' => $this->reason?->value,
            'warnings' => array_map(fn (Warning $warning) => $warning->value, $this->warnings),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
