<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** What cancelling costs now. */
final class CancelTerms
{
    public function __construct(
        /** What cancelling costs. */
        public readonly Money $fee,
        /** What you get back. */
        public readonly Money $refund,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            fee: isset($wire->fee) ? Money::fromWire($wire->fee) : null,
            refund: isset($wire->refund) ? Money::fromWire($wire->refund) : null,
        );
    }
}
