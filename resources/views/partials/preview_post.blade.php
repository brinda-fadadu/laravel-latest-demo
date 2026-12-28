<div id="preview-post-{{ $post->id }}" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        @foreach ($post->mediaFiles as $index => $mediaFile)
            <div id="media-{{ $mediaFile->id }}" class="carousel-item">
                @if ($mediaFile->is_video)
                    <div class="piv-item video-player">

                        <video controlsList="nodownload" controls class="plyr-js w-100 rounded video-thumb"
                               onplay="pauseOtherVideos(this)">
                            <source src="{{ $mediaFile->full_path }}" type="">
                        </video>

                    </div>
                @else
                    <img class="d-block w-100 h-100"
                         src="{{ $mediaFile->full_path }}" alt="">
                @endif
            </div>
        @endforeach

        @if ($post->fullPath)
            <div id="media-mobile-{{ $post->id }}" class="carousel-item">
                <img class="d-block w-100 h-100"
                    src="{{ $post->fullPath }}" alt="">
            </div>
        @endif

    </div>
    <a class="carousel-control-prev" href="#preview-post-{{ $post->id }}" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#preview-post-{{ $post->id }}" role="button" data-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="sr-only">Next</span>
    </a>
</div>

{{-- The seller's and customer's implementations utilize distinct layouts and CSS styles, leading to conflicting class definitions. This discrepancy results in the carousel and modal components not functioning as intended --}}
@if (auth('seller')->check())
    <style>
        .carousel-control-next,
        .carousel-control-prev {
            filter: invert(100%);
        }
    </style>
@endif

@push('script')
    <script>
        $('.carousel').carousel({
            interval: false
        })
    </script>
@endpush
