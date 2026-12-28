<div class="media-order pb-1">
    <a href="{{ $route }}"
       class="d-block position-relative">

        @if ($order->seller_is == 'seller')
            <img alt="{{ translate('shop') }}"
                 src="{{ getStorageImages(path: $order?->seller?->shop->image_full_url, type: 'shop') }}">
        @endif

        @if ($order->seller_is == 'admin')
            <img alt="{{ translate('shop') }}"
                 src="{{ getStorageImages(path: $web_config['fav_icon'], type: 'shop') }}">
        @endif
    </a>
    <div class="cont text-start">
        <h6 class="font-weight-bold m-0 mb-1">
            <a href="{{ $route }}"
               class="fs-14 font-semibold">
                {{ translate('order') }} #{{ $order['id'] }}
            </a>
        </h6>
        <span class="fs-12 font-weight-medium">
            {{ $order->order_details_sum_qty }} {{ translate('items') }}
        </span>
        <div class="text-secondary-50 fs-12 font-semibold mt-1">
            {{ $order['created_at']->toDayDateTimeString() }}
        </div>
    </div>
</div>
