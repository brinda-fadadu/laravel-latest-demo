<!-- Featured Stories Section -->
@php
    $blogs = collect([]);
    $sectionTitle = 'Our Featured Stories';
    $sectionDescription = '';

    if (isset($featuredStoriesData) && is_array($featuredStoriesData)) {
        $blogs = $featuredStoriesData['blogs'] ?? collect([]);
        $sectionTitle = $featuredStoriesData['section_title'] ?? 'Our Featured Stories';
        $sectionDescription = $featuredStoriesData['section_description'] ?? '';
    }

    // Ensure $blogs is a collection
    if (!($blogs instanceof \Illuminate\Support\Collection)) {
        $blogs = collect($blogs ?? []);
    }

    // Limit to exactly 3 blogs
    $blogs = $blogs->take(3);
@endphp
@if($blogs && $blogs->count() > 0)
<div class="featured-stories-section py-5">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center mb-4">
            <div class="section-title-wrapper">
                <h2 class="section-title mb-0">{{ $sectionTitle ?: 'Our Featured Stories' }}</h2>
                @if(!empty($sectionDescription))
                    <p class="text-muted mb-0 mt-2">{{ $sectionDescription }}</p>
                @endif
            </div>
            <a href="{{ route('blogs.index') }}" class="view-all text-success text-decoration-none">
                <button class="btn btn-outline-primary">{{ translate('view_all') }} <i class="fal fa-chevron-double-right"></i></button>
            </a>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Story Card 1 -->
            @foreach ($blogs as $story)
            <div class="col-lg-4 d-flex">
                <a href="{{ route('blogs.show', $story->id) }}" class="text-decoration-none w-100 d-flex">
                    <div class="story-card w-100 d-flex flex-column">
                        <!-- Step 1: Title (First) -->
                        <div class="story-content p-3 d-flex flex-column">
                            <h3 class="story-title mb-2">
                                <span class="text-dark">
                                    {{ Str::limit($story->title ?? $story->description, 100) }}
                                </span>
                            </h3>
                            <!-- Step 2: Date (Second) -->
                            <div class="story-meta text-muted small mb-3">
                                <span>{{ $story->created_at->format('d F') }}</span>
                            </div>
                        </div>
                        <!-- Step 3: Image (Last/Bottom) -->
                        @if($story->image)
                        <div class="story-image-container">
                            <img src="{{ asset('storage/blog/'.$story->image) }}" alt="{{ $story->title }}" class="story-image">
                        </div>
                        @else
                        <div class="story-image-container story-image-placeholder">
                            <i class="fas fa-image"></i>
                        </div>
                        @endif
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<style>
.featured-stories-section {
    background-color: #fff;
}

.section-title-wrapper {
    flex: 1;
    min-width: 0;
}

.section-header {
    margin-bottom: 30px;
    width: 100%;
}

.featured-stories-section .section-header .section-title {
    font-size: 24px !important;
    font-weight: 600 !important;
    color: #333 !important;
    margin: 0 !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    line-height: 1.2;
}

.story-card {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    height: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.story-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.story-image-container {
    width: 100%;
    height: 250px;
    overflow: hidden;
    flex-shrink: 0;
    order: 2;
    margin-top: auto;
}

.story-image-placeholder {
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ccc;
}

.story-image-placeholder i {
    font-size: 48px;
}

.story-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.story-content {
    display: flex;
    flex-direction: column;
    flex-grow: 0;
    order: 1;
}

.story-title {
    font-size: 18px;
    font-weight: 600;
    line-height: 1.4;
    color: #333;
    margin: 0;
}

.story-excerpt {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
}

.story-meta {
    font-size: 13px;
    margin-top: 4px;
}

.view-all {
    white-space: nowrap;
}

@media (max-width: 991px) {
    .story-card {
        margin-bottom: 20px;
    }
}
</style>
