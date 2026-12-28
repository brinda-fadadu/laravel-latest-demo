<form class="ajaxForm" id="createPostForm" action="{{ route('events.create_post') }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @isset($event->id)
        <input type="hidden" id="event_id" name="event_id" value="{{ $event->id }}">
        <input type="hidden" id="publisher" name="publisher" value="event">
    @endisset
    <div class="modal fade post_creates" id="createPost" tabindex="-1" aria-labelledby="createPostLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Post</h5>
                    <span class="close-btn" onclick="closeShare()">&times;</span>
                </div>
                <div class="modal-body">
                    <div class="entry-header">
                        <a href="javascript:void(0)" class="author-thumb d-flex">
                            <img src="{{ getStorageImages(path: auth('customer')->user()->image_full_url, type: 'avatar') }}"
                                width="40px" height="40px" class="rounded-circle" alt="">
                            <h6 class="ms-2">
                                {{ (auth('customer')->user()->f_name ?? '') . ' ' . (auth('customer')->user()->l_name ?? '') }}
                            </h6>
                        </a>
                    </div>
                    <textarea name="description" class="form-control rounded" id="post_article"
                        placeholder="What's on your mind {{ (auth('customer')->user()->f_name ?? '') . ' ' . (auth('customer')->user()->l_name ?? '') }}?"></textarea>
                    <div id="errorContainer" class="alert alert-danger" style="display: none;"></div>
                    <div id="tab-file" class="post-inner file-tab cursor-pointer p-0 mt-2">
                        <!--Uploader start-->
                        <div class="file-uploader">
                            <label for="multiFileUploader">
                                <i class="fa-solid fa-cloud-arrow-up text-dark"></i>
                                <p>Click to browse</p>
                            </label>
                            <input type="file" class="fileUploader position-absolute visibility-hidden"
                                name="multiple_files[]" id="multiFileUploader"
                                accept=".jpg,.jpeg,.png,.gif,.mp4,.mov,.wmv,.avi,.mkv,.webm" multiple />
                            <div class="preview-files">
                                <div class="row justify-content-start px-3"></div>
                            </div>

                        </div>
                        <!--Uplodaer end-->
                        <!-- Preview Image for Mobile App -->
                        <div class="mt-4 form-group eg_control">
                            <input type="file" class="form-control" name="mobile_app_image" id="mobile_app_image"
                                placeholder="Upload a file">
                            <label class="form-label" for="">Upload a preview (for
                                mobile application)</label>
                        </div>
                    </div>
                    <div class="post-inner py-3" id="tab-tag">
                        <h4 class="h5"> <a href="javascript:void(0)" onclick="$('#tab-tag').removeClass('current')"
                                class="prev-btn"><i class="fa fa-long-arrow-left"></i></a>Tag People
                        </h4>
                        <div class="tag-wrap">

                            <div class="post-tagged">
                                <h4>Tagged</h4>
                                <div class="tag-card" id="taggedUsers"></div>
                                <div class="suggesions">
                                    <input class="mt-3 form-control"
                                        onkeyup="searchFriendsForTagging(this, '#friendsForTagging')" type="search"
                                        placeholder="Search more peoples">
                                    <h4>Suggestions</h4>

                                    <div class="progress suggestions-loaging-bar d-none">
                                        <div class="indeterminate"></div>
                                    </div>
                                    <div class="tag-peoples" id="friendsForTagging">
                                        @include('partials.friend_list_for_tagging', [
                                            'friends' => $friends,
                                        ])
                                    </div>
                                </div>
                            </div>

                        </div><!-- Tag People End -->
                    </div>
                    @include('partials.create_post_felling_and_activity')
                    <div class="modal-footer border-0 justify-content-center">
                        <div class="add_post_modal mb-3">
                            <p class="mb-0"><b>{{ translate('Add to your post') }}</b></p>
                            <div>
                                <button type="button" data-tab="tab-file" class="btn btn-secondary m_btn"><img
                                        src="{{ asset('images/image.svg') }}" alt="photo"></button>
                                <button type="button" data-tab="tab-tag" class="btn btn-secondary m_btn"><img
                                        src="{{ asset('images/peoples.png') }}" alt="photo"></button>
                                <button type="button" data-tab="tab-feeling" class="btn btn-secondary m_btn"><img
                                        src="{{ asset('images/forum.svg') }}" alt="photo"></button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Publish Now</button>
                    </div>
                </div>
            </div>
        </div>
</form>
