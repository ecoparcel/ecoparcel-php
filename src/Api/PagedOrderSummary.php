<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** One page of a list of OrderSummary. */
final class PagedOrderSummary
{
    public function __construct(
        /** Rows that match in total, not only on this page. */
        public readonly int $count,
        /**
         * The rows of this page.
         * @var list<OrderSummary>
         */
        public readonly array $items,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            count: $wire->count ?? null,
            items: isset($wire->items) ? array_map(OrderSummary::fromWire(...), $wire->items) : null,
        );
    }
}
