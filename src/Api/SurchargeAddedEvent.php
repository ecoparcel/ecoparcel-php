<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** A weight surcharge was added to an order. */
final class SurchargeAddedEvent
{
    public function __construct(
        /** The surcharge. */
        public readonly Surcharge $data,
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
            data: isset($wire->data) ? Surcharge::fromWire($wire->data) : null,
            timestamp: $wire->timestamp ?? null,
            type: $wire->type ?? null,
        );
    }
}
