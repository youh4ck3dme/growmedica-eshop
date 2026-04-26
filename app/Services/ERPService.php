<?php
namespace App\Services;

class ERPService {
    // Simulácia prepojenia na BluepriNT/antigravity ERP
    public function getShipmentStatus($orderId) {
        $statuses = ['V príprave', 'Odovzdané kuriérovi', 'Na ceste', 'Doručené'];
        return $statuses[array_rand($statuses)];
    }

    public function getWholesalePrice($productName) {
        // Simulácia veľkoobchodných cien z ERP
        return [
            'Magnesium Complex' => 12.50,
            'Omega 3 Premium' => 15.00,
            'Collagen Beauty' => 22.00
        ][$productName] ?? 10.00;
    }

    public function getSystemHealth() {
        return [
            'erp_connection' => 'Stable',
            'api_latency' => '45ms',
            'last_sync' => date('H:i:s')
        ];
    }
}
