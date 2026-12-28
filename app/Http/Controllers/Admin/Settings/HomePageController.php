<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Enums\ViewPaths\Admin\HomePage;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Admin\AddonRequest;
use App\Services\AddonService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use App\Models\BusinessSetting;
use App\Utils\ProductManager;
use App\Models\Product;
use App\Models\Category;
use App\Models\Seller;
use App\Models\Blog;
use App\Models\Post;
use App\Models\Shop;
use App\Models\Tag;
use App\Models\BlogTag;
use App\Models\HomeSection;
use App\Models\Review;
use Carbon\Carbon;

use App\Traits\FileManagerTrait;


class HomePageController extends BaseController
{
    use FileManagerTrait;

      public function __construct(
        private readonly Product      $product,
    ) {
    }
    /**
     * @param Request|null $request
     * @param string|null $type
     * @return View Index function is the starting point of a controller
     * Index function is the starting point of a controller
     */
    public function index(Request|null $request, string $type = null): View
    {
        return $this->getView();
    }

    public function getView(): View
    {
        $addons = self::getDirectories();
        return view(AddonSetup::VIEW[VIEW], compact('addons'));
    }

    public function home()//: View
    {
        $home_page_settings = BusinessSetting::where('type', 'home_page_settings')->first();
        $home_sections = HomeSection::orderBy('position')->get();
        $templates = $this->getTemplates();

        if ($home_page_settings) {
            $home_page_settings = $home_page_settings ? json_decode($home_page_settings->value, true) : [];
        } else {
            $home_page_settings = [
                'banner_section' => true,
                'category_section' => true,
                'flash_deal_section' => true,
                'top_sellers_section' => true,
                'best_sell_section' => true,
                'featured_product_section' => true,
                'blog_section' => true,
                'social_post_section' => true,
            ];
        }

        return view(HomePage::VIEW_HOME[VIEW], compact('home_page_settings', 'templates', 'home_sections'));
    }

    public function deleteHomeSection(Request $request): Redirector|Application|RedirectResponse
    {
        $sectionId = $request->input('section_id');

        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            $homeSection->delete();

            Cache::forget(CACHE_HOME_SECTIONS);
            return redirect()->back()->with('status', 'Section deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Section not found.');
        }
    }

    public function saveConfig(Request $request): JsonResponse
    {
        $sectionId = $request->input('p');
        $configData = $request->input('config_data', []);

        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            $homeSection->config = json_encode($configData);
            $homeSection->save();

            return response()->json(['message' => 'Configuration saved successfully.'], 200);
        } else {
            return response()->json(['message' => 'Section not found.'], 404);
        }
    }

    public function getConfig(Request $request): JsonResponse
    {
        $sectionId = $request->input('section_id');

        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            $configData = json_decode($homeSection->config, true);
            return response()->json(['config_data' => $configData], 200);
        } else {
            return response()->json(['message' => 'Section not found.'], 404);
        }
    }

    public function saveHomeSection(Request $request): Redirector|Application|RedirectResponse
    {
        $sectionName = $request->input('section_name');
        $template = $request->input('template');
        $description = $request->input('section_description');
        $isEnabled = $request->input('is_enabled')  ?? 0;

        //Get Highest Position
        $highestPosition = HomeSection::max('position');
        $newPosition = $highestPosition !== null ? $highestPosition + 1 : 1;

        $templates = $this->getTemplates();


        $homeSection = HomeSection::create([
            'section_name' => $sectionName,
            'template' => $template,
            'description' => $description,
            'is_enabled' => $isEnabled,
            'position' => $newPosition,
        ]);

        Cache::forget(CACHE_HOME_SECTIONS);

        Toastr::success('Section template saved successfully!');

        return redirect()->back();
    }

    public function updateSectionOrder(Request $request): JsonResponse
    {
        $sectionOrder = $request->input('sections', []);


        foreach ($sectionOrder as $position => $section) {
            HomeSection::where('id', $section['id'])->update(['position' => $position]);
        }

        Cache::forget(CACHE_HOME_SECTIONS);
        return response()->json(['message' => 'Section order updated successfully.'], 200);
    }

    public function updateHomeSection(Request $request): Redirector|Application|RedirectResponse
    {
        $sectionId = $request->input('section_id');
        $sectionName = $request->input('section_name');
        $template = $request->input('template');
        $description = $request->input('section_description');
        $isEnabled = $request->input('is_enabled') ?? 0;

        $templates = $this->getTemplates();

        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            $homeSection->section_name = $sectionName;
            $homeSection->template = $template;
            $homeSection->description = $description;
            $homeSection->is_enabled = $isEnabled;

            // Update config field to sync section_name and description based on template type
            $config = json_decode($homeSection->config ?? '[]', true);

            // For producer spotlight (spotlight_deals template), use main_title and content_text
            if ($template === 'spotlight_deals') {
                $config['main_title'] = $sectionName;
                $config['content_text'] = $description;
            }
            // For top_producer_of_the_month template, use section_title and section_content
            elseif ($template === 'top_producer_of_the_month') {
                $config['section_title'] = $sectionName;
                $config['section_content'] = $description;
            }
            // For other templates, use section_title and section_description
            else {
                $config['section_title'] = $sectionName;
                $config['section_description'] = $description;
            }

            $homeSection->config = json_encode($config);
            $homeSection->save();

            // Clear all related caches
            Cache::forget(CACHE_HOME_SECTIONS);
            $cacheKey = $homeSection->getSectionCacheKey();
            if ($cacheKey) {
                Cache::forget($cacheKey);
            }

            Toastr::success('Section template updated successfully!');
        } else {
            Toastr::error('Section not found.');
        }

        return redirect()->back();
    }

    public function updateHome(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            // You can add validation rules here if needed
        ]);

        $bannerSection = $request->input('banner_section', false);
        $categorySection = $request->input('category_section', false);
        $flashDealSection = $request->input('flash_deal_section', false);
        $topSellersSection = $request->input('top_sellers_section', false);
        $bestSellSection = $request->input('best_sell_section', false);
        $featuredProductSection = $request->input('featured_product_section', false);
        $blogSection = $request->input('blog_section', false);
        $socialPostSection = $request->input('social_post_section', false);

        $data = [
            'banner_section' => (bool)$bannerSection,
            'category_section' => (bool)$categorySection,
            'flash_deal_section' => (bool)$flashDealSection,
            'top_sellers_section' => (bool)$topSellersSection,
            'best_sell_section' => (bool)$bestSellSection,
            'featured_product_section' => (bool)$featuredProductSection,
            'blog_section' => (bool)$blogSection,
            'social_post_section' => (bool)$socialPostSection,
        ];

        BusinessSetting::updateOrInsert(['type' => 'home_page_settings'], [
            'value' => json_encode($data),
            'updated_at' => now()
        ]);

        Toastr::success('Home page settings have been updated successfully!');

        return redirect(route('admin.business-settings.home-page.home'));
    }

    public function blog(Request $request)//: View
    {
        $sectionId = $request->input('section_id');
        $type = $request->input('type');
        $blogs = Blog::with(['categories', 'tags'])->where('status', 1)->get();
        $tags = BlogTag::withCount(['blogs as blog_count'])->get();
        $categories = Category::withCount(['blogs as blog_count'])->orderBy('name')->get();

        $homeSection = HomeSection::where('id', $sectionId)->first();

        $home_page_blog = [];//BusinessSetting::where('type', 'home_page_blog')->first();

        if ($homeSection && !is_null($homeSection->config)) {
            $home_page_blog = json_decode($homeSection->config, true);
        } else {
            $home_page_blog = [
                'selection_method' => '',
                'selected_blogs' => [],
                'selected_category' => '',
                'selected_tag' => '',
                'selected_vendor' => '',
            ];
        }

        $vendors = Seller::with(['shop', 'blogs'])->withCount([
            'blogs as blogs_count' => function ($query) {
                $query->where('status', 1);
            }
        ])->where('status', 'approved')->get();

        return view(HomePage::VIEW_BLOG[VIEW], compact('blogs', 'vendors', 'tags', 'categories', 'home_page_blog'));
    }

    public function updateBlog(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            'selection_method' => 'required',
        ], [
        //    'selected_blogs.required' => 'Please select at least one blog.',
        ]);

        //dd($request->all());

        $sectionId = $request->input('section_id');
        $type = $request->input('type');
        $selectedBlogs = $request->input('selected_blogs');
        $selectionMethod = $request->input('selection_method');
        $selectedCategory = $request->input('selected_category');
        $selectedTag = $request->input('selected_tag');
        $selectedVendor = $request->input('selected_vendor');

        $data = [
            'selection_method' => $selectionMethod,
            'selected_blogs' => $selectedBlogs,
            'selected_category' => $selectedCategory,
            'selected_tag' => $selectedTag,
            'selected_vendor' => $selectedVendor,
        ];

        $homeSection = HomeSection::where('id', $sectionId)->first();
        if ($homeSection) {
            $homeSection->config = json_encode($data);
            $homeSection->save(); // This will trigger the model's saved event and clear cache
        }

        // Also manually clear cache to ensure it's cleared
        Cache::forget(CACHE_HOME_SECTIONS);
        Cache::forget(CACHE_BLOG_HOMEPAGE_SECTION);

        // BusinessSetting::updateOrInsert(['type' => 'home_page_blog'], [
        //     'value' => json_encode($data),
        //     'updated_at' => now()
        // ]);

        Toastr::success('Selected blogs have been updated successfully!');

        return redirect(route('admin.business-settings.home-page.blog', ['section_id' => $sectionId, 'type' => $type]));
    }

    public function product(Request $request)//: View
    {
        $sectionId = $request->input('section_id');
        $products = Product::where('status', 1)->get();
        $categories = Category::with(['product'])->withCount(['product as product_count'])->orderBy('name')->get();
        $vendors = Seller::with(['shop', 'products'])->withCount([
            'products as products_count' => function ($query) {
                $query->where('status', 1)->where(['added_by' => 'seller']);
            }
        ])->where('status', 'approved')->get();

        $home_page_product = [];// BusinessSetting::where('type', 'home_page_product')->first();
        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            $home_page_product = json_decode($homeSection->config, true);
        } else {
            $home_page_product = [
                'selection_method' => '',
                'selected_products' => [],
                'selected_category' => '',
            ];
        }


       return view(HomePage::VIEW_PRODUCT[VIEW], compact('products', 'categories', 'home_page_product', 'vendors', 'sectionId'));
    }

    public function updateProduct(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            'selection_method' => 'required',
        ], [
        //    'selected_products.required' => 'Please select at least one product.',
        ]);

        $sectionId = $request->input('section_id');

        $sectionTitle = $request->input('section_title');
        $selectedProducts = $request->input('selected_products');
        $selectionMethod = $request->input('selection_method');
        $selectedCategory = $request->input('selected_category');
        $selectedVendor = $request->input('selected_vendor');
        $selectedVendorProducts = $request->input('selected_vendor_products');
        $combinationVendor = $request->input('combination_vendor');
        $combinationCategory = $request->input('combination_category');

        $data = [
            'section_title' => $sectionTitle,
            'selection_method' => $selectionMethod,
            'selected_products' => $selectedProducts,
            'selected_category' => $selectedCategory,
            'selected_vendor' => $selectedVendor,
            'selected_vendor_products' => $selectedVendorProducts,
            'combination_vendor' => $combinationVendor,
            'combination_category' => $combinationCategory,
        ];

        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            HomeSection::where('id', $sectionId)->update([
                'config' => json_encode($data),
            ]);

            // Clear cache for latest products if this is the latest_products section
            if ($homeSection->template === 'latest_products') {
                Cache::forget(CACHE_FOR_HOME_PAGE_LATEST_PRODUCT_LIST);
                // Also trigger model's cache clearing method
                $homeSection->refresh();
                $homeSection->clearSectionCache();
            }
        }

        // BusinessSetting::updateOrInsert(['type' => 'home_page_product'], [
        //     'value' => json_encode($data),
        //     'updated_at' => now()
        // ]);

        // Clear home sections cache to reflect changes
        Cache::forget(CACHE_HOME_SECTIONS);
        Cache::forget(CACHE_FOR_HOME_PAGE_BEST_SELL_PRODUCT_LIST);

        Toastr::success('Selected products have been updated successfully!');

        return redirect(route('admin.business-settings.home-page.product', ['section_id' => $sectionId]));
    }

    public function getProducts(Request $request): JsonResponse
    {
        $vendorId = $request->get('vendorId');
        $page = $request->get('page');
        $products = [];
        $search = $request->get('search');

        $query = Product::query();

        $query->where('status', 1);

        if($search != ''){
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($page > 0) {
            $query->offset($offset)
                ->limit($perPage);
        }

        if ($vendorId) {
            $query->where('user_id', $vendorId);
        }

        $products = $query->get();

        $home_page_product = HomeSection::where('type', 'home_page_product')->first();

        if ($home_page_product) {
            $home_page_product = json_decode($home_page_product->config, true);
            $selectedProducts = $home_page_product['selected_vendor_products'] ?? [];

            $products->each(function ($product) use ($selectedProducts) {
                $product->is_selected = in_array($product->id, $selectedProducts);
                $product->img = getStorageImages(path:$product->thumbnail_full_url, type: 'backend-product');
            });
        }

        return response()->json($products);
    }

    public function socialPost(Request $request): View
    {
        $sectionId = $request->input('section_id');
        $type = $request->input('type');

        $homeSection = HomeSection::where('id', $sectionId)->first();
        $home_page_social_post = [];

        if ($homeSection && !is_null($homeSection->config)) {
            $home_page_social_post = json_decode($homeSection->config, true) ?: [
                'section_title' => '',
                'selection_method' => '',
                'selected_products' => [],
                'selected_posts' => [],
            ];
        } else {
            $home_page_social_post = [
                'section_title' => '',
                'selection_method' => '',
                'selected_products' => [],
                'selected_posts' => [],
            ];
        }

        if (!isset($home_page_social_post['selected_posts']) || !is_array($home_page_social_post['selected_posts'])) {
            $home_page_social_post['selected_posts'] = [];
        }

        $posts = Post::with(['seller'])->where('post_type', 'image')->where('status', 'active')->get();

        $vendors = Seller::with(['shop', 'posts'])->withCount([
            'posts as posts_count' => function ($query) {
                $query->where('status', 'active');
            }
        ])->where('status', 'approved')->get();

        return view(HomePage::VIEW_SOCIAL_POST[VIEW], compact('posts', 'vendors', 'home_page_social_post', 'sectionId', 'type'));
    }

    public function getSocialPosts(Request $request): JsonResponse
    {
        $page = $request->get('page');
        $posts = [];
        $search = $request->get('search');
        $vendorId = $request->get('vendor_id');
        $sectionId = $request->get('section_id');

        $query = Post::with(['seller']);

        $query->where('status', 'active');
        $query->where('post_type', 'image');

        if($search != ''){
            $query->where('title', 'like', '%' . $search . '%');
        }

        if ($vendorId) {
            $query->where('seller_id', $vendorId);
        }

        if ($page > 0) {
            $query->offset($offset)
                ->limit($perPage);
        }

        $posts = $query->get();

        //$home_page_social_post = BusinessSetting::where('type', 'home_page_social_post')->first();

        $homeSection = HomeSection::where('id', $sectionId)->first();
        $home_page_social_post = [];

        if ($homeSection && !is_null($homeSection->config)) {
            $home_page_social_post = json_decode($homeSection->config, true) ?: [
                'section_title' => '',
                'selection_method' => '',
                'selected_products' => [],
                'selected_posts' => [],
                'selected_vendor_posts' => [],
            ];
        }

       // \Log::info('home_page_social_post', ['data' => $home_page_social_post]);

        if ($home_page_social_post) {
           // $home_page_social_post = json_decode($home_page_social_post->config, true);
            $selectedPosts = $home_page_social_post['selected_vendor_posts'] ?? [];

            $posts->each(function ($post) use ($selectedPosts) {
                $post->is_selected = in_array($post->id, $selectedPosts);
            });
        }

        return response()->json($posts);
    }

    public function updateSocialPost(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            'selection_method' => 'required',
        ], [
        //    'selected_posts.required' => 'Please select at least one post.',
        ]);

        $sectionId = $request->input('section_id');
        $type = $request->input('type');
        $selectedPosts = $request->input('selected_posts', []);
        $sectionTitle = $request->input('section_title', '');
        $selectedVendor = $request->input('selected_vendor', null);
        $selectedVendorPosts = $request->input('selected_vendor_posts', null);
        $selectionMethod = $request->input('selection_method', null);
        //$selectedPosts = $request->input('selected_posts', null);

        $data = [
            'selection_method' => $selectionMethod,
            'section_title' => $sectionTitle,
            'selected_posts' => $selectedPosts,
            'selected_vendor' => $selectedVendor,
            'selected_vendor_posts' => $selectedVendorPosts,
        ];

        HomeSection::where('id', $sectionId)->update([
            'config' => json_encode($data),
        ]);

        // BusinessSetting::updateOrInsert(['type' => 'home_page_social_post'], [
        //     'value' => json_encode($data),
        //     'updated_at' => now()
        // ]);

        Toastr::success('Social media links have been updated successfully!');

        return redirect(route('admin.business-settings.home-page.social-post', ['section_id' => $sectionId, 'type' => $type]));
    }

    public function getTemplates()
    {
        return HomePage::TEMPLATES;
    }

    public function defaultHomeSections()
    {
        return $this->getTemplates();
    }

    public function mainSlider(Request $request)
    {
        $sectionId = $request->input('section_id');
        $buttonText = $request->input('button_text');
        $buttonLink = $request->input('button_link');
        $title = $request->input('title');
        $subTitle = $request->input('sub_title');


    }

    public function exploreCategories(Request $request): View
    {
        $sectionId = $request->input('section_id');
        $categories = Category::all();

        $homeSection = HomeSection::where('id', $sectionId)->first();
        $home_page_explore_categories = [];

        if ($homeSection && !is_null($homeSection->config)) {
            $home_page_explore_categories = json_decode($homeSection->config, true) ?: [
                'image' => theme_asset(path: 'assets/front-end/img/explore_cat.webp'),
                'category_set_1' => [],
                'category_set_2' => [],
                'show_default_categories' => true,
                'button_text' => '',
                'main_text' => '',
            ];
        } else {
            $home_page_explore_categories = [
                'image' => theme_asset(path: 'assets/front-end/img/explore_cat.webp'),
                'category_set_1' => [],
                'category_set_2' => [],
                'show_default_categories' => true,
                'button_text' => '',
                'main_text' => '',
            ];
        }

        if ($homeSection && !is_null($homeSection->config) && !empty($home_page_explore_categories['image'])) {
            $home_page_explore_categories['image'] = dynamicStorage('storage/app/public/explore-categories/' . $home_page_explore_categories['image']);
        } else {
            $home_page_explore_categories['image'] = theme_asset(path: 'assets/front-end/img/explore_cat.webp');
        }


        return view(HomePage::VIEW_EXPLORE_CATEGORIES[VIEW], compact('categories', 'home_page_explore_categories', 'sectionId'));
    }

    public function updateExploreCategories(Request $request): Redirector|Application|RedirectResponse
    {
        // $request->validate([
        //     'selected_categories' => 'required|array|min:1',
        // ], [
        //     'selected_categories.required' => 'Please select at least one category.',
        // ]);

        $sectionId = $request->input('section_id');
        $categorySet1 = $request->input('category_set_1');
        $categorySet2 = $request->input('category_set_2');
        $buttonText = $request->input('button_text');
        $mainText = $request->input('main_text');
        $showDefaultCategories = $request->input('show_default_categories') == '1' ? true : false;


        $homeSection = HomeSection::where('id', $sectionId)->first();
        $image = $homeSection && $homeSection->config ? (json_decode($homeSection->config, true)['image'] ?? null) : null;

        $imageName = $request->file('primary_image') ? $this->upload(dir:'explore-categories/', format: 'webp', image: $request->file('primary_image')) : $image;


        $sectionTitle = $request->input('section_title');
        $selectedCategories = $request->input('selected_categories');

        $data = [
            'image' => $imageName,
            'category_set_1' => $categorySet1 ?? [],
            'category_set_2' => $categorySet2 ?? [],
            'button_text' => $buttonText,
            'main_text' => $mainText,
            'show_default_categories' => $showDefaultCategories,
        ];

        HomeSection::where('id', $sectionId)->update([
            'template' => 'explore_categories',
            'config' => json_encode($data),
        ]);

        // Clear cache to reflect changes immediately
        Cache::forget(CACHE_HOME_SECTIONS);
        if ($homeSection) {
            $homeSection->refresh();
            $homeSection->clearSectionCache();
        }

        Toastr::success('Selected categories have been updated successfully!');

        return redirect(route('admin.business-settings.home-page.explore-categories', ['section_id' => $sectionId]));
    }

    public function spotlightDeals(Request $request): View
    {
        $sectionId = $request->input('section_id');
        $homeSection = HomeSection::where('id', $sectionId)->first();
        $settings = [];

        if ($homeSection && !is_null($homeSection->config)) {
            $settings = json_decode($homeSection->config, true) ?: [
                'section_label' => 'Producer Spotlight',
                'main_title' => 'Support Local Farms. Eat Real Food.',
                'content_text' => 'Discover fresh, local produce from farms near you. Every purchase builds a stronger community and a healthier you.',
                'button_text' => 'Shop Now',
                'button_link' => '/products?name=&data_from=search&page=1',
                'main_image' => '',
                'section_status' => 1,
            ];
        } else {
            $settings = [
                'section_label' => 'Producer Spotlight',
                'main_title' => 'Support Local Farms. Eat Real Food.',
                'content_text' => 'Discover fresh, local produce from farms near you. Every purchase builds a stronger community and a healthier you.',
                'button_text' => 'Shop Now',
                'button_link' => '/products?name=&data_from=search&page=1',
                'main_image' => '',
                'section_status' => 1,
            ];
        }

        // if (empty($settings['main_image'])) {
        //     $settings['main_image'] = theme_asset(path: 'assets/front-end/img/spotlight_deals.webp');
        // } else {
        //     $settings['main_image'] = dynamicStorage('storage/app/public/homepage/' . $settings['main_image']);
        // }

        return view(HomePage::VIEW_SPOTLIGHT_DEALS[VIEW], compact('settings', 'sectionId'));

    }

    public function updateSpotlightDeals(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            'section_label' => 'required|string|max:255',
            'main_title' => 'required|string|max:255',
            'content_text' => 'required|string',
            'button_text' => 'required|string|max:100',
            'button_link' => 'required',
            'main_image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ], [
            'section_label.required' => 'Section label is required.',
            'main_title.required' => 'Main title is required.',
            'content_text.required' => 'Content text is required.',
            'button_text.required' => 'Button text is required.',
            'button_link.required' => 'Button link is required.',
            'button_link.url' => 'Button link must be a valid URL.',
            'main_image.image' => 'The file must be an image.',
            'main_image.max' => 'Image size must not exceed 5MB.',
        ]);

        $sectionId = $request->input('section_id');

        // Get existing section data
        $homeSection = HomeSection::where('id', $sectionId)->first();

        if (!$homeSection) {
            Toastr::error('Section not found.');
            return redirect()->back();
        }

        // Get existing image from config
        $existingConfig = json_decode($homeSection->config, true) ?? [];
        $existingImage = $existingConfig['main_image'] ?? null;

        // Handle image upload
        $imageName = $existingImage;
        if ($request->hasFile('main_image')) {
            // Delete old image if exists
            if ($existingImage && file_exists(storage_path('app/public/homepage/' . $existingImage))) {
                unlink(storage_path('app/public/homepage/' . $existingImage));
            }

            // Upload new image
            $imageName = $this->upload(dir: 'homepage/', format: 'webp', image: $request->file('main_image'));
        }

        // Prepare data array
        $data = [
            'section_label' => $request->input('section_label'),
            'main_title' => $request->input('main_title'),
            'content_text' => $request->input('content_text'),
            'button_text' => $request->input('button_text'),
            'button_link' => $request->input('button_link'),
            'main_image' => $imageName,
            'section_status' => $request->has('section_status') ? 1 : 0,
        ];

        // Update section config
        $homeSection = HomeSection::where('id', $sectionId)->first();
        if ($homeSection) {
            // Sync main_title and content_text back to section_name and description for consistency
            $homeSection->section_name = $data['main_title'];
            $homeSection->description = $data['content_text'];

            $homeSection->config = json_encode($data);
            $homeSection->save(); // This will trigger the model's saved event and clear cache
        }

        // Also manually clear cache to ensure it's cleared
        Cache::forget(CACHE_SPOTLIGHT_DEALS);
        Cache::forget(CACHE_HOME_SECTIONS);


        Toastr::success('Producer spotlight section has been updated successfully!');

        return redirect(route('admin.business-settings.home-page.spotlight-deals', ['section_id' => $sectionId]));
    }


    public function topProducers(Request $request)//: View
    {
        $sectionId = $request->input('section_id');
        $homeSection = HomeSection::where('id', $sectionId)->first();
        $settings = [];
        $vendors = Seller::with(['shop', 'blogs'])->withCount([
            'blogs as blogs_count' => function ($query) {
                $query->where('status', 1);
            }
        ])->where('status', 'approved')->get();


        if ($homeSection) {
            $settings = json_decode($homeSection->config, true) ?: [
                'section_label' => 'Top Producers',
                'section_title' => 'Meet Our Trusted Farmers',
                'section_content' => 'Our top producers are dedicated to sustainable farming and delivering the freshest products directly to you.',
                'button_text' => 'View All Producers',
                'button_link' => '/producers',
                'section_status' => 1,
                'selected_vendors' => [],
            ];
        } else {
            $settings = [
                'section_label' => 'Top Producers',
                'section_title' => 'Meet Our Trusted Farmers',
                'section_content' => 'Our top producers are dedicated to sustainable farming and delivering the freshest products directly to you.',
                'button_text' => 'View All Producers',
                'button_link' => '/producers',
                'section_status' => 1,
                'selected_vendors' => [],
            ];
        }

        return view(HomePage::VIEW_TOP_PRODUCERS[VIEW], compact('settings', 'sectionId', 'vendors'));
    }

    public function updateTopProducers(Request $request)
    {
        $request->validate([
            'section_label' => 'required|string|max:255',
            'section_title' => 'required|string|max:255',
            'section_content' => 'required|string',
            'button_text' => 'required|string|max:100',
            'button_link' => 'required',
        ], [
            'section_label.required' => 'Section label is required.',
            'section_title.required' => 'Section title is required.',
            'section_content.required' => 'Section text is required.',
            'button_text.required' => 'Button text is required.',
            'button_link.required' => 'Button link is required.',
        ]);

        $sectionId = $request->input('section_id');
        $vendors = $request->input('vendors', []);

        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            $data = [
                'section_label' => $request->input('section_label'),
                'section_title' => $request->input('section_title'),
                'section_content' => $request->input('section_content'),
                'button_text' => $request->input('button_text'),
                'button_link' => $request->input('button_link'),
                'section_status' => $request->has('section_status') ? 1 : 0,
                'show_default_vendors' => $request->has('show_default_vendors') ? 1 : 0,
                'selected_vendors' => $vendors,
            ];

            // Sync section_title to section_name and section_content to description
            $homeSection->section_name = $request->input('section_title');
            $homeSection->description = $request->input('section_content');
            $homeSection->config = json_encode($data);
            $homeSection->is_enabled = $request->has('section_status') ? 1 : 0;
            $homeSection->save(); // This will trigger model events and clear cache
        }

        // Also manually clear cache for redundancy
        Cache::forget(CACHE_TOP_PRODUCERS);
        Cache::forget(CACHE_HOME_SECTIONS);

        Toastr::success('Top producers section has been updated successfully!');

        return redirect(route('admin.business-settings.home-page.top-producers', ['section_id' => $sectionId]));
    }

    //                Route::get(HomePage::VIEW_FEATURED_STORIES[URI], 'featuredStories')->name('featured-stories');
    //            Route::post(HomePage::UPDATE_FEATURED_STORIES[URI], 'updateFeaturedStories')->name('update.featured-stories');

    public function featuredStories(Request $request): View
    {
        $sectionId = $request->input('section_id');
        $type = $request->input('type');
        $blogs = Blog::with(['categories', 'tags'])->where('status', 1)->get();
        $tags = BlogTag::withCount(['blogs as blog_count'])->get();
        $categories = Category::withCount(['blogs as blog_count'])->orderBy('name')->get();

        $homeSection = HomeSection::where('id', $sectionId)->first();

        $home_page_blog = [];//BusinessSetting::where('type', 'home_page_blog')->first();

        if ($homeSection && !is_null($homeSection->config)) {
            $home_page_blog = json_decode($homeSection->config, true);
        } else {
            $home_page_blog = [
                'selection_method' => '',
                'selected_blogs' => [],
                'selected_category' => '',
                'selected_tag' => '',
                'selected_vendor' => '',
            ];
        }

        $vendors = Seller::with(['shop', 'blogs'])->withCount([
            'blogs as blogs_count' => function ($query) {
                $query->where('status', 1);
            }
        ])->where('status', 'approved')->get();

        return view(HomePage::VIEW_FEATURED_STORIES[VIEW], compact('blogs', 'vendors', 'tags', 'categories', 'home_page_blog'));
    }

    public function updateFeaturedStories(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            'selection_method' => 'required',
        ], [
        //    'selected_blogs.required' => 'Please select at least one blog.',
        ]);

        //dd($request->all());

        $sectionId = $request->input('section_id');
        $type = $request->input('type');
        $selectedBlogs = $request->input('selected_blogs');
        $selectionMethod = $request->input('selection_method');
        $selectedCategory = $request->input('selected_category');
        $selectedTag = $request->input('selected_tag');
        $selectedVendor = $request->input('selected_vendor');

        $data = [
            'selection_method' => $selectionMethod,
            'selected_blogs' => $selectedBlogs,
            'selected_category' => $selectedCategory,
            'selected_tag' => $selectedTag,
            'selected_vendor' => $selectedVendor,
        ];

        $homeSection = HomeSection::where('id', $sectionId)->first();
        if ($homeSection) {
            $homeSection->config = json_encode($data);
            $homeSection->save(); // This will trigger the model's saved event and clear cache
        }

        // Also manually clear cache to ensure it's cleared
        Cache::forget(CACHE_FEATURED_STORIES_SECTION);
        Cache::forget(CACHE_HOME_SECTIONS);

        // BusinessSetting::updateOrInsert(['type' => 'home_page_blog'], [
        //     'value' => json_encode($data),
        //     'updated_at' => now()
        // ]);

        Toastr::success('Selected blogs have been updated successfully!');

        return redirect(route('admin.business-settings.home-page.featured-stories', ['section_id' => $sectionId, 'type' => $type]));
    }


                // Route::get(HomePage::VIEW_REVIEWS[URI], 'reviews')->name('reviews');
                // Route::post(HomePage::UPDATE_REVIEWS[URI], 'updateReviews')->name('update.reviews');

    public function reviews(Request $request): View
    {
        $sectionId = $request->input('section_id');

        // Try to find section by ID first, then by template
        $homeSection = null;
        if ($sectionId) {
            $homeSection = HomeSection::where('id', $sectionId)->first();
        }

        // If not found by ID, try to find by template
        if (!$homeSection) {
            $homeSection = HomeSection::where('template', 'our_reviews_spotlight')->first();
            if ($homeSection) {
                $sectionId = $homeSection->id;
            }
        }

        $settings = [];
        // Get only product reviews (not delivery man reviews) with active products
        $reviews = Review::with(['customer', 'product'])
            ->where('status', 1)
            ->whereNull('delivery_man_id')
            ->where('product_id', '!=', 0)
            ->whereHas('product', function ($query) {
                $query->active();
            })
            ->whereHas('customer')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($homeSection && !is_null($homeSection->config)) {
            $settings = json_decode($homeSection->config, true) ?: [
                'section_title' => '',
                'selection_method' => '',
                'reviews_count' => 0,
                'is_enabled' => 0,
            ];
        } else {
            $settings = [
                'section_title' => 'Our Reviews Spotlight',
                'selection_method' => 'random',
                'reviews_count' => 3,
                'is_enabled' => 0,
            ];
        }

        $settings = array_merge($settings, [
            'is_enabled' => $homeSection->is_enabled ?? 0,
        ]);

        return view(HomePage::VIEW_REVIEWS[VIEW], compact('settings', 'sectionId', 'reviews'));

    }

    public function updateReviews(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            'section_title' => 'required|string|max:255',
            'selection_method' => 'required',
            'reviews_count' => 'required|min:1',
        ], [
            'section_title.required' => 'Section title is required.',
            'selection_method.required' => 'Selection method is required.',
            'reviews_count.required' => 'Reviews count must be at least 1.',
        ]);

        $sectionId = $request->input('section_id');

        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            $data = [
                'section_title' => $request->input('section_title'),
                'section_description' => $request->input('section_description', ''),
                'selection_method' => $request->input('selection_method'),
                'reviews_count' => $request->input('reviews_count'),
                'selected_reviews' => $request->input('selected_reviews', []),
            ];

            // Sync section_title to section_name and section_description to description
            $homeSection->section_name = $request->input('section_title');
            $homeSection->description = $request->input('section_description', '');
            $homeSection->config = json_encode($data);
            $homeSection->is_enabled = $request->has('section_status') ? 1 : 0;
            $homeSection->save(); // This will trigger model events and clear cache
        }

        // Also manually clear cache for redundancy
        Cache::forget(CACHE_REVIEWS_SECTION);
        Cache::forget(CACHE_HOME_SECTIONS);

        Toastr::success('Reviews spotlight section has been updated successfully!');
        return redirect(route('admin.business-settings.home-page.reviews', ['section_id' => $sectionId]));
    }

    public function bestHighlights(Request $request)//: View
    {
        $sectionId = $request->input('section_id');
        $type = $request->input('type');

        $homeSection = HomeSection::where('id', $sectionId)->first();
        $home_page_social_post = [];

        if ($homeSection && !is_null($homeSection->config)) {
            $home_page_social_post = json_decode($homeSection->config, true) ?: [
                'section_title' => '',
                'selection_method' => '',
                'selected_products' => [],
                'selected_posts' => [],
            ];
        } else {
            $home_page_social_post = [
                'section_title' => '',
                'selection_method' => '',
                'selected_products' => [],
                'selected_posts' => [],
            ];
        }

        if (!isset($home_page_social_post['selected_posts']) || !is_array($home_page_social_post['selected_posts'])) {
            $home_page_social_post['selected_posts'] = [];
        }

        $posts = Post::with(['seller'])->where('status', 'active')->get();

        $vendors = Seller::with(['shop', 'posts'])->withCount([
            'posts as posts_count' => function ($query) {
                $query->where('status', 'active');
            }
        ])->where('status', 'approved')->get();

        $featuredProductsList = ProductManager::getPriorityWiseFeaturedProductsQuery(query: $this->product->active()->with(['clearanceSale' => function($query) {
            return $query->active();
        }]), dataLimit: 12);

        return view(HomePage::VIEW_BEST_HIGHLIGHTS[VIEW], compact('posts', 'vendors', 'home_page_social_post', 'sectionId', 'type', 'featuredProductsList'));
        //return view(HomePage::VIEW_BEST_HIGHLIGHTS[VIEW], compact('settings', 'sectionId'));
    }

    public function updateBestHighlights(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            'selection_method' => 'required',
        ], [
        //    'selected_posts.required' => 'Please select at least one post.',
        ]);

        $sectionId = $request->input('section_id');
        $type = $request->input('type');
        $selectedPosts = $request->input('selected_posts', []);
        $sectionTitle = $request->input('section_title', '');
        $selectedVendor = $request->input('selected_vendor', null);
        $selectedVendorPosts = $request->input('selected_vendor_posts', null);
        $selectionMethod = $request->input('selection_method', null);

        $homeSection = HomeSection::where('id', $sectionId)->first();

        if ($homeSection) {
            $data = [
                'selection_method' => $selectionMethod,
                'section_title' => $sectionTitle,
                'selected_posts' => $selectedPosts,
                'selected_vendor' => $selectedVendor,
                'selected_vendor_posts' => $selectedVendorPosts,
            ];

            $homeSection->config = json_encode($data);
            $homeSection->save(); // This will trigger the model's saved event and clear cache

            // Also manually clear cache to ensure it's cleared
            Cache::forget(CACHE_BEST_HIGHLIGHTS_SECTION);
            Cache::forget(CACHE_HOME_SECTIONS);
        }

        Toastr::success('Best highlights section has been updated successfully!');
        return redirect(route('admin.business-settings.home-page.best-highlights', ['section_id' => $sectionId]));
    }



    public function stayConnected(Request $request)//: View
    {
        $sectionId = $request->input('section_id');
        $type = $request->input('type');

        $homeSection = HomeSection::where('id', $sectionId)->first();
        $home_page_social_post = [];

        if ($homeSection && !is_null($homeSection->config)) {
            $home_page_social_post = json_decode($homeSection->config, true) ?: [
                'section_title' => '',
                'selection_method' => '',
                'selected_products' => [],
                'selected_posts' => [],
            ];
        } else {
            $home_page_social_post = [
                'section_title' => '',
                'selection_method' => '',
                'selected_products' => [],
                'selected_posts' => [],
            ];
        }

        if (!isset($home_page_social_post['selected_posts']) || !is_array($home_page_social_post['selected_posts'])) {
            $home_page_social_post['selected_posts'] = [];
        }

        $posts = Post::with(['seller'])->where('status', 'active')->get();

        $vendors = Seller::with(['shop', 'posts'])->withCount([
            'posts as posts_count' => function ($query) {
                $query->where('status', 'active');
            }
        ])->where('status', 'approved')->get();

        $featuredProductsList = ProductManager::getPriorityWiseFeaturedProductsQuery(query: $this->product->active()->with(['clearanceSale' => function($query) {
            return $query->active();
        }]), dataLimit: 12);

        return view(HomePage::VIEW_STAY_CONNECTED[VIEW], compact('posts', 'vendors', 'home_page_social_post', 'sectionId', 'type', 'featuredProductsList'));
    }

    public function updateStayConnected(Request $request): Redirector|Application|RedirectResponse
    {
        $request->validate([
            'selection_method' => 'required',
        ], [
        //    'selected_posts.required' => 'Please select at least one post.',
        ]);

        $sectionId = $request->input('section_id');
        $type = $request->input('type');
        $selectedPosts = $request->input('selected_posts', []);
        $sectionTitle = $request->input('section_title', '');
        $selectedVendor = $request->input('selected_vendor', null);
        $selectedVendorPosts = $request->input('selected_vendor_posts', null);
        $selectionMethod = $request->input('selection_method', null);

        $homeSection = HomeSection::where('id', $sectionId)->first();
        if ($homeSection) {
            // Get section_description from form input
            $sectionDescription = $request->input('section_description', '');

            // Sync section_name and description to config
            $data = [
                'selection_method' => $selectionMethod,
                'section_title' => $sectionTitle ?: ($homeSection->section_name ?? 'Stay Connected & Engage with Us'),
                'section_description' => $sectionDescription ?: ($homeSection->description ?? ''),
                'selected_posts' => $selectedPosts,
                'selected_vendor' => $selectedVendor,
                'selected_vendor_posts' => $selectedVendorPosts,
            ];

            $homeSection->config = json_encode($data);
            $homeSection->save(); // This will trigger the model's saved event and clear cache
        }

        // Also manually clear cache to ensure it's cleared
        Cache::forget(CACHE_STAY_CONNECTED_SECTION);
        Cache::forget(CACHE_HOME_SECTIONS);

        Toastr::success('Social media section has been updated successfully!');
        return redirect(route('admin.business-settings.home-page.stay-connected', ['section_id' => $sectionId]));
    }

}
