<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** How we would pack your products. */
final class EstimatedParcels
{
    public function __construct(
        /**
         * Every parcel of the shipment.
         * @var list<EstimatedParcel>
         */
        public readonly array $parcels,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            parcels: isset($wire->parcels) ? array_map(EstimatedParcel::fromWire(...), $wire->parcels) : null,
        );
    }
}
