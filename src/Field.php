<?php

namespace Outafrica\Cash;

/**
 * One thing the user types about the recipient. See docs/answers.md.
 */
final readonly class Field
{
    public function __construct(
        public string $name,
        public Kind $kind,
        public bool $required,
        public string $label,
        public ?int $minLength = null,
        public ?int $maxLength = null,
        public bool $mobile = false,
    ) {}

    /**
     * @return array{name: string, kind: string, required: bool, label: string, min_length: ?int, max_length: ?int, mobile: bool}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'kind' => $this->kind->value,
            'required' => $this->required,
            'label' => $this->label,
            'min_length' => $this->minLength,
            'max_length' => $this->maxLength,
            'mobile' => $this->mobile,
        ];
    }
}
