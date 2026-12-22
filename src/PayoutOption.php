<?php

namespace Outafrica\Cash;

use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;

/**
 * A cash pickup service that can pay out the cash. The same in PHP, Rust and Go: see docs/answers.md.
 *
 * @implements Arrayable<string, mixed>
 */
final readonly class PayoutOption implements Arrayable, JsonSerializable
{
    /**
     * @param  list<Field>  $fields
     * @param  list<string>  $partners
     */
    public function __construct(
        public string $service,
        public string $network,
        public string $serviceName,
        public string $provider,
        public string $country,
        public string $currency,
        public array $fields,
        public array $partners,
        public bool $hasRouteRules,
        public Source $source,
    ) {}

    /**
     * @return array{service: string, network: string, service_name: string, provider: string, country: string, currency: string, fields: list<array{name: string, kind: string, required: bool, label: string, min_length: ?int, max_length: ?int, mobile: bool}>, partners: list<string>, has_route_rules: bool, source: array{name: string, url: string, date: string}}
     */
    public function toArray(): array
    {
        return [
            'service' => $this->service,
            'network' => $this->network,
            'service_name' => $this->serviceName,
            'provider' => $this->provider,
            'country' => $this->country,
            'currency' => $this->currency,
            'fields' => array_map(fn (Field $field) => $field->toArray(), $this->fields),
            'partners' => $this->partners,
            'has_route_rules' => $this->hasRouteRules,
            'source' => $this->source->toArray(),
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
