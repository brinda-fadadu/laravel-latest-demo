<div class="col-12">
    <div class="row justify-content-between mx-0 mb-3">
        <div class="col-12 col-md-6 col-lg-10 text-center text-md-start">
            <h2 class="font-weight-bold">{{ translate('best_selling_products') }}</h2>
        </div>
        <div class="col-12 col-md-6 col-lg-2 text-center text-md-end">
            <a class="btn font-weight-400" href="{{ route('products', ['data_from' => 'best-selling', 'page' => 1]) }}">
                {{ translate('view_all') }} <i class="fal fa-chevron-double-right"></i>
            </a>
        </div>
    </div>

    <div class="row g-3 px-xs-2">
        @foreach($bestSellProduct as $key => $bestSellItem)
            @if($bestSellItem && $key < 6)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    @include('web-views.partials._filter-single-product', ['product' => $bestSellItem])
                </div>
            @endif
        @endforeach
    </div>
</div>
