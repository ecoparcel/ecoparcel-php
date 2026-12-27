<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** `waiting_for_courier`: the courier has not confirmed yet, so nothing is refunded yet. */
final class CancellationState
{
    public const DONE = 'done';
    public const WAITING_FOR_COURIER = 'waiting_for_courier';
}
