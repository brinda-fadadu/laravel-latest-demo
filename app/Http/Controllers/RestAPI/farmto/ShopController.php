<?php

namespace App\Http\Controllers\RestAPI\farmto;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\ShopCategory;
use App\Models\Seller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Category;
use App\Utils\CategoryManager;
use App\Models\Post;
use App\Services\ShopFollowerService;
use App\Utils\ProductManager;
use App\Contracts\Repositories\PageRepositoryInterface;
use App\Contracts\Repositories\ShopFollowerRepositoryInterface;
use App\Http\Controllers\Vendor\ShopFaqsController;
use App\Http\Controllers\Vendor\ShopSocialMediaSettingsController;
use App\Http\Controllers\Vendor\ShopCertificateController;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function __construct(
        private readonly ShopFollowerRepositoryInterface $shopFollowerRepo,
        private readonly ShopFollowerService $shopFollowerService,
        private readonly Shop $shop,
        private readonly ShopCategory $shopCategory,
        private readonly PageRepositoryInterface $pageRepo,
        private readonly ShopCertificateController $shopCertificateController,
        private readonly ShopFaqsController $shopFaqController,
        private readonly ShopSocialMediaSettingsController $shopSocialMediaSettingsController

    ) {}

    /**
     * Builds a query for shops with optional location and filters.
     */
    private function buildShopQuery(
        array $params = []
    ) {
        $latitude = $params['latitude'] ?? null;
        $longitude = $params['longitude'] ?? null;
        $radius = $params['radius'] ?? null;
        $search = $params['search'] ?? null;
        $user_timezone = $params['user_timezone'] ?? null;
        $open_now = $params['open_now'] ?? false;
        $filters = $params['filters'] ?? [];
        $relations = $params['relations'] ?? [];
    
        // Base query with optional filters
        $query = $this->shop->with($relations)
            ->when(isset($filters['category']), function ($query) use ($filters) {
                $categories = explode(',', $filters['category']);
                $query->whereIn('business_category_id', $categories);
            })
            ->when(isset($latitude, $longitude, $radius), function ($query) use ($latitude, $longitude, $radius) {
                $query->whereRaw("
                    (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))
                <= ?", [$latitude, $longitude, $latitude, $radius]);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('address', 'like', '%' . $search . '%');
                });
            });
    
        if (filter_var($open_now, FILTER_VALIDATE_BOOLEAN) && !empty($user_timezone)) {
            $query = $this->applyOpenNowFilter($query, $user_timezone);
        }
    
        return $query;
    }

    private function applyOpenNowFilter($query, $user_timezone)
    {
        return $query->where(function ($query) use ($user_timezone) {
            // Here, we are adding a filter to check if the shop is open now for each shop instance.
            // We are assuming `get()` fetches all the shops in the query context.
            $shops = $query->get(); // Retrieve all shops in the query
    
            $openShops = $shops->filter(function ($shop) use ($user_timezone) {
                return \App\Utils\Shop::isShopOpen($shop, $user_timezone);
            });
    
            // Ensure the query only returns the shops that are open
            if ($openShops->isNotEmpty()) {
                // Filter the query by the IDs of the open shops
                $query->whereIn('id', $openShops->pluck('id'));
            } else {
                // No open shops, return no results
                $query->whereIn('id', []);
            }
        });
    }
    
    /**
     * Finds shops based on optional location and filters with offset and limit.
     */
    public function findByLocationAndFilters(array $params = [])
    {
        return $this->buildShopQuery($params)
            ->offset($params['offset'] ?? 0)
            ->limit($params['limit'] ?? 10)
            ->get();
    }

    /**
     * @queryParam latitude float The latitude for location-based filtering. Optional.
     * @queryParam longitude float The longitude for location-based filtering. Optional.
     * @queryParam search string The search term to filter shops by name or address. Optional.
     * @queryParam category string Comma-separated list of categories to filter shops by. Optional.
     * @queryParam offset int The number of records to skip. Default is 0.
     * @queryParam limit int The number of records to return. Default is 10.
     * @queryParam open_now boolean Filter shops that are currently open. Default is false. Optional.
     * @queryParam user_timezone string The user's timezone (e.g., "Asia/Kolkata") to determine shop open status. Optional.
     *
     * @response 200 scenario="Shops found successfully" {
     *     "total_size": 1,
     *     "limit": 1,
     *     "offset": 0,
     *     "shops": [
     *         {
     *             "id": 1,
     *             "seller_id": 1,
     *             "name": "Some Shed Studio",
     *             "slug": "some-shed-studio-2",
     *             "address": "Addison Airport (ADS), Jimmy Doolittle Drive, Addison, TX, USA",
     *             "contact": "+123",
     *             "offer_banner": null,
     *             "title": "Some Shed",
     *             "announcement": "<p>...</p>",
     *             "headline": "Providing live edge wood, custom furniture and artwork",
     *             "description": "Descriptions",
     *             "latitude": "32.9682062",
     *             "longitude": "-96.833828",
     *             "vacation_start_date": "2025-01-06",
     *             "vacation_end_date": "2025-01-13",
     *             "vacation_note": "Vacation note",
     *             "vacation_status": false,
     *             "temporary_close": false,
     *             "banner": "2025-01-17-678a8ca45a9b0.webp",
     *             "banner_storage_type": "public",
     *             "size": "500-1000",
     *             "employees": "1-5",
     *             "sunday_hour": "00:00 - 16:00",
     *             "monday_hour": "09:00 - 08:00",
     *             "tuesday_hour": "12:00 - 06:00",
     *             "wednesday_hour": "00:00 - 00:00",
     *             "thursday_hour": "closed",
     *             "friday_hour": "closed",
     *             "saturday_hour": "12:00 - 07:00",
     *             "business_category_id": 20,
     *             "image_full_url": {
     *                 "path": "http://127.0.0.1:8000/storage/shop/2025-01-16-67892b7235bfc.webp",
     *             },
     *             "bottom_banner_full_url": {
     *                 "path": "http://127.0.0.1:8000/storage/shop/banner/2025-01-05-677a28b912945.webp",
     *             },
     *             "offer_banner_full_url": {
     *                 "path": null,
     *             },
     *             "banner_full_url": {
     *                 "path": "http://127.0.0.1:8000/storage/shop/banner/2025-01-17-678a8ca45a9b0.webp",
     *             },
     *             "business_category": {
     *                 "id": 20,
     *                 "name": "Other",
     *             }
     *         }
     *     ]
     * }
     * @response 400 scenario="Invalid request parameters" {
     *     "error": "Invalid latitude, longitude, or other parameters"
     * }
     */
    public function getShopsList(Request $request)
    {
        $params = [
            'latitude' => $request->get('latitude'),
            'longitude' => $request->get('longitude'),
            'radius' => 50,  // Default radius value
            'filters' => $request->only(['category']),
            'relations' => ['businessCategory'],
            'offset' => (int) $request->get('offset', 0),  // Default offset value
            'limit' => (int) $request->get('limit', DEFAULT_DATA_LIMIT),  // Default limit value
            'search' => $request->get('search'),
            'user_timezone' => $request->get('user_timezone'),
            'open_now' => $request->get('open_now'),
        ];
    
        // Fetch shops based on the parameters provided
        $shops = $this->findByLocationAndFilters($params);
    
        // Calculate the total number of shops for pagination
        $totalSize = $this->buildShopQuery($params)->count();
    
        // Return the response with total size, limit, offset, and shops list
        return response()->json([
            'total_size' => $totalSize,
            'limit' => $params['limit'],
            'offset' => $params['offset'],
            'shops' => $shops,
        ]);
    }  


    /**
     * @queryParam none No parameters are required for this endpoint.
     *
     * @response 200 scenario="Categories retrieved successfully" {
     *     "categories": [
     *         {
     *             "id": 1,
     *             "name": "Holding Company",
     *             "slug": "holding-company",
     *             "description": "",
     *             "icon": null,
     *             "icon_storage_type": null,
     *             "parent_id": null,
     *             "created_at": null,
     *             "updated_at": null,
     *             "icon_full_url": {
     *                 "key": null,
     *                 "path": null,
     *                 "status": 404
     *             }
     *         }
     *     ]
     * }
     */
    public function getShopCategoriesList()
    {
        $allCategories = $this->shopCategory->get();
        return response()->json([
            'categories' => $allCategories,
            'message' => 'Categories retrieved successfully'
        ]);
    }

    /**
    * @queryParam shop_id for get by shop
    **/
    public function getShopById($id, Request $request)
    {
        $shop = $this->shop->find($id);
        $shopId = $id;
        // If shop is not found, return a 404 response
        if (!$shop) {
            return response()->json([
                'message' => 'Shop not found'
            ], 404);
        }

        $sellerId = $shop->seller_id;
        $seller = $shop ? Seller::where('id', $sellerId)
            ->first(['id', 'f_name', 'l_name', 'phone', 'image', 'minimum_order_amount']) : null;

        $productUserID = $id == 0 ? $id : Shop::where('id', $id)->first()->seller_id;
        $sellerType = $id == 0 ? 'admin' : 'seller';

        $shopAllProducts = ProductManager::getAllProductsData($request, $productUserID, $sellerType);
        $productListData = ProductManager::getProductListData($request, $productUserID, $sellerType);
        $categories = self::getShopCategories(products: $shopAllProducts);

        $productIds = $shopAllProducts->pluck('id')->toArray();

        $avgRating = Review::active()->whereIn('product_id', $productIds)->avg('rating');
        $totalReview = Review::active()->whereIn('product_id', $productIds)->count();
      
        //$shopInfoArray = self::getShopInfoArray(shopId: $id, shopProducts: $shopAllProducts, sellerType: $sellerType, sellerId: $productUserID);

        $totalOrder = Order::when($sellerType == 'admin', function ($query) {
            return $query->where(['seller_is' => 'admin']);
        })->when($sellerType == 'seller', function ($query) use ($sellerId) {
            return $query->where(['seller_is' => 'seller', 'seller_id' => $sellerId]);
        })->where('order_type', 'default_type')->count();

        $inhouseVacation = getWebConfig(name: 'vacation_add');
        $temporaryClose = getWebConfig(name: 'temporary_close');

        if ($shopId == 0) {
            $shop = ['id' => 0, 'name' => getWebConfig(name: 'company_name')];
        } else {
            $shop = Shop::with(['businessCategory', 'seller'])->where('id', $shopId)->first();
        }

        $businessCategory = $shop->businessCategory?->name ?? '';

        $faqs = $this->shopFaqController->getFaqs($shopId);
        $socialLinks = $this->shopSocialMediaSettingsController->getSocialMedias($shopId);
        $certificates = $this->shopCertificateController->getCertificates($shopId);

        $shopInfoBlock = $this->pageRepo->getFirstWhere(['shop_id' =>  $shopId,'type'=> 'shop-info','status'=>1]);
        $shopPages = $this->pageRepo->getListWhere(
            filters: ['shop_id' => $shopId, 'type' => 'shop-custom-page', 'status' => 1],
            dataLimit: 5
        );
        
        return [
            'id' => $shopId,
            'name' => $shopId == 0 ? getWebConfig(name: 'company_name') : Shop::where('id', $shopId)->first()->name,
            'seller_id' => $shopId == 0 ? 0 : $shop?->seller_id,
            'average_rating' => $avgRating,
            'total_review' => $totalReview,
            'total_order' => $totalOrder,
            'current_date' => date('Y-m-d'),
            'vacation_start_date' => $shopId == 0 ? $inhouseVacation['vacation_start_date'] : date('Y-m-d', strtotime($shop->vacation_start_date)),
            'vacation_end_date' => $shopId == 0 ? $inhouseVacation['vacation_end_date'] : date('Y-m-d', strtotime($shop->vacation_end_date)),
            'temporary_close' => $shopId == 0 ? $temporaryClose['status'] : $shop->temporary_close,
            'vacation_status' => $shopId == 0 ? $inhouseVacation['status'] : $shop->vacation_status,
            'banner_full_url' => $shopId == 0 ? $inhouseVacation['status'] : $shop->banner_full_url,
            'bottom_banner' => $shopId == 0 ? getWebConfig(name: 'bottom_banner') : $shop->bottom_banner,
            'bottom_banner_full_url' => $shopId == 0 ? getWebConfig(name: 'bottom_banner') : $shop->bottom_banner_full_url,
            'image_full_url' => $shopId == 0 ? $inhouseVacation['status'] : $shop->image_full_url,
            'minimum_order_amount' => $shopId == 0 ? getWebConfig(name: 'minimum_order_amount') : $shop->seller->minimum_order_amount,
            'headline' => $shopId == 0 ? '' : $shop->headline,
            'address' => $shopId == 0 ? '' : $shop->address,
            'announcement'  => $shopId == 0 ? '' : $shop->announcement,
            'sunday_hour'    => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->sunday_hour),
            'monday_hour'    => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->monday_hour),
            'tuesday_hour'   => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->tuesday_hour),
            'wednesday_hour' => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->wednesday_hour),
            'thursday_hour'  => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->thursday_hour),
            'friday_hour'    => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->friday_hour),
            'saturday_hour'  => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->saturday_hour),
            'faqs' =>  $shopId == 0 ? [] : $faqs,
            'social_medias'=> $shopId == 0 ? [] : $socialLinks,
            'certificates' => $shopId == 0 ? [] : $certificates,
            'slug' => $shopId == 0 ? 0 : $shop->slug,
            'business_category' =>  $shopId == 0 ? '' : $businessCategory,
            'size' => $shopId == 0 ? '' : $shop->size,
            'employees' => $shopId == 0 ? '' : $shop->employees,
            'latitude' => $shopId == 0 ? '' : $shop->latitude,
            'longitude' => $shopId == 0 ? '' : $shop->longitude,
            'contact' => $shopId == 0 ? '' : $shop->contact,
            'shopInfoBlock' => $shopInfoBlock,
            'shopPages'=> $shopPages,
            'posts' => Post::where('seller_id', $shopId)
                ->where('status', 'active')
                ->latest()
                ->get(),
            'seller' => $shop->seller

        ];
    }

    public function formatTimeToAMPM($timeString)
    {
        // Check if the string contains "closed"
        if (stripos($timeString, 'closed') !== false) {
            return 'Closed';  // Return "Closed" if the string indicates it's closed
        }

        // Split the time string into start and end times (e.g., "00:00 - 16:00")
        $times = explode(' - ', $timeString);

        // Check if the time range format is valid
        if (count($times) != 2) {
            return 'Invalid time range';  // If there is no "-" or incorrect format, return an error
        }

        // Convert both times and return the formatted result
        return $this->convertToAMPM($times[0]) . ' - ' . $this->convertToAMPM($times[1]);
    }

    public function convertToAMPM($time)
    {
        $timeObj = \DateTime::createFromFormat('H:i', $time);  // Using global DateTime class
        return $timeObj->format('h:i A');  // Format it in 12-hour format with AM/PM
    }

    public function getShopCategories($products)
    {
        $categoryInfoDecoded = [];
        foreach ($products->pluck('category_ids')->toArray() as $info) {
            $categoryInfoDecoded[] = json_decode($info, true);
        }

        $categoryIds = [];
        foreach ($categoryInfoDecoded as $decoded) {
            foreach ($decoded as $info) {
                $categoryIds[] = $info['id'];
            }
        }

        $categories = Category::with(['product' => function ($query) {
            return $query->active()->withCount(['orderDetails']);
        }])->with(['childes.childes'])->where('position', 0)->whereIn('id', $categoryIds)->get();
        return CategoryManager::getPriorityWiseCategorySortQuery(query: $categories);
    }

    public function getShopInfoArray($shopId, $shopProducts, $sellerType, $sellerId): array
    {
        $totalOrder = Order::when($sellerType == 'admin', function ($query) {
            return $query->where(['seller_is' => 'admin']);
        })->when($sellerType == 'seller', function ($query) use ($sellerId) {
            return $query->where(['seller_is' => 'seller', 'seller_id' => $sellerId]);
        })->where('order_type', 'default_type')->count();

        $inhouseVacation = getWebConfig(name: 'vacation_add');
        $temporaryClose = getWebConfig(name: 'temporary_close');

        if ($shopId == 0) {
            $shop = ['id' => 0, 'name' => getWebConfig(name: 'company_name')];
        } else {
            $shop = Shop::with(['businessCategory', 'seller'])->where('id', $shopId)->first();
        }

        $businessCategory = $shop->businessCategory?->name ?? '';

        $getProductIDs = $shopProducts->pluck('id')->toArray();
        $faqs = $this->shopFaqController->getFaqs($shopId);
        $socialLinks = $this->shopSocialMediaSettingsController->getSocialMedias($shopId);
        $certificates = $this->shopCertificateController->getCertificates($shopId);

        $shopInfoBlock = $this->pageRepo->getFirstWhere(['shop_id' =>  $shopId,'type'=> 'shop-info','status'=>1]);
        $shopPages = $this->pageRepo->getListWhere(
            filters: ['shop_id' => $shopId, 'type' => 'shop-custom-page', 'status' => 1],
            dataLimit: 5
        );

        return [
            'id' => $shopId,
            'name' => $shopId == 0 ? getWebConfig(name: 'company_name') : Shop::where('id', $shopId)->first()->name,
            'seller_id' => $shopId == 0 ? 0 : $shop?->seller_id,
            'average_rating' => Review::active()->where('status', 1)->whereIn('product_id', $getProductIDs)->avg('rating'),
            'total_review' => Review::active()->where('status', 1)->whereIn('product_id', $getProductIDs)->count(),
            'total_order' => $totalOrder,
            'current_date' => date('Y-m-d'),
            'vacation_start_date' => $shopId == 0 ? $inhouseVacation['vacation_start_date'] : date('Y-m-d', strtotime($shop->vacation_start_date)),
            'vacation_end_date' => $shopId == 0 ? $inhouseVacation['vacation_end_date'] : date('Y-m-d', strtotime($shop->vacation_end_date)),
            'temporary_close' => $shopId == 0 ? $temporaryClose['status'] : $shop->temporary_close,
            'vacation_status' => $shopId == 0 ? $inhouseVacation['status'] : $shop->vacation_status,
            'banner_full_url' => $shopId == 0 ? $inhouseVacation['status'] : $shop->banner_full_url,
            'bottom_banner' => $shopId == 0 ? getWebConfig(name: 'bottom_banner') : $shop->bottom_banner,
            'bottom_banner_full_url' => $shopId == 0 ? getWebConfig(name: 'bottom_banner') : $shop->bottom_banner_full_url,
            'image_full_url' => $shopId == 0 ? $inhouseVacation['status'] : $shop->image_full_url,
            'minimum_order_amount' => $shopId == 0 ? getWebConfig(name: 'minimum_order_amount') : $shop->seller->minimum_order_amount,
            'headline' => $shopId == 0 ? '' : $shop->headline,
            'address' => $shopId == 0 ? '' : $shop->address,
            'announcement'  => $shopId == 0 ? '' : $shop->announcement,
            'sunday_hour'    => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->sunday_hour),
            'monday_hour'    => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->monday_hour),
            'tuesday_hour'   => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->tuesday_hour),
            'wednesday_hour' => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->wednesday_hour),
            'thursday_hour'  => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->thursday_hour),
            'friday_hour'    => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->friday_hour),
            'saturday_hour'  => $shopId == 0 ? '' : $this->formatTimeToAMPM($shop->saturday_hour),
            'faqs' =>  $shopId == 0 ? [] : $faqs,
            'social_medias'=> $shopId == 0 ? [] : $socialLinks,
            'certificates' => $shopId == 0 ? [] : $certificates,
            'slug' => $shopId == 0 ? 0 : $shop->slug,
            'business_category' =>  $shopId == 0 ? '' : $businessCategory,
            'size' => $shopId == 0 ? '' : $shop->size,
            'employees' => $shopId == 0 ? '' : $shop->employees,
            'latitude' => $shopId == 0 ? '' : $shop->latitude,
            'longitude' => $shopId == 0 ? '' : $shop->longitude,
            'contact' => $shopId == 0 ? '' : $shop->contact,
            'shopInfoBlock' => $shopInfoBlock,
            'shopPages'=> $shopPages,
            'posts' => Post::where('seller_id', $shopId)
                ->where('status', 'active')
                ->latest()
                ->get(),
            'seller' => $shop->seller

        ];
    }

    ///api/farmto/shop/follow
    /*
    $header
        Authorization: Bearer {token}
        Accept: application/json
        $body
        {
            "shop_id": 431
        } 
        */
    public function followOrUnfollowShop(Request $request)
    {
        $request->validate([
            'shop_id' => 'required|integer|exists:shops,id',
        ]);
  
        if (auth('seller')->check()){
            return response()->json([
                'message' => translate("login_first"),
                'value' => 0,
            ]);
        }

        $shop = $this->shop->find($shopId);

        $customerId = auth()->user()->id;
        $shopFollower = $this->shopFollowerRepo->getFirstWhere(params: ['user_id' => $customerId ,'shop_id' => $request['shop_id']]);
        if ($shopFollower) {
            $this->shopFollowerRepo->delete(params:['id' => $shopFollower['id']]);
            $followers = $this->shopFollowerRepo->getListWhere(filters: ['shop_id' => $request['shop_id']],dataLimit: 'all')->count();
            $text = theme_asset(path: "assets/img/svg_icon/Favorite.svg");
            $message = translate("unfollow_successfully")."!";
            $value = 2 ;
        }else{
            $this->shopFollowerRepo->add(
                data: $this->shopFollowerService->getAddData($customerId,shopId:$request['shop_id'],)
            );
            $followers = $this->shopFollowerRepo->getListWhere(filters: ['shop_id' => $request['shop_id']],dataLimit: 'all')->count();
            $text = theme_asset(path: "assets/img/svg_icon/Favorite-filled.svg");
            $message = translate("follow_successfully")."!";
            $value = 1 ;
        }

        return response()->json([
            'text' => $text,
            'message' => $message,
            'value' => $value,
            'followers' => $followers,
        ]);
      
    }

    public function getPosts($id, Request $request)
    {
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 10);

        $posts = Post::where('seller_id', $id)
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        if ($posts->isEmpty()) {
            return response()->json([
                'message' => translate("no_posts_found"),
                'posts' => []
            ], 404);
        }

        return response()->json([
            'posts' => $posts
        ]);
    }


    

}
