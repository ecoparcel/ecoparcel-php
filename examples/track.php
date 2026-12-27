<?php

/** Usage: `php track.php K7M2QX`, or `php track.php K7M2QX 10115` with a postcode for a shipment that is not yours. */

declare(strict_types=1);

use Ecoparcel\Sdk\Client;

require __DIR__ . '/../autoload.php';

$client = new Client(getenv('ECOPARCEL_API_KEY') ?: null);
$tracking = $client->getTracking($argv[1], postcode: $argv[2] ?? null);
foreach ($tracking->parcels as $parcel) {
    $latest = $parcel->events === [] ? 'No events yet' : $parcel->events[0]->description;
    echo "{$parcel->parcel_id} {$parcel->status}: $latest\n";
}
