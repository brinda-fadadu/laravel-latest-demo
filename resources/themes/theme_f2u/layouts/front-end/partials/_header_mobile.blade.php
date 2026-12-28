
@php
    use App\Models\Seller;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Str;
    use Illuminate\Support\Carbon;
    use App\Models\Shop;
    $shop= Shop::where(['seller_id'=>auth('seller')?->id()])->first();
    $vendor= Seller::find(auth('seller')->id());
@endphp
    <style>
        .nav-icon-div {
            width: 30px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>

@php($direction = Session::get('direction'))
<div class="navbar-sticky bg-light">
    <nav class="navbar navbar-expand-lg navbar-light d-flex justify-content-between align-items-center px-3">
        <div class="container">
            <!-- Left: Brand -->
            <a class="navbar-brand mr-4 flex-shrink-0 __min-w-7rem" href="{{ route('home') }}">
                <img class="__inline-11"
                    src="/themes/theme_f2u/public/assets/img/logo/primary_logo.png"
                    alt="{{ $web_config['company_name'] }}">
            </a>

            <!-- Right: Toggler -->
            <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse px-3" id="navbarTogglerDemo01">
                <!-- Search Bar -->
                <div class="input-group-overlay text-align-direction">
                    <form action="{{ route('products') }}" class="form-inline my-2 my-lg-0 w-100 search_form">
                        <div class="input-group search-group" style="width: 100%;">
                            <input
                                id="searchInput"
                                class="form-control search-bar-input"
                                type="text"
                                autocomplete="off"
                                placeholder="{{ translate('search_for_items') }}..."
                                name="name"
                                value="{{ request('name') }}"
                                style="padding-right: 32px;"
                            >

                            <!-- X Clear Button -->
                            <span id="clearSearch"
                                class="position-absolute"
                                style="right: 130px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 24px; display: none; z-index: 10;">
                                &times;
                            </span>
                            <div class="input-group-append">
                                <button class="btn search-btn px-5" type="submit">
                                    <img class="f2u-search" src="/themes/theme_f2u/public/assets/img/svg_icon/search-normal.svg"/>
                                </button>
                            </div>
                        </div>

                        <input name="data_from" value="search" hidden>
                        <input name="page" value="1" hidden>
                        <diV class="card search-card mobile-search-card">
                            <div class="card-body">
                                <div class="search-result-box __h-400px overflow-x-hidden overflow-y-auto"></div>
                            </div>
                        </diV>
                    </form>
                </div>

                {{-- Desktop-only nav items --}}
                <ul class="navbar-nav ml-auto mt-2 mt-lg-0">
                    <!-- Wishlist -->
                    <li class="nav-item">
                        <div class="navbar-tool dropdown {{ Session::get('direction') === 'rtl' ? 'mr-md-3' : 'ml-md-3' }}">
                        <div class="navbar-tool nav-link dropdown {{ Session::get('direction') === 'rtl' ? 'mr-md-3' : '' }}">
                            <a class="navbar-tool-icon-box dropdown-toggle nav-icon-div" href="{{ route('wishlists') }}">
                                <span class="navbar-tool-label {{ (session()->has('wish_list') && count(session('wish_list')) > 0) ? '' : 'd--none' }}">
                                    <span class="countWishlist">
                                        {{ session()->has('wish_list') ? count(session('wish_list')) : '' }}
                                    </span>
                                </span>
                                <img class="f2u-heart" src="/themes/theme_f2u/public/assets/img/svg_icon/Favorite.svg"/>
                            </a>
                        </div>
                    </li>
                    <!-- Notification -->
                    @if (auth('customer')->check())
                    <li class="nav-item">
                        <div class="navbar-tool nav-link px-3 dropdown {{ Session::get('direction') === 'rtl' ? 'mr-md-3' : 'ml-md-3' }}">
                            <a class="navbar-tool-icon-box dropdown-toggle nav-icon-div notification-dropdown-toggle" href="{{ route('notifications') }}">
                                @php($notification=\App\Models\Notification::when(auth('customer')->check(), function($query) {
                                    return $query->whereBetween('created_at', [auth('customer')->user()->created_at, Carbon::now()])
                                        ->where([
                                            'sent_to' => auth('customer')->user()->id,
                                            'sent_by_role' => 'seller',
                                        ]);
                                    })->whereDoesntHave('notificationSeenBy')->get())
                                <span class="navbar-tool-label navbar-notification-count {{ $notification->count() > 0 ? '' : 'd--none' }}">
                                    <span class="countNotification">
                                        <span class="btn-status btn-sm-status btn-status-danger unseenNotificationCount">{{ $notification->count() }}</span>
                                    </span>
                                </span>
                                <img class="f2u-heart" src="/themes/theme_f2u/public/assets/img/svg_icon/Notification.svg"/>
                            </a>
                        </div>
                    </li>
                    <!-- Messages -->
                    <li class="nav-item">
                        <div class="navbar-tool nav-link px-3 dropdown {{ Session::get('direction') === 'rtl' ? 'mr-md-3' : 'ml-md-3' }}">
                            <a class="navbar-tool-icon-box dropdown-toggle nav-icon-div" href="{{ route('chat', 'vendor') }}">
                                @php($message=\App\Models\Chatting::where(['seen_by_customer'=>0, 'user_id'=>auth('customer')->id()])->count())
                                <span class="navbar-tool-label {{ $message ?: 'd--none' }}">
                                    <span class="unseen-message-count">
                                        <span class="btn-status btn-sm-status btn-status-danger unseenMessageCount">{{ $message }}</span>
                                    </span>
                                </span>
                                <img class="f2u-heart" src="/themes/theme_f2u/public/assets/img/svg_icon/Message.svg" />
                            </a>
                        </div>
                    </li>
                    @endif

                    <!-- Cart -->
                    <li class="nav-item">
                        <div id="cart_items">
                            @include('layouts.front-end.partials.header._cart')
                        </div>
                    </li>

                    <!-- Profile -->
                    <li class="nav-item">
                        <div id="profile">
                            @include('layouts.front-end.partials.header._profile')
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="navbar navbar-expand-md navbar-stuck-menu ">
        <div class="container pe-0 mr-xs-2">
            @php($categories = \App\Utils\CategoryManager::getCategoriesWithCountingAndPriorityWiseSorting(dataLimit: 11))

            <div class="row w-100 g-0 align-items-start">
                <!-- Category Menu -->
                <div class="col-12 col-md-5 col-lg-3">
                    <ul class="navbar-nav mega-nav __mega-nav d-flex flex-row align-items-center gap-2 w-100 p-2 p-md-0 mb-0 mt-1 mt-md-2 mt-lg-1 mt-sm-2 bg-primary" style="border-radius: 5px;">
                        <li class="nav-item {{ !request()->is('/') ? 'dropdown' : '' }} w-100">
                            <a class="nav-link dropdown-toggle category-menu-toggle-btn ps-0 w-100" href="javascript:">
                                <svg width="30" height="21" viewBox="0 0 21 21" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M9.875 12.9195C9.875 12.422 9.6775 11.9452 9.32563 11.5939C8.97438 11.242 8.4975 11.0445 8 11.0445C6.75875 11.0445 4.86625 11.0445 3.625 11.0445C3.1275 11.0445 2.65062 11.242 2.29937 11.5939C1.9475 11.9452 1.75 12.422 1.75 12.9195V17.2945C1.75 17.792 1.9475 18.2689 2.29937 18.6202C2.65062 18.972 3.1275 19.1695 3.625 19.1695H8C8.4975 19.1695 8.97438 18.972 9.32563 18.6202C9.6775 18.2689 9.875 17.792 9.875 17.2945V12.9195ZM19.25 12.9195C19.25 12.422 19.0525 11.9452 18.7006 11.5939C18.3494 11.242 17.8725 11.0445 17.375 11.0445C16.1337 11.0445 14.2413 11.0445 13 11.0445C12.5025 11.0445 12.0256 11.242 11.6744 11.5939C11.3225 11.9452 11.125 12.422 11.125 12.9195V17.2945C11.125 17.792 11.3225 18.2689 11.6744 18.6202C12.0256 18.972 12.5025 19.1695 13 19.1695H17.375C17.8725 19.1695 18.3494 18.972 18.7006 18.6202C19.0525 18.2689 19.25 17.792 19.25 17.2945V12.9195ZM16.5131 9.66516L19.1206 7.05766C19.8525 6.32578 19.8525 5.13828 19.1206 4.4064L16.5131 1.79891C15.7813 1.06703 14.5937 1.06703 13.8619 1.79891L11.2544 4.4064C10.5225 5.13828 10.5225 6.32578 11.2544 7.05766L13.8619 9.66516C14.5937 10.397 15.7813 10.397 16.5131 9.66516ZM9.875 3.54453C9.875 3.04703 9.6775 2.57015 9.32563 2.2189C8.97438 1.86703 8.4975 1.66953 8 1.66953C6.75875 1.66953 4.86625 1.66953 3.625 1.66953C3.1275 1.66953 2.65062 1.86703 2.29937 2.2189C1.9475 2.57015 1.75 3.04703 1.75 3.54453V7.91953C1.75 8.41703 1.9475 8.89391 2.29937 9.24516C2.65062 9.59703 3.1275 9.79453 3.625 9.79453H8C8.4975 9.79453 8.97438 9.59703 9.32563 9.24516C9.6775 8.89391 9.875 8.41703 9.875 7.91953V3.54453Z"
                                          fill="currentColor"/>
                                </svg>
                                <span class="category-menu-toggle-btn-text text-white">
                                    {{ translate('Browse_All_Categories') }}
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Main Navigation -->
                <div class="col-12 col-md-7 col-lg-9 pe-0">
                    <ul class="navbar-nav d-flex flex-row flex-wrap justify-content-md-start justify-content-sm-center">
                        <li class="nav-item dropdown mb-0">
                            <a class="nav-link p-xs-1 {{ Route::currentRouteName() === 'products' ? 'active-menu' : '' }}" href="{{ route('products') }}?name=&data_from=search&page=1">{{ translate('shop') }}</a>
                        </li>

                        @if(getWebConfig(name: 'product_brand'))
                            <li class="nav-item dropdown mb-0">
                                <a class="nav-link p-xs-1 dropdown-toggle d-flex align-items-center" href="#" data-toggle="dropdown">{{ translate('brand') }}</a>
                                <ul class="dropdown-menu __dropdown-menu-sizing dropdown-menu-{{ Session::get('direction') === 'rtl' ? 'right' : 'left' }} scroll-bar">
                                    @php($brandIndex = 0)
                                    @foreach(\App\Utils\BrandManager::getActiveBrandWithCountingAndPriorityWiseSorting() as $brand)
                                        @php($brandIndex++)
                                        @if($brandIndex < 10)
                                            <li class="__inline-17 d-flex align-items-center">
                                                <a class="dropdown-item" href="{{ route('products', ['brand_id' => $brand['id'], 'data_from' => 'brand', 'page' => 1]) }}">
                                                    {{ $brand['name'] }}
                                                </a>
                                                @if($brand['brand_products_count'] > 0)
                                                    <span class="count-value px-2">( {{ $brand['brand_products_count'] }} )</span>
                                                @endif
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                        @endif

                        @php($businessMode = getWebConfig(name: 'business_mode'))
                        @if ($businessMode == 'multi')
                            <li class="nav-item dropdown mb-0">
                                <a class="nav-link p-xs-1 text-capitalize {{ Route::currentRouteName() === 'vendors' ? 'active-menu' : '' }}" href="{{ route('vendors') }}">{{ translate('all_vendors') }}</a>
                            </li>
                        @endif

                        <li class="nav-item dropdown mb-0">
                            <a class="nav-link p-xs-1 text-capitalize {{ Route::currentRouteName() === 'events.index' ? 'active-menu' : '' }}" href="{{ route('events.index') }}">{{ translate('events') }}</a>
                        </li>

                        <li class="nav-item dropdown mb-0">
                            <a class="nav-link p-xs-1 text-capitalize {{ Route::currentRouteName() === 'posts' ? 'active-menu' : '' }}" href="{{ route('posts') }}">{{ translate('Explore') }}</a>
                        </li>
                        @if(auth('customer')->guest())
                            <li class="nav-item dropdown mb-2  header-sign-up-btn">
                                <a
                                    class="nav-link text-capitalize"
                                    id="dropdownMenuButton"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    style="cursor: pointer;"
                                >
                                    <i class="fa fa-user-circle me-2"></i> {{ translate('sign_up') }}
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('customer.auth.sign-up') }}">
                                            {{ translate('member') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('vendor.auth.registration.index') }}">
                                            {{ translate('producer') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('customer.auth.sign-up.wholesale-buyer') }}">
                                            {{ translate('wholesale_Buyer') }}
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        @if(auth('customer')->check() && auth('customer')->user()->is_wholesale_buyer)
                            <li class="nav-item dropdown mb-0">
                                <a class="nav-link p-xs-1 text-capitalize {{ Route::currentRouteName() === 'sourcing.rfqs.create' ? 'active-menu' : '' }}" href="{{ route('sourcing.rfqs.create') }}">{{ translate('sourcing') }}</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="megamenu-wrap">
        <div class="container">
            <div class="category-menu-wrap">
                <ul class="category-menu">
                    @foreach ($categories as $key=>$category)
                        <li>
                            <a href="{{route('products',['category_id'=> $category['id'],'data_from'=>'category','page'=>1])}}"> <div class="__img">
                                <img alt="{{ $category->name }}"
                                        src="{{ getStorageImages(path:$category->icon_full_url, type: 'category') }}">{{$category->name}}
                            </div>
                            </a>
                            @if ($category->childes->count() > 0)
                                <div class="mega_menu z-2">
                                    @foreach ($category->childes as $sub_category)
                                        <div class="mega_menu_inner">
                                            <h6>
                                                <a href="{{route('products',['sub_category_id'=> $sub_category['id'],'data_from'=>'category','page'=>1])}}">{{$sub_category->name}}</a>
                                            </h6>
                                            @if ($sub_category->childes->count() >0)
                                                @foreach ($sub_category->childes as $sub_sub_category)
                                                    <div>
                                                        <a href="{{route('products',['sub_sub_category_id'=> $sub_sub_category['id'],'data_from'=>'category','page'=>1])}}">{{$sub_sub_category->name}}</a>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </li>
                    @endforeach
                    <li class="text-center">
                        <a href="{{route('categories')}}" class="font-semibold justify-content-center" style="color: #7eae00;">
                            {{ translate('View_All') }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@php($announcement=getWebConfig(name: 'announcement'))

@if (isset($announcement) && $announcement['status']==1)
    <div class="text-center position-relative px-4 py-1 d--none" id="announcement"
         style="background-color: {{ $announcement['color'] }};color:{{$announcement['text_color']}}">
        <div>{!! html_entity_decode($announcement['announcement']) !!} </div>
        <span class="__close-announcement web-announcement-slideUp">X</span>
    </div>
@endif
@push('script')
    <script>
        "use strict";

        $(".category-menu").find(".mega_menu").parents("li")
            .addClass("has-sub-item").find("> a")
            .append("<i class='czi-arrow-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}'></i>");
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const input = document.getElementById("searchInput");
            const clearBtn = document.getElementById("clearSearch");

            input.addEventListener("input", () => {
                clearBtn.style.display = input.value ? "block" : "none";
            });

            clearBtn.addEventListener("click", () => {
                input.value = "";
                clearBtn.style.display = "none";
                input.form.submit();
            });

            if (input.value) {
                clearBtn.style.display = "block";
            }
        });
    </script>

@endpush
