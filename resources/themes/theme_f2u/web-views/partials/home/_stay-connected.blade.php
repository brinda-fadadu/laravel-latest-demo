<!-- Stay Connected Section -->
@php
    $posts = collect([]);
    $sectionTitle = 'Stay Connected & Engage with Us';
    $sectionDescription = '';

    if (isset($stayConnectedPosts) && is_array($stayConnectedPosts)) {
        $posts = $stayConnectedPosts['posts'] ?? collect([]);
        $sectionTitle = $stayConnectedPosts['section_title'] ?? 'Stay Connected & Engage with Us';
        $sectionDescription = $stayConnectedPosts['section_description'] ?? '';
    } else {
        $posts = is_array($stayConnectedPosts) ? collect($stayConnectedPosts) : $stayConnectedPosts;
    }
@endphp
@if($posts && $posts->count() > 0)
<div class="stay-connected-section ">
    <div class="container">
        <div class="text-center mb-4" id="stay-connected">
            <span>Social Media</span>
            <h2>{{ $sectionTitle }}</h2>
            @if(!empty($sectionDescription))
                <p class="mt-3">{{ $sectionDescription }}</p>
            @endif
        </div>
        <div class="row g-4">
            <!-- First Column -->
            <div class="col-md-4">
                <div class="d-flex flex-column gap-4 h-100">
                    @foreach ($posts->take(2) as $post)
                        <div class="image-card position-relative" style="min-height: 250px;">
                            <a href="{{ route('posts') }}" class="d-block h-100">
                                @php
                                    $coverImage = null;
                                    if ($post->mediaFiles && $post->mediaFiles->count() > 0) {
                                        $firstImage = $post->mediaFiles->firstWhere('is_video', false);
                                        $coverImage = $firstImage ? $firstImage->full_path : null;
                                    }
                                    if (!$coverImage && $post->mobile_app_image) {
                                        $coverImage = $post->full_path ?? asset('storage/mobile_images/' . $post->mobile_app_image);
                                    }
                                @endphp
                                @if ($coverImage)
                                    <img src="{{ $coverImage }}" alt="{{ $post->description ? Str::limit(strip_tags($post->description), 50) : 'Post image' }}" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;">
                                @else
                                    <img src="{{ theme_asset('images/test/st3.png') }}" alt="Beautiful farm landscape" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;">
                                @endif
                            </a>
                            @if ($post->mediaFiles && $post->mediaFiles->where('is_video', true)->count() > 0)
                                <img src="{{ theme_asset('images/test/clapperboard.png') }}" alt="clapperboard" class="position-absolute" style="top: 10px; right: 10px; width: 40px; height: 40px; z-index: 2;">
                            @endif
                            <div class="overlay">
                                <a href="{{ route('posts') }}" class="social-link">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                    @if($posts->count() < 2)
                        <div class="image-card position-relative" style="min-height: 250px;">
                            <img src="{{ theme_asset('images/test/st2.png') }}" alt="Fresh vegetables" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;">
                            <div class="overlay">
                                <a href="{{ route('posts') }}" class="social-link">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Second Column -->
            <div class="col-md-4">
                <div class="d-flex flex-column gap-4 h-100">
                    @php
                        $thirdPost = $posts->skip(2)->first();
                    @endphp
                    @if($thirdPost)
                        <div class="image-card position-relative" style="min-height: 300px;">
                            <a href="{{ route('posts') }}" class="d-block h-100">
                                @php
                                    $coverImage = null;
                                    if ($thirdPost->mediaFiles && $thirdPost->mediaFiles->count() > 0) {
                                        $firstImage = $thirdPost->mediaFiles->firstWhere('is_video', false);
                                        $coverImage = $firstImage ? $firstImage->full_path : null;
                                    }
                                    if (!$coverImage && $thirdPost->mobile_app_image) {
                                        $coverImage = $thirdPost->full_path ?? asset('storage/mobile_images/' . $thirdPost->mobile_app_image);
                                    }
                                @endphp
                                @if ($coverImage)
                                    <img class="img-fluid w-100 h-100 rounded" alt="{{ $thirdPost->description ? Str::limit(strip_tags($thirdPost->description), 50) : 'Post image' }}" src="{{ $coverImage }}" style="object-fit: cover;">
                                @else
                                    <img src="{{ theme_asset('images/test/st3.png') }}" alt="Beautiful farm landscape" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;">
                                @endif
                            </a>
                            @if ($thirdPost->mediaFiles && $thirdPost->mediaFiles->where('is_video', true)->count() > 0)
                                <img src="{{ theme_asset('images/test/clapperboard.png') }}" alt="clapperboard" class="position-absolute" style="top: 10px; right: 10px; width: 40px; height: 40px; z-index: 2;">
                            @endif
                            <div class="overlay">
                                <a href="{{ route('posts') }}" class="social-link">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                    <div class="image-card position-relative" style="min-height: 250px;">
                        <img src="{{ theme_asset('images/test/st4.png') }}" alt="Cooking ingredients" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;">
                        <div class="overlay">
                            <a href="{{ route('posts') }}" class="social-link">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Third Column - Tall Image -->
            <div class="col-md-4">
                @php
                    $fourthPost = $posts->skip(3)->first();
                @endphp
                @if($fourthPost)
                    <div class="image-card position-relative h-100" style="min-height: 600px;">
                        <a href="{{ route('posts') }}" class="d-block h-100">
                            @php
                                $coverImage = null;
                                if ($fourthPost->mediaFiles && $fourthPost->mediaFiles->count() > 0) {
                                    $firstImage = $fourthPost->mediaFiles->firstWhere('is_video', false);
                                    $coverImage = $firstImage ? $firstImage->full_path : null;
                                }
                                if (!$coverImage && $fourthPost->mobile_app_image) {
                                    $coverImage = $fourthPost->full_path ?? asset('storage/mobile_images/' . $fourthPost->mobile_app_image);
                                }
                            @endphp
                            @if ($coverImage)
                                <img src="{{ $coverImage }}" alt="{{ $fourthPost->description ? Str::limit(strip_tags($fourthPost->description), 50) : 'Post image' }}" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;">
                            @else
                                <img src="{{ theme_asset('images/test/st5.png') }}" alt="Farmers walking" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;">
                            @endif
                        </a>
                        @if ($fourthPost->mediaFiles && $fourthPost->mediaFiles->where('is_video', true)->count() > 0)
                            <img src="{{ theme_asset('images/test/clapperboard.png') }}" alt="clapperboard" class="position-absolute" style="top: 10px; right: 10px; width: 40px; height: 40px; z-index: 2;">
                        @endif
                        <div class="overlay">
                            <a href="{{ route('posts') }}" class="social-link">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="image-card position-relative h-100" style="min-height: 600px;">
                        <img src="{{ theme_asset('images/test/st5.png') }}" alt="Farmers walking" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;">
                        <div class="overlay">
                            <a href="{{ route('posts') }}" class="social-link">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<style>
.stay-connected-section {
    background-color: #F0F7EA;
    padding: 50px 0;
}

.stay-connected-section span {
    color: #67AE29;
    font-size: 1rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    display: block;
    margin-bottom: 0.5rem;
}

.stay-connected-section h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 3rem;
    line-height: 1.2;
}

.image-card {
    overflow: hidden;
    border-radius: 12px;
    position: relative;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    flex: 1;
}

.image-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    display: block;
}

.overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.6));
    opacity: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s ease;
    border-radius: 12px;
}

.image-card:hover .overlay {
    opacity: 1;
}

.image-card:hover img {
    transform: scale(1.08);
}

.play-icon, .social-link {
    color: white;
    font-size: 3rem;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.social-link {
    font-size: 2.5rem;
}

.image-card:hover .play-icon,
.image-card:hover .social-link {
    opacity: 1;
    transform: translateY(0);
}

.play-icon:hover,
.social-link:hover {
    transform: scale(1.1);
    color: #fff;
    text-decoration: none;
}

@media (max-width: 768px) {
    .stay-connected-section {
        padding: 40px 0;
    }

    .stay-connected-section h2 {
        font-size: 1.8rem;
    }

    .image-card {
        margin-bottom: 1rem;
        min-height: 250px !important;
    }

    .col-md-4:last-child .image-card {
        min-height: 300px !important;
    }

    .d-flex.flex-column.gap-4 {
        gap: 1rem !important;
    }
}
</style>
