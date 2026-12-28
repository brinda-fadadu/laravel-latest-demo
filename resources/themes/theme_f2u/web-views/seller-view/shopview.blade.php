@extends('layouts.front-end.app')
@php
$tz = session('user_timezone', 'UTC');
    $shopPagesCSS = '';
    if (!empty($shopInfoArray['shopPages']) && count($shopInfoArray['shopPages']) > 0) {
        foreach ($shopInfoArray['shopPages'] as $page) {
            if (!empty($page['css'])) {
                $shopPagesCSS .= $page['css'];
            }
        }
    }

    $tab = request('tab');
@endphp

@section('title', translate('shop_Page'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo-meta
                title="{{ $shopInfoArray['name'] ?? 'Shop' }} | {{ $web_config['company_name'] }}"
                description="{{ str_replace(':name', $shopInfoArray['name'] ?? 'Shop', meta_description('vendor_details')) }}"
                image="{{ $shopInfoArray['image_full_url']['path'] ?? ($web_config['web_logo']['path'] ?? '') }}"
                url="{{ route('shopView', [$shopInfoArray['slug']]) }}"
                keywords="{{ $shopInfoArray['name'] ?? 'shop' }}, {{ $web_config['company_name'] }}, online shopping, ecommerce, local producers, trusted sellers, community, shop, store, vendor"
                author="{{ $shopInfoArray['name'] ?? $web_config['company_name'] }}"
                site_name="{{ $web_config['company_name'] }}"
                type="website"
                locale="en_US" />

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
    <div class="shop-page bg-white pb-2 mb-2">
        <div class="rtl ">
            <div class="text-center container">
                <div class="shop-banner">
                    @if ($shopInfoArray['id'] != 0)
                        <img alt="Shop Banner"
                             src="{{ getStorageImages(path: $shopInfoArray['banner_full_url'], type: 'wide-banner') }}" />
                    @else
                        @php($banner = getWebConfig(name: 'shop_banner'))
                        <img class="__shop-page-banner" alt=""
                             src="{{ getStorageImages(path: $banner, type: 'wide-banner') }}">
                    @endif
                </div>
                <svg width="0" height="0" style="position:absolute;">
                    <defs>
                        <mask id="bannerMask" maskUnits="userSpaceOnUse" x="0" y="0" width="1500" height="375">
                            <g clip-path="url(#clip0_2_2)">
                                <path d="M1514.41 0H0V375H1514.41V0Z" fill="white" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M235 350V375H260C246.193 375 235 363.807 235 350Z" fill="black" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 225V250H25C11.1929 250 0 238.807 0 225Z"
                                      fill="black" />
                                <path d="M0 250H211.5C224.479 250 235 261.104 235 274.802V375H0V250Z" fill="black" />
                            </g>
                            <defs>
                                <clipPath id="clip0_2_2">
                                    <rect width="1500" height="375" fill="white" />
                                </clipPath>
                            </defs>
                        </mask>
                    </defs>
                </svg>
            </div>
            <div class="position-relative z-index-99 rtl  text-align-direction">
                <div class="container pr-lg-4 ">

                    <div class="d-flex flex-wrap justify-content-between seller-details position-relative">
                        <div class="d-flex align-items-center p-2 flex-grow-1 gap-4 gap-xs-0 pl-xs-0">
                            <div class="">
                                @if ($shopInfoArray['id'] != 0)
                                    <div class=" overflow-hidden d-flex align-items-center aspect-1 ">
                                        @if ($shopInfoArray['temporary_close'] || $shopInfoArray['temporary_close'])
                                            <span class="temporary-closed-details p-1">
                                                <span>{{ translate('Temporary_OFF') }}</span>
                                            </span>
                                        @elseif(
                                            ($seller_id == 0 &&
                                                $shopInfoArray['vacation_status'] &&
                                                $shopInfoArray['current_date'] >= $shopInfoArray['vacation_start_date'] &&
                                                $shopInfoArray['current_date'] <= $shopInfoArray['vacation_end_date']) ||
                                                ($seller_id != 0 &&
                                                    $shopInfoArray['vacation_status'] &&
                                                    $shopInfoArray['current_date'] >= $shopInfoArray['vacation_start_date'] &&
                                                    $shopInfoArray['current_date'] <= $shopInfoArray['vacation_end_date']))
                                            <span class="temporary-closed-details p-1">
                                                <span>{{ translate('closed_now') }}</span>
                                            </span>
                                        @endif
                                        <div class="shop-page-image-container">
                                            <div class="shop-page-image-div">
                                                <img class="shop-page-image" alt=""
                                                     src="{{ getStorageImages(path: $shopInfoArray['image_full_url'], type: 'shop') }}">
                                            </div>
                                        </div>

                                    </div>
                                @else
                                    <div class=" overflow-hidden d-flex align-items-center aspect-1 rounded w-90px">
                                        @if ($shopInfoArray['temporary_close'] || $shopInfoArray['temporary_close'])
                                            <span class="temporary-closed-details">
                                                <span>{{ translate('Temporary_OFF') }}</span>
                                            </span>
                                        @elseif(
                                            ($seller_id == 0 &&
                                                $shopInfoArray['vacation_status'] &&
                                                $shopInfoArray['current_date'] >= $shopInfoArray['vacation_start_date'] &&
                                                $shopInfoArray['current_date'] <= $shopInfoArray['vacation_end_date']) ||
                                                ($seller_id != 0 &&
                                                    $shopInfoArray['vacation_status'] &&
                                                    $shopInfoArray['current_date'] >= $shopInfoArray['vacation_start_date'] &&
                                                    $shopInfoArray['current_date'] <= $shopInfoArray['vacation_end_date']))
                                            <span class="temporary-closed-details">
                                                <span>{{ translate('closed_now') }}</span>
                                            </span>
                                        @endif
                                        <img class="img-fluid" alt=""
                                             src="{{ getStorageImages(path: $web_config['fav_icon'], type: 'shop') }}">
                                    </div>
                                @endif
                            </div>
                            <div class="pl-250 flex-grow-1 text-left px-xs-1 pt-xs-5 mt-xs-20">
                                <div>
                                    <div class="title mb-2">
                                        @if ($shopInfoArray['id'] != 0)
                                            {{ $shopInfoArray['name'] }}
                                        @else
                                            {{ $web_config['company_name'] }}
                                        @endif
                                    </div>
                                    <div class="title-description ">
                                        {{ $shopInfoArray['headline'] }}
                                    </div>
                                    <div class=" title-description  ">
                                        {{ $shopInfoArray['address'] }}
                                    </div>
                                </div>

                                <div class="d-flex flex-column gap-1">
                                    <div class="fs-12">
                                        <span class="text-nowrap fs-16 font-bold text-dark-gray">
                                            <span class="text-nowrap">{{ $shopInfoArray['total_order'] }}
                                                {{ translate('Sales') }}</span>
                                        </span>
                                        <span class="__inline-69"></span>
                                        <?php
                                            $rating = (float) $shopInfoArray['average_rating'];
                                            $displayRatings = (floor($rating) == $rating) ? number_format($rating, 0, '.', '') :number_format($rating, 1, '.', '');
                                        ?>
                                        <span> {{ $displayRatings }} </span>
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $shopInfoArray['average_rating'])
                                                <i class="tio-star text-warning"></i>
                                            @elseif (
                                                $shopInfoArray['average_rating'] != 0 &&
                                                    $i <= (int) $shopInfoArray['average_rating'] + 1 &&
                                                    $shopInfoArray['average_rating'] >= (int) $shopInfoArray['average_rating'] + 0.3)
                                                <i class="tio-star-half text-warning"></i>
                                            @else
                                                <i class="tio-star-outlined text-warning"></i>
                                            @endif
                                        @endfor
                                        <span>({{ $shopInfoArray['total_review'] < 1000 ? $shopInfoArray['total_review'] ?? 0 : number_format($shopInfoArray['total_review'] / 1000, 1) . 'K' }})</span>
                                        @if($setGoogle)
                                            <span>Based on <a href="{{ $shopInfoArray['url']}}" target="_blank"><img class="f2u-heart" src={{ theme_asset(path:'assets/front-end/img/google.png') }} /></a></span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="d-flex align-items-start mt-3 mx-sm-4">
                            <div class="{{ Session::get('direction') === 'rtl' ? 'ml-sm-4' : 'mr-sm-4' }}">
                                @if (auth('customer')->check())
                                    <div class="d-flex gap-3">
                                        <button class=" d-sm-inline-block no-hover"
                                                onclick="followOrUnfollowShop({{ $seller_id }})">
                                            <img class="f2u-heart" id="follow_img"
                                                 src={{ theme_asset(
                                                     path: $shopFollower ? 'assets/img/svg_icon/Favorite-filled.svg' : 'assets/img/svg_icon/Favorite.svg',
                                                 ) }} />
                                            <span class="d-none d-sm-inline-block title-description">
                                                {{ $shopFollower ? translate('unfollow') : translate('follow') }}
                                            </span>
                                        </button>

                                        <button class=" d-sm-inline-block no-hover" data-toggle="modal"
                                                data-target="#chatting_modal"
                                                {{ $shopInfoArray['temporary_close'] || ($shopInfoArray['vacation_status'] && date('Y-m-d') >= date('Y-m-d', strtotime($shopInfoArray['vacation_start_date'])) && date('Y-m-d') <= date('Y-m-d', strtotime($shopInfoArray['vacation_end_date']))) ? 'disabled' : '' }}>
                                            <img src="{{ theme_asset(path: 'assets/front-end/img/chat.png') }}  "
                                                 loading="eager" class="chat-image" alt="">
                                            <span class="d-none d-sm-inline-block title-description">
                                                {{ translate('chat') }}
                                            </span>

                                        </button>

                                        {{-- <button
                                                class="btn bg-transparent border-0 __inline-70 rounded-10  text-capitalize chat-with-seller-button d-sm-inline-block d-md-none"
                                                data-toggle="modal" data-target="#chatting_modal"
                                                {{ $shopInfoArray['temporary_close'] || ($shopInfoArray['vacation_status'] && date('Y-m-d') >= date('Y-m-d', strtotime($shopInfoArray['vacation_start_date'])) && date('Y-m-d') <= date('Y-m-d', strtotime($shopInfoArray['vacation_end_date']))) ? 'disabled' : '' }}>
                                            <img src="{{ theme_asset(path: 'assets/front-end/img/icons/shopview-chat-blue.svg') }}"
                                                 loading="eager" alt="">
                                        </button> --}}
                                    </div>
                                @else
                                    <div class="d-flex">
                                        <a href="{{ route('customer.auth.login') }}" class=" chat-with-seller-button">
                                            <img src="{{ theme_asset(path: 'assets/front-end/img/chat.png') }}"
                                                 loading="eager" class="chat-image" alt="">
                                            <span class="d-none d-sm-inline-block title-description">
                                                {{ translate('chat') }}
                                            </span>
                                        </a>
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="container mt-5 mt-xs-4">
            <!-- Nav tabs -->
            <ul class="nav nav-tabs shop-pages-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active pl-xs-0" id="tab-overview" data-toggle="tab" href="#page-overview"
                       role="tab">
                        Overview
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  pl-xs-0" id="tab-product-list" data-toggle="tab" href="#page-products-list"
                       role="tab">
                        Products
                    </a>
                </li>
                @if ($blogs->count() > 0)
                    <li class="nav-item">
                        <a class="nav-link pl-xs-0" id="tab-product-list" data-toggle="tab" href="#page-blogs"
                           role="tab">
                            {{ translate('blogs') }}
                        </a>
                    </li>
                @endif
                @if (count($shopInfoArray['faqs']) > 0)
                    <li class="nav-item">
                        <a class="nav-link  pl-xs-0" id="tab-faq-list" data-toggle="tab" href="#page-faq-list"
                           role="tab">
                            FAQs
                        </a>
                    </li>
                @endif
                @if (!empty($shopInfoArray['shopPages']) && count($shopInfoArray['shopPages']) > 0)
                    @foreach ($shopInfoArray['shopPages'] as $index => $page)
                        @if (!empty($page['html']))
                            <!-- Only show tabs with content -->
                            <li class="nav-item">
                                <a class="nav-link" id="tab-{{ $index }}" data-toggle="tab"
                                   href="#page-{{ $index }}" role="tab">
                                    {{ $page['title'] }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            </ul>

            <!-- Tab panes -->
            <div class="tab-content  shop-page">
                <div class="tab-pane fade show active"
                     id="page-overview"
                     role="tabpanel">
                    @if (!empty($shopInfoArray['shopInfoBlock']) && !empty($shopInfoArray['shopInfoBlock']->html))
                        <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4 pb-3">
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
                    @if ($shopInfoArray['announcement'])
                        <div class="row rtl body-max-width pr-lg-4 pl-lg-4">
                            <div class="container">
                                <div class="row announcement">
                                    <p class="title">
                                        {{ translate('announcement') }}
                                    </p>
                                    <div class="text-sm w-100 text-dark-gray announcement-collapse"
                                         data-announcement-length="{{ strlen(strip_tags($shopInfoArray['announcement'])) }}">
                                        {!! $shopInfoArray['announcement'] !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="border-charcoal-gray my-4">

                    </div>
                    <div class="row">
                        <div class="col-12 col-md-4">
                            <div class="row rtl body-max-width  pl-lg-4">
                                <div class="container store-hours pl-xs-1">
                                    @foreach($shopAvailibility as $key => $availibility)
                                        <div class="row ">
                                            <p class="title">
                                                {{ ucfirst(strtolower($key)).' '.translate('Hours') }}
                                            </p>
                                            <ul class="list-unstyled text-sm  rounded w-100">
                                                @foreach($availibility as $day)
                                                <li>
                                                    <span>{{ ucfirst(strtolower($day['day'])) }}</span>
                                                    <?php
                                                    $displayTiming = null;
                                                    if ($day->is_closed_all_day) {
                                                        $displayTiming = "Closed";
                                                    }elseif($day->is_all_hours) {
                                                        $displayTiming = "Open 24 Hours";
                                                    }else{
                                                        $startTime = \Carbon\Carbon::parse($day->open_hour. ':' . $day->open_minute)->setTimezone($tz)->format('g:i A');
                                                        $endTime = \Carbon\Carbon::parse($day->closed_hour. ':' . $day->closed_minute)->setTimezone($tz)->format('g:i A');
                                                        $displayTiming = $startTime.' - '.$endTime;
                                                    }
                                                    ?>
                                                    <span>{{ $displayTiming}}</span>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            @if (!empty($shopInfoArray['business_category']))
                                <div class=" rtl body-max-width  pl-lg-4">
                                    <div class="container">
                                        <p class="title">
                                            {{ translate('business_category') }}
                                        </p>
                                        <div>
                                            <p class="title-description">{{ $shopInfoArray['business_category'] }}
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            @endif

                            @if (app()->environment() === 'production')
                                @if (!empty($shopInfoArray['size']))
                                    <div class=" rtl body-max-width  pl-lg-4">

                                        <div class="container">

                                            <p class="title">
                                                {{ translate('farm_size') }}
                                            </p>
                                            <div>
                                                <p class="title-description">{{ $shopInfoArray['size'] }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($shopInfoArray['employees']))
                                    <div class=" rtl body-max-width  pl-lg-4">
                                        <div class="container">
                                            <p class="title">
                                                {{ translate('employees') }}
                                            </p>
                                            <div>
                                                <p class="title-description">{{ $shopInfoArray['employees'] }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif


                            @if (count($shopInfoArray['certificates']) > 0)
                                <div class=" rtl body-max-width  pl-lg-4">
                                    <div class="container">
                                        <p class="title">
                                            {{ translate('certificates') }}
                                        </p>
                                        <div>
                                            <div class="row">
                                                @foreach ($shopInfoArray['certificates'] as $certificate)
                                                    <div class="col-12 title-description text-sm  mb-3">
                                                        <div class="border p-3">
                                                            <p class="font-semibold">
                                                                {{ $certificate['name'] }}</p>
                                                            <p class=" mb-2 ">
                                                                {{ $certificate['category'] }}</p>

                                                            <!-- Check if date_completed is available -->
                                                            @if (!empty($certificate['date_completed']))
                                                                <p class=" mb-1 ">
                                                                    <span>Completed:</span>
                                                                    {{ \Carbon\Carbon::parse($certificate['date_completed'])->format('d M, Y') }}
                                                                </p>
                                                            @endif

                                                            <!-- Check if date_of_expiry is available -->
                                                            @if (!empty($certificate['date_of_expiry']))
                                                                <p class=" mb-1 ">
                                                                    <span>Expiry Date:</span>
                                                                    {{ \Carbon\Carbon::parse($certificate['date_of_expiry'])->format('d M, Y') }}
                                                                </p>
                                                            @endif

                                                            <!-- Check if document URL is available -->
                                                            @if (!empty($certificate['document_full_url']['path']))
                                                                <a href="{{ $certificate['document_full_url']['path'] }}"
                                                                   class="btn btn-sm" target="_blank">View
                                                                    Document</a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @endif

                            @if (count($shopInfoArray['posts']) !== 0)
                                <x-shop-location :shop="$shopInfoArray" class="h-350" />
                            @endif

                        </div>
                        <div class="col-12 col-md-8">

                            @if (count($shopInfoArray['posts']) > 0)
                                <p class="title">
                                    {{ translate('posts') }}
                                </p>
                                <div class="w-100" id="posts-container">
                                    @foreach ($shopInfoArray['posts'] as $post)
                                        @php($user_reacts = json_decode($post->user_reacts, true))
                                        @include('partials.posts', [
                                            'type' => 'user_post',
                                            'post' => $post,
                                            'preview' => false,
                                        ])
                                    @endforeach
                                </div>

                                <div class="text-center mt-3">
                                    <a href="#"
                                       id="load-more-posts"
                                       onclick="event.preventDefault(); loadMorePosts({{ $post->seller_id }})"
                                       class="btn btn--primary">
                                        {{ translate('view_more_posts') }}
                                    </a>
                                </div>
                            @else
                                <x-shop-location :shop="$shopInfoArray" class="h-350" />
                            @endif
                            @if (count($shopInfoArray['social_medias']) > 0)
                                <div class=" rtl body-max-width  pl-lg-4 mt-3">
                                    <div class="container">
                                        <p class="title">
                                            {{ translate('Social_Links') }}
                                        </p>
                                        <div>
                                            <div class="row justify-content-center">
                                                @foreach ($shopInfoArray['social_medias'] as $socialMedia)
                                                    <div class="col-auto">
                                                        <a class="social-link btn btn-outline-primary me-2 mb-2"
                                                           target="_blank" href="{{ $socialMedia['link'] }}">
                                                            @if ($socialMedia['icon'] === 'fa fa-twitter')
                                                                <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                                                     width="16" height="16" viewBox="0 0 24 24">
                                                                    <g opacity=".3">
                                                                        <polygon fill="#fff" fill-rule="evenodd"
                                                                                 points="16.002,19 6.208,5 8.255,5 18.035,19"
                                                                                 clip-rule="evenodd">
                                                                        </polygon>
                                                                        <polygon
                                                                                 points="8.776,4 4.288,4 15.481,20 19.953,20 8.776,4">
                                                                        </polygon>
                                                                    </g>
                                                                    <polygon fill-rule="evenodd"
                                                                             points="10.13,12.36 11.32,14.04 5.38,21 2.74,21"
                                                                             clip-rule="evenodd">
                                                                    </polygon>
                                                                    <polygon fill-rule="evenodd"
                                                                             points="20.74,3 13.78,11.16 12.6,9.47 18.14,3"
                                                                             clip-rule="evenodd">
                                                                    </polygon>
                                                                    <path
                                                                          d="M8.255,5l9.779,14h-2.032L6.208,5H8.255 M9.298,3h-6.93l12.593,18h6.91L9.298,3L9.298,3z"
                                                                          fill="currentColor">
                                                                    </path>
                                                                </svg>
                                                            @else
                                                                <i class="{{ $socialMedia['icon'] }}"
                                                                   aria-hidden="true"></i>
                                                                <!-- Default icon -->
                                                            @endif
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade"
                     id="page-products-list"
                     role="tabpanel">
                    <div class="row align-items-center g-3 body-max-width py-4 pt-xs-0">
                        <div class="col-12 col-md-4 pt-xs-0 px-xs-0">
                            <div
                                 class="d-flex flex-wrap justify-content-between align-items-center w-max-md-100 me-auto gap-3">
                                <div
                                     class="filter-ico-button btn btn--primary p-2 m-0 d-lg-none d-flex align-items-center filter-show-btn">
                                    <i class="tio-filter"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-8 pt-xs-0 px-xs-0">
                            <div class="d-flex flex-column flex-sm-row justify-content-end gap-3 m-0">
                                <form>
                                    <div class="sorting-item justify-content-between pe-2 d-none d-lg-flex">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21"
                                                 viewBox="0 0 20 21" fill="none">
                                                <path d="M11.6667 7.80078L14.1667 5.30078L16.6667 7.80078" stroke="#D9D9D9"
                                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path
                                                      d="M7.91675 4.46875H4.58341C4.3533 4.46875 4.16675 4.6553 4.16675 4.88542V8.21875C4.16675 8.44887 4.3533 8.63542 4.58341 8.63542H7.91675C8.14687 8.63542 8.33341 8.44887 8.33341 8.21875V4.88542C8.33341 4.6553 8.14687 4.46875 7.91675 4.46875Z"
                                                      stroke="#D9D9D9" stroke-width="2" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                <path
                                                      d="M7.91675 11.9688H4.58341C4.3533 11.9688 4.16675 12.1553 4.16675 12.3854V15.7188C4.16675 15.9489 4.3533 16.1354 4.58341 16.1354H7.91675C8.14687 16.1354 8.33341 15.9489 8.33341 15.7188V12.3854C8.33341 12.1553 8.14687 11.9688 7.91675 11.9688Z"
                                                      stroke="#D9D9D9" stroke-width="2" stroke-linecap="round"
                                                      stroke-linejoin="round" />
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
                                        <input type="search" class="form-control rounded-left text-align-direction"
                                               name="search" value="{{ request('search') }}"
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
                                        <img src="{{ theme_asset(path: 'assets/front-end/img/media/product.svg') }}"
                                             class="img-fluid" alt="">
                                        <h6 class="text-muted text-capitalize">{{ translate('no_product_found') }}</h6>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div
                     class="tab-pane fade"
                     id="page-blogs"
                     role="tabpanel">
                    <div class="px-4">
                        @foreach ($blogs as $blog)
                            <div class="card mb-3">
                                <div class="row no-gutters">
                                    <div class="col-md-4 d-flex align-items-center">
                                        @if ($blog->full_path)
                                            <img
                                                 src="{{ $blog->full_path }}"
                                                 alt="blog image"
                                                 class="mx-auto p-4 max-height-500px">
                                        @endif
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $blog->title }}</h5>
                                            <p class="card-text">
                                                {{ $blog->excerpt }}
                                            </p>
                                            <p class="card-text">
                                                <a href="{{ route('blogs.show', $blog->slug) }}"
                                                   class="btn btn--primary btn-sm text-sm">
                                                    {{ translate('read_More') }}
                                                </a>
                                            </p>
                                            <div>{{ $blog->author }}</div>
                                            <p class="card-text">
                                                <small class="text-muted">
                                                    {{ translate('last_Updated ') . $blog->updated_at->diffForHumans() }}
                                                </small>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade"
                     id="page-faq-list"
                     role="tabpanel">
                    @if (count($shopInfoArray['faqs']) > 0)
                        <div class="row rtl body-max-width py-1 pr-lg-4 pl-lg-4">
                            <div class="faq-collapse">
                                @foreach ($shopInfoArray['faqs'] as $faq)
                                    <div class="faq-item title-description">
                                        <p class="font-weight-bold mb-0 text-sm">{{ $faq['question'] }}</p>
                                        <p class="text-sm mb-3 text-gray">{{ $faq['answer'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                @if (!empty($shopInfoArray['shopPages']) && count($shopInfoArray['shopPages']) > 0)
                    @foreach ($shopInfoArray['shopPages'] as $index => $page)
                        @if (!empty($page['html']))
                            <!-- Only render tab content if it exists -->
                            <div class="tab-pane fade"
                                 id="page-{{ $index }}"
                                 role="tabpanel">
                                <div class="page-content px-4">
                                    {!! $page['html'] !!}
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <span id="shop-sort-by-filter-url" data-url="{{ url('/') }}/shop/{{ $shopInfoArray['slug'] }}"></span>

    @include('layouts.front-end.partials.modal._chatting', [
        'seller' => $shopInfoArray['seller'],
        'user_type' => 'seller',
        'current_user_type' => 'customer',
    ])
    <span id="products-search-data-backup"
          data-url="{{ route('shopView', ['id' => $shopInfoArray['slug'] != 0 ? $shopInfoArray['slug'] : 0]) }}"
          data-brand="{{ $data['brand_id'] ?? '' }}" data-category="{{ $data['category_id'] ?? '' }}"
          data-name="{{ request('search') ?? request('name') }}" data-from="{{ request('data_from') }}"
          data-sort="{{ request('sort_by') }}" data-product-type="{{ request('product_type') ?? 'all' }}"
          data-message="{{ translate('items_found') }}"
          data-publishing-house-id="{{ request('publishing_house_id') }}"
          data-author-id="{{ request('author_id') }}"></span>
    <span id="shop-details" data-latitude="{{ $shopInfoArray['latitude'] }}"
          data-longitude="{{ $shopInfoArray['longitude'] }}" data-name="{{ $shopInfoArray['name'] }}"></span>

@endsection

@push('script')
    <script src="{{ theme_asset(path: 'assets/front-end/js/product-view.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/shop-view.js') }}"></script>

    <script>
        // Function to follow or unfollow a shop
        function followOrUnfollowShop(shopId) {
            $.ajax({
                url: '{{ route('shop-follow') }}', // Use the named route
                type: 'POST',
                data: {
                    shop_id: shopId, // Pass the shop_id dynamically
                    _token: '{{ csrf_token() }}', // CSRF token for security
                },
                success: function(response) {
                    if (response.value > 0) {
                        // Update UI for following the shop
                        let label = (response.value === 1) ? 'Unfollow' : 'Follow'

                        $('#follow_img').attr('src', response.text); // Change the button text
                        $('#follow_img').closest('button').find('.title-description').html(label);

                    } else if (response.value === 0) {
                        // User is not logged in
                        alert(response.message); // Prompt the user to log in
                    }
                },
                error: function(error) {
                    console.log(error);
                    alert('Something went wrong!');
                }
            });
        }

        let page = 2;

        function loadMorePosts() {
            $.ajax({
                url: '{{ route('fetch-posts', ['id' => $shopInfoArray['seller_id']]) }}',
                type: 'GET',
                data: {
                    page: page,
                },
                success: function(response) {
                    $('#posts-container').append(response);

                    var postCount = $('#posts-container .single-entry').length;

                    console.log('Total posts loaded: ' + postCount);

                    if (postCount == {{ $shopInfoArray['post_count'] }}) {
                        $('#load-more-posts').hide();
                    } else {
                        $('#load-more-posts').show();
                    }

                    page++;
                },
                error: function(error) {
                    console.log(error);
                    console.log('Failed to load more posts.');
                }
            });
        }

        $(document).ready(function() {
            var postCount = $('#posts-container .single-entry').length;

            if (postCount == {{ $shopInfoArray['post_count'] }}) {
                $('#load-more-posts').hide();
            }
        });
    </script>
@endpush
