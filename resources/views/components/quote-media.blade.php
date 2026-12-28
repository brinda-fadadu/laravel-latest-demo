<a href="{{ $route }}">
    <div class="row align-items-center">
        <div class="d-block position-relative col">
            <img class="w-50"
                src="{{ dynamicAsset(path: 'storage/'.$quote?->image) }}" 
                width="">
        </div>
        <div class="cont text-start col">
            <h6 class="font-weight-bold m-0 mb-1">
                    {{ translate('Quote') }} #{{ $quote?->id }}
            </h6>
            <span class="fs-12 font-weight-medium">
                {{ $quote?->what_can_you_offer }}
            </span>
            <div class="text-secondary-50 fs-12 font-semibold mt-1">
                {{ $quote?->created_at?->toDayDateTimeString() }}
            </div>
        </div>
    </div>
</a>
