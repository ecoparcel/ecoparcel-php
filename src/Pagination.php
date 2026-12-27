<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk;

/** Reads every row of a list. */
final class Pagination
{
    private const PAGE_SIZE = 100;

    /**
     * Yield every row, reading pages as needed:
     * Pagination::all(fn (int $limit, int $offset) => $client->listOrders(is_paid: true, limit: $limit, offset: $offset)).
     *
     * @param callable(int, int): object $readPage Gets limit and offset, returns a page with items and count.
     */
    public static function all(callable $readPage): \Generator
    {
        $offset = 0;
        do {
            $page = $readPage(self::PAGE_SIZE, $offset);
            foreach ($page->items as $row) {
                yield $row;
            }
            $offset += count($page->items);
        } while ($page->items !== [] && $offset < $page->count);
    }
}
