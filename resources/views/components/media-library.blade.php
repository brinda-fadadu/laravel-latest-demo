@if ($post->fullPath || count($mediaLibrary) > 0)
<div class="d-flex flex-wrap justify-content-center gap-2x4 py-4 {{ $attributes }}">
    @if ($post->fullPath)
        <div class="w-25 d-flex align-items-center border border-gray rounded-sm ">
            <div role="button" data-toggle="modal"
                data-target="#preview-post-modal-{{ $post->id }}"
                data-active_media_id="mobile-{{ $post->id }}">
                    <img src="{{ $post->fullPath }}"
                        alt="post mobile image">
            </div>
        </div>
    @endif

    @foreach ($mediaLibrary as $key => $media)  
        <div class="w-25 d-flex align-items-center border border-gray rounded-sm ">
            <div role="button" data-toggle="modal"
                 data-target="#preview-post-modal-{{ $post->id }}"
                 data-active_media_id={{ $media->id }}>
                @if ($media->is_video)
                    <video class="w-100 h-100" controls>
                        <source src="{{ $media->full_path }}"
                                type="video/{{ $media->file_type }}">
                        Your browser does not support the video tag.
                    </video>
                @else
                    <img src="{{ $media->full_path }}"
                         alt="post image {{ $loop->iteration }}">
                @endif
            </div>
        </div>
    @endforeach

    @if ($exceededItemsToDisplay && $nextMedia)
        <div
             class="w-25 d-flex align-items-center border border-gray rounded-sm justify-content-center position-relative rounded-sm">

            @if ($nextMedia->is_video)
                <video class="w-100 h-100" controls>
                    <source src="{{ $nextMedia->full_path }}"
                            type="video/{{ $nextMedia->file_type }}">
                    Your browser does not support the video tag.
                </video>
            @else
                <img src="{{ $nextMedia->full_path }}"
                     alt="additional image">
            @endif
            <div class="bg-gray text-white d-flex position-absolute top-0 h-100 w-100 justify-content-center align-items-center"
                 role="button"
                 data-toggle="modal"
                 data-target="#preview-post-modal-{{ $post->id }}"
                 data-active_media_id={{ $nextMedia->id }}>
                <span class="text-xxl"><i class="fa-solid fa-plus"></i>
                    <strong>{{ $remainingMedia }}</strong></span>
            </div>
        </div>
    @endif
</div>
@endif

<x-modal id="preview-post-modal-{{ $post->id }}" size="modal-lg">
    <x-slot name="title">Preview</x-slot>
    <x-slot name="body">
        @include('partials.preview_post')
    </x-slot>
    <x-slot name="script">
        <script>
            $('#preview-post-modal-{{ $post->id }}').on('show.bs.modal', function(event) {
                let button = $(event.relatedTarget);
                let activeMediaId = button.data('active_media_id');
                $(this).find('.active').attr('class', 'carousel-item');
               // $('.active').attr('class', 'carousel-item');
                $(`#media-${activeMediaId}`).attr('class', 'carousel-item active');
            });
        </script>
    </x-slot>
</x-modal>

<style>
    .gap-2x4 {
        gap: 2.4rem;
    }

    .text-xxl {
        font-size: xx-large;
    }

    .border-gray {
        border: 1px solid #eee;
    }

    .bg-gray {
        background-color: #000000a1;
    }

    .top-0 {
        top: 0;
    }
</style>
