<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** The locker or parcel shop of an order. */
final class OrderPoint
{
    public function __construct(
        /** The whole address in one line. */
        public readonly string $address,
        /** Its id. */
        public readonly string $id,
        /** Its name. */
        public readonly string $name,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            address: $wire->address ?? null,
            id: $wire->id ?? null,
            name: $wire->name ?? null,
        );
    }
}
