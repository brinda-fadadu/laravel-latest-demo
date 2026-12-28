<div class="inline-page-menu my-1 d-inline-block w-auto">
    <ul class="list-unstyled d-flex gap-3 mb-0 ml-3">
        <!--<li>
            <a href="{{ route('sourcing.inquiries.index') }}"
               class="tab-link {{ Request::is('sourcing/inquiries') || Request::is('sourcing/inquiries/*') ? 'active-tab' : '' }}"
               data-confirm="true">
                {{ translate('inquiries') }}
            </a>
        </li>-->
        <li>
            <a href="{{ route('sourcing.rfqs.index') }}"
               class="tab-link {{ Request::is('sourcing/rfqs') || Request::is('sourcing/rfqs/*') ? 'active-tab' : '' }}"
               data-confirm="true">
                {{ translate('rfqs') }}
            </a>
        </li>
        <li>
            <a href="{{ route('sourcing.rfq.wholesale', ['component' => 'sourcing', 'product_type' => 'wholesale', 'type' => 'all']) }}"
               class="tab-link {{ Request::is('sourcing/wholesale') || Request::is('sourcing/wholesale/*') ? 'active-tab' : '' }}"
               data-confirm="true">
                {{ translate('wholesale') }}
            </a>
        </li>
    </ul>
</div>
