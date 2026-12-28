@php
    $blogs = collect([]);
    $sectionTitle = '';
    $sectionDescription = '';

    if (isset($blogsHomepageData) && is_array($blogsHomepageData)) {
        $blogs = $blogsHomepageData['blogs'] ?? collect([]);
        $sectionTitle = $blogsHomepageData['section_title'] ?? '';
        $sectionDescription = $blogsHomepageData['section_description'] ?? '';
    }

    // Ensure $blogs is a collection
    if (!($blogs instanceof \Illuminate\Support\Collection)) {
        $blogs = collect($blogs ?? []);
    }

    // Limit to exactly 3 blogs
    $blogs = $blogs->take(3);
@endphp
@if($blogs && $blogs->count() > 0)
<div class="our-blog-section py-5 px-5 bg-white pb-xs-0 px-xs-1 pt-xs-0 px-sm-2">
    <div class="container px-xs-3">
        <div class="section-header d-flex justify-content-between align-items-center mb-4">
            <div>
                @if(!empty($sectionTitle))
                    <h2 class="section-title mb-0">{{ $sectionTitle }}</h2>
                    @if(!empty($sectionDescription))
                        <p class="text-muted mb-0 mt-2">{{ $sectionDescription }}</p>
                    @endif
                @endif
            </div>
            <a href="{{ route('blogs.index') }}" class="view-all text-success text-decoration-none">
                <button class="btn btn-outline-primary">{{ translate('view_all') }} <i class="fal fa-chevron-double-right"></i></button>
            </a>
        </div>
        <div class="row blog-grid">
            <!-- Blog Card -->
            @foreach($blogs as $blog)
            <div class="col-md-4 mb-4 d-flex align-items-stretch">
                <a href="{{ route('blogs.show', $blog->slug) }}" class="w-100 text-decoration-none">
                    <div class="blog-card card hover-shadow transition-300 h-100">
                        <div class="blog-image-wrapper">
                            <img src="{{ asset('storage/blog/'.$blog['image']) }}" alt="{{ $blog['title'] }}" class="w-100 blog-image card-img-top">
                        </div>
                        <div class="card-body blog-content d-flex flex-column">
                            <div class="blog-meta mb-2">
                                @if($blog->categories && $blog->categories->count() > 0)
                                    @foreach($blog->categories as $index => $category)
                                        <span class="blog-category">{{ $category->name }}</span>
                                        @if($index < $blog->categories->count() - 1)
                                            <span class="blog-meta-separator">|</span>
                                        @endif
                                    @endforeach
                                    <span class="blog-meta-separator">•</span>
                                @endif
                                <span class="blog-date" style="color: #616161 !important;">{{ $blog->created_at->format('j F') }}</span>
                            </div>
                            <h5 class="blog-title mb-2">{{ $blog['title'] }}</h5>
                            <p class="blog-excerpt mb-0">
                                {!! Str::limit(strip_tags($blog['description']), 50) !!}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
