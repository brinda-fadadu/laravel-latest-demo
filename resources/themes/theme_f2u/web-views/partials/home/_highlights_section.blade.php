@push('css_or_js')
<style>
@media (max-width: 767px) {
    .highlights-image {
        width: 100%; /* Ensure images take full width on small screens */
    }

    .light {
        width: 100%; /* Make the button full width on mobile */
    }

    #highlights .highlights-image {
        height: 320px;
        border-radius: 5px;
        object-fit: cover;
        width: 100%;
    }

    /* Only apply height:auto for .title images on mobile */
    .highlights-image.title {
        height: auto !important; /* Allow height to be auto on mobile */
    }

    .highlights-section {
        background-color: #0D261E;
        /* color: white; */
        padding: 0px 0px 20px;
    }
}
</style>
@endpush


<div class="container-fluid highlights-section">
    <div class="container py-5">
        <div class="row align-items-center" id="highlights">
            @php
                // Get posts from bestHighlightsPosts
                $posts = collect([]);
                if (isset($bestHighlightsPosts) && is_array($bestHighlightsPosts) && isset($bestHighlightsPosts['posts'])) {
                    $posts = $bestHighlightsPosts['posts'];
                }

                // Get first 7 posts for the grid
                $displayPosts = $posts->take(7);
            @endphp

            <!-- Text and button section -->
            <div class="row col-12 mb-3 text-white">
                <div class="highlights-image title col-12 col-md-4">
                    <h6>Editor's Picks</h6>
                    @php
                        // Get section title from passed variable (from home.blade.php) or fallback to cached data
                        $displayTitle = $sectionTitle ?? 'Our Best Highlights';
                        $sectionDescription = '';

                        // If section object is passed, get config directly (like latest products)
                        if (isset($section) && $section->config) {
                            $sectionConfig = json_decode($section->config, true) ?? [];
                            $displayTitle = $sectionConfig['section_title'] ?? $displayTitle;
                            $sectionDescription = $sectionConfig['section_description'] ?? '';
                        } elseif (isset($bestHighlightsPosts) && is_array($bestHighlightsPosts)) {
                            // Fallback to cached data if section not available
                            $displayTitle = $bestHighlightsPosts['section_title'] ?? $displayTitle;
                            $sectionDescription = $bestHighlightsPosts['section_description'] ?? '';
                        }
                    @endphp
                    <h2>{{ $displayTitle }}</h2>
                    @if(!empty($sectionDescription))
                        <p>{{ $sectionDescription }}</p>
                    @endif
                    <a href="{{ route('products', ['data_from' => 'all', 'page' => 1]) }}" class="light" style="display: inline-block; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Shop Now</a>
                </div>

                @if($displayPosts->count() > 0)
                    @foreach($displayPosts->take(3) as $index => $post)
                        @php
                            $coverImage = null;
                            if ($post->mediaFiles && $post->mediaFiles->count() > 0) {
                                $firstImage = $post->mediaFiles->firstWhere('is_video', false);
                                $coverImage = $firstImage ? $firstImage->full_path : null;
                            }
                            if (!$coverImage && $post->mobile_app_image) {
                                $coverImage = $post->fullPath ?? asset('storage/mobile_images/' . $post->mobile_app_image);
                            }

                            // Determine column classes based on index (matching original layout)
                            $colClasses = '';
                            if ($index == 0) {
                                $colClasses = 'col-12 col-md-3';
                            } elseif ($index == 1) {
                                $colClasses = 'col-12 col-md-2';
                            } else {
                                $colClasses = 'col-12 col-md-3 relative';
                            }
                        @endphp
                        <div class="mt-3 {{ $colClasses }}">
                            @if ($coverImage)
                                <img src="{{ $coverImage }}" class="highlights-image" alt="{{ $post->description ? Str::limit(strip_tags($post->description), 50) : 'Post image' }}">
                            @else
                                <img src="{{ theme_asset('images/test/' . ($index + 1) . '.png') }}" class="highlights-image" alt="Feature Image">
                            @endif
                        </div>
                    @endforeach
                @else
                    {{-- Fallback to static images if no posts selected --}}
                    <div class="mt-3 col-12 col-md-3">
                        <img src="{{ theme_asset('images/test/1.png') }}" class="highlights-image" alt="Feature Image">
                    </div>
                    <div class="mt-3 col-12 col-md-2">
                        <img src="{{ theme_asset('images/test/2.png') }}" class="highlights-image" alt="Feature Image">
                    </div>
                    <div class="mt-3 col-12 col-md-3 relative">
                        <img src="{{ theme_asset('images/test/3.png') }}" class="highlights-image" alt="Feature Image">
                    </div>
                @endif
            </div>
            <div class="row col-12 mb-3 text-white">
                @if($displayPosts->count() > 3)
                    @foreach($displayPosts->skip(3)->take(4) as $index => $post)
                        @php
                            $coverImage = null;
                            if ($post->mediaFiles && $post->mediaFiles->count() > 0) {
                                $firstImage = $post->mediaFiles->firstWhere('is_video', false);
                                $coverImage = $firstImage ? $firstImage->full_path : null;
                            }
                            if (!$coverImage && $post->mobile_app_image) {
                                $coverImage = $post->fullPath ?? asset('storage/mobile_images/' . $post->mobile_app_image);
                            }

                            // Determine column classes based on index (matching original layout)
                            $colClasses = '';
                            if ($index == 0) {
                                $colClasses = 'col-12 col-md-4';
                            } elseif ($index == 1) {
                                $colClasses = 'col-12 col-md-3 relative';
                            } elseif ($index == 2) {
                                $colClasses = 'col-12 col-md-2';
                            } else {
                                $colClasses = 'col-12 col-md-3';
                            }
                        @endphp
                        <div class="mt-3 {{ $colClasses }}">
                            @if ($coverImage)
                                <img src="{{ $coverImage }}" class="highlights-image {{ $index == 0 ? 'h-100 w-100' : '' }}" alt="{{ $post->description ? Str::limit(strip_tags($post->description), 50) : 'Post image' }}">
                            @else
                                <img src="{{ theme_asset('images/test/' . ($index + 4) . '.png') }}" class="highlights-image {{ $index == 0 ? 'h-100 w-100' : '' }}" alt="Feature Image">
                            @endif
                        </div>
                    @endforeach
                @elseif($displayPosts->count() == 0)
                    {{-- Fallback to static images only if NO posts selected at all --}}
                    <div class="mt-3 col-12 col-md-4">
                        <img src="{{ theme_asset('images/test/4.png') }}" class="highlights-image h-100 w-100" alt="Feature Image">
                    </div>
                    <div class="mt-3 col-12 col-md-3 relative">
                        <img src="{{ theme_asset('images/test/5.png') }}" class="highlights-image" alt="Feature Image">
                    </div>
                    <div class="mt-3 col-12 col-md-2">
                        <img src="{{ theme_asset('images/test/6.png') }}" class="highlights-image" alt="Feature Image">
                    </div>
                    <div class="mt-3 col-12 col-md-3">
                        <img src="{{ theme_asset('images/test/7.png') }}" class="highlights-image" alt="Feature Image">
                    </div>
                @endif
                {{-- If posts count is 1-3, second row will be empty (only first row shows posts) --}}
            </div>

            <!-- Image grid section -->
            <div class="col-12 col-md-8">
                @if ($featuredProductsList->count() > 0)
                    <div class="row">
                        @foreach ($featuredProductsList as $product)
                            <div class="col-6 col-md-4 mb-3">
                                <img class="highlights-image" src="{{ getStorageImages(path: $product->thumbnail_full_url,type: 'backend-product') }}" alt="">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
