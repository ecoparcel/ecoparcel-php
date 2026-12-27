<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** 402: the balance is too low or the payment was refused. Nothing was charged. */
final class PaymentException extends ApiException
{
}
