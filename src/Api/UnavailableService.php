<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** A service this shipment cannot be sent with. */
final class UnavailableService
{
    public function __construct(
        /** Why, in words. */
        public readonly string $message,
        /**
         * Why, as a code.
         * @var UnavailableReason::*
         */
        public readonly string $reason,
        /**
         * The service; empty means all of them.
         * @var TransportationType::*|null
         */
        public readonly string|null $transportation_type,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            message: $wire->message ?? null,
            reason: $wire->reason ?? null,
            transportation_type: $wire->transportation_type ?? null,
        );
    }
}
