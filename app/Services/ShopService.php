<?php

namespace App\Services;

use App\Traits\FileManagerTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ShopService
{
    use FileManagerTrait;
    /**
     * @param object $vendor
     * @return array
     */
    public function getShopDataForAdd(object $vendor):array
    {
        return [
            'seller_id' =>$vendor['id'],
            'name' => $vendor['f_name'],
            'business_name' => $vendor['f_name'],
            'address' => '',
            'contact' => $vendor['phone'],
            'image' => 'def.png',
            'created_at' => now(),
            'updated_at' => now()
        ];
    }

    /**
     * Get data for Business Information update (only updates business_name, NOT name)
     * @return array
     */
    public function getBusinessDataForUpdate(object $request , object $shop):array
    {
        $googlePlaceId = $request['google_place_id'] ?? $shop['google_place_id'] ;

        return [
            'business_name'=>$request['business_name'] ?? $shop['business_name'],
            'address'=>$request['address'] ?? $shop['address'],
            'city'=>$request['city'] ?? $shop['city'],
            'state'=>$request['state'] ?? $shop['state'],
            'zip'=>$request['zip_code'] ?? $shop['zip'],
            'street_address'=>$request['street_address'] ?? $shop['street_address'],
            'country'=>$request['country'] ?? $shop['country'],
            'timezone'=>$request['timezone'] ?? $shop['timezone'],
            'contact'=>$request['contact'] ?? $shop['contact'],
            'latitude'=>$request->has('latitude')? $request['latitude'] : $shop['latitude'],
            'longitude'=>$request->has('longitude')? $request['longitude'] : $shop['longitude'],
            'primary_metric'=>$request['primary_metric'] ?? $shop['primary_metric'],
            'secondary_metric'=>$request['secondary_metric'] ?? $shop['secondary_metric'],
            'business_category_id'=>$request['business_category_id'] ?? $shop['business_category_id'],
            'google_place_id' => $googlePlaceId,
        ];
    }

    /**
     * Get data for Shop Information update (only updates name/shop_name, NOT business_name)
     * @return array[name: mixed, address: mixed, contact: mixed, image: bool|mixed, banner: bool|mixed, bottomBanner: bool|mixed, offerBanner: bool|mixed]
     */
    public function getShopDataForUpdate(object $request , object $shop):array
    {
        $storage = config('filesystems.disks.default') ?? 'public';
        $image = $request['image'] ? $this->update(dir:'shop/', oldImage: $shop['image'], format: 'webp',image:  $request->file('image')) : $shop['image'];
        $banner = $request['banner'] ? $this->update(dir: 'shop/banner/',oldImage:  $shop['banner'], format: 'webp',image:  $request->file('banner')): $shop['banner'];
        $bottomBanner = $request['bottom_banner'] ? $this->update(dir: 'shop/banner/', oldImage: $shop['bottom_banner'], format: 'webp', image: $request->file('bottom_banner')) : $shop['bottom_banner'];
        $offerBanner = $request['offer_banner'] ? $this->update(dir: 'shop/banner/', oldImage: $shop['offer_banner'], format: 'webp',image:  $request->file('offer_banner')) : $shop['offer_banner'];
        $googlePlaceId = $request['google_place_id'] ?? $shop['google_place_id'] ;

        return [
            'name'=>$request['name'] ?? $shop['name'],
            'address'=>$request['address'] ?? $shop['address'],
            'city'=>$request['city'] ?? $shop['city'],
            'state'=>$request['state'] ?? $shop['state'],
            'zip'=>$request['zip_code'] ?? $shop['zip'],
            'street_address'=>$request['street_address'] ?? $shop['street_address'],
            'country'=>$request['country'] ?? $shop['country'],
            'timezone'=>$request['timezone'] ?? $shop['timezone'],
            'contact'=>$request['contact'] ?? $shop['contact'],
            'image'=> $image,
            'image_storage_type' => $request->has('image') ? $storage : $shop['image_storage_type'],
            'banner'=> $banner,
            'banner_storage_type'=> $request->has('banner') ? $storage : $shop['banner_storage_type'],
            'bottom_banner'=> $bottomBanner,
            'bottom_banner_storage_type'=> $request->has('bottom_banner') ? $storage : $shop['bottom_banner_storage_type'],
            'offer_banner'=> $offerBanner,
            'offer_banner_storage_type'=> $request->has('offer_banner') ? $storage : $shop['offer_banner_storage_type'],

            'latitude'=>$request->has('latitude')? $request['latitude'] : $shop['latitude'],
            'longitude'=>$request->has('longitude')? $request['longitude'] : $shop['longitude'],
            'primary_metric'=>$request['primary_metric'] ?? $shop['primary_metric'],
            'secondary_metric'=>$request['secondary_metric'] ?? $shop['secondary_metric'],
            'business_category_id'=>$request['business_category_id'] ?? $shop['business_category_id'],
            'google_place_id' => $googlePlaceId,
        ];
    }

    /**
     * @return array[vacation_status: int, vacation_start_date: mixed, vacation_end_date: mixed, vacation_note: mixed]
     */
    public function getVacationData(object $request):array
    {
        return [
            'vacation_status' => $request['vacation_status'] == 'on' ? 1 : 0,
            'vacation_start_date' => $request['vacation_start_date'],
            'vacation_end_date' => $request['vacation_end_date'],
            'vacation_note' => $request['vacation_note'],
        ];
    }
    public function getAddShopDataForRegistration(object $request,int $vendorId):array
    {
        $client = new Client(); // GuzzleHttp\Client
        $baseURL = 'https://maps.googleapis.com/maps/api/geocode/json?address=';
        $addressURL = urlencode($request['shop_address']) . '&key=' . env('GOOGLE_MAPS_API_KEY');
        $url = $baseURL . $addressURL;
        $internalreq = $client->request('GET', $url);
        $response = $internalreq->getBody()->getContents();
        $jsonresponse = json_decode($response);
        if (isset($jsonresponse->results[0])) {
            // If results exist, set latitude and longitude from the response
            $request['latitude'] = $jsonresponse->results[0]->geometry->location->lat;
            $request['longitude'] = $jsonresponse->results[0]->geometry->location->lng;
        } else {
            // If no results found, set default latitude and longitude
            $request['latitude'] = 50.064192;
            $request['longitude'] = -130.605469;
        }
    
        $storage = config('filesystems.disks.default') ?? 'public';
        $updatedDetails = [];
        if ($request['google_place_id']) {
            $updatedDetails = $this->getGooglePlaceDetails($request['google_place_id'],false) ?? [];
        }
        
        return array_merge([
            'seller_id' => $vendorId,
            'name' => $request['shop_name'],
            'business_name' => $request['business_name'] ?? $request['shop_name'],
            'slug' => Str::slug($request['shop_name'], '-') . '-' . Str::random(6),
            'address' => $request['shop_address'],
            'contact' => $request['phone'],
            'image' => $this->upload(dir: 'shop/', format: 'webp', image: $request->file('logo')),
            'image_storage_type' => $request->has('logo') ? $storage : null,
            'banner' => $this->upload(dir: 'shop/banner/', format: 'webp', image: $request->file('banner')),
            'banner_storage_type' => $request->has('banner') ? $storage : null,
            'bottom_banner' => $this->upload(dir: 'shop/banner/', format: 'webp', image: $request->file('bottom_banner')),
            'bottom_banner_storage_type' => $request->has('banner') ? $storage : null,
            'latitude' => $request['latitude'],
            'longitude' => $request['longitude'],
            'google_place_id' => $request['google_place_id'],
        ], $updatedDetails);
    }


        /**
     * Fetches Google Place details and returns formatted shop details.
     *
     * @param string $googlePlaceId
     * @return array|null
     */
    public function getGooglePlaceDetails(string $googlePlaceId,bool $canIncludeContact): ?array
    {
        $apiKey = env('GOOGLE_MAPS_API_KEY'); 
        
        if (!$apiKey) {
            Log::error('Google Maps API Key is not set');
            return null;
        }
        
        if (!$googlePlaceId) {
            Log::error('Google Place ID is empty');
            return null;
        }
        
        $googleUrl = "https://maps.googleapis.com/maps/api/place/details/json?place_id=$googlePlaceId&key=$apiKey";

        try {
            $response = Http::get($googleUrl);
            $googleData = $response->json();

            // Check for API errors
            if (isset($googleData['status']) && $googleData['status'] !== 'OK') {
                Log::error('Google Places API Error: ' . ($googleData['error_message'] ?? $googleData['status']));
                return null;
            }

            // Ensure valid response
            if (!$googleData || !isset($googleData['result'])) {
                Log::error('Invalid Google Places API response', ['response' => $googleData]);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Exception while fetching Google Place details: ' . $e->getMessage());
            return null;
        }

        // Initialize updated details array
        $updatedDetails = [];
        $dayColumnMap = [
            'Monday'    => 'monday_hour',
            'Tuesday'   => 'tuesday_hour',
            'Wednesday' => 'wednesday_hour',
            'Thursday'  => 'thursday_hour',
            'Friday'    => 'friday_hour',
            'Saturday'  => 'saturday_hour',
            'Sunday'    => 'sunday_hour',
        ];
        // Extract opening hours - check if opening_hours exists and has weekday_text
        $openingHours = null;
        if (isset($googleData['result']['opening_hours']) &&  isset($googleData['result']['opening_hours']['weekday_text'])) {
            $openingHours = $googleData['result']['opening_hours']['weekday_text'];
            // Define the database column mapping
            foreach ($openingHours as $key => $dayString) {
                try {
                    // Remove unwanted Unicode characters
                    $cleanedDayString = preg_replace('/[\x{202F}\x{2009}]/u', ' ', $dayString);

                    // Split day and hours
                    $parts = explode(': ', $cleanedDayString, 2);
                    if (count($parts) !== 2) {
                        continue; // Skip if format is unexpected
                    }
                    [$day, $hours] = $parts;

                    // Map to the correct column name
                    $columnName = $day ?? null;
                    if ($columnName) {
                        $is_closed_all_day = 0;
                        $is_all_hours = 0;
                        if (strtolower(trim($hours)) === 'closed') {
                            $is_closed_all_day = 1;
                        } else if (strtolower(trim($hours)) === 'open 24 hours') {
                            $is_all_hours = 1;
                        }
                        
                        $getHoursMinutes = $this->convertTo24HourFormat($hours, $googleData['result']['utc_offset']);
                        $updatedDetails['availability'][] = [
                            'type' => 'OPENING',
                            'day' => $day,
                            'is_closed_all_day' => $is_closed_all_day,
                            'is_all_hours' => $is_all_hours,
                            'open_hour' => $getHoursMinutes['open_hour'],
                            'open_minute' => $getHoursMinutes['open_minute'],
                            'closed_hour' => $getHoursMinutes['closed_hour'],
                            'closed_minute' => $getHoursMinutes['closed_minute'],
                        ];
                    }
                } catch (\Exception $e) {
                    Log::warning('Error parsing opening hours for day: ' . $dayString, ['error' => $e->getMessage()]);
                    continue;
                }
            }
        }

        if (isset($googleData['result']['secondary_opening_hours'])) {

            foreach($googleData['result']['secondary_opening_hours'] as $typeData){
                $openingHours = $typeData['weekday_text'];
                // Define the database column mapping
                foreach ($openingHours as $dayString) {
                    try {
                        // Remove unwanted Unicode characters
                        $cleanedDayString = preg_replace('/[\x{202F}\x{2009}]/u', ' ', $dayString);

                        // Split day and hours
                        $parts = explode(': ', $cleanedDayString, 2);
                        if (count($parts) !== 2) {
                            continue; // Skip if format is unexpected
                        }
                        [$day, $hours] = $parts;

                        // Map to the correct column name
                        $columnName = $day ?? null;

                        if ($columnName) {
                        $is_closed_all_day = 0;
                        $is_all_hours = 0;
                        if (strtolower(trim($hours)) === 'closed') {
                            $is_closed_all_day = 1;
                        } else if (strtolower(trim($hours)) === 'open 24 hours') {
                            $is_all_hours = 1;
                        }
                        
                        $getHoursMinutes = $this->convertTo24HourFormat($hours, $googleData['result']['utc_offset']);
                        $updatedDetails['availability'][] = [
                            'type' => $typeData['type'],
                            'day' => $day,
                            'is_closed_all_day' => $is_closed_all_day,
                            'is_all_hours' => $is_all_hours,
                            'open_hour' => $getHoursMinutes['open_hour'],
                            'open_minute' => $getHoursMinutes['open_minute'],
                            'closed_hour' => $getHoursMinutes['closed_hour'],
                            'closed_minute' => $getHoursMinutes['closed_minute'],
                        ];
                    }
                    } catch (\Exception $e) {
                        Log::warning('Error parsing opening hours for day: ' . $dayString, ['error' => $e->getMessage()]);
                        continue;
                    }
                }
            }
        }

        if(!isset($updatedDetails['availability'])){
            foreach($dayColumnMap as $k => $day){
                $updatedDetails['availability'][] = [
                    'type' => 'OPENING',
                    'day' => $k,
                    'is_closed_all_day' => 1,
                    'is_all_hours' => 0
                ];
            }
        }
        $AddressComponents = $googleData['result']['address_components'];
        foreach ($AddressComponents as $component) {
            if (in_array('street_number', $component['types'])) {
                $updatedDetails['street_address'] = $component['long_name'];
            }
            if (in_array('route', $component['types'])) {
                $updatedDetails['street_address'] .= $component['long_name'];
            }
            if (in_array('locality', $component['types'])) {
                $updatedDetails['city'] = $component['long_name'];
            }
            if (in_array('administrative_area_level_1', $component['types'])) {
                $updatedDetails['state'] = $component['short_name']; // WA
            }
            if (in_array('postal_code', $component['types'])) {
                $updatedDetails['zip'] = $component['long_name'];
            }
            if (in_array('country', $component['types'])) {
                $updatedDetails['country'] = $component['long_name'];
            }
        }

        $googleInfo = [
            'business_status'        => $googleData['result']['business_status'] ?? null,
            'plus_code_compound_code'=> $googleData['result']['plus_code']['compound_code'] ?? null,
            'plus_code_global_code'  => $googleData['result']['plus_code']['global_code']   ?? null,
            'rating'                 => $googleData['result']['rating'] ?? null,
            'reviews'                => isset($googleData['result']['reviews']) ? json_encode($googleData['result']['reviews']) : null,
            'user_ratings_total'     => $googleData['result']['user_ratings_total'] ?? null,
            'types'                  => isset($googleData['result']['types']) ? json_encode($googleData['result']['types']) : null,
            'url'                    => $googleData['result']['url'] ?? null,
            'website'                => $googleData['result']['website'] ?? null,
        ];

        $updatedDetails['googleInfo'] = $googleInfo;

        if(!$canIncludeContact){
            // Return updatedDetails even if empty (opening hours might not be available)
            // Return an empty array instead of null to indicate successful API call but no data
            return $updatedDetails;
        }

        // Extract and clean phone number
        $internationalPhone = $googleData['result']['international_phone_number'] ?? null;
        if ($internationalPhone) {
            $updatedDetails['contact'] = preg_replace('/[\s()-]/', '', $internationalPhone);
        }

        // Return updatedDetails - even if empty, the API call was successful
        // The controller will handle empty arrays appropriately
        return $updatedDetails;
    }

    /**
    * Convert time range from 12-hour format (AM/PM) to 24-hour format
    */
    function convertTo24HourFormat($timeRange, $utc_offset = '+00:00')
    {
            $timeRange = trim($timeRange);
            // Handle special cases
            if (stripos($timeRange, 'Closed') !== false) {
                return ['open_hour' => null, 'open_minute' => null, 'closed_hour' => null, 'closed_minute' => null];
            }
            if (stripos($timeRange, '24') !== false) {
                return ['open_hour' => '00', 'open_minute' => '00', 'closed_hour' => '23', 'closed_minute' => '59'];
            }

            // Split on en dash or hyphen
            $times = preg_split('/–|-/', $timeRange);
            if (count($times)) {
                $start = trim($times[0]);
                $end   = trim($times[1]);

                // If start has no AM/PM but end does, append the same suffix
                if (!preg_match('/am|pm/i', $start) && preg_match('/am|pm/i', $end)) {
                    $suffix = preg_match('/pm/i', $end) ? ' PM' : ' AM';
                    $start .= $suffix;
                }
                $openData = $this->convertToUTC($start, $utc_offset);
                $closeData = $this->convertToUTC($end, $utc_offset);
                return [
                    'open_hour' => $openData['hour'],
                    'open_minute' => $openData['minute'],
                    'closed_hour' => $closeData['hour'],
                    'closed_minute' => $closeData['minute']
                ];
            }

            // Unexpected format → return raw
            return ['open_hour' => null, 'open_minute' => null, 'closed_hour' => null, 'closed_minute' => null];
    }

    /**
     * Convert a local time with UTC offset (in minutes) to UTC
     */
    function convertToUTC($timeString, $utcOffsetMinutes) {
        $hours   = intdiv($utcOffsetMinutes, 60);
        $minutes = $utcOffsetMinutes % 60;
        $offset  = sprintf('%+03d:%02d', $hours, abs($minutes));
        // Parse 12-hour time with meridiem in the given offset (assumes today’s date)
        $local = Carbon::createFromFormat('g:i A', trim($timeString), $offset);
        // Normalize to UTC
        $utc = $local->copy()->setTimezone('UTC');
        // Return clean parts; include date shift if needed
        return [
            'hour'        => $utc->format('H'),
            'minute'      => $utc->format('i')
        ];
    }
    
    public function getShopHoursForUpdate(object $request , object $shop):array
    {
        return [
            'sunday_hour' => $request->sunday === "on" ? $request['sunday_start_hour']." - ".$request['sunday_end_hour'] : "closed",
            'monday_hour' => $request->monday === "on" ? $request['monday_start_hour']." - ".$request['monday_end_hour'] : "closed",
            'tuesday_hour' => $request->tuesday === "on" ? $request['tuesday_start_hour']." - ".$request['tuesday_end_hour'] : "closed",
            'wednesday_hour' => $request->wednesday === "on" ? $request['wednesday_start_hour']." - ".$request['wednesday_end_hour'] : "closed",
            'thursday_hour' => $request->thursday === "on" ? $request['thursday_start_hour']." - ".$request['thursday_end_hour'] : "closed",
            'friday_hour' => $request->friday === "on" ? $request['friday_start_hour']." - ".$request['friday_end_hour'] : "closed",
            'saturday_hour' => $request->saturday === "on" ? $request['saturday_start_hour']." - ".$request['saturday_end_hour'] : "closed",
        ];

    }

    public function getShopStoryForUpdate(object $request , object $shop):array
    {
        return [
            'title'=>$request['title'] ?? $shop['title'] ?? '',
            'announcement'=>$request['announcement'] ?? $shop['announcement'] ?? '',
            'headline'=>$request['headline'] ?? $shop['headline'] ?? '',
            'description'=>$request['description'] ?? $shop['description'] ?? '',
        ];
    }
}
