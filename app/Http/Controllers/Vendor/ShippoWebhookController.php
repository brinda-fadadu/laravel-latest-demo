<?php

namespace App\Http\Controllers\Vendor;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\OrderStatusHistoryLogRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShippoWebhookController extends Controller
{
    public function __construct(
        private readonly OrderStatusHistoryLogRepositoryInterface $orderStatusHistoryLogRepositoryInterface,
        private readonly OrderRepositoryInterface $orderRepositoryInterface,
        private readonly OrderService $orderService
    )
    {
    }
    /**
     * Handle the incoming webhook request from Shippo.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request)
    {
        $payload = $request->all();
        $eventType = $payload['event'] ?? null;

        if ($eventType === 'track_updated') {

            $tracking = $payload['data'] ?? [];
            $trackingNumber = $tracking['tracking_number'] ?? null;
        
            if ($trackingNumber) {

                $order = $this->orderRepositoryInterface->getFirstWhere(
                    params: ['third_party_delivery_tracking_id' => $trackingNumber]
                );


                if ($order) {
                    try {
                        DB::beginTransaction();
                        $status = $this->orderService->mapShippoStatusToAppStatus($tracking['tracking_status']['status'] ?? null);
                        
                        $result = $this->orderService->updateOrderStatus(
                            $order->id,
                            $status,
                            'shippo-webhook',
                            'shippo-webhook'
                        );
                        
                        foreach ($tracking['tracking_history'] as $history) {

                            $exists = $this->orderStatusHistoryLogRepositoryInterface->getFirstWhere(params:[
                                'order_id' => $order->id,
                                'status_date' => $history['status_date'],
                                'status' => $history['status']
                            ]);
                            
                            if (!$exists) {

                                $location = $history['location'] ?? [];

                                $this->orderStatusHistoryLogRepositoryInterface->add([
                                    'order_id' => $order->id,
                                    'object_id' => $history['object_id'] ?? null,
                                    'status' => $history['status'],
                                    'status_details' => $history['status_details'],
                                    'status_date' => $history['status_date'],
                                    'location_city' => $location['city'] ?? null,
                                    'location_state' => $location['state'] ?? null,
                                    'location_zip' => $location['zip'] ?? null,
                                    'location_country' => $location['country'] ?? null,
                                ]);
                            }
                        }
                        
                        DB::commit();
                        
                        Log::info('Shippo webhook order status update', [
                            'order_id' => $order->id,
                            'status' => $status,
                            'result' => $result
                        ]);
                    } catch (\Exception $e) {
                        DB::rollBack();
                        Log::error('Shippo webhook error', [
                            'order_id' => $order->id,
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);
                    }
                }
            }
        }

        return response()->json(['message' => 'Webhook received successfully'], 200);
    }
}
