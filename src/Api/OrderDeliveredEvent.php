<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Every parcel of the order was delivered. */
final class OrderDeliveredEvent
{
    public function __construct(
        /** The tracking after the change. */
        public readonly Tracking $data,
        /** When it happened. */
        public readonly string $timestamp,
        /** Event type. */
        public readonly string $type,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            data: isset($wire->data) ? Tracking::fromWire($wire->data) : null,
            timestamp: $wire->timestamp ?? null,
            type: $wire->type ?? null,
        );
    }
}
