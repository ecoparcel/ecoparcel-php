<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** One parcel of an order. */
final class OrderParcel
{
    public function __construct(
        /** What is inside. */
        public readonly string $description,
        /** Height in centimetres. */
        public readonly float $height,
        /** Parcel id. It can be tracked too. */
        public readonly string $id,
        /** Length in centimetres. */
        public readonly float $length,
        /**
         * Where the parcel stands.
         * @var ParcelStatus::*
         */
        public readonly string $status,
        /** Value of the contents. */
        public readonly Money $value,
        /** Weight in kilograms. */
        public readonly float $weight,
        /** Width in centimetres. */
        public readonly float $width,
        /** Code that opens the locker for the sender. */
        public readonly string|null $dropoff_code,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            description: $wire->description ?? null,
            height: $wire->height ?? null,
            id: $wire->id ?? null,
            length: $wire->length ?? null,
            status: $wire->status ?? null,
            value: isset($wire->value) ? Money::fromWire($wire->value) : null,
            weight: $wire->weight ?? null,
            width: $wire->width ?? null,
            dropoff_code: $wire->dropoff_code ?? null,
        );
    }
}
