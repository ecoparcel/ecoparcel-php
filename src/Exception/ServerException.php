<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** 5xx: something failed on our side. Read the resource before you repeat a write without a key. */
final class ServerException extends ApiException
{
}
