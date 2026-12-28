<?php

namespace App\Http\Controllers\RestAPI\farmto;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Contracts\Repositories\RobotsMetaContentRepositoryInterface;
use App\Models\Shop;
use App\Services\ProductService;
use App\Services\VendorService;
use App\Utils\ProductManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class SellerController extends Controller
{

    public function __construct(
        private readonly Seller $seller,
        private readonly RobotsMetaContentRepositoryInterface $robotsMetaContentRepo,
        private readonly ProductService                       $productService,
        private readonly VendorService                        $vendorService,
    ) {}

    public function getSellers(Request $request)
    {
        $robotsMetaContentData = $this->robotsMetaContentRepo->getFirstWhere(params: ['page_name' => 'vendors']);
        if (!$robotsMetaContentData) {
            $robotsMetaContentData = $this->robotsMetaContentRepo->getFirstWhere(params: ['page_name' => 'default']);
        }
        $businessMode = getWebConfig(name: 'business_mode');
        if (isset($businessMode) && $businessMode == 'single') {
            return response()->json(translate('access_denied'), 403);
        }

        $query = Shop::active()
            ->withCount(['products' => function ($query) {
                $query->active();
            }])
            // Filter Washington state shops by default
            ->where(function($q) {
                $q->whereRaw("LOWER(address) LIKE '%washington%'");
            })
            ->when(isset($request['shop_name']), function ($query) use ($request) {
                $key = explode(' ', $request['shop_name']);
                return $query->where(function ($q) use ($key) {
                    foreach ($key as $value) {
                        $q->orWhere('name', 'like', "%{$value}%");
                    }
                });
            })
            ->with('seller', function ($query) {
                $query->with('product', function ($query) {
                    $query->active()->with('reviews', function ($query) {
                        $query->active();
                    });
                })->withCount(['orders']);
            })
            ->with('businessCategory');
        
        // If map boundaries are provided, use them for additional filtering
        if ($request->has('ne_lat') && $request->has('ne_lng') && $request->has('sw_lat') && $request->has('sw_lng')) {
            $query->whereRaw('CAST(latitude AS DECIMAL(10,8)) BETWEEN ? AND ?', [
                $request->sw_lat, $request->ne_lat
            ])
            ->whereRaw('CAST(longitude AS DECIMAL(11,8)) BETWEEN ? AND ?', [
                $request->sw_lng, $request->ne_lng
            ]);
        }
        
        $vendorsList = $query->get()
            ->each(function ($shop) {
                $shop->orders_count = $shop->seller->orders_count;

                $productReviews = $shop->seller->product->pluck('reviews')->collapse();
                $productReviews = $productReviews->where('status', 1);
                $shop->average_rating = $productReviews->avg('rating');
                $shop->review_count = $productReviews->count();
                $shop->total_rating = $productReviews->sum('rating');

                $positiveReviewsCount = $productReviews->where('rating', '>=', 4)->count();
                $shop->positive_review = ($shop->review_count !== 0) ? ($positiveReviewsCount * 100) / $shop->review_count : 0;

                $currentDate = date('Y-m-d');
                $startDate = date('Y-m-d', strtotime($shop['vacation_start_date']));
                $endDate = date('Y-m-d', strtotime($shop['vacation_end_date']));
                $shop->is_vacation_mode_now = $shop['vacation_status'] && ($currentDate >= $shop['vacation_start_date']) && ($currentDate <= $shop['vacation_end_date']) ? 1 : 0;
                return $shop;
            });

        if ($request->has('filter') && $request['filter'] == 'top-vendors') {
            $vendorsList = ProductManager::getPriorityWiseTopVendorQuery($vendorsList);
        } else {
            $vendorsList = ProductManager::getPriorityWiseVendorQuery($vendorsList);
        }
        if ($request->has('order_by')) {
            if ($request['order_by'] == 'asc') {
                $vendorsList = $vendorsList->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE);
            } else if ($request['order_by'] == 'desc') {
                $vendorsList = $vendorsList->sortByDesc('name', SORT_NATURAL | SORT_FLAG_CASE);
            } else if ($request['order_by'] == 'highest-products') {
                $vendorsList = $vendorsList->sortByDesc('products_count');
            } else if ($request['order_by'] == 'lowest-products') {
                $vendorsList = $vendorsList->sortBy('products_count');
            } else if ($request['order_by'] == 'rating-high-to-low') {
                $vendorsList = $vendorsList->sortByDesc('average_rating');
            } else if ($request['order_by'] == 'rating-low-to-high') {
                $vendorsList = $vendorsList->sortBy('average_rating');
            };
        }

         $response = [
            'vendorsList' => $vendorsList->map(function ($shop) {
                $shop->info_window = view('components.producer.thumbnail', [
                    'shop' => $shop,
                    'attributes' => collect([]),
                    'showAddress' => true
                ])->render();
                return $shop;
            })
            ->paginate(12)
            ->appends($request->all()),
            'order_by' => $request['order_by'],
            'robotsMetaContentData' => $robotsMetaContentData,
            'washington_filter' => true
        ];

        return response()->json($response, 200);
    }


    /**
     * @queryParam none No parameters are required for this endpoint.
     *
     * @response 200 scenario="Seller info retrieved successfully" {
     * "id": 1,
     * "f_name": "Kachari",
     * "l_name": "Kachari",
     * "phone": "+918780464588",
     * "image": "2024-12-31-6774161018896.webp",
     * "email": "vendor@gmail.com",
     * "status": "approved",
     * "created_at": "2024-12-30T00:08:01.000000Z",
     * "updated_at": "2025-01-23T17:21:17.000000Z",
     * "image_full_url": { 
     *   "key": "2024-12-31-6774161018896.webp",
     *   "path": "http://127.0.0.1:8000/storage/seller/2024-12-31-6774161018896.webp", 
     *   "status": 200 
     * }, // Contains image URL for the seller's profile picture
     * 
     * "wallet": { 
     *   "id": 1, 
     *   "seller_id": 1, 
     *   "total_earning": 0, 
     *   "withdrawn": 0, 
     *   "commission_given": 0, 
     *   "pending_withdraw": 0, 
     *   "delivery_charge_earned": 0, 
     *   "collected_cash": 0, 
     *   "total_tax_collected": 0 
     * }, // Contains wallet data for the seller (earnings, withdrawals, etc.)
     * 
     * "shop": { 
     *   "id": 1, 
     *   "seller_id": 1, 
     *   "name": "Some Shed Studio", 
     *   "slug": "some-shed-studio-2", 
     *   "address": "Addison, TX, USA", 
     *   "contact": "+918780464588", 
     *   "image": "2025-01-16-67892b7235bfc.webp", 
     *   "banner": "2025-01-17-678a8ca45a9b0.webp",
     *   "announcement": "<p>Discover the allure of live edge wood...</p>", 
     *   "headline": "Providing live edge wood, custom furniture and artwork", 
     *   "vacation_status": false,
     *   "temporary_close": false
     * } // Contains shop details including name, address, banner, and announcement message
     * }
     */
    public function getSellerInfo(Request $request): JsonResponse
    {
        $seller = $request->seller;
        $data = Seller::with(['wallet', 'shop'])->withCount(['product', 'orders' => function ($query) use ($seller) {
            $query->where(['seller_id' => $seller['id'], 'seller_is' => ($seller['id'] == 0 ? 'admin' : 'seller')]);
        }])->find($seller['id']);

        // Hide sensitive fields
        $data->makeHidden(['password', 'remember_token', 'auth_token', 'gst', 'cm_firebase_token', 'storage']);

        // Adding extra config data
        $data['free_delivery_features_status'] = getWebConfig(name: 'free_delivery_status');
        $data['free_delivery_responsibility'] = getWebConfig(name: 'free_delivery_responsibility');
        $data['minimum_order_amount_by_seller'] = getWebConfig(name: 'minimum_order_amount_by_seller');
        $data['minimum_order_amount'] = \App\Utils\Convert::default($data->minimum_order_amount);
        $data['free_delivery_over_amount'] = \App\Utils\Convert::default($data->free_delivery_over_amount);

        return response()->json($data, 200);
    }

    /** /api/farmto/sellers/map?ne_lat=38.532540856796636&ne_lng=-118.8224974390625&sw_lat=37.012920342603884&sw_lng=-125.6669798609375&page=1&limit=8&search=shop+name
     * Get shops/vendors based on map bounds via API
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getShopsInMap(Request $request): JsonResponse
    {
        // Validate bounds parameters
        $request->validate([
            'ne_lat' => 'nullable|numeric',
            'ne_lng' => 'nullable|numeric',
            'sw_lat' => 'nullable|numeric',
            'sw_lng' => 'nullable|numeric',
            'search' => 'nullable|string',
            'limit' => 'nullable|integer|min:1|max:50',
            'category_id' => 'nullable|integer',
            'page' => 'nullable|integer'
        ]);
        
        // Build query for shops
        $query = Shop::active()
        ->withCount(['products' => function ($query) {
            $query->active();
        }])
        ->with(['seller' => function ($query) {
            $query->with('product', function ($query) {
                $query->active()->with('reviews', function ($query) {
                    $query->active();
                });
            })->withCount(['orders']);
        }])
        ->with('businessCategory');

        // Apply search filter if provided
        if ($request->has('search') && $request->search) {
            $key = explode(' ', $request->search);
            $query->where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->orWhere('name', 'like', "%{$value}%");
                }
            });
        } 
        // Apply state filter if provided
        elseif ($request->has('state') && $request->state) {
            $query->where(function($q) use ($request) {
                $q->where('address', 'like', "%, {$request->state} %")
                ->orWhere('address', 'like', "%, {$request->state},%")
                ->orWhere('address', 'like', "%,{$request->state},%")
                ->orWhere('address', 'like', "%,{$request->state} %");
            });
        }
        // Apply bounds filter if no search or state filter
        elseif ($request->has('ne_lat') && $request->has('ne_lng') && $request->has('sw_lat') && $request->has('sw_lng')) {
            // Latitude query remains unchanged - always use sw_lat to ne_lat range
            $query->whereRaw('CAST(latitude AS DECIMAL(10,8)) BETWEEN ? AND ?', [
                $request->sw_lat, $request->ne_lat
            ]);
            
            // Check if the view crosses the antimeridian (International Date Line)
            if ($request->sw_lng > $request->ne_lng) {
                // When crossing the antimeridian, we need to use OR logic instead of BETWEEN
                $query->where(function($q) use ($request) {
                    $q->whereRaw('CAST(longitude AS DECIMAL(11,8)) >= ?', [$request->sw_lng])
                    ->orWhereRaw('CAST(longitude AS DECIMAL(11,8)) <= ?', [$request->ne_lng]);
                });
            } else {
                // Standard case - no date line crossing
                $query->whereRaw('CAST(longitude AS DECIMAL(11,8)) BETWEEN ? AND ?', [
                    $request->sw_lng, $request->ne_lng
                ]);
            }
        }
        
        // Apply category filter if provided
        if ($request->has('category_id') && $request->category_id) {
            $query->where('business_category_id', $request->category_id);
        }
        
        // Get shops and process them
        $shopsData = $query->get();
        
        // Process shop data with additional calculated fields
        $processedShops = $shopsData->map(function ($shop) {
            // Add seller data
            $shop->orders_count = $shop->seller->orders_count ?? 0;

            // Process reviews
            $productReviews = $shop->seller->product->pluck('reviews')->collapse();
            $productReviews = $productReviews->where('status', 1);
            $shop->avg_rating = $productReviews->avg('rating') ?? 0;
            $shop->rating_count = $productReviews->count();
            $shop->total_rating = $productReviews->sum('rating');

            // Format image URLs
            $shop->image_full_url = getStorageImages(path: $shop->image_full_url, type: 'shop');
            $shop->banner_full_url = getStorageImages(path: $shop->banner_full_url, type: 'shop-banner');
            
            // Add simplified view data
            $shop->info_window = view('components.producer.thumbnail', [
                'shop' => $shop,
                'attributes' => collect([]),
                'showAddress' => true
            ])->render();
            
            return $shop;
        });

        // Apply sorting if needed
        if ($request->has('order_by')) {
            if ($request->order_by == 'asc') {
                $processedShops = $processedShops->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE);
            } else if ($request->order_by == 'desc') {
                $processedShops = $processedShops->sortByDesc('name', SORT_NATURAL | SORT_FLAG_CASE);
            } else if ($request->order_by == 'highest-products') {
                $processedShops = $processedShops->sortByDesc('products_count');
            } else if ($request->order_by == 'lowest-products') {
                $processedShops = $processedShops->sortBy('products_count');
            } else if ($request->order_by == 'rating-high-to-low') {
                $processedShops = $processedShops->sortByDesc('avg_rating');
            } else if ($request->order_by == 'rating-low-to-high') {
                $processedShops = $processedShops->sortBy('avg_rating');
            }
        } else {
            // Default: priority-wise vendors
            $processedShops = ProductManager::getPriorityWiseVendorQuery($processedShops);
        }

        // Get per page limit
        $perPage = $request->limit ?? 12;
        $page = $request->page ?? 1;
        
        // Create a paginator from the collection
        $currentPageItems = $processedShops->slice(($page - 1) * $perPage, $perPage)->values();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageItems,
            $processedShops->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Return JSON response with pagination data
        return response()->json([
            'status' => 'success',
            'total' => $paginator->total(),
            'shops' => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'next_page_url' => $paginator->nextPageUrl(),
                'prev_page_url' => $paginator->previousPageUrl(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'links' => $paginator->linkCollection()->toArray()
            ]
        ]);
    }

    public function getProducerHighlights(Request $request): JsonResponse
    {
        $vendors = Shop::active()
            ->withCount(['products' => function ($query) {
                $query->active();
            }])
            ->when(isset($request['shop_name']), function ($query) use ($request) {
                $key = explode(' ', $request['shop_name']);
                return $query->where(function ($q) use ($key) {
                    foreach ($key as $value) {
                        $q->orWhere('name', 'like', "%{$value}%");
                    }
                });
            })
            ->with('seller', function ($query) {
                $query->with('product', function ($query) {
                    $query->active()->with('reviews', function ($query) {
                        $query->active();
                    });
                })->withCount(['orders']);
            })->limit(3)
            ->get()
            ->each(function ($shop) {
                $shop->orders_count = $shop->seller->orders_count;

                $productReviews = $shop->seller->product->pluck('reviews')->collapse();
                $productReviews = $productReviews->where('status', 1);
                $shop->average_rating = $productReviews->avg('rating');
                $shop->review_count = $productReviews->count();
                $shop->total_rating = $productReviews->sum('rating');

                $positiveReviewsCount = $productReviews->where('rating', '>=', 4)->count();
                $shop->positive_review = ($shop->review_count !== 0) ? ($positiveReviewsCount * 100) / $shop->review_count : 0;

                $currentDate = date('Y-m-d');
                $startDate = date('Y-m-d', strtotime($shop['vacation_start_date']));
                $endDate = date('Y-m-d', strtotime($shop['vacation_end_date']));
                $shop->is_vacation_mode_now = $shop['vacation_status'] && ($currentDate >= $shop['vacation_start_date']) && ($currentDate <= $shop['vacation_end_date']) ? 1 : 0;
                return $shop;
            });


        return response()->json([
            'vendors' => $vendors
        ]);
    }

    
}
