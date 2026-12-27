<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Where one parcel stands. `delivery_ready` waits at a locker or parcel shop; `completed` is delivered. */
final class ParcelStatus
{
    public const DRAFT = 'draft';
    public const IN_QUEUE = 'in_queue';
    public const NEW = 'new';
    public const PREPARED = 'prepared';
    public const ACCEPTED = 'accepted';
    public const IN_TRANSIT = 'in_transit';
    public const DELIVERY_READY = 'delivery_ready';
    public const COMPLETED = 'completed';
    public const CANCELLED = 'cancelled';
    public const REFUNDED = 'refunded';
    public const PROBLEM = 'problem';
    public const REFUND_FAILED = 'refund_failed';
}
