@php
    $valueFormatted = setCurrencySymbol(amount: usdToDefaultCurrency(amount: $value), currencyCode: getCurrencyCode());
@endphp

<div class="left-content-card">
    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/' . $icon) }}" alt="">
    <div class="info">
        <h4 class="subtitle">{{ $valueFormatted }}</h4>
        <h6 class="subtext">
            <span>{{ translate($label) }}</span>
            @isset($tooltip)
                <span class="ml-2" data-toggle="tooltip" data-placement="top" title="{{ translate($tooltip) }}">
                    <img class="info-img" src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}"
                         alt="info">
                </span>
            @endisset
        </h6>
    </div>
</div>
