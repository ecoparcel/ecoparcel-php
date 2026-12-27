<?php

/** Print the price of every service. No order is made. */

declare(strict_types=1);

use Ecoparcel\Sdk\Client;

require __DIR__ . '/../autoload.php';

$client = new Client(getenv('ECOPARCEL_API_KEY') ?: null);
$quote = $client->getQuote(
    shipper: ['country' => 'ES', 'postcode' => '28013'],
    consignee: ['country' => 'DE', 'postcode' => '10115'],
    parcels: [['weight' => 2, 'length' => 30, 'width' => 20, 'height' => 10]],
);
foreach ($quote->services as $service) {
    $days = "{$service->transit_days_min}-{$service->transit_days_max}";
    echo "{$service->transportation_type} {$service->variant}: {$service->price->total} EUR, $days working days\n";
}
foreach ($quote->unavailable as $refused) {
    echo $refused->transportation_type ?? 'Every service', ": {$refused->message}\n";
}
