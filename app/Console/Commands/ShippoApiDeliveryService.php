<?php

namespace App\Console\Commands;

use App\Models\DeliveryService;
use FarmTo\ShippoLaravel\Facades\ShippoCarrier;
use Illuminate\Console\Command;
use Shippo;

class ShippoApiDeliveryService extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shippo:delivery-service';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add or update delivery service for Shippo API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $services = ShippoCarrier::getCarriers(['dhl_express', 'usps'], true);
            $this->info('Processing delivery services...');
            $created = 0;
            $updated = 0;

            foreach ($services->results as $service) {
                foreach ($service->service_levels as $level) {
                    $serviceData = [
                        'service_name' => $level->name,
                        'service_code' => $level->service_code,
                        'company_name' => $service->carrier_name,
                        'region' => $level->is_domestic ? 'Domestic' : 'International',
                        'description' => $level->description ?? '',
                    ];

                    $deliveryService = DeliveryService::updateOrCreate(
                        ['service_code' => $level->service_code, 'company_name' => $service->carrier_name],
                        $serviceData
                    );

                    $isNew = $deliveryService->wasRecentlyCreated;
                    $isNew ? $created++ : $updated++;
                    $this->info("Carrier: {$service->carrier}, Service: {$level->name} - " . ($isNew ? 'Created' : 'Updated'));
                }
            }

            $this->info("Completed: $created created, $updated updated");
        } catch (\Exception $e) {
            $this->error("Error: {$e->getMessage()}");
            return 1;
        }
        
        return 0;
    }
}
