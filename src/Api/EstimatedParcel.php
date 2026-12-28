<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** A parcel your products travel in. Send its size, weight, `description` and `value` as one entry of `parcels` in a price or an order, with the same `currency`. */
final class EstimatedParcel
{
    public function __construct(
        /** Height in centimetres. */
        public readonly float $height,
        /** Length in centimetres. */
        public readonly float $length,
        /** Weight of all its products in kilograms. */
        public readonly float $weight,
        /** Width in centimetres. */
        public readonly float $width,
        /** What is inside, from the names of the products. */
        public readonly string|null $description,
        /** Name of that package. */
        public readonly string|null $name,
        /** Id of the package of My Packages it is in. Empty for a size of its own. */
        public readonly string|null $package,
        /** Value of all its products, in the `currency` of the call. Without one it is EUR. When no product has a value above 0 it is the one of your default package, or empty: the order then fills it in. */
        public readonly string|null $value,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            height: $wire->height ?? null,
            length: $wire->length ?? null,
            weight: $wire->weight ?? null,
            width: $wire->width ?? null,
            description: $wire->description ?? null,
            name: $wire->name ?? null,
            package: $wire->package ?? null,
            value: $wire->value ?? null,
        );
    }
}
