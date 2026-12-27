<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Where refunded money goes: the Ecoparcel balance, or the card that paid. */
final class RefundTo
{
    public const BALANCE = 'balance';
    public const CARD = 'card';
}
