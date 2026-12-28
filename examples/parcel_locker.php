<?php

/** Let the customer pick the lockers. With a production key this buys a real shipment. */

declare(strict_types=1);

use Ecoparcel\Sdk\Api\ServicePoint;
use Ecoparcel\Sdk\Api\TransportationType;
use Ecoparcel\Sdk\Client;

require __DIR__ . '/../autoload.php';

/** @param list<ServicePoint> $points Nearest first. Let your customer pick here. */
function choose(array $points): ServicePoint
{
    return $points[0];
}

$client = new Client(getenv('ECOPARCEL_API_KEY') ?: null);
$draft = $client->createOrder(
    shipper: [
        'contact_name' => 'Carlos Moreno',
        'address' => 'Calle Mayor 5',
        'city' => 'Madrid',
        'postcode' => '28013',
        'country' => 'ES',
        'phone' => '+34910000000',
        'email' => 'shop@example.com',
    ],
    consignee: [
        'contact_name' => 'Erika Mustermann',
        'address' => 'Invalidenstr. 117',
        'city' => 'Berlin',
        'postcode' => '10115',
        'country' => 'DE',
        'phone' => '+4930000000',
        'email' => 'erika@example.com',
    ],
    parcels: [['weight' => 2, 'length' => 30, 'width' => 20, 'height' => 10, 'description' => 'Books', 'value' => '45.00']],
    currency: 'EUR',
    transportation_type: TransportationType::LOCKER_TO_LOCKER,
);
$points = $client->listServicePoints($draft->id);
[$shipperPoint, $consigneePoint] = [choose($points->shipper_points), choose($points->consignee_points)];
$order = $client->payOrder(
    $draft->id,
    shipper_point: $shipperPoint->id,
    consignee_point: $consigneePoint->id,
    expected_total: $draft->price->total,
);
echo "{$order->id} {$order->status}: to {$consigneePoint->name}, {$consigneePoint->address}, {$consigneePoint->city}\n";
