<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Where an order stands. `draft` is not paid yet, `in_queue` is paid and being booked, `new` is booked. */
final class OrderStatus
{
    public const DRAFT = 'draft';
    public const IN_QUEUE = 'in_queue';
    public const NEW = 'new';
    public const IN_TRANSIT = 'in_transit';
    public const PARTIALLY_COMPLETED = 'partially_completed';
    public const COMPLETED = 'completed';
    public const REJECTED = 'rejected';
    public const CANCELLED = 'cancelled';
    public const REFUNDED = 'refunded';
}
