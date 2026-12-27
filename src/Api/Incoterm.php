<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Who pays import taxes and duties: `dap` the consignee on delivery, `ddp` the shipper with the order. */
final class Incoterm
{
    public const DAP = 'dap';
    public const DDP = 'ddp';
}
