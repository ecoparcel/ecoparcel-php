<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** What came of a cancellation. */
final class Cancellation
{
    public function __construct(
        /**
         * `waiting_for_courier`: send the same call later to get the refund.
         * @var CancellationState::*
         */
        public readonly string $cancellation,
        /** What was kept back. */
        public readonly Money $fee,
        /** Order id. */
        public readonly string $id,
        /** What you got back. Empty while nothing was refunded. */
        public readonly Money|null $refund,
        /**
         * Where the money went. A card refund that is not possible stays on the balance.
         * @var RefundTo::*|null
         */
        public readonly string|null $refunded_to,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            cancellation: $wire->cancellation ?? null,
            fee: isset($wire->fee) ? Money::fromWire($wire->fee) : null,
            id: $wire->id ?? null,
            refund: isset($wire->refund) ? Money::fromWire($wire->refund) : null,
            refunded_to: $wire->refunded_to ?? null,
        );
    }
}
