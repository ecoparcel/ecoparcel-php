<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** The prices of this moment. No order is made. */
final class Quote
{
    public function __construct(
        /** True when the order will need `customs`. */
        public readonly bool $customs_required,
        /**
         * Cheapest first.
         * @var list<QuotedService>
         */
        public readonly array $services,
        /**
         * What this shipment cannot be sent with, and why.
         * @var list<UnavailableService>
         */
        public readonly array $unavailable,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            customs_required: $wire->customs_required ?? null,
            services: isset($wire->services) ? array_map(QuotedService::fromWire(...), $wire->services) : null,
            unavailable: isset($wire->unavailable) ? array_map(UnavailableService::fromWire(...), $wire->unavailable) : null,
        );
    }
}
