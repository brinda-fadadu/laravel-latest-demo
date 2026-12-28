<div class="col-12">
    <div class="row justify-content-between mx-0 mb-3">
        <div class="col-12 col-md-6 col-lg-10 text-center text-md-start">
            <h2 class="font-weight-bold">{{ $sectionTitle ?? translate('latest_products') }}</h2>
        </div>
        <div class="col-12 col-md-6 col-lg-2 text-center text-md-end">
            <a class="btn font-weight-400" href="{{ route('products', ['data_from' => 'latest', 'page' => 1]) }}">
                {{ translate('view_all') }} <i class="fal fa-chevron-double-right"></i>
            </a>
        </div>
    </div>

    <div class="row g-3 px-xs-2">
        {{-- Static Promotional Card --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="promotional-banner-card h-100 d-flex flex-column">
                <div class="promotional-content">
                    <h3 class="font-weight-bold mb-3">
                        New Arrivals You Can't Miss!
                    </h3>
                    <div class="promotional-button">
                        <a href="{{ route('products', ['data_from' => 'latest', 'page' => 1]) }}"
                           class="promotional-shop-btn btn font-weight-600">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php($productList = $products ?? $latestProductsList ?? collect([]))
        @foreach($productList as $key => $productItem)
            @if($productItem && $key < 3)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    @include('web-views.partials._filter-single-product', ['product' => $productItem])
                </div>
            @endif
        @endforeach
    </div>
</div>
