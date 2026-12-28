<?php

namespace App\Services;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\OrderStatusHistoryLogRepositoryInterface;

class OrderStatusHistoryLogService
{
    public function __construct(
        private readonly OrderStatusHistoryLogRepositoryInterface   $orderStatusHistoryLogRepositoryInterface,
        private readonly OrderRepositoryInterface                   $orderRepositoryInterface,
        private readonly ShippoApiService                           $shippoApiService
    ) {
    }
    
    public function createShipmentTracking(
        string $orderId,
        string $trackingNumber,
        string $metadata
    ): array {
        $order = $this->orderRepositoryInterface->getFirstWhere(params: ['id' => $orderId, 'third_party_delivery_tracking_id' => $trackingNumber]);

        if (!$order) {
            return ['success' => false, 'message' => 'Order not found.'];
        }

        $tracking = $this->shippoApiService->createTracking($orderId, $trackingNumber, $metadata);

        if ($tracking['status'] === 'ERROR') {
            return [
                'success' => false,
                'message' => $tracking['messages'][0]['text'] ?? 'Failed to create shipment tracking.'
            ];
        }

        foreach ($tracking['tracking_history'] as $history) {
            $location = $history['location'] ?? [];
            $this->orderStatusHistoryLogRepositoryInterface->add([
                'order_id' => $orderId,
                'status' => $history['status'],
                'status_details' => $history['status_details'],
                'status_date' => $history['status_date'],
                'location_city' => $location['city'] ?? null,
                'location_state' => $location['state'] ?? null,
                'location_zip' => $location['zip'] ?? null,
                'location_country' => $location['country'] ?? null,
            ]);
        }
        
        return ['success' => true, 'data' => $tracking];
    }
            
}
