<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Money on the account. */
final class Balance
{
    public function __construct(
        /** Current balance; negative while an overdraft is used. */
        public readonly Money $balance,
        /** What a payment can use now: the balance plus an unused overdraft. */
        public readonly Money $spendable,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            balance: isset($wire->balance) ? Money::fromWire($wire->balance) : null,
            spendable: isset($wire->spendable) ? Money::fromWire($wire->spendable) : null,
        );
    }
}
