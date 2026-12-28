    @extends('layouts.front-end.app')

@section('title', translate('rfq'))

@push('css_or_js')
    <style>
        .tab-link {
            padding: 6px 10px;
            color: #333;
            border-bottom: 2px solid transparent;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .tab-link:hover {
            color: var(--green);
            border-bottom: 2px solid var(--green);
        }

        .active-tab {
            color: var(--green);
            border-bottom: 2px solid var(--green);
            font-weight: bold;
        }
    </style>
@endpush

@section('content')
<div class="container py-2 py-md-4 p-0 p-md-2 user-profile-container px-5px">
        <div class="row">
            @include('web-views.partials._profile-aside')
            <section class="col-lg-9 __customer-profile customer-profile-wishlist px-0">
                @include('web-views.partials._sourcing-inline-menu')
                <div class="mb-3 d-lg-none text-right">
                    <button class="profile-aside-btn btn btn--primary px-2 rounded px-2 py-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="... [SVG path remains unchanged] ..." fill="white"/>
                        </svg>
                    </button>
                </div>
                <div class="card __card h-100">
                    <div class="card-body">
                        @include('web-views.partials._notifications')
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

                                                <form method="get" action="{{ route('sourcing.rfq.wholesale') }}">
                                                    <div class="search_form input-group search-form-input-group">
                                                        <input type="hidden" value="search" name="data_from">
                                                        <input type="search" class="form-control rounded-left text-align-direction" name="search"
                                                            value="{{ request('search') }}"
                                                            placeholder="{{ translate('search_wholesale_products') }}">
                                                        <button type="submit" class="btn--primary btn">
                                                            <i class="fa fa-search" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                            </div>
                            <div class="row rtl  body-max-width pb-4 ">
                                @include('web-views.seller-view.partials._product-sidebar')
                                <div class="col-lg-9 product-div">
                                    @if (count($products) > 0)
                                        <div class="row g-3" id="ajax-products">
                                            @include('web-views.products._ajax-products', [
                                                'products' => $products,
                                                'col_lg_size' => 'col-lg-4'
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
                            </div></div>
                </div>
            </section>
        </div>
    </div>
    @endsection

@push('script')
<script></script>
@endpush
