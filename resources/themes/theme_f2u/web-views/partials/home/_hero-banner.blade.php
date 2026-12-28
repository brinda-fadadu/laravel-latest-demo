<section class="container-fluid rtl py-1 mt-3 px-0 px-xs-0">

  <div id="customSlider" class="carousel slide">
    <!-- Slides -->
    <div class="carousel-inner container">
      @if (count($bannerTypeMainBanner) > 0)
        @foreach ($bannerTypeMainBanner as $key => $banner)
          <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <div>
              <div class="align-items-center slider-container">
                <div class="col-12 col-lg-7 text-center text-md-left slider-text mb-4 mb-md-0 px-4 px-md-5 px-xs-0">
                  <h2 class="h4 h-md2">{{ $banner->title }}</h2>
                  <p>{{ $banner->sub_title }}</p>
                  @php
                      $buttonUrl = $banner->url;
                      if($banner->resource_type == 'product' && $banner->resource_id) {
                          $product = \App\Models\Product::find($banner->resource_id);
                          $buttonUrl = $product ? route('product', ['slug' => $product->slug]) : $banner->url;
                      } elseif($banner->resource_type == 'category' && $banner->resource_id) {
                          $buttonUrl = route('products', ['category_id' => $banner->resource_id, 'data_from' => 'category', 'page' => 1]);
                      } elseif($banner->resource_type == 'shop' && $banner->resource_id) {
                          $shop = \App\Models\Shop::find($banner->resource_id);
                          $buttonUrl = $shop ? route('shopView', ['id' => $shop->slug]) : $banner->url;
                      } elseif($banner->resource_type == 'brand' && $banner->resource_id) {
                          $buttonUrl = route('products', ['brand_id' => $banner->resource_id, 'data_from' => 'brand', 'page' => 1]);
                      } elseif($banner->resource_type == 'page' && $banner->resource_id) {
                          $buttonUrl = route('shop-pages.shop-page-information', ['id' => $banner->resource_id]);
                      }
                      if(empty($buttonUrl)) {
                          $buttonUrl = route('products', ['name' => '', 'data_from' => 'search', 'page' => 1]);
                      }
                  @endphp
                  <button id="hero_{{ $key + 1 }}_btn" class="btn btn-secondary banner-button" data-url="{{ $buttonUrl }}">{{ $banner->button_text }}</button>
                </div>
                <div class="col-12 col-lg-6 text-center image-container px-0 mb-3 mb-md-0">
                  <div class="w-100">
                    <img src="{{ asset('storage/banner/' . $banner->photo_full_url['key']) }}"
                         class="w-100" style="max-height: 500px; object-fit: contain;" alt="{{ $banner->title }}" />
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      @else
        <!-- Slide 1 -->
        <div class="carousel-item active">
          <div>
            <div class="align-items-center slider-container">
              <div class="col-12 col-lg-7 text-center text-md-left slider-text mb-4 mb-md-0 px-4 px-md-5 px-xs-0">
                <h2 class="h4 h-md2">Farmers & Food Lovers, Welcome. </h2>
                <p>Whether you're growing it or buying it, we're here to help you connect, sell, and buy with purpose. </p>
                <button id="hero_1_btn" class="btn btn-secondary">Start Shopping Now</button>
              </div>
              <div class="col-12 col-lg-6 text-center image-container px-0 mb-3 mb-md-0">
                <div class="w-100">
                  <img src="{{ theme_asset(path: 'images/test/hero_1.png') }}"
                      class="w-100" style="max-height: 500px; object-fit: contain;" alt="Vegetables" />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <div>
            <div class="align-items-center slider-container">
              <div class="col-12 col-lg-5 text-center text-md-left slider-text mb-4 mb-md-0 px-4 px-md-5">
                <h2 class="h4 h-md2">Know your farmer, know your food. </h2>
                <p>Good food starts with good people. Connect with your food and your community — all in one place. </p>
                <button id="hero_2_btn" class="btn btn-secondary">explore</button>
              </div>
              <div class="col-12 col-md-6 text-center image-container px-0 mb-3 mb-md-0">
                <div class="w-100">
                  <img src="{{ theme_asset(path: 'images/test/hero_2.png') }}"
                      class="w-100" style="max-height: 500px; object-fit: contain;" alt="Vegetables" />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
          <div>
            <div class="align-items-center slider-container">
              <div class="col-12 col-md-6 text-center text-md-left slider-text mb-4 mb-md-0 px-4 px-md-5">
                <h2 class="h4 h-md2">Where Local Food Finds Its People </h2>
                <p>Farm to You brings together local farms, producers, and the communities they feed. </p>
                <button id="hero_3_btn" class="btn btn-secondary">Shop Local</button>
              </div>
              <div class="col-12 col-md-6 text-center image-container px-0 mb-3 mb-md-0">
                <div class="w-100">
                  <img src="{{ theme_asset(path: 'images/test/hero_3.png') }}"
                      class="w-100" style="max-height: 500px; object-fit: contain;" alt="Vegetables" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif

    <!-- Custom Indicators (placed below the button) -->
    <ul class="carousel-indicators custom-indicators d-md-flex justify-content-start">
      @if (count($bannerTypeMainBanner) > 0)
        @foreach ($bannerTypeMainBanner as $key => $banner)
          <li data-target="#customSlider" data-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></li>
        @endforeach
      @else
        <li data-target="#customSlider" data-slide-to="0" class="active"></li>
        <li data-target="#customSlider" data-slide-to="1"></li>
        <li data-target="#customSlider" data-slide-to="2"></li>
      @endif
    </ul>

    <!-- Controls -->
    {{-- <a class="carousel-control-prev" href="#customSlider" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#customSlider" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>--}}
  </div>
</section>

@push('script')
    <script>
        $(document).ready(function() {
            $('#customSlider').carousel({
                interval: 3500
            });
            $('#customSlider').carousel('cycle');
            
            // Handle dynamic banner buttons
            $('.banner-button').click(function(){
                var url = $(this).data('url');
                if(url) {
                    location.href = url;
                }
            });
            
            // Default buttons for fallback content (when no banners)
            @if (count($bannerTypeMainBanner) == 0)
                $("button#hero_1_btn").click(function(){
                    location.href='/products?name=&data_from=search&page=1';
                });
                $("button#hero_2_btn").click(function(){
                    location.href='/posts';
                });
                $("button#hero_3_btn").click(function(){
                    location.href='/vendors';
                });
            @endif
        });
    </script>
@endpush
