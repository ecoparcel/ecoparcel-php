<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** The addresses that match, best match first. */
final class FoundAddresses
{
    public function __construct(
        /**
         * Best match first. Empty when nothing matches.
         * @var list<FoundAddress>
         */
        public readonly array $items,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            items: isset($wire->items) ? array_map(FoundAddress::fromWire(...), $wire->items) : null,
        );
    }
}
