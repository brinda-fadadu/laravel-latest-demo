@extends('layouts.front-end.app')

@section('title', $web_config['company_name'] . ' ' . translate('online_Shopping') . ' | ' . $web_config['company_name']
    . ' ' . translate('ecommerce'))

    @push('css_or_js')
        <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/home.css') }}" />
        <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/owl.theme.default.min.css') }}">
        <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/customcss-new-design.css') }}" />
        <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/home_new.css') }}" />
        <style>

        </style>

        <x-seo-meta
            title="{{ $web_config['company_name'] }}"
            description="{{ meta_description('home') }}"
            image="{{ $web_config['web_logo']['path'] ?? '' }}"
            url="{{ env('APP_URL') }}"
            keywords="online shopping, {{ $web_config['company_name'] }}, ecommerce, local producers, trusted products, community"
            author="{{ $web_config['company_name'] }}"
            site_name="{{ $web_config['company_name'] }}"
            type="website"
            locale="en_US"
        />
    @endpush

@section('content')
    <div class="__inline-61">
        @php($decimalPointSettings = !empty(getWebConfig(name: 'decimal_point_settings')) ? getWebConfig(name: 'decimal_point_settings') : 0)

        @foreach ($homeSections as $section)
            @switch($section->template)

                @case('slider')

                    @include('web-views.partials.home._hero-banner', ['bannerTypeMainBanner' => $bannerTypeMainBanner])
                    @break

                @case('explore_categories')
                    @php($sectionConfig = $section->config ? json_decode($section->config, true) : [])
                    @include('web-views.partials.home._explore-category', ['config' => $sectionConfig])
                    @break

                @case('top_sellers')
                    @php($businessMode = getWebConfig(name: 'business_mode'))
                    @if ($businessMode == 'multi' && count($topVendorsList) > 0)
                        @include('web-views.partials.home._top-sellers')
                    @endif
                    @break

                @case('latest_products')
                    <section class="new-arrival-section pt-5 pt-xs-4 mt-2">
                        <div class="container rtl px-0 px-md-3">
                            <div class="row g-3 mx-max-md-0">

                                @if ($latestProductsList->count() > 0)
                                    @php($sectionConfig = $section->config ? json_decode($section->config, true) : [])
                                    @php($sectionTitle = $sectionConfig['section_title'] ?? translate('latest_products'))
                                    @include('web-views.partials.home._latest-products', ['sectionTitle' => $sectionTitle])
                                @endif

                            </div>
                        </div>
                    </section>
                @break

                @case('best_selling_products')
                    <section class="new-arrival-section pt-5 pt-xs-4 mt-2">
                        <div class="container rtl px-0 px-md-3">
                            <div class="row g-3 mx-max-md-0">

                                @if ($bestSellProduct->count() > 0)
                                    @include('web-views.partials.home._best-selling')
                                @endif

                            </div>
                        </div>
                    </section>
                    @break

                @case('top_producer_of_the_month')
                    @include('web-views.partials.home._producers-of-month', ['topProducersData' => $topProducersData ?? null, 'section' => $section])
                    @break

                @case('spotlight_deals')
                    @include('web-views.partials.home._producer-spotlight', ['section' => $section])
                    @break

                @case('our_best_highlights')
                    @php($sectionConfig = $section->config ? json_decode($section->config, true) : [])
                    @php($sectionTitle = $sectionConfig['section_title'] ?? 'Our Best Highlights')
                    @include('web-views.partials.home._highlights_section', ['bestHighlightsPosts' => $bestHighlightsPosts, 'sectionTitle' => $sectionTitle, 'section' => $section])
                    @break

                    @case('stay_connected_and_engage_with_us')
                    @include('web-views.partials.home._stay-connected', ['stayConnectedPosts' => $stayConnectedPosts])
                    @break

                @case('our_featured_stories')
                    @if(isset($featuredStoriesData) && $featuredStoriesData !== null && isset($featuredStoriesData['blogs']) && $featuredStoriesData['blogs']->count() > 0)
                        @include('web-views.partials.home._featured-stories', ['featuredStoriesData' => $featuredStoriesData, 'section' => $section])
                    @endif
                    @break

                @case('our_reviews_spotlight')
                    @if(isset($reviewsSpotlightData))
                        @include('web-views.partials.home._reviews', ['reviewsSpotlightData' => $reviewsSpotlightData, 'section' => $section])
                    @endif
                    @break

                {{-- @case('our_reviews_spotlight')
                    @include('web-views.partials.home-sections.category-wise-product', ['section' => $section, 'decimal_point_settings' => $decimalPointSettings])
                    @break --}}

                @case('our_blog')
                    @include('web-views.partials.home._blog-homepage', ['section' => $section])
                    @break

                @default
                    {{-- Do nothing or handle unknown section types --}}
            @endswitch
        @endforeach


        {{-- @include('web-views.partials.home._hero-banner', ['bannerTypeMainBanner' => $bannerTypeMainBanner])
        @include('web-views.partials.home._explore-category', ['category' => []]) --}}

        @if ($flashDeal['flashDeal'] && $flashDeal['flashDealProducts'] && count($flashDeal['flashDealProducts']) > 0)
            @include('web-views.partials._flash-deal', ['decimal_point_settings' => $decimalPointSettings])
        @endif

        @if ($web_config['featured_deals'] && count($web_config['featured_deals']) > 0)
            <section class="featured_deal">
                <div class="container">
                    <div class="__featured-deal-wrap bg--light">
                        <div class="d-flex flex-wrap justify-content-between gap-8 mb-3">
                            <div class="w-0 flex-grow-1">
                                <span
                                      class="featured_deal_title font-bold text-dark">{{ translate('featured_deal') }}</span>
                                <br>
                                <span
                                      class="text-left text-nowrap">{{ translate('see_the_latest_deals_and_exciting_new_offers') }}!</span>
                            </div>
                            <div>
                                <a class="text-capitalize view-all-text web-text-primary"
                                   href="{{ route('products', ['data_from' => 'featured_deal']) }}">
                                    {{ translate('view_all') }}
                                    <i
                                       class="czi-arrow-{{ Session::get('direction') === 'rtl' ? 'left mr-1 ml-n1 mt-1' : 'right ml-1' }}"></i>
                                </a>
                            </div>
                        </div>
                        <div class="owl-carousel owl-theme new-arrivals-product">
                            @foreach ($web_config['featured_deals'] as $key => $product)
                                @include('web-views.partials._product-card-1', [
                                    'product' => $product,
                                    'decimal_point_settings' => $decimalPointSettings,
                                ])
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @include('web-views.partials._clearance-sale-products', [
            'clearanceSaleProducts' => $clearanceSaleProducts,
        ])

        @if (isset($bannerTypeMainSectionBanner))
            <div class="container rtl pt-4 px-0 px-md-3">
                <a href="{{ $bannerTypeMainSectionBanner->url }}" target="_blank" class="cursor-pointer d-block">
                    <img class="d-block footer_banner_img __inline-63" alt=""
                         src="{{ getStorageImages(path: $bannerTypeMainSectionBanner->photo_full_url, type: 'wide-banner') }}">
                </a>
            </div>
        @endif

        {{-- @php($businessMode = getWebConfig(name: 'business_mode'))
        @if ($businessMode == 'multi' && count($topVendorsList) > 0)
            @include('web-views.partials.home._top-sellers')
        @endif --}}

        {{-- <section class="new-arrival-section pt-5 pt-xs-4 mt-2">

           <div class="container rtl px-0 px-md-3">
                <div class="row g-3 mx-max-md-0">

                    @if ($bestSellProduct->count() > 0)
                        @include('web-views.partials.home._best-selling')
                    @endif

                </div>
            </div>
        </section> --}}


        @if (count($bannerTypeFooterBanner) > 1)
            <div class="container rtl pt-4">
                <div class="promotional-banner-slider owl-carousel owl-theme">
                    @foreach ($bannerTypeFooterBanner as $banner)
                        <a href="{{ $banner['url'] }}" class="d-block" target="_blank">
                            <img class="footer_banner_img __inline-63" alt=""
                                 src="{{ getStorageImages(path: $banner->photo_full_url, type: 'banner') }}">
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <div class="container rtl pt-4 pb-4 pt-xs-0">
                <div class="row">
                    @foreach ($bannerTypeFooterBanner as $banner)
                        <div class="col-md-6">
                            <a href="{{ $banner['url'] }}" class="d-block" target="_blank">
                                <img class="footer_banner_img __inline-63" alt=""
                                     src="{{ getStorageImages(path: $banner->photo_full_url, type: 'banner') }}">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($web_config['brand_setting'] && $brands->count() > 0)
            <section class="container rtl pt-4">

                <div class="section-header">
                    <div class="text-black font-bold __text-22px">
                        <span> {{ translate('brands') }}</span>
                    </div>
                    <div class="__mr-2px">
                        <a class="text-capitalize view-all-text web-text-primary" href="{{ route('brands') }}">
                            {{ translate('view_all') }}
                            <i
                               class="czi-arrow-{{ Session::get('direction') === 'rtl' ? 'left mr-1 ml-n1 mt-1 float-left' : 'right ml-1 mr-n1' }}"></i>
                        </a>
                    </div>
                </div>

                <div class="mt-sm-3 mb-3 brand-slider">
                    <div class="owl-carousel owl-theme p-2 brands-slider">
                        @php($brandCount = 0)
                        @foreach ($brands as $brand)
                            @if ($brandCount < 15)
                                <div class="text-center">
                                    <a href="{{ route('products', ['brand_id' => $brand['id'], 'data_from' => 'brand', 'page' => 1]) }}"
                                       class="__brand-item">
                                        <img alt="{{ $brand->image_alt_text }}"
                                             src="{{ getStorageImages(path: $brand->image_full_url, type: 'brand') }}">
                                    </a>
                                </div>
                            @endif
                            @php($brandCount++)
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($homeCategories->count() > 0 || true)
            @foreach ($homeCategories as $category)
                @include('web-views.partials.home._category-wise-product', [
                    'decimal_point_settings' => $decimalPointSettings,
                ])
            @endforeach
        @endif

    </div>

    <span id="direction-from-session" data-value="{{ session()->get('direction') }}"></span>

    {{-- @include('web-views.partials.home._producers-of-month')
    @include('web-views.partials.home._producer-spotlight')

    @include('web-views.partials.home._blog-homepage') --}}
    @include('web-views.partials.home._contact-us-form')
    @include('web-views.rfqs.welcome-form')

@endsection

@push('script')
    <script src="{{ theme_asset(path: 'assets/front-end/js/owl.carousel.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/home.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#producers_of_month").owlCarousel({
                loop: false,
                margin: 10,
                nav: false,
                dots: false,
                autoplay: false,
                autoplayTimeout: 3000,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                }
            });
        });
    </script>


    <!-- Bootstrap 4 JS (jQuery & Popper.js required) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!--dumbass added in line -->
@endpush
