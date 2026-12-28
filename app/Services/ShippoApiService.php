<?php

namespace App\Services;

use Brian2694\Toastr\Facades\Toastr;
use GuzzleHttp\Client;
use FarmToYou\ShippoLaravel\Facades\ShippoCarrier;
use FarmToYou\ShippoLaravel\Facades\ShippoAddress;
use FarmToYou\ShippoLaravel\Facades\ShippoShipment;
use FarmToYou\ShippoLaravel\Facades\ShippoTransaction;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use Shippo_Track;

class ShippoApiService
{
    protected $client;
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('shippo.api_key');        
        $this->baseUrl = 'https://api.goshippo.com/';
        
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'ShippoToken ' . $this->apiKey,
                'Content-Type' => 'application/json'
            ]
        ]);
    }
    public function getParcel($parcelId): array
    {
        try {
            $response = $this->client->get('parcels/' . $parcelId);
            return json_decode($response->getBody(), true);
        } catch (GuzzleException $e) {
            Log::error('Shippo API request failed: ' . $e->getMessage());
            return [];
        }
    }
    public function createParcel(array $parcel): array
    {
        try {
            $response = $this->client->post('parcels/', [
                'json' => $parcel
            ]);
            return json_decode($response->getBody(), true);
        } catch (GuzzleException $e) {
            Log::error('Shippo API request failed: ' . $e->getMessage());
            return [];
        }
    }
    public function createAddress(array $address): array
    {
        $validatedAddress = ShippoAddress::createAddress($address);
        if (!$validatedAddress['validation_result']['is_valid']) {
            // Fix object access - should be array access if this is an array
            $errorMessage = $validatedAddress['messages'][0]['text'] ?? $validatedAddress['validation_result']['reasons'][0]['description'] ?? 'Unknown error';

            Log::error('Shippo address validation failed', [
                'address' => $address,
                'error' => $errorMessage
            ]);
            return [
                'success' => false,
                'message' => 'Invalid address: ' . $errorMessage
            ];
        }
        return (array) $validatedAddress;
    }
    public function validateAddress(array $address): array
    {
        $validatedAddress = ShippoAddress::validateAddress($address);
        // if ($validatedAddress['analysis']['validation_result']['value'] == 'invalid') {
        //     // Fix object access - should be array access if this is an array
        //     $errorMessage = $validatedAddress['messages'][0]['text'] ?? $validatedAddress['analysis']['validation_result']['reasons'][0]['description'] ?? 'Unknown error';

        //     Log::error('Shippo address validation failed', [
        //         'address' => $address,
        //         'error' => $errorMessage
        //     ]);
        //     return [
        //         'success' => false,
        //         'message' => 'Invalid address: ' . $errorMessage
        //     ];
        //     // throw new \Exception('Address validation failed: ' . $errorMessage);
        // }
        return (array) $validatedAddress;
    }
    public function getAllCarriers()
    {
        $carriers = ShippoCarrier::getCarriersServiceLevels(config('shippo.default_carriers', ['usps']), true);
        $uniqueCarriers = [];
        $filteredResults = [];
        
        foreach ($carriers->results as $carrier) {
            if (!isset($uniqueCarriers[$carrier->carrier])) {
                $uniqueCarriers[$carrier->carrier] = true;
                $filteredResults[] = $carrier;
            }
        }
        
        $carriers->results = $filteredResults;
        return $carriers;
    }
    public function getShippingRates($fromAddress, $toAddress, $parcel)
    {
        $rates = ShippoShipment::getShippingRates($fromAddress, $toAddress, $parcel);
        if ($rates->is_error) {
            throw new \Exception('Error fetching shipping rates: ' . $rates->messages[0]['text']);
        }

        return $rates;   
    }
    // public function createShipment($fromAddress, $toAddress, $parcel, $carrierAccounts = [])
    // {
    //     $carriers = $this->getCarrierObjectID($carrierAccounts);
    //     $shipment = ShippoShipment::createShipment($fromAddress, $toAddress, $parcel, [
    //         'carrier_accounts' => $carriers, 
    //     ]);
    //     if ($shipment->is_error) {
    //         throw new \Exception('Error creating shipment: ' . $shipment->messages[0]['text']);
    //     }

    //     return $shipment;
    // }
    /**
     * Create a shipment and get available rates
     *
     * @param array $fromAddress Sender address
     * @param array $toAddress Recipient address
     * @param array $parcel Parcel dimensions
     * @return array Array of shipping rates
     */
    public function createShipment($fromAddress, $toAddress, $parcel, $carrierAccounts = [], $onlyRate = true)
    {
        $carrierAccount = empty($carrierAccounts) ? config('shippo.default_carriers', ['usps']) : $carrierAccounts;
        $carriers = $this->getCarrierObjectID($carrierAccount);
        $attempt = 0;
        $maxAttempts = 3; // Set a limit to avoid infinite loops

        do {
            // $shipment = ShippoShipment::createShipment($fromAddress, $toAddress, $parcel, [
            //     'carrier_accounts' => $carriers,
            //     'async' => false,
            // ]);
            $shipment = $this->createShipmentWithCurl($fromAddress, $toAddress, $parcel, $carriers->toArray());
            $attempt++;
            
            if (isset($shipment['success']) && !$shipment['success']) {
                break; // Exit loop if there's an error
            }
            if (!isset($shipment->rates) && !empty($shipment->rates)) {
                break; // Exit loop if rates are found
            }

            Log::warning("Attempt {$attempt}: No rates found for shipment. Retrying...");
        } while (!count($shipment['rates']) && $attempt < $maxAttempts);
        if (count($shipment['rates']) < 0) {
            $errors = collect($shipment['messages'])->pluck('text');
            if ($errors->isNotEmpty()) {
                $messages = collect($errors->first())->flatten()->implode(', ');
                $cleaned = trim($messages, "[]");
                $cleaned = str_replace("'", "", $cleaned);
                return [
                    'success' => false,
                    'message' => $cleaned
                ];
            }

            if (isset($shipment->address_to->validation_results['is_valid']) && !$shipment['address_to']->validation_results['is_valid']) {
                return [
                    'success' => false,
                    'message' => 'Invalid recipient address: ' . ($shipment->address_to->validation_results['messages'][0]['text'] ?? 'Address validation failed'),
                ];
            } else if (isset($shipment->address_from->validation_results['is_valid']) && !$shipment['address_from']->validation_results['is_valid']) {
                return [
                    'success' => false,
                    'message' => 'Invalid sender address: ' . ($shipment->address_from->validation_results['messages'][0]['text'] ?? 'Address validation failed'),
                ];
            }
        }

        if ($onlyRate) {
            return $this->formatShippingRates($shipment);
        }
        return $shipment;
    }
    public function createShipmentApi(array $fromAddress, array $toAddress, array $parcel): array
    {
        try {
            // Log what we're sending to Shippo
            Log::info('Creating Shippo shipment', [
                'from' => $this->sanitizeAddress($fromAddress),
                'to' => $this->sanitizeAddress($toAddress),
                'parcel' => $parcel
            ]);
            // Ensure addresses have complete required fields
            $fromAddress = $this->ensureValidAddress($fromAddress);
            $toAddress = $this->ensureValidAddress($toAddress);
            // dd($fromAddress, $toAddress, $parcel);

            // If either address is invalid, return empty rates
            if (!$fromAddress || !$toAddress) {
                Log::warning('Invalid address data provided to Shippo API');
                return [];
            }

            // Create shipment to get rates
            $response = $this->client->post('shipments/', [
                'json' => [
                    'address_from' => $fromAddress,
                    'address_to' => $toAddress,
                    'parcels' => $parcel,
                    'async' => false
                ]
            ]);

            $data = json_decode($response->getBody(), true);

            // Check if we have valid rates in the response
            if (isset($data['rates']) && is_array($data['rates'])) {
                Log::info('Successfully retrieved ' . count($data['rates']) . ' shipping rates from Shippo');
                // return $data;
                return $this->formatShippingRates($data['rates']);
            } else {
                Log::warning('Shippo API returned no rates', ['response' => $data]);
                return [];
            }
            
        } catch (GuzzleException $e) {
            Log::error('Shippo API request failed: ' . $e->getMessage(), [
                'status' => $e->getCode(),
                'response' => $e instanceof \GuzzleHttp\Exception\RequestException && $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : null,
            ]);
            return [];
        } catch (\Exception $e) {
            Log::error('Error in Shippo service: ' . $e->getMessage());
            return [];
        }
    }
    public function filterErrorMessagesByCarrier(array $messages, array $selectedServices): array
    {
        $supportedCarriers = config('shippo.default_carriers', ['usps']);

        $filteredMessages = [];

        $selectedCarriers = [];

        foreach ($selectedServices as $service) {
            foreach ($supportedCarriers as $carrier) {
                if (str_contains($service, $carrier)) {
                    $selectedCarriers[] = $carrier;
                    
                }
            }
        }
        foreach ($messages as $message) {
            foreach (array_unique($selectedCarriers) as $carrier) {
                if (strtoupper(str_replace('_', '', $carrier)) === strtoupper($message['source'])) {
                    $filteredMessages[] = $message;
                    break; // No need to check other carriers once matched
                }
            }
        }
        return $filteredMessages;
    }
    /**
     * Create a shipment using the Shippo API
     *
     * @param array $fromAddress Sender address
     * @param array $toAddress Recipient address
     * @param array $parcels Parcel details
     * @param array $carrierAccounts Carrier account IDs
     * @return array Response from Shippo API
     */
    public function createShipmentWithCurl(array $fromAddress, array $toAddress, array $parcels, array $carrierAccounts): array
    {
        try {
            // Prepare the payload
            $payload = [
                'address_from' => $fromAddress,
                'address_to' => $toAddress,
                'parcels' => $parcels,
                'carrier_accounts' => $carrierAccounts,
            ];

            // Send the request to Shippo API
            $response = $this->client->post('shipments', [
                'json' => $payload,
            ]);

            // Decode and return the response
            return json_decode($response->getBody(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            Log::error('Error creating shipment with Shippo API: ' . $e->getMessage(), [
                'response' => $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : null,
            ]);
            return [
                'success' => false,
                'message' => 'Error creating shipment: ' . $e->getMessage(),
            ];
        } catch (\Exception $e) {
            Log::error('Unexpected error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Unexpected error: ' . $e->getMessage(),
            ];
        }
    }
    /**
     * Format shipping rates for our application
     */
    public function formatShippingRates(object|array $shipment): array
    {
        $formattedRates = [];
        $rates = $shipment->rates ?? $shipment['rates'];

        foreach ($rates as $rate) {
            $formattedRates[] = [
                'shipment_id' => $shipment['object_id'] ?? '',
                'parcels' => is_array($shipment['parcels'][0]) ? $shipment['parcels'][0] : json_decode($shipment['parcels'][0], true) ?? [],
                'object_id' => $rate['object_id'] ?? '',
                'provider' => $rate['provider'] ?? '',
                'carrier_account' => $rate['carrier_account'] ?? '',
                'servicelevel' => [
                    'name' => $rate['servicelevel']['name'] ?? '',
                    'token' => $rate['servicelevel']['token'] ?? '',
                ],
                'amount' => $rate['amount'] ?? 0,
                'currency' => $rate['currency'] ?? 'USD',
                'formatted_cost' => '$' . number_format((float)($rate['amount'] ?? 0), 2),
                'estimated_days' => $rate['estimated_days'] ?? null,
                'duration_terms' => $rate['duration_terms'] ?? '',
            ];
        }

        return $formattedRates;
    }

    /**
     * Ensure address has all required fields
     */
    private function ensureValidAddress(array $address): ?array
    {
        // Required fields for Shippo
        $required = ['name', 'street1', 'city', 'state', 'zip', 'country'];
        
        // Check if all required fields exist and are not empty
        foreach ($required as $field) {
            if (empty($address[$field])) {
                Log::warning("Missing required address field: {$field}");
                
                // Add fallbacks for some fields
                if ($field === 'name' && !empty($address['company'])) {
                    $address['name'] = $address['company'];
                } else if ($field === 'country') {
                    $address['country'] = 'US'; // Default to US
                } else {
                    return null; // Can't proceed without this field
                }
            }
        }
        
        return $address;
    }

    /**
     * Remove sensitive info for logging
     */
    private function sanitizeAddress(array $address): array
    {
        $sanitized = $address;
        
        // Remove or mask sensitive information
        if (isset($sanitized['phone'])) {
            $sanitized['phone'] = 'XXXXX' . substr($sanitized['phone'] ?? '', -4);
        }
        if (isset($sanitized['email'])) {
            $sanitized['email'] = 'email@redacted.com';
        }
        
        return $sanitized;
    }

    /**
     * Get test shipping rates (for development/fallback)
     */
    public function getTestRates(): array
    {
        return [
            [
                'object_id' => 'test_rate_1',
                'provider' => 'USPS',
                'servicelevel' => [
                    'name' => 'Priority Mail',
                    'token' => 'usps_priority',
                ],
                'amount' => 7.99,
                'currency' => 'USD',
                'formatted_cost' => '$7.99',
                'estimated_days' => 2,
                'duration_terms' => '1-3 business days',
            ],
            [
                'object_id' => 'test_rate_2',
                'provider' => 'USPS',
                'servicelevel' => [
                    'name' => 'First Class Package',
                    'token' => 'usps_first_class',
                ],
                'amount' => 4.99,
                'currency' => 'USD',
                'formatted_cost' => '$4.99',
                'estimated_days' => 4,
                'duration_terms' => '2-5 business days',
            ],
            [
                'object_id' => 'test_rate_3',
                'provider' => 'UPS',
                'servicelevel' => [
                    'name' => 'Ground',
                    'token' => 'ups_ground',
                ],
                'amount' => 8.99,
                'currency' => 'USD',
                'formatted_cost' => '$8.99',
                'estimated_days' => 3,
                'duration_terms' => '1-5 business days',
            ]
        ];
    }
    protected function getCarrierObjectID($carriers)
    {
        $carrierAccount = ShippoCarrier::getCarriersOnly($carriers);

        return collect($carrierAccount->results)->map(function ($carrier) {
            return $carrier->object_id;
        });

    }

    /**
     * Create a shipping label
     *
     * @param string $rateId The rate ID to purchase
     * @return object The label object
     * @throws \Exception
     */
    public function createLabel($rateId)
    {
        $label = ShippoTransaction::purchaseLabel($rateId);
        return $label;
    }
    public function purchaseLabelWithShipment($shipment)
    {
        if (empty($shipment)) {
            throw new \InvalidArgumentException('Shipment data cannot be empty');
        }

        $label = ShippoTransaction::purchaseLabelWithShipment($shipment);
        if ($label->is_error) {
            throw new \Exception('Error purchasing label: ' . $label->messages[0]['text']);
        }

        return $label;
    }
    /**
     * Create a shipment tracking record
     *
     * @param string $trackingNumber The shipment tracking number
     * @param string $carrier The carrier identifier
     * @param string $metadata Additional tracking information
     * @return object The tracking object
     * @throws \Exception
     */
    public function createTracking($trackingNumber, $carrier, $metadata = 'Order Tracking')
    {
        $isProduction = app()->environment('production');

        $tracking = Shippo_Track::create([
            'carrier' => $isProduction ? $carrier : 'shippo',
            'tracking_number' => $isProduction ? $trackingNumber : 'SHIPPO_TRANSIT',
            'metadata' => $metadata

        ]);
        
        if ($tracking->is_error) {
            throw new \Exception('Error creating tracking: ' . $tracking->messages[0]['text']);
        }

        return $tracking;
    }
    public function getShipment($shipmentId)
    {
        if (empty($shipmentId)) {
            throw new \InvalidArgumentException('Shipment ID cannot be empty');
        }

        try {
            $shipment = ShippoShipment::getShipment($shipmentId);
            
            if (isset($shipment->is_error) && $shipment->is_error) {
                Log::error('Error retrieving shipment', [
                    'shipment_id' => $shipmentId, 
                    'error' => $shipment->messages[0]['text'] ?? 'Unknown error'
                ]);
                throw new \Exception('Error retrieving shipment: ' . ($shipment->messages[0]['text'] ?? 'Unknown error'));
            }

            if (!isset($shipment['rates']) || empty($shipment['rates'])) {
                Log::info('No rates found for shipment', ['shipment_id' => $shipmentId]);
                return [];
            }

            $data = [
                'shipment_id' => $shipment->object_id,
                'rates' => $this->formatShippingRates($shipment),
                'parcels' => json_decode($shipment->parcels[0], true) ?? [],
            ];
            return $data;
        } catch (\Exception $e) {
            Log::error('Exception in getShipment', [
                'shipment_id' => $shipmentId,
                'exception' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    public function getTrackingInfo($trackingNumber)
    {}
    public function getShippingRatesByCarrier($fromAddress, $toAddress, $parcel, $carrier)
    {}
    public function getShippingRatesByCarrierAndServiceLevel($fromAddress, $toAddress, $parcel, $carrier, $serviceLevel)
    {}
}