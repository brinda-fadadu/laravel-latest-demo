<div class="mx-2 border-radius-25 bg-white px-xs-0 mx-xs-0">
    <section class="p-4 pt-4">
        <div class="container mt-4 p-xs-0">
            <div class="d-flex mt-4 flex-column gap-2 align-items-center text-center">
                <h2 class="section-title-style-2 mt-4 mb-2 text-capitalize">{{$sellWithUs?->title ?? translate('why_sell_with_Us')}}</h2>
                <p class="max-w-500 mb-4">{{$sellWithUs?->sub_title}}</p>
                <img width="395" src="{{!empty($sellWithUs?->image) ? getStorageImages(path:imagePathProcessing(imageData: $sellWithUs?->image, path: 'vendor-registration-setting'),type: 'product') : theme_asset('assets/front-end/img/media/sell-with-us.jpeg')}}" alt="" class="dark-support">
            </div>
            @include('web-views.seller-view.auth.partial.reason')
        </div>
    </section>
</div>