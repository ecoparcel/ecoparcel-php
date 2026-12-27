<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** 401: the key is missing, wrong, expired or revoked. */
final class AuthenticationException extends ApiException
{
}
