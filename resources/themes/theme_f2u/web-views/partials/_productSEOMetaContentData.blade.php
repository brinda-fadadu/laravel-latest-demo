@if(isset($productDetails) && isset($metaContentData))
    <x-seo-meta
        title="{{ $metaContentData?->title ?? $productDetails?->name }}"
        description="{{ $metaContentData?->description ? Str::limit($metaContentData->description, 160) : implode(', ', explode(' ', $productDetails['name'])) }}"
        image="{{ $metaContentData?->image_full_url['path'] ?? $productDetails['image'][0] ?? $web_config['web_logo']['path'] }}"
        url="{{ route('product', [$productDetails->slug]) }}"
        keywords="{{ implode(', ', explode(' ', $productDetails['name'])) }}, {{ $web_config['company_name'] }}, online shopping, ecommerce, local producers, trusted products, community"
        author="{{ $productDetails->added_by == 'seller' ? ($productDetails->seller->shop?$productDetails->seller->shop->name:$productDetails->seller->f_name) : $web_config['company_name'] }}"
        site_name="{{ $web_config['company_name'] }}"
        type="product"
        locale="en_US"
        robots="{{ $metaContentData?->index == 'noindex' ? 'noindex' : 'index, follow' }}"
    />

    {{-- Advanced robots directives --}}
    @if($metaContentData?->no_follow || $metaContentData?->no_image_index || $metaContentData?->no_archive || $metaContentData?->no_snippet)
        <meta name="robots" content="{{ ($metaContentData?->no_follow ? 'nofollow' : '') . ($metaContentData?->no_image_index ? ' noimageindex' : '') . ($metaContentData?->no_archive ? ' noarchive' : '') . ($metaContentData?->no_snippet ? ' nosnippet' : '') }}">
    @endif

    @if($metaContentData?->meta_max_snippet)
        <meta name="robots" content="max-snippet{{ $metaContentData?->max_snippet_value ? ': ' . $metaContentData?->max_snippet_value : '' }}">
    @endif

    @if($metaContentData?->max_video_preview)
        <meta name="robots" content="max-video-preview{{ $metaContentData?->max_video_preview_value ? ': ' . $metaContentData?->max_video_preview_value : '' }}">
    @endif

    @if($metaContentData?->max_image_preview)
        <meta name="robots" content="max-image-preview{{ $metaContentData?->max_image_preview_value ? ': ' . $metaContentData?->max_image_preview_value : '' }}">
    @endif
@endif
