<!-- Modal -->
<form class="ajaxForm postEditForm" id="createPostForm{{ $post->id }}"
      action="{{ route('customer.edit_post', $post->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="post_privacy{{ $post->id }}" name="privacy" value="public">
    <div class="">
        <div class="entry-header d-flex justify-content-between">
            @if (isset($page_id) && !empty($page_id))
                @php
                    $page = \App\Models\Page::find($page_id);
                @endphp
                <a href="{{ route('single.page', $page_id) }}" class="author-thumb d-flex align-items-center">
                    <img src="{{ get_page_logo($page->logo, 'logo') }}" width="40px" class="rounded-circle"
                         alt="">
                    <h6 class="ms-2 mt-2">{{ $page->title }}</h6>
                </a>
            @else
                {{-- {{ route('profile') }} --}}
                <a href="#" class="author-thumb d-flex align-items-center">

                    <img src="{{ getStorageImages(path: auth('customer')->check() ? auth('customer')->user()->image_full_url : auth('seller')->user()->image_full_url, type: 'avatar') }}"
                         width="40px" class="rounded-circle" alt="">

                    <h6 class="ms-2 mt-2 ml-2">
                        @if ($post->getUser instanceof \App\Models\Seller)
                            {{ $post->getUser->f_name . ' ' . $post->getUser->l_name }}
                        @else
                            {{ $post->getUser->name }}
                        @endif
                    </h6>
                </a>
            @endif
            <div class="entry-status">
                <div class="dropdown">
                    <button class="btn btn-gray dropdown-toggle" type="button"
                            id="postPrivacyDroupdownBtn{{ $post->id }}" data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <i class="fa-solid fa-earth-americas"></i>Public
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="postPrivacyDroupdownBtn{{ $post->id }}">
                        <li><a class="dropdown-item" href="javascript:void(0)"
                               onclick="post_privacy('private', this, 'postPrivacyDroupdownBtn{{ $post->id }}', 'post_privacy{{ $post->id }}')"><i
                                   class="fa-solid fa-user"></i> Only Me</a>
                        </li>
                        <li><a class="dropdown-item" href="javascript:void(0)"
                               onclick="post_privacy('friends', this, 'postPrivacyDroupdownBtn{{ $post->id }}', 'post_privacy{{ $post->id }}')"><i
                                   class="fa-solid fa-users"></i>
                                @if ($post->publisher == 'paid_content')
                                    Premium
                                @else
                                    Friends
                                @endif
                            </a>
                        </li>
                        <li><a class="dropdown-item" href="javascript:void(0)"
                               onclick="post_privacy('public', this, 'postPrivacyDroupdownBtn{{ $post->id }}', 'post_privacy{{ $post->id }}')"><i
                                   class="fa-solid fa-user-group"></i> Public</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <textarea name="description" class="form-control"
                  placeholder="What's on your mind,{{ auth('customer')->check() ? auth('customer')->user()->name : (auth('seller')->user()->f_name ?? '') . ' ' . (auth('seller')->user()->l_name ?? '') }}">{{ old('description', strip_tags($post->description)) }}</textarea>
        <div id="tab-file{{ $post->id }}" class="post-inner file-tab cursor-pointer p-0 mt-2">
            <div class="row g-1">
                @foreach ($post->media_files as $media_file)
                    @if ($media_file->file_type === 'video')
                        <div class="col-auto position-relative" id="previous-uploaded-img-{{ $media_file->id }}">
                            <a href="#"
                               onclick="confirmAction('{{ route('customer.media.file.delete', $media_file->id) }}', true)"
                               class="post-edit-img-del"><i class="fa-solid fa-trash"></i></a>
                            <picture class="editing-items position-relative e_before">
                                <video height="60px" class="rounded-5px"
                                       src="{{ $media_file->full_path }}"
                                       controls></video>
                            </picture>
                        </div>
                    @else
                        <div class="col-auto position-relative" id="previous-uploaded-img-{{ $media_file->id }}">
                            <a href="#"
                               onclick="confirmAction('{{ route('customer.media.file.delete', $media_file->id) }}', true)"
                               class="post-edit-img-del"><i class="fa-solid fa-trash"></i></a>
                            <picture class="editing-items position-relative e_before">
                                <img height="60px" class="rounded-5px"
                                     src="{{ $media_file->full_path }}">
                            </picture>
                        </div>
                    @endif
                @endforeach
            </div>
            {{-- <span class="close-btn z-index-2000"><i class="fa fa-close"></i></span> --}}
            <!--Uploader start-->
            <div class="file-uploader">
                <label for="multiFileUploader{{ $post->id }}">
                    <i class="fa-solid fa-cloud-arrow-up text-dark"></i>
                    <p>Click to browse</p>
                </label>
                <input type="file" onchange="chooseFile(this)"
                       class="fileUploader position-absolute visibility-hidden" name="uploaded_files[]"
                       id="multiFileUploader{{ $post->id }}"
                       accept=".jpg,.jpeg,.png,.gif,.mp4,.mov,.wmv,.avi,.mkv,.webm" multiple />
                <div class="preview-files">
                    <div class="row justify-content-start px-3"></div>
                </div>
            </div>
            <!--Uplodaer end-->
        </div>
        <div class="mt-4 form-group eg_control">
            <input type="file" class="form-control" value="{{ $post->mobile_app_image }}" name="mobile_app_image"
                   placeholder="upload a file">
            <label class="form-label" for="">Upload a preview(for mobile application )</label>
        </div>
        <div class="post-inner py-3" id="tab-tag{{ $post->id }}">
            <h4 class="h5"> <a href="javascript:void(0)" onclick="$('#tab-tag{{ $post->id }}').hide()"
                   class="prev-btn"><i class="fa fa-long-arrow-left"></i></a>Tag People
            </h4>
            <div class="tag-wrap">

                <div class="post-tagged">
                    <h4>Tagged</h4>
                    <div class="tag-card" id="taggedUsersedit"></div>
                    <div class="suggesions">
                        <input class="mt-3 form-control" onkeyup="searchFriendsForTagging(this, '#friendsForTagging')"
                               type="search" placeholder="Search more peoples">
                        <h4>Suggestions</h4>

                        <div class="progress suggestions-loaging-bar d-none">
                            <div class="indeterminate"></div>
                        </div>

                        <div class="tag-peoples" id="friendsForTagging{{ $post->id }}">
                            @include('partials.friend_list_for_tagging', [
                                'friends' => $friends,
                            ])
                        </div>
                    </div>
                </div>

            </div><!-- Tag People End -->
        </div>

        @include('partials.edit_post_felling_and_activity')
        <!-- Location Tab End -->
        <div class="edit-modal-footer text-center p-3">
            <button type="button" data-tab="tab-file{{ $post->id }}"
                    class="btn btn-secondary"><img src="{{ asset('images/image.svg') }}"
                     alt="photo"></button>
            <button type="button" data-tab="tab-tag{{ $post->id }}"
                    class="btn btn-secondary"><img src="{{ asset('images/peoples.png') }}"
                     alt="photo"></button>
            <button type="button" data-tab="tab-feeling{{ $post->id }}"
                    class="btn btn-secondary"><img src="{{ asset('images/forum.svg') }}"
                     alt="photo"></button>
            <button type="submit" class="btn btn-primary mt-3 rounded w-100 btn-lg">Update</button>
        </div>
    </div>
</form>
<script type="text/javascript">
    "Use strict";
    $(function() {
        $('.postEditForm .post-inner').hide();
        // 2. Check if any existing images or videos are present (elements with .editing-items)
        if ($('.postEditForm .editing-items').length > 0) {
            // Show the file tab if there's at least one existing media item
            $("#tab-file{{ $post->id }}").show();
        }
        var ecta = $(".edit-modal-footer .btn:not([type=submit])");
        ecta.click(function() {
            var tab_id = $(this).attr('data-tab');
            $('.postEditForm .post-inner').hide();
            $("#" + tab_id).show();
        })

        $(".postEditForm .post-inner span.close-btn").on("click", function() {
            $(".postEditForm .post-inner").hide();
        })
    });
</script>
<script src="{{ theme_asset(path: 'assets/front-end/js/file-uploader.js') }}"></script>
@include('partials.initialize')
