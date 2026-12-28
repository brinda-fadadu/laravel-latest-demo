<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\EventUserInterest;
use App\Models\MediaFiles;
use App\Models\Post;
use App\Models\Report;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;
use App\Services\GeocodeService;
use App\Services\RecurringFormatterService;
use Carbon\Carbon;


class EventController extends Controller
{
    public function index(Request $request, GeocodeService $geocodeService)
    {
        // Get the filter and sort query parameters
        $filterBy = $request->get('filter_by', 'all'); // Default to 'all'
        $sortBy = $request->get('sort_by', 'default'); // Default to 'default'

        // Get the user's street address (assuming it is stored in the 'street_address' column)
        $userAddress = auth('customer')->user()?->street_address;

        if($userAddress){

            // Get geolocation for the user's address
           $userLocation = $geocodeService->getCoordinates($userAddress);
    
           // If geolocation for the user is not available, return an error or use default values
           if (!$userLocation) {
               return back()->with('error', 'Unable to fetch user location.');
           }
        } else {
            $userLocation = "";
        }

        if ($filterBy === 'near_current_location') {
            $userLocation = [
                'latitude' => $request->get('lat', null),
                'longitude' => $request->get('lng', null)
            ];
        }

        // Get the search query
        $searchQuery = $request->get('search', '');  // Default to empty if no search term


        $query = Event::query();

        $query->with(['seller.shop']);

        // Apply search filter
        if ($searchQuery) {
            $query->where(function ($query) use ($searchQuery) {
                $query->where('title', 'like', '%' . $searchQuery . '%')
                    ->orWhere('description', 'like', '%' . $searchQuery . '%');
            });
        }

         // Apply filter conditions
        if ($filterBy != 'all' && $filterBy != 'near_current_location') {
            $query->whereHas('userInterests', function ($q) use ($filterBy) {
                $q->where('user_id', auth('customer')->id())
                  ->where('event_user_interests.status', $filterBy); 
            });
        }
        
        // dd($query->get());
        //$query->active();
           
        $events = $query->activeWithRecurring()->get();

        $events = Event::filterActiveRecurring($events);
        
        foreach ($events as $event) {
            // Get geolocation for the event's address (assuming the event has a 'street_address' field)
            $eventLocation = $geocodeService->getCoordinates($event->location);

            if ($eventLocation && ($userAddress || $filterBy === 'near_current_location')) {
                // Calculate the distance between the user and event (assuming user location and event location are lat/long)
                $event->distance = $this->calculateDistance($userLocation['latitude'], $userLocation['longitude'], $eventLocation['latitude'], $eventLocation['longitude']);
            } else {
                $event->distance = null; // Or some default value
            }

            // Calculate popularity (based on likes, shares, etc.)
            $event->popularity = $this->calculatePopularity($event);

            // Calculate attendance count (assuming you have an 'attendees' relationship or something similar)
            $event->attendance_count = 1; //$event->attendees()->count();

            $event->event_datetime = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $event->event_date . ' ' . $event->event_time);

            // Calculate attendance count (users with 'going' status)
            $event->attendance_count = $this->calculateAttendance($event->id);

            // Calculate popularity (users with 'going' or 'interested' status)
            $event->popularity = $this->calculatePopularity($event->id) + $event->attendance_count;
        }


       
        // Apply sorting logic (similar to what we discussed earlier)
        switch ($sortBy) {
            case 'nearest_first':
                $events = $events->sortBy('distance');
                break;
            case 'farthest_first':
                $events = $events->sortByDesc('distance');
                break;
            case 'soonest_first':
                $events = $events->sortBy('event_datetime');
                break;
            case 'most_popular':
                $events = $events->sortByDesc('popularity');
                break;
            case 'highest_attended':
                $events = $events->sortByDesc('attendance_count');
                break;
            default:
                $events = $events->sortBy('effective_date');
                break;
        }

        if ($filterBy === 'near_current_location') {
            $events = $events->filter(function ($event) use ($userLocation) {
                return $event->distance !== null && $event->distance <= 5000; // Example: only show events within 50 km
            });
        }

        $events = $events->paginate(12);

        return view(VIEW_FILE_NAMES['all_event'], [
            'events' => $events->appends($request->all()), // Preserve filters in pagination
            'filter_by' => $request->filter_by
        ]);
    }


    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;  // Radius of Earth in kilometers
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;  // Distance in kilometers
    }

    // Calculate the attendance count (users with 'going' status)
    private function calculateAttendance($eventId)
    {
        return EventUserInterest::where('event_id', $eventId)
            ->where('status', 'going')
            ->count();
    }

    // Calculate the popularity (users with 'going' or 'interested' status)
    private function calculatePopularity($eventId)
    {
        return EventUserInterest::where('event_id', $eventId)
            ->whereIn('status', ['going', 'interested'])
            ->count();
    }
    public function show($identifier, RecurringFormatterService $recurringFormatterService)
    {
        if (!auth('customer')->check()) {
            return redirect()->route('customer.auth.login');
        }

        if (is_numeric($identifier)) {
            $event = Event::findOrFail($identifier);
        } else {
            $slug = str_replace('-', ' ', $identifier);
            $event = Event::where('title', $slug)->firstOrFail();
        }

        return $this->prepareEventView($event, $recurringFormatterService);
    }
    /**
     * Display the specified resource.
     */
    private function prepareEventView($event, RecurringFormatterService $recurringFormatterService)
    {
        $posts = Post::where('publisher_id', $event->id)->orderBy('id', 'desc')->get();
        $firstEvent = Event::orderBy('id', 'asc')->first();
        $lastEvent = Event::orderBy('id', 'desc')->first();
        $user_info = User::where('id', auth('customer')->id())->first();

        $users = User::select('id', 'name', 'image')
            ->where('is_active', 1)
            ->get()
            ->map(function ($user) {
                $user->type = 'user';
                return $user;
            });

        $sellers = Seller::select('id', DB::raw("CONCAT(f_name, ' ', l_name) as name"), 'image')
            ->get()
            ->map(function ($seller) {
                $seller->type = 'seller';
                return $seller;
            });

        $recurr_message = null;
        if ($event['is_recurring']) {
            $recurr_message = $recurringFormatterService->generateDateTitle($event['recurring_rule'], $event['recurring_rule']['repeat_every'], $event);
        }

        $friends = $users->concat($sellers);

        return view(VIEW_FILE_NAMES['show_event'], compact('event', 'firstEvent', 'lastEvent', 'posts', 'user_info', 'friends', 'recurr_message'));
    }
        
    // Fetch user interest status for an event
    public function getInterestStatus(Event $event)
    {
        $userId = auth('customer')->id();
        $interest = EventUserInterest::where('user_id', $userId)
            ->where('event_id', $event->id)
            ->first();
        return response()->json([
            'status' => $interest ? $interest->status : null
        ]);
    }
    // Update user interest in an event
    public function updateInterest(Request $request, Event $event)
    {
        $userId = auth('customer')->id();
        $interest = EventUserInterest::updateOrCreate(
            [
                'user_id' => $userId,
                'event_id' => $event->id
            ],
            ['status' => $request->status]
        );

        return response()->json([
            'success' => true,
            'status' => $interest->status
        ]);
    }
    public function create_post(Request $request)
    {
        $rules = [
            'description'      => 'nullable|string',
            'mobile_app_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:20480',
            'multiple_files.*' => 'nullable|mimes:jpeg,png,jpg,gif,svg,mp4,mov,wmv,avi,webm|max:500000',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        DB::beginTransaction();
        try {
            $post = new Post();
            if (auth('customer')->check()) {
                $post->user_id = auth('customer')->id();
            } else {
                $post->seller_id = auth('seller')->id();
            }
            $post->description   = $request->description;
            $post->publisher     = 'post';
            $post->privacy       = 'public';
            $post->status        = 'active';
            $post->publisher_id  = $request->event_id;
            if ($request->hasFile('mobile_app_image') || ($request->hasFile('multiple_files') && $request->file('multiple_files')[0] != null)) {
                $post->post_type = 'image';
            } else {
                $post->post_type = 'text';
            }
            if ($request->hasFile('mobile_app_image')) {
                $mobileImage = $request->file('mobile_app_image');
                $path = $mobileImage->store('mobile_images', 'public');
                $post->mobile_app_image = $path;
            }
            $post->activity_id = $request->feeling_and_activity_id ?? 0;
            if ($request->has('tagged_users_id') && is_array($request->tagged_users_id)) {
                $tagged_users = array_map(function ($user) {
                    return json_decode($user, true);
                }, $request->tagged_users_id);
            } else {
                $tagged_users = [];
            }
            $post->tagged_user_ids = json_encode($tagged_users);
            $post->save();
            $userId = auth('customer')->id() ?? auth('seller')->id();
            $now = now();
            if ($request->hasFile('multiple_files') && $request->file('multiple_files')[0] != null) {
                $records = collect($request->file('multiple_files'))->map(function ($media_file) use ($post, $userId, $now) {
                    $filePath = $media_file->store('uploads/posts', 'public');
                    return [
                        'user_id'    => $userId,
                        'post_id'    => $post->id,
                        'file_name'  => $filePath,
                        'file_type'  => pathinfo($filePath, PATHINFO_EXTENSION),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                })->toArray();
                if (!empty($records)) {
                    MediaFiles::insert($records);
                }
            }
            DB::commit();
            Toastr::success(translate('Post created successfully'));
            if (auth('customer')->check()) {
                $redirectUrl = !empty($request->event_id)
                    ? route('events.show', $request->event_id) . '?tab=discussion'
                    : route('posts');
                return redirect($redirectUrl);
            } else {
                return redirect()->route('vendor.event.show.post', $request->event_id);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating post: ' . $e->getMessage());
            return response()->json(['error' => 'Post creation failed'], 500);
        }
    }


    public function post_delete($post_id)
    {
        Post::where('id', $post_id)->delete();
        Toastr::success(translate('Post deleted successfully'));
        return response()->json([
            'success' => true,
        ]);
    }

    public function preview_post(Request $request, $post_id, $file_name)
    {
        $page_data['post'] = Post::with('mediaFiles')->find($post_id);
    
        return view('partials.preview_post', $page_data);
    }

    public function event_report_create(Request $request)
    {
        $post_id = $request->postid;
        return response()->json([
            'success' => 1,
            'view' => view(VIEW_FILE_NAMES['event_report_create'], compact('post_id'))->render(),
        ]);
    }

    public function save_post_report(Request $request)
    {
        $report = new Report();
    
        if (auth('customer')->check()) {
            $report->user_id = auth('customer')->id();
            $report->user_type = 'user';
        } elseif (auth('seller')->check()) {
            $report->user_id = auth('seller')->id();
            $report->user_type = 'seller';
        } else {
            Toastr::error(translate('Unauthorized Access!'));
            return back();
        }
    
        $report->post_id = $request->post_id;
        $report->report = $request->report;
        $report->save();
    
        Toastr::success(translate('Report Done Successfully'));
        return back();
    }
    
}
