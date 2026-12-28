@php
    use App\Enums\ViewPaths\Vendor\Profile;
@endphp
<div class="inline-page-menu my-4">
    <ul class="list-unstyled">
        <li class="{{ Request::is('vendor/business-settings/update-business') ? 'active' : '' }}">
            <a href="{{ route('vendor.business-settings.basic-update') }}" data-confirm="true">{{ translate('general') }}</a>
        </li>
        <li class="{{ Request::is('vendor/business-settings/withdraw*') ? 'active' : '' }}">
            <a href="{{ route('vendor.business-settings.withdraw.index') }}" data-confirm="true">{{ translate('withdraws') }}</a>
        </li>
        @php($shippingMethod = getWebConfig('shipping_method'))
        @if($shippingMethod=='sellerwise_shipping')
            <li class="{{ Request::is('vendor/business-settings/shipping-method*') ? 'active' : '' }}">
                <a href="{{ route('vendor.business-settings.shipping-method.index') }}" data-confirm="true">{{ translate('shipping_methods') }}</a>
            </li>
        @endif
        <li class="{{ Request::is('vendor/profile/'.Profile::INDEX[URI]) || Request::is('vendor/profile/'.Profile::BANK_INFO_UPDATE[URI]) ?'active':'' }}">
            <a href="{{ route('vendor.profile.index') }}" data-confirm="true">{{ translate('Payment_Methods') }}</a>
        </li>
    </ul>
</div>
