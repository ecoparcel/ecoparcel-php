<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** An extra charge for a parcel heavier than declared. */
final class Surcharge
{
    public function __construct(
        /** Order id. */
        public readonly string $order_id,
        /** Weight that was measured, in kilograms. */
        public readonly float|null $audited_weight,
        /** Weight in the order, in kilograms. */
        public readonly float|null $declared_weight,
        /** The surcharge with VAT. */
        public readonly Money|null $total,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            order_id: $wire->order_id ?? null,
            audited_weight: $wire->audited_weight ?? null,
            declared_weight: $wire->declared_weight ?? null,
            total: isset($wire->total) ? Money::fromWire($wire->total) : null,
        );
    }
}
