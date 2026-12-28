@extends('layouts.front-end.app')
@php
    // dd($shopInfoArray);
@endphp

@php
    $shopPagesCSS = '';
    if (!empty($shopInfoArray['shopPages']) && count($shopInfoArray['shopPages']) > 0) {
        foreach ($shopInfoArray['shopPages'] as $page) {
            if (!empty($page['css'])) {
                $shopPagesCSS .= $page['css'];
            }
        }
    }
@endphp


@section('title', translate('shop_Page'))

@push('css_or_js')

    @if ($shopInfoArray['id'] != 0)
        <meta property="og:image" content="{{ $shopInfoArray['image_full_url']['path'] }}" />
        <meta property="og:title" content="{{ $shopInfoArray['name'] }} " />
        <meta property="og:url" content="{{ route('shopView', [$shopInfoArray['slug']]) }}">
    @else
        <meta property="og:image" content="{{ $web_config['fav_icon']['path'] }}" />
        <meta property="og:title" content="{{ $shopInfoArray['name'] }} " />
        <meta property="og:url" content="{{ route('shopView', [$shopInfoArray['slug']]) }}">
    @endif

    @if ($shopInfoArray['id'] != 0)
        <meta property="twitter:card" content="{{ $shopInfoArray['image_full_url']['path'] }}" />
        <meta property="twitter:title" content="{{ route('shopView', [$shopInfoArray['slug']]) }}" />
        <meta property="twitter:url" content="{{ route('shopView', [$shopInfoArray['slug']]) }}">
    @else
        <meta property="twitter:card" content="{{ $web_config['fav_icon']['path'] }}" />
        <meta property="twitter:title" content="{{ route('shopView', [$shopInfoArray['slug']]) }}" />
        <meta property="twitter:url" content="{{ route('shopView', [$shopInfoArray['slug']]) }}">
    @endif

    <meta property="og:description"
        content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)), 0, 160) }}">
    <meta property="twitter:description"
        content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)), 0, 160) }}">

    @if (!empty($shopInfoArray['shopInfoBlock']) && !empty($shopInfoArray['shopInfoBlock']->css))
        <style type="text/css">
            {!! $shopInfoArray['shopInfoBlock']->css !!}
        </style>
    @endif
    @if (!empty($shopPagesCSS))
        <style>
            {!! $shopPagesCSS !!}
        </style>
    @endif

@endpush



@section('content')

    @php($decimalPointSettings = getWebConfig(name: 'decimal_point_settings'))

    <div class=" bg-white pb-2 mb-2">
        <div class="rtl">
            <div class="bg-fafafa text-center">
                @if ($shopInfoArray['id'] != 0)
                    <img class=" img-fluid max-h-500" alt="Shop Banner"
                        src="{{ getStorageImages(path: $shopInfoArray['banner_full_url'], type: 'wide-banner') }}" />
                @else
                    @php($banner = getWebConfig(name: 'shop_banner'))
                    <img class="__shop-page-banner" alt=""
                        src="{{ getStorageImages(path: $banner, type: 'wide-banner') }}">
                @endif
                @include('web-views.seller-view.shop-info-card', [
                    'displayClass' => 'd-none d-md-block',
                ])

            </div>
        </div>

        @include('web-views.seller-view.shop-info-card', ['displayClass' => 'd-md-none border mt-3'])

        <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4">
            <div class="container">
                <div class="row  pt-3">
                    <!-- First Column -->
                    <div class="col-12 col-md-4">
                        <p class="text-title-01 font-weight-bold">
                            {{ translate('announcement') }}
                        </p>
                    </div>
                    <!-- Second Column -->
                    <div class="col-12 col-md-8">
                        <div class="text-sm text-gray announcement-collapse">
                            {!! $shopInfoArray['announcement'] !!}

                        </div>
                    </div>
                </div>
            </div>
        </div>


        @if (!empty($shopInfoArray['shopPages']) && count($shopInfoArray['shopPages']) > 0)
        <div class="container mt-5">
            <!-- Nav tabs -->
            <ul class="nav nav-tabs shop-pages-tabs" id="myTab" role="tablist">
                @foreach ($shopInfoArray['shopPages'] as $index => $page)
                    @if (!empty($page['html'])) <!-- Only show tabs with content -->
                        <li class="nav-item">
                            <a class="nav-link {{ $index === 0 ? 'active' : '' }}" id="tab-{{ $index }}" data-toggle="tab"
                               href="#page-{{ $index }}" role="tab">
                                {{ $page['title'] }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
    
            <!-- Tab panes -->
            <div class="tab-content mt-3">
                @foreach ($shopInfoArray['shopPages'] as $index => $page)
                    @if (!empty($page['html'])) <!-- Only render tab content if it exists -->
                        <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="page-{{ $index }}" role="tabpanel">
                            <h3>{{ $page['title'] }}</h3>
                            <div class="page-content">
                                {!! $page['html'] !!}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
    

        @if (!empty($shopInfoArray['shopInfoBlock']) && !empty($shopInfoArray['shopInfoBlock']->html))
        <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4">
            <div class="container">
                <div class="row ">
                    <div class="col-12">
                        <div class="announcement-content">
                            {!! $shopInfoArray['shopInfoBlock']->html !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif



        <div class="row align-items-center g-3 body-max-width  py-4">
            <div class="col-12 col-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center w-max-md-100 me-auto gap-3">
                    <div
                        class="filter-ico-button btn btn--primary p-2 m-0 d-lg-none d-flex align-items-center filter-show-btn">
                        <i class="tio-filter"></i>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-8">
                <div class="d-flex flex-column flex-sm-row justify-content-end gap-3 m-0">
                    <form>
                        <div class="sorting-item justify-content-between pe-2 d-none d-lg-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21"
                                    fill="none">
                                    <path d="M11.6667 7.80078L14.1667 5.30078L16.6667 7.80078" stroke="#D9D9D9"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M7.91675 4.46875H4.58341C4.3533 4.46875 4.16675 4.6553 4.16675 4.88542V8.21875C4.16675 8.44887 4.3533 8.63542 4.58341 8.63542H7.91675C8.14687 8.63542 8.33341 8.44887 8.33341 8.21875V4.88542C8.33341 4.6553 8.14687 4.46875 7.91675 4.46875Z"
                                        stroke="#D9D9D9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M7.91675 11.9688H4.58341C4.3533 11.9688 4.16675 12.1553 4.16675 12.3854V15.7188C4.16675 15.9489 4.3533 16.1354 4.58341 16.1354H7.91675C8.14687 16.1354 8.33341 15.9489 8.33341 15.7188V12.3854C8.33341 12.1553 8.14687 11.9688 7.91675 11.9688Z"
                                        stroke="#D9D9D9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M14.1667 5.30078V15.3008" stroke="#D9D9D9" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <label class="for-sorting" for="sorting">
                                    <span class="text-nowrap">{{ translate('sort_by') }}</span>
                                </label>
                            </div>
                            <select class="product-list-filter-on-viewpage">
                                <option value="latest">{{ translate('latest') }}</option>
                                <option value="low-high">{{ translate('low_to_High_Price') }} </option>
                                <option value="high-low">{{ translate('high_to_Low_Price') }}</option>
                                <option value="a-z">{{ translate('A_to_Z_Order') }}</option>
                                <option value="z-a">{{ translate('Z_to_A_Order') }}</option>
                            </select>
                        </div>
                    </form>

                    <form method="get" action="{{ route('shopView', ['id' => $shopInfoArray['slug']]) }}">
                        <div class="search_form input-group search-form-input-group">
                            <input type="hidden" value="search" name="data_from">
                            <input type="search" class="form-control rounded-left text-align-direction" name="search"
                                value="{{ request('search') }}"
                                placeholder="{{ translate('search_products_from_this_store') }}">
                            <button type="submit" class="btn--primary btn">
                                <i class="fa fa-search" aria-hidden="true"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row rtl  body-max-width pb-4 ">
            @include('web-views.seller-view.partials._shop-sidebar')
            <div class="col-lg-9 product-div">
                @if (count($products) > 0)
                    <div class="row g-3" id="ajax-products">
                        @include('web-views.products._ajax-products', [
                            'products' => $products,
                            'decimal_point_settings' => $decimalPointSettings,
                        ])
                    </div>
                @else
                    <div class="d-flex justify-content-center align-items-center w-100 py-5 my-2">
                        <div>
                            <img src="{{ theme_asset(path: 'public/assets/front-end/img/media/product.svg') }}"
                                class="img-fluid" alt="">
                            <h6 class="text-muted text-capitalize">{{ translate('no_product_found') }}</h6>
                        </div>
                    </div>
                @endif
            </div>
        </div>


        @if (count($shopInfoArray['social_medias']) > 0)
            <div class="container text-center mt-md-1 mt-0 mb-md-1">
                <div class="row justify-content-center">
                    @foreach ($shopInfoArray['social_medias'] as $socialMedia)
                        <div class="col-auto">
                            <a class="social-link btn btn-outline-primary me-2 mb-2" target="_blank"
                                href="{{ $socialMedia['link'] }}">
                                @if ($socialMedia['icon'] === 'fa fa-twitter')
                                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="16" height="16"
                                        viewBox="0 0 24 24">
                                        <g opacity=".3">
                                            <polygon fill="#fff" fill-rule="evenodd"
                                                points="16.002,19 6.208,5 8.255,5 18.035,19" clip-rule="evenodd">
                                            </polygon>
                                            <polygon points="8.776,4 4.288,4 15.481,20 19.953,20 8.776,4">
                                            </polygon>
                                        </g>
                                        <polygon fill-rule="evenodd" points="10.13,12.36 11.32,14.04 5.38,21 2.74,21"
                                            clip-rule="evenodd">
                                        </polygon>
                                        <polygon fill-rule="evenodd" points="20.74,3 13.78,11.16 12.6,9.47 18.14,3"
                                            clip-rule="evenodd">
                                        </polygon>
                                        <path
                                            d="M8.255,5l9.779,14h-2.032L6.208,5H8.255 M9.298,3h-6.93l12.593,18h6.91L9.298,3L9.298,3z"
                                            fill="currentColor">
                                        </path>
                                    </svg>
                                @else
                                    <i class="{{ $socialMedia['icon'] }}" aria-hidden="true"></i> <!-- Default icon -->
                                @endif
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4">
            <div class="container">
                <div class="row border-top pt-3">
                    <!-- First Column -->
                    <div class="col-12 col-md-4">
                        <p class="text-title-01 font-weight-bold">
                            {{ translate('store_hours') }}
                        </p>
                    </div>
                    <!-- Second Column -->
                    <div class="col-12 col-md-8">
                        <ul class="list-unstyled text-sm   rounded">
                            <li class="d-flex justify-content-between">
                                <span>Sunday</span>
                                <span>{{ $shopInfoArray['sunday_hour'] }}</span>
                            </li>
                            <li class="d-flex justify-content-between ">
                                <span>Monday</span>
                                <span>{{ $shopInfoArray['monday_hour'] }}</span>
                            </li>
                            <li class="d-flex justify-content-between ">
                                <span>Tuesday</span>
                                <span>{{ $shopInfoArray['tuesday_hour'] }}</span>
                            </li>
                            <li class="d-flex justify-content-between ">
                                <span>Wednesday</span>
                                <span>{{ $shopInfoArray['wednesday_hour'] }}</span>
                            </li>
                            <li class="d-flex justify-content-between ">
                                <span>Thursday</span>
                                <span>{{ $shopInfoArray['thursday_hour'] }}</span>
                            </li>
                            <li class="d-flex justify-content-between ">
                                <span>Friday</span>
                                <span>{{ $shopInfoArray['friday_hour'] }}</span>
                            </li>
                            <li class="d-flex justify-content-between ">
                                <span>Saturday</span>
                                <span>{{ $shopInfoArray['saturday_hour'] }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>




        @if (!empty($shopInfoArray['business_category']))
            <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4">
                <div class="container">
                    <div class="row  pt-3">
                        <!-- First Column -->
                        <div class="col-12 col-md-4">
                            <p class="text-title-01 font-weight-bold">
                                {{ translate('business_category') }}
                            </p>
                        </div>
                        <!-- Second Column -->
                        <div class="col-12 col-md-8 ">
                            <div>
                                <p class="text-sm  text-gray">{{ $shopInfoArray['business_category'] }}</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endif
      
        @if (count($shopInfoArray['faqs']) > 0)
            <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4">
                <div class="container">
                    <div class="row  pt-3">
                        <!-- First Column -->
                        <div class="col-12 col-md-4">
                            <p class="text-title-01 font-weight-bold">
                                {{ translate('frequently_asked_questions') }}
                            </p>
                        </div>
                        <!-- Second Column -->
                        <div class="col-12 col-md-8 ">
                            <div class="faq-collapse">
                                @foreach ($shopInfoArray['faqs'] as $faq)
                                    <div class="faq-item">
                                        <h6 class="font-weight-bold mb-0 text-sm">{{ $faq['question'] }}</h6>
                                        <p class="text-sm mb-3 text-gray">{{ $faq['answer'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (count($shopInfoArray['certificates']) > 0)
            <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4">
                <div class="container">
                    <div class="row  pt-3">
                        <!-- First Column -->
                        <div class="col-12 col-md-4">
                            <p class="text-title-01 font-weight-bold">
                                {{ translate('certificates') }}
                            </p>
                        </div>
                        <!-- Second Column -->
                        <div class="col-12 col-md-8">
                            <div class="row">
                                @foreach ($shopInfoArray['certificates'] as $certificate)
                                    <div class="col-12 col-md-6 mb-3">
                                        <div class="border p-3">
                                            <h6 class="font-weight-bold mb-0 text-sm">{{ $certificate['name'] }}</h6>
                                            <p class="text-sm mb-2 text-gray">{{ $certificate['category'] }}</p>

                                            <!-- Check if date_completed is available -->
                                            @if (!empty($certificate['date_completed']))
                                                <p class="text-sm mb-1 text-gray">
                                                    <span class="font-weight-bold">Completed:</span>
                                                    {{ \Carbon\Carbon::parse($certificate['date_completed'])->format('d M, Y') }}
                                                </p>
                                            @endif

                                            <!-- Check if date_of_expiry is available -->
                                            @if (!empty($certificate['date_of_expiry']))
                                                <p class="text-sm mb-1 text-gray">
                                                    <span class="font-weight-bold">Expiry Date:</span>
                                                    {{ \Carbon\Carbon::parse($certificate['date_of_expiry'])->format('d M, Y') }}
                                                </p>
                                            @endif

                                            <!-- Check if document URL is available -->
                                            @if (!empty($certificate['document_full_url']['path']))
                                                <a href="{{ $certificate['document_full_url']['path'] }}"
                                                    class="btn btn-primary btn-sm" target="_blank">View Document</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if (!empty($shopInfoArray['longitude']))
            <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4">
                <div class="container">
                    <div class="row  pt-3">
                        <!-- First Column -->
                        <div class="col-12 col-md-4">
                            <p class="text-title-01 font-weight-bold">
                                {{ translate('Location') }}
                            </p>
                        </div>
                        <!-- Second Column -->
                        <div class="col-12 col-md-8 ">

                            <div id="map" class="h-350"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <span id="shop-sort-by-filter-url" data-url="{{ url('/') }}/shop/{{ $shopInfoArray['slug'] }}"></span>

    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-faded-info">
                    <h5 class="modal-title" id="exampleModalLongTitle">{{ translate('Send_Message_to_vendor') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('messages') }}" method="post" id="shop-view-chat-form">
                        @csrf
                        <input value="{{ $shopInfoArray['id'] != 0 ? $shopInfoArray['id'] : 0 }}" name="vendor_id"
                            hidden>
                        <textarea name="message" class="form-control min-height-100px max-height-200px" required
                            placeholder="{{ translate('Write_here') }}..."></textarea>
                        <br>
                        <div class="justify-content-end gap-2 d-flex flex-wrap">
                            <a href="{{ route('chat', ['type' => 'vendor']) }}"
                                class="btn btn-soft-primary bg--secondary border">
                                {{ translate('go_to_chatbox') }}
                            </a>
                            <button class="btn btn--primary text-white">
                                {{ translate('send') }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <span id="products-search-data-backup"
        data-url="{{ route('shopView', ['id' => $shopInfoArray['slug'] != 0 ? $shopInfoArray['slug'] : 0]) }}"
        data-brand="{{ $data['brand_id'] ?? '' }}" data-category="{{ $data['category_id'] ?? '' }}"
        data-name="{{ request('search') ?? request('name') }}" data-from="{{ request('data_from') }}"
        data-sort="{{ request('sort_by') }}" data-product-type="{{ request('product_type') ?? 'all' }}"
        data-message="{{ translate('items_found') }}" data-publishing-house-id="{{ request('publishing_house_id') }}"
        data-author-id="{{ request('author_id') }}"></span>
    <span id="shop-details" data-latitude="{{ $shopInfoArray['latitude'] }}"
        data-longitude="{{ $shopInfoArray['longitude'] }}" data-name="{{ $shopInfoArray['name'] }}"></span>

@endsection

@push('script')
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/product-view.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/farmto/front-end/js/shop-view.js') }}"></script>

    <script src="https://maps.googleapis.com/maps/api/js?key={{getWebConfig('map_api_key')}}&loading=async&libraries=places,geometry&callback=initShopLocation"></script>
@endpush
