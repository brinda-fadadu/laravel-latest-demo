<a href="{{ $route }}">
    <div class="row align-items-center">
        <div class="col" id="a">
            <img class="w-50"
                 src="{{ getStorageImages(path: $product?->thumbnail_full_url, type: 'product') }}"
                 width="">
        </div>
        <div class="col">
            <h2 class="mb-2 __inline-24">{{ $product?->name }}</h2>
        </div>
    </div>
</a>
