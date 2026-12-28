<div class="store-card" {{ $attributes->merge(['class' => '']) }} data-id="{{ $shop->id }}" data-lat="{{ $shop->latitude ?? '0' }}" data-lng="{{ $shop->longitude ?? '0' }}">
    <a href="{{ route('shopView', ['id' => $shop->slug]) }}"
       class="others-store-card text-capitalize">
        <div class="overflow-hidden other-store-banner">
            <img class="w-100 h-100 object-cover" alt=""
                 src="{{ getStorageImages(path: $shop->banner_full_url, type: 'shop-banner') }}">
        </div>
        <div class="name-area position-relative">
            <div class="overflow-hidden other-store-logo ">
                <img alt="{{ translate('store') }}"
                     src="{{ getStorageImages(path: $shop->image_full_url, type: 'shop') }}">
            </div>
            @if ($shop->temporary_close)
                <div class="temporary-closed position-absolute text-center p-2 rounded-0">
                    {{ translate('closed_now') }}
                </div>
            @elseif($shop->vacation_status && $currentDate >= $shop->vacation_start_date && $currentDate <= $shop->vacation_end_date)
                <div class="temporary-closed position-absolute text-center p-2">
                    {{ translate('Temporary_OFF') }}
                </div>
            @endif
            <div class="info mt-2">
                <h5 class="text-start">{{ $shop->name }}</h5>
            </div>
            <div class="d-flex align-items-center">
                <div class="d-flex pl-2 text-lime-green info w-75px ">
                    <p class="avg-rating">
                        <?php
                            $rating = (float) $shop->avg_rating;
                            $displayRatings = (floor($rating) == $rating) ? number_format($rating, 0, '.', '') :number_format($rating, 1, '.', '');
                        ?>
                        {{ $displayRatings }}
                    </p>
                    <p class="avg-rating">
                        ({{ $shop->rating_count < 1000 ? $shop->rating_count ?? 0 : number_format($shop->rating_count / 1000, 1) . 'K' }})
                    </p>
                    <i class="tio-star text-star mx-1"></i>
                </div>
                <div class="d-flex font-monospace gap-2">
                    <p class="product-count text-lime-green font-bold">
                        {{ $shop->products_count < 1000 ? $shop->products_count : number_format($shop->products_count / 1000, 1) . 'K' }}
                    </p>
                    <span class="products-label text-gunmetal-gray font-semibold">{{ translate('products') }}</span>
                </div>
            </div>
        </div>
        <div class="category-icons">
            @foreach ($shop->category_list as $index => $category)
                @if ($index < 5)
                    <img class="category-image"
                         src="{{ getStorageImages(path: $category->icon_full_url, type: 'backend-category') }}"
                         alt="{{ $category->name }}" />
                @endif
            @endforeach

            @if (count($shop->category_list) > 5)
                <div class="more-icon d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <img src={{ theme_asset(path: 'assets/front-end/img/plus.png') }} />
                        <span>{{ count($shop->category_list) - 5 }}</span>
                    </div>
                    {{-- Not sure if we have action for this? --}}
                    <div>
                        <span>More</span>
                    </div>
                </div>
            @endif
        </div>
    </a>
</div>
