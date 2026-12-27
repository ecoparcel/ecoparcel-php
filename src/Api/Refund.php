<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Money of one parcel that was paid back. */
final class Refund
{
    public function __construct(
        /** Order id. */
        public readonly string $order_id,
        /** The refunded parcel. */
        public readonly string $parcel_id,
        /** What was paid back, before the fee. */
        public readonly Money $refund,
        /** The cancellation fee, taken from the balance. Empty when there was none. */
        public readonly Money|null $fee,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            order_id: $wire->order_id ?? null,
            parcel_id: $wire->parcel_id ?? null,
            refund: isset($wire->refund) ? Money::fromWire($wire->refund) : null,
            fee: isset($wire->fee) ? Money::fromWire($wire->fee) : null,
        );
    }
}
