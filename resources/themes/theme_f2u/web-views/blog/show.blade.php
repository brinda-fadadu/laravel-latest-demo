@extends('layouts.front-end.app')

@section('title', "Blog | $blog->title")

@push('css_or_js')
    <style>
        .object-fit-cover {
            object-fit: cover;
        }

        .blog-content a {
            color: #67ae29 !important;
        }
        .breadcrumb-wrap {
    background: #f7f7f7;
    padding: 20px 0;
}

.breadcrumb a {
    color: #3BB77E;
    font-weight: 500;
}

.breadcrumb span {
    margin: 0 8px;
    color: #999;
}

    </style>
@endpush

@section('content')
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">Blogs</a></li>
                <li class="breadcrumb-item active" aria-current="page">Blog Details</li>
            </ol>
        </nav>
    </div>
</div>
    <div class="d-flex justify-content-center border border-1">
        <div class="col-10 m-4">
            <div class="card rounded-4 overflow-hidden border border-1">
                <div class="px-5 py-5">
                    <div class="mb-3">
                        @foreach($blog->categories as $cat)
                            <span class="badge bg-primary text-white p-2">{{ $cat->name }}</span>
                        @endforeach
                    </div>
                    <h4 class="fw-bold mb-3 fs-2" >{{ $blog->title }}</h4>
                    
                    <div class="text-muted small mb-4">
                        <span class="me-2">
                            By <span class="text-primary">{{ $blog->author}}</span>
                        </span>
                        •
                        <span>
                            @if ($blog->created_at->diffInDays(now()) <= 1)
                                {{ $blog->created_at->diffForHumans() }}
                            @else
                                {{ $blog->created_at->format('d M Y') }}
                            @endif
                        </span>
                    </div>

                    {{-- banner --}}
                    <div class="rounded overflow-hidden d-flex justify-content-center align-item-center" style="max-height: 350px; height: 350px">
                        <img src="{{ asset('storage/blog/'.$blog['image']) }}" alt="{{ $blog->title }}" class="h-100 object-fit-contain">
                    </div>

                    {{-- description --}}
                    <div class="p-4 blog-content text-justify">
                            {!! $blog->description !!}
                    </div>

                    <hr>

                    {{-- tags and socials --}}
                    <div class="d-flex justify-content-between align-items-center pb-3 mb-4">
                        <div class="mt-2">
                            @foreach ($blog->tags as $tag)
                                <span class="badge bg-secondary p-2">{{ $tag['name'] }}</span>                            
                            @endforeach
                        </div>
                        {{-- <div class="mt-2 text-muted small">
                            Share this:
                            <a href="#" class="text-muted ms-2"><i class="bi bi-facebook"></i> FB</a>
                            <a href="#" class="text-muted ms-2"><i class="bi bi-facebook"></i> X</a>
                            <a href="#" class="text-muted ms-2"><i class="bi bi-facebook"></i> IG</a>
                            <a href="#" class="text-muted ms-2"><i class="bi bi-facebook"></i> PI</a>
                        </div> --}}
                    </div>

                    {{-- comments --}}
                   <div class="mb-4" id="blog-comment-section">
                        @foreach ($blog->comments as $comment)
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body d-flex">
                                    <!-- Avatar -->
                                    <div class="me-3">
                                        <img src="{{ getStorageImages(path: $comment->owner->image_full_url, type:'avatar') }}"
                                            class="rounded-circle"
                                            width="50" height="50"
                                            alt="User">
                                    </div>
                                    <!-- Comment Content -->
                                    <div class="flex-grow-1">
                                        <!-- Name + Date stacked -->
                                        <h6 class="mb-0 fw-semibold">{{ $comment->owner->name }}</h6>
                                        <small class="text-muted d-block mb-2">
                                            {{ $comment->created_at->format('F j, Y g:i A') }}
                                        </small>
                                        <!-- Comment Text -->
                                        <p class="text-muted mb-0" style="line-height: 1.5;">
                                            {{ $comment->comment }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    {{-- comment form --}}
                    <div class="col-12 mt-5">
                        <h4 class="fw-bold mb-3">Leave a Comment</h4>
                        <form action="#" method="post" id="blog-comment">
                            @csrf
                            <div class="mb-3">
                                <textarea name="comment" id="text-comment" class="form-control" rows="2" placeholder="Write Comment"></textarea>
                                <div class="invalid-feedback" id="comment-error">Comment is required.</div>
                            </div>
                            <div class="mt-4">
                                <input type="hidden" name="blog_id" value="{{ $blog->id }}">
                                <input type="hidden" name="comment_count" value={{ $blog->comments->count() }} >
                                <button type="submit" id="post-comment" class="btn btn--primary px-4 post-comment" data-auth="{{ auth('customer')->check() }}" disabled>Post Comment</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection