<?php

namespace App\Http\Controllers\RestAPI\farmto;

use App\Traits\CacheManagerTrait;
use App\Traits\EmailTemplateTrait;
use App\Traits\InHouseTrait;
use App\Utils\BrandManager;
use App\Utils\CategoryManager;
use App\Utils\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\DealOfTheDay;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Http\Requests\Request;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Review;
use App\Models\Blog;
use App\Models\Shop;
use App\Models\CustomerStory;
use App\Utils\ProductManager;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{

    use CacheManagerTrait;

    public function __construct(
        private readonly Product      $product,
        private readonly Order        $order,
        private readonly OrderDetail  $orderDetails,
        private readonly Category     $category,
        private readonly Seller       $seller,
        private readonly Review       $review,
        private readonly DealOfTheDay $dealOfTheDay,
        private readonly Banner       $banner,
    )
    {
    }

    public function getSearchedProducts(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required',
        ], [
            'name.required' => 'Product name is required!',
        ]);

        $result = ProductManager::getSearchProductsForWeb($request['name'], $request['category_id'] ?? 'all');
        $products = $result['products'];
        if ($products == null) {
            $result = ProductManager::getTranslatedProductSearchForWeb($request['name'], $request['category_id'] ?? 'all');
            $products = $result['products'];
        }

        $sellers = Shop::where(function ($query) use ($request) {
            $query->orWhere('name', 'like', "%{$request['name']}%");
        })->whereHas('seller', function ($query) {
            return $query->where(['status' => 'approved']);
        })->with('products', function ($query) {
            return $query->active()->where('added_by', 'seller');
        })->get();

        $product_ids = [];
        foreach ($sellers as $seller) {
            if (isset($seller->product) && $seller->product->count() > 0) {
                $ids = $seller->product->pluck('id');
                array_push($product_ids, ...$ids);
            }
        }

        $companyName = getWebConfig(name: 'company_name');
        if (strpos($request['name'], $companyName) !== false) {
            $ids = Product::active()->Where('added_by', 'admin')->pluck('id');
            array_push($product_ids, ...$ids);
        }

        $seller_products = Product::active()->withCount('reviews')->whereIn('id', $product_ids)
            ->orderByRaw("LOCATE('{$request['name']}', name), name")->get();

        return response()->json([
            'products' => $products,
            'seller_products' => $seller_products,
            'seller_products_count' => $seller_products->count(),
        ]);
    }


    /**
     * @queryParam slug for get by product slug
     **/
    public function getHomePageData(Request $request): JsonResponse
    {
        $brands = $this->cachePriorityWiseBrandList();
        $homeCategories = $this->cacheHomeCategoriesList();
        $topRatedProducts = $this->cacheTopRatedProductList();
        $latestProductsList = $this->cacheHomePageLatestProductList();
        $bestSellProduct = $this->cacheBestSellProductList();
        $recommendedProduct =NULL;// $this->cacheHomePageRandomSingleProductItem();
        $bannerTypeMainBanner = $this->cacheBannerForTypeMainBanner();
        $bannerTypeMainSectionBanner = $this->cacheBannerTable(bannerType: 'Main Section Banner');

        $topVendorsList = ProductManager::getPriorityWiseTopVendorQuery($this->cacheHomePageTopVendorsList());
        $bannerTypeFooterBanner = $this->cacheBannerTable(bannerType: 'Footer Banner', dataLimit: 10);
        $clearanceSaleProducts = $this->cacheHomePageClearanceSaleProducts();

        $categories = CategoryManager::getCategoriesWithCountingAndPriorityWiseSorting();
        $userId = Auth::guard('customer')->user() ? Auth::guard('customer')->id() : 0;
        $flashDeal = ProductManager::getPriorityWiseFlashDealsProductsQuery(userId: $userId);
        $current_date = date('Y-m-d H:i:s');
        $blogs = Blog::getBlogsHomepage();
        $reviews = Review::getReviewsHomepage();
        $featured_stories = CustomerStory::getFeaturedStories();

        $bestSellProduct = $bestSellProduct->count() == 0 ? $latestProductsList : $bestSellProduct;
        $topRatedProducts = $topRatedProducts->count() == 0 ? $bestSellProduct : $topRatedProducts;

        $featuredProductsList = ProductManager::getPriorityWiseFeaturedProductsQuery(query: $this->product->active()->with(['clearanceSale' => function($query) {
            return $query->active();
        }]), dataLimit: 12);
        $newArrivalProducts = ProductManager::getPriorityWiseNewArrivalProductsQuery(query: $this->product->active()->with(['clearanceSale' => function($query) {
            return $query->active();
        }]), dataLimit: 8);

        $dealOfTheDay = DealOfTheDay::with(['product' => function($query) {
                            return $query->active()->with(['clearanceSale' => function($query) {
                                return $query->active();
                            }]);
                        }])
                        ->join('products', 'products.id', '=', 'deal_of_the_days.product_id')
                        ->select('deal_of_the_days.*', 'products.unit_price')
                        ->where('products.status', 1)
                        ->where('deal_of_the_days.status', 1)
                        ->first();

        $response = [
            'brands' => $brands,
            'homeCategories' => $homeCategories,
            'topRatedProducts' => $topRatedProducts,
            'latestProducts' => $latestProductsList,
            'bestSellProduct' => $bestSellProduct,
            'recommended_product' => $recommendedProduct,
            'bannerTypeMainBanner' => $bannerTypeMainBanner,
            'bannerTypeMainSectionBanner' => $bannerTypeMainSectionBanner,
            'bannerTypeFooterBanner' => $bannerTypeFooterBanner,
            'clearanceSaleProducts' => $clearanceSaleProducts,
            'topVendorsList' => $topVendorsList,
            'bannerTypeMainSectionBanner' => $bannerTypeMainSectionBanner,
            'categories' => $categories,
            'flashDeal' => $flashDeal,
            'blogs' => $blogs,
            'reviews' => $reviews,
            'featuredStories' => $featured_stories,
            'featuredProducts' => $featuredProductsList,
            'newArrivalProducts' => $newArrivalProducts,
            'dealOfTheDay' => $dealOfTheDay,
        ];

        return response()->json($response, 200);
       
    }
}
