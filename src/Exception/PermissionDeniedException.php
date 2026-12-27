<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** 403: a missing scope, or a secret key sent from a web page. */
final class PermissionDeniedException extends ApiException
{
}
