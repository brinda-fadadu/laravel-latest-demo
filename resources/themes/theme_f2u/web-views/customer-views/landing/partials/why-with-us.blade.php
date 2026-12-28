<div class="mx-2 border-radius-25 bg-white px-xs-0 mx-xs-0">
    <section class="p-4 pt-4">
        <div class="container mt-4 p-xs-0">
            <div class="d-flex mt-4 flex-column gap-2 align-items-center text-center">
                <h2 class="section-title-style-2 mt-4 mb-2 text-capitalize">Sign-up is Fast and Free!</h2>
                <p class="max-w-500 mb-4"><b>Source smarter. Support local.</b><br />
                Easily connect with trusted farms and producers <br />for consistent, high-quality supply and<br /> ingredients.</p>
                <img width="395" src="{{!empty($buyWithUs?->image) ? getStorageImages(path:imagePathProcessing(imageData: $buyWithUs?->image, path: 'vendor-registration-setting'),type: 'product') : theme_asset('assets/front-end/img/media/sign_up_flyer.png')}}" alt="" class="dark-support">
            </div>
            @include('web-views.customer-views.landing.partials.reason')
        </div>
    </section>
</div>
