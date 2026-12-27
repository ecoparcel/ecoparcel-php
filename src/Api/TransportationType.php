<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** How the parcel is handed over and delivered. A locker is any self-service locker or parcel shop. */
final class TransportationType
{
    public const DOOR_TO_DOOR = 'door_to_door';
    public const DOOR_TO_LOCKER = 'door_to_locker';
    public const LOCKER_TO_LOCKER = 'locker_to_locker';
    public const LOCKER_TO_DOOR = 'locker_to_door';
}
