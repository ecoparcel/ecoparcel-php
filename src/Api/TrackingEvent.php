<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** One scan or status change. */
final class TrackingEvent
{
    public function __construct(
        /** Ecoparcel event code, the same for every service. */
        public readonly string $code,
        /** The event in words. */
        public readonly string $description,
        /** When it happened. */
        public readonly string $occurred_at,
        /**
         * Parcel status after this event.
         * @var ParcelStatus::*
         */
        public readonly string $status,
        /** City, when known. */
        public readonly string|null $city,
        /** A note on the event. Only for your own orders. */
        public readonly string|null $comment,
        /** Where it happened. */
        public readonly string|null $country,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            code: $wire->code ?? null,
            description: $wire->description ?? null,
            occurred_at: $wire->occurred_at ?? null,
            status: $wire->status ?? null,
            city: $wire->city ?? null,
            comment: $wire->comment ?? null,
            country: $wire->country ?? null,
        );
    }
}
