<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Money for an order was paid back. */
final class OrderRefundedEvent
{
    public function __construct(
        /** The refund. */
        public readonly Refund $data,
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
            data: isset($wire->data) ? Refund::fromWire($wire->data) : null,
            timestamp: $wire->timestamp ?? null,
            type: $wire->type ?? null,
        );
    }
}
