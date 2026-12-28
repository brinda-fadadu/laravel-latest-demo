<div class="container rtl pt-4 px-0 px-md-3">
    <div class="seller-card">
        <div class="card __shadow h-100">
            <div class="card-body px-xs-4">
                <div class="row d-flex justify-content-between">
                    <div class="seller-list-title">
                        <h5 class="font-bold m-0 text-capitalize">
                            {{ translate('top_sellers') }}
                        </h5>
                    </div>
                    <div class="seller-list-view-all mr-xs-0">

                        <a class="btn font-weight-400"
                           href="{{ route('vendors', ['filter' => 'top-vendors']) }}">
                            {{ translate('view_all') }}
                            <i class="fal fa-chevron-double-right"></i>
                        </a>
                    </div>
                </div>

                <div class="mt-3">
                    <div class="others-store-slider owl-theme owl-carousel">

                        @foreach ($topVendorsList as $vendorData)
                            <x-producer.thumbnail :shop="$vendorData" />
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
