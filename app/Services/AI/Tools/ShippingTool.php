<?php

namespace App\Services\AI\Tools;

/**
 * Tool for logistics and shipping integration.
 * Connects to external courier APIs (simulated).
 */
class ShippingTool
{
    /**
     * Calculates shipping price based on weight or total price.
     */
    public function calculateShipping(float $orderValue): array
    {
        $price = ($orderValue > 50) ? 0 : 4.90;
        return [
            'method' => 'Kuriér DPD / Packeta',
            'price' => $price,
            'currency' => 'EUR',
            'estimated_delivery' => '24-48 hodín'
        ];
    }

    /**
     * Tracks a shipment by tracking number.
     */
    public function trackShipment(string $trackingNumber): array
    {
        // Simulated response from a courier API (Slovenská pošta / GLS / Packeta)
        return [
            'tracking_number' => $trackingNumber,
            'status' => 'Na ceste',
            'location' => 'Centrálne prekladisko, Žilina',
            'last_update' => date('Y-m-d H:i:s'),
            'expected_delivery' => date('Y-m-d', strtotime('+1 day'))
        ];
    }
}
