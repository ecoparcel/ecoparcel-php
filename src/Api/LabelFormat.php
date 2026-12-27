<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** File type of a label. `qr` is the code that is scanned when you drop off without a printer. */
final class LabelFormat
{
    public const PDF = 'pdf';
    public const ZPL = 'zpl';
    public const QR = 'qr';
}
