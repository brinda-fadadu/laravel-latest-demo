<div class="inline-page-menu my-4">
    <ul class="list-unstyled">
        <!--<li class="{{ Request::is('vendor/sourcing/inquiry') ? 'active' : '' }}">
            <a href="{{ route('vendor.sourcing.inquiry.index') }}" data-confirm="true" >{{ translate('inquiries') }}</a>
        </li>-->
        <li class="{{ Request::is('vendor/sourcing/quote') ? 'active' : '' }}">
            <a href="{{ route('vendor.sourcing.quote.index') }}" data-confirm="true" >{{ translate('my_quotes') }}</a>
        </li>
        <li class="{{ Request::is('vendor/sourcing/rfqs') ? 'active' : '' }}">
            <a href="{{ route('vendor.sourcing.rfqs') }}" data-confirm="true" >{{ translate('rfqs') }}</a>
        </li>
        <li class="{{ Request::is('vendor/sourcing/wholesale') ? 'active' : '' }}">
            <a href="{{ route('vendor.sourcing.wholesale', ['component' => 'sourcing', 'product_type' => 'wholesale', 'type' => 'all']) }}" data-confirm="true" >{{ translate('wholesale') }}</a>
        </li>
    </ul>
</div>
