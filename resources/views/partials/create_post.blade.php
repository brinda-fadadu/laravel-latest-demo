{{-- <div class="newsfeed-form single-entry">
    <div class="entry-inner current-entry">

        <div class="create-entry mb-0">
            @if (isset($page_id) && !empty($page_id))
                @php
                    $page = \App\Models\Page::find($page_id);
                @endphp
                <a href="{{ route('single.page', $page_id) }}" class="author-thumb d-flex align-items-center">
                    <img src="{{ get_page_logo($page->logo, 'logo') }}" width="40px" height="40px" class="rounded-circle"
                        alt="">
                </a>
            @else
                <a href="#" class="author-thumb d-flex align-items-center">
                    <img src="{{ getStorageImages(path: auth('customer')->user()->image_full_url, type: 'avatar') }}" width="40px" height="40px" class="rounded-circle" alt="">
                </a>
            @endif
            <button class="btn-trans" data-bs-toggle="modal" data-bs-target="#createPost"
                onclick="$('#createPost').modal('show');">
                {{ "What's on your mind " .
                    (auth('customer')->check()
                        ? auth('customer')->user()->name
                        : (auth('seller')->check()
                            ? (auth('seller')->user()->f_name ?? '') . ' ' . (auth('seller')->user()->l_name ?? '')
                            : '')) }}
            </button>

            @include('partials.create_post_modal')
        </div>
        @if (Route::currentRouteName() == 'posts' || Route::currentRouteName() == 'profile')
            <div class="post-options justify-content-center">
                <button class="btn" data-bs-toggle="modal" data-bs-target="#createPost"
                    onclick="$('#createPost').modal('show');"><img src="{{ asset('images/image.svg') }}"
                        alt="photo"></button>
                <button class="btn" data-bs-toggle="modal" data-bs-target="#createPost"
                    onclick="$('#createPost').modal('show');"><img src="{{ asset('images/plus-circle-fill.svg') }}"
                        alt="photo"></button>
            </div>
        @endif

    </div>
</div> --}}
