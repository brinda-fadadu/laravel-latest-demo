<div class="inline-page-menu my-4">
    <ul class="list-unstyled">
        <!-- <li class="{{ Request::is('vendor/shop-settings') ? 'active' : '' }}">
            <a href="{{ route('vendor.shop-settings.index') }}">{{ translate('Shop_Info') }}</a>
        </li> -->
        <li class="{{ Request::is('vendor/shop-settings/update-shop') ? 'active' : '' }}">
            <a href="{{ route('vendor.shop-settings.basic-update') }}" data-confirm="true">{{ translate('general') }}</a>
        </li>
        <li class="{{ Request::is('vendor/shop-settings/update-shop-story') ? 'active' : '' }}">
            <a href="{{ route('vendor.shop-settings.story-update') }}"
               data-confirm="true">{{ translate('shop_story') }}</a>
        </li>
        <li class="{{ Request::is('vendor/shop-settings/update-shop-hours') ? 'active' : '' }}">
            <a href="{{ route('vendor.shop-settings.shop-hours-update') }}"
               data-confirm="true">{{ translate('shop_hours') }}</a>
        </li>
        <li class="{{ Request::is('vendor/shop-settings/social-media') ? 'active' : '' }}">
            <a href="{{ route('vendor.shop-settings.social-media') }}"
               data-confirm="true">{{ translate('social_media') }}</a>
        </li>
        <li class="{{ Request::is('vendor/shop-settings/shop-certificate') ? 'active' : '' }}">
            <a href="{{ route('vendor.shop-settings.shop-certificate') }}"
               data-confirm="true">{{ translate('shop_certificate') }}</a>
        </li>
        <li class="{{ Request::is('vendor/shop-settings/shop-faqs') ? 'active' : '' }}">
            <a href="{{ route('vendor.shop-settings.shop-faqs') }}" data-confirm="true">{{ translate('FAQs') }}</a>
        </li>

        @if ($canDisplayOrderSetting)
            <li class="{{ Request::is('vendor/shop-settings/update-shop-orders') ? 'active' : '' }}">
                <a href="{{ route('vendor.shop-settings.order-update') }}"
                   data-confirm="true">{{ translate('order_settings') }}</a>
            </li>
        @endif
    </ul>
</div>
