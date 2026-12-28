<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** A package of My Packages. */
final class Package
{
    public function __construct(
        /** Height in centimetres. */
        public readonly float $height,
        /** Package id. */
        public readonly string $id,
        /** True for the default package. */
        public readonly bool $is_default,
        /** Length in centimetres. */
        public readonly float $length,
        /** Its name. */
        public readonly string $name,
        /** Percent of the volume kept for packing material. */
        public readonly int $packing_share,
        /** Value in EUR, used when a call names none. */
        public readonly string $value,
        /** Weight in kilograms, used when a call names none. */
        public readonly float $weight,
        /** Width in centimetres. */
        public readonly float $width,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            height: $wire->height ?? null,
            id: $wire->id ?? null,
            is_default: $wire->is_default ?? null,
            length: $wire->length ?? null,
            name: $wire->name ?? null,
            packing_share: $wire->packing_share ?? null,
            value: $wire->value ?? null,
            weight: $wire->weight ?? null,
            width: $wire->width ?? null,
        );
    }
}
