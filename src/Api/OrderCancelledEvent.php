<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** An order was cancelled. */
final class OrderCancelledEvent
{
    public function __construct(
        /** The order after the change. */
        public readonly Order $data,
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
            data: isset($wire->data) ? Order::fromWire($wire->data) : null,
            timestamp: $wire->timestamp ?? null,
            type: $wire->type ?? null,
        );
    }
}
