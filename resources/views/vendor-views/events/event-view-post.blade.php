@extends('layouts.back-end.app-seller')

@section('title', translate('event_details'))
<style>
    .mainbox {
        width: 100vw;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
        box-sizing: border-box;
        margin-top: 5vh;
    }

    .box-container {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        width: 60%;
        margin-top: 20px;
    }

    .top-left-box {
        width: 100%;
        max-width: 300px;
        display: flex;
        align-items: center;
    }

    .content {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .section-1 {
        width: 90%;
        max-width: 1200px;
        padding: 20px;
    }

    .product {
        width: 100%;

    }

    .product h1 {
        font-size: 2rem;
    }

    .product p {
        font-size: 1rem;
    }

    @media (max-width: 768px) {
        .mainbox {
            margin-top: 2vh;
            padding: 10px;
        }

        .box-container {
            width: 95%;
            padding: 15px;
        }
    }

    @media (max-width: 480px) {
        .box-container {
            width: 100%;
            padding: 10px;
        }
    }

    .event .nav-tabs .nav-link {
        position: relative;
        border: 0;
        color: #4b566b !important;
        font-weight: normal;
    }

    .avatar-info .h4,
    .avatar-info h4 {
        font-size: 13px;
        margin-bottom: 0;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .comment-wrap ul.comment-item-nested.list-unstyled {
        padding-left: 45px;
    }

    .post-react {
        position: relative;
        z-index: 1;
    }

    .post-react lis {
        display: inline-block;
        z-index: 1;
    }

    .e_comment {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        /* Allows items to wrap if needed */
        gap: 15px;
        /* Adjust spacing */
    }

    .e_comment ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 5px;
        /* Space between reaction icons */
    }

    .post-react ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: none;
        align-items: center;
        gap: 5px;
        /* Space between reaction icons */
    }

    .post-react ol {
        padding: 0;
        margin: 0;
        gap: 5px;
        /* list-style: none; */
        /* Space between reaction icons */
    }

    .post-react ol li {

        list-style: none;
        /* Space between reaction icons */
    }

    .post-react ol li img {
        margin-right: 2px;
        width: 21px !important;
    }

    .post-comment ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        /* Space between comment and share */
    }

    .react-list {
        display: none;
        position: absolute;
        background: white;
        border-radius: 5px;
        box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.2);
        padding: 5px;
        z-index: 100;
    }

    .post-react {
        position: relative;
    }

    .post-react:hover .react-list {
        display: flex;
        padding: 10px;
        background: white;
        border-radius: 25px;
    }

    .entry-footer {
        display: 'inline-block';
        width: 100%;
    }

    .entry-meta {
        float: right;
    }

    .media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        /* Adjust grid based on images */
        gap: 10px;
    }

    .picture {
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        width: 100%;
    }

    .media-image {
        width: 100%;
        height: auto;
        max-height: 300px;
        object-fit: contain;
    }

    .react-icons img {
        display: block !important;
        width: auto !important;
        height: auto !important;
        max-width: 50px !important;
        /* Adjust as needed */
    }

    .share {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 200px;
        height: 250px;
        background: white;
        border-radius: 8px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
        padding: 20px;
        text-align: center;
    }

    .share-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
    }

    .close-btn {
        margin-top: 20px;
        cursor: pointer;
        padding: 5px 10px;
        /* background: red; */
        color: #49484f;
        border: none;
        border-radius: 5px;
    }

    /* Modal Overlay */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    /* Modal Box */
    .modal-box {
        width: 350px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        position: relative;
    }

    /* Close Button */
    .close-btn {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 20px;
        cursor: pointer;
    }

    /* Modal Title */
    .modal-title {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    /* Social Media Icons */
    .social-icons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    .social-icons a {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 20px;
        transition: background 0.3s ease-in-out;
    }

    .social-icons a i {
        font-size: 30px;
    }

    /* Sharing Options */
    .share-options {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 15px;
    }

    .btn-option {
        background: transparent;
        border: 1px solid #1B7FED;
        color: #1B7FED;
        padding: 8px;
        width: 100%;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-option:hover {
        background: #1B7FED;
        color: white;
    }

    /* Main Share Button */
    .btn-share {
        background: #1B7FED;
        color: white;
        padding: 10px;
        width: 100%;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
    }

    .btn-share:hover {
        background: #1B7FED;
    }
    .single-entry .entry-inner .entry-header .dropdown-toggle:after {
        content: "...";
        border: none;
        color: #949494;
        font-size: 26px;
        background: none;
    }

    .tag-card a {
        display: inline-block;
        padding: 5px 15px;
        background: #fafafa;
        border-radius: 5px;
        margin-right: 10px;
        position: relative;
    }

    .tag-card a:before {
        position: absolute;
        content: "\f00d";
        font-family: fontawesome;
        background-color: #5a2ff9;
        width: 20px !important;
        height: 20px !important;
        -webkit-border-radius: 50%;
        -moz-border-radius: 50%;
        -ms-border-radius: 50%;
        border-radius: 50%;
        left: 90%;
        text-align: center;
        line-height: 20px;
        color: #fff;
        top: -7px;
        font-size: 9px;
    }

    .feeling-list ul {
        margin: 0;
        padding: 0;
        list-style: none
    }

    .post-inner .tag-wrap .tag-card {
        border-color: var(--border-color);
    }

    .feeling-list ul li a {
        padding: 10px 15px;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        -ms-border-radius: 4px;
        border-radius: 4px;
        display: block
    }

    .feeling-list ul li a img {
        margin-right: 8px
    }

    .feeling-list ul li a:hover {
        background-color: #fafafa
    }

    .feeling-list.feeling-alt ul {
        width: 45%
    }

    .feeling-list.feeling-alt ul:first-child {
        margin-right: 40px
    }

    .feeling-list.feeling-alt ul li a {
        padding: 5px 15px
    }

    .feeling-list.feeling-alt ul li a span {
        background: #fafafa;
        display: inline-block;
        text-align: center;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        line-height: 45px;
        margin-right: 5px
    }

    .feeling-list.feeling-alt ul li a img {
        margin: 0
    }

    .feeling-list.feeling-alt ul li a span {
        background-color: transparent;
    }

    .suggesions input::placeholder {
        color: var(--text-color) !important;
    }

    .feeling-list ul li a:hover {
        background-color: var(--hover-color);
        color: var(--color-global);
    }

    .post-inner {
        display: none;
    }

    .post-inner.current {
        display: block !important;
    }

    .font-size-15 {
        font-size: 15px;
    }

    .ms-2 {
        margin-left: 0.5rem !important;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/own.css') }}" />
<link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/custom-new.css') }}" />
<link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/file-upload.css') }}" />
<link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/timeline.css') }}" />
<link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/modal.css') }}" />
@section('content')
    <div class="content container-fluid text-start">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-10 mb-3">
            <div class="">
                <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                    {{ translate('event_details') }}
                </h2>
            </div>
        </div>
        <div class="inline-page-menu my-4">
            <ul class="list-unstyled">
                <li class="{{ Request::is("vendor/events/{$event->id}") ? 'active' : '' }}">
                    <a href="{{ route('vendor.events.show', [$event->id]) }}">{{ translate('about') }}</a>
                </li>
                <li class="{{ Request::is("vendor/events/show/post/{$event->id}") ? 'active' : '' }}">
                    <a href="{{ route('vendor.event.show.post', [$event->id]) }}">{{ translate('discussion') }}</a>
                </li>
            </ul>
        </div>

        <div class="card card-top-bg-element w-100">
            <div class="card-body">
                <div>
                    <div class="align-items-md-start w-100">
                        <div class="newsfeed-form single-entry">
                            <div class="entry-inner current-entry">

                                <div class="create-entry mb-0">
                                    <a href="javascript:void(0)" class="author-thumb d-flex align-items-center">
                                        {{-- <img src="/sociopro/public/storage/userimage/optimized/BTap04sY75cLM8KDWS6g9AlFEdN1I3yqzQixhZUC.jpg"
                                        width="40px" height="40px" class="rounded-circle" alt=""> --}}
                                        <img src="{{ getStorageImages(path: auth('seller')->user()->image_full_url, type: 'avatar') }}"
                                            width="40px" height="40px" class="rounded-circle" alt="">
                                    </a>
                                    <button class="btn-trans" data-bs-toggle="modal" data-bs-target="#createPost"
                                        onclick="$('#createPost').modal('show');">
                                        What's on your mind
                                        {{ (auth('seller')->user()->f_name ?? '') . ' ' . (auth('seller')->user()->l_name ?? '') }}?
                                    </button>

                                </div>
                            </div>
                        </div>
                        <div class="discuss-wrap">
                            <h3 class="h6 my-3">Recent Activity</h3>
                            @foreach ($posts as $post)
                                @php
                                    $user_reacts = json_decode($post->user_reacts, true);
                                    $tagged_user_ids = json_decode($post->tagged_user_ids);
                                @endphp
                                <div class="single-item-countable single-entry" id="postIdentification{{ $post->id }}">
                                    <div class="entry-inner">
                                        <div class="entry-header d-flex justify-content-between">
                                            <div class="ava-info d-flex align-items-center">
                                                <div class="eUserFeature">
                                                    <div class="flex-shrink-0">
                                                        <img src="{{ getStorageImages(path: $post->getUser->image_full_url, type: 'avatar') }}"
                                                            class="rounded-circle user_image_show_on_modal" alt="...">
                                                    </div>
                                                </div>
                                                <div class="ava-desc ms-2 ml-2">
                                                    <h3 class="mb-0">
                                                        <div class="eUserFeature">
                                                            <a class="text-black ms-0 badge"
                                                                href="javascript:void(0)">{{ $post->getUser->f_name }}
                                                                {{ $post->getUser->l_name }}
                                                            </a>
                                                        </div>
                                                        <!-- Check tagged users -->
                                                    </h3>
                                                    <small
                                                        class="meta-time text-muted">{{ \Carbon\Carbon::parse($post->posted_on)->format('M d Y \a\t h:i A') }}</small>
                                                    <span class="meta-privacy text-muted" title="Friends"><i
                                                            class="fa-solid fa-users"></i></span>
                                                </div>
                                            </div>
                                            <div class="post-controls dropdown dotted"
                                                style="margin: 20px; position: relative;">
                                                <a href="javascript:void(0)" class="dropdown-toggle-btn"
                                                    data-post-id="{{ $post->id }}">
                                                    <i class="fa-solid fa-ellipsis-h"></i> <!-- Three dots icon -->
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-right post_dots"
                                                    id="dropdownMenu_{{ $post->id }}">
                                                    <input type="hidden" id="copy_post_{{ $post->id }}"
                                                        value="{{ route('customer.single.post', $post->id) }}">

                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('customer.save.post', ['id' => $post->id]) }}">
                                                            <i class="fa-regular fa-bookmark"></i> Save Post
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="javascript:void(0)"
                                                            onclick="copyToClipboard('copy_post_{{ $post->id }}')">
                                                            <img src="{{ asset('images/link.png') }}" alt=""> Copy
                                                            Link
                                                        </a>
                                                    </li>

                                                    @if ($post->user_id == auth('customer')->id())
                                                        @if ($post->post_type != 'live_streaming' && $post->location == '')
                                                            <li>
                                                                <a class="dropdown-item" href="javascript:void(0)"
                                                                    onclick="showCustomModal('{{ route('customer.edit_post_form', $post->id) }}', 'Edit post', 'lg')">
                                                                    <i class="fa-solid fa-pencil"></i> Edit
                                                                </a>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)"
                                                                onclick="confirmDelete({{ $post->id }}, 'post', 'false')">
                                                                <i class="fa-solid fa-trash-can"></i> Delete
                                                            </a>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <a class="dropdown-item event-discussion-report-view"
                                                            data-post-id="{{ $post->id }}" href="javascript:void(0)">
                                                            <img src="{{ asset('images/report.png') }}" alt="">
                                                            Report
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>


                                        </div>
                                        <!-- START POST VIEW -->
                                        <div class="entry-content pt-2">
                                            @if (!empty($post->description))
                                                <p class="post-desc">
                                                    @php echo script_checker($post->description); @endphp
                                                </p>
                                            @endif
                                            <!-- Post Media (Images/Videos) -->
                                            @if ($post->media_files->count() > 0)
                                                <div class="row" id="postMediaSection{{ $post->id }}">
                                                    <div class="col-12">
                                                        <div class="photoGallery initialized mt-12 media-grid">
                                                            @php
                                                                $media_files_count = count($post->media_files);
                                                                $more_unloaded_images = $media_files_count - 5;
                                                            @endphp

                                                            @foreach ($post->media_files as $key => $media)
                                                                @php
                                                                    if ($key == 5) {
                                                                        break;
                                                                    }
                                                                @endphp

                                                                <div class="picture">
                                                                    @if (strpos($media->file_name, '.mp4') !== false)
                                                                        <!-- Video File -->
                                                                        <video class="w-100 h-100 single-image-ration"
                                                                            controls>
                                                                            <source
                                                                                src="{{ asset('storage/' . $media->file_name) }}"
                                                                                type="video/mp4">
                                                                            Your browser does not support the video tag.
                                                                        </video>
                                                                    @else
                                                                        <!-- Image File -->
                                                                        <a onclick="showCustomModal('{{ route('events.preview_post', ['post_id' => $post->id, 'file_name' => ltrim($media->file_name, '/')]) }}', 'Preview', 'modal-xl')"
                                                                            href="javascript:void(0)"
                                                                            class="d-block position-relative">
                                                                            @if ($more_unloaded_images > 0 && $key == 4)
                                                                                <div class="more_image_overlap">
                                                                                    <span><i class="fa-solid fa-plus"></i>
                                                                                        {{ $more_unloaded_images }}</span>
                                                                                </div>
                                                                            @endif
                                                                            <img src="{{ asset('storage/' . $media->file_name) }}"
                                                                                class="media-image" alt="">
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!empty($tagged_user_ids))
                                                <small class="text-muted">with</small>
                                                @foreach ($tagged_user_ids as $key => $tagged_user)
                                                    @php
                                                        // Check type and get name accordingly
                                                        if ($tagged_user->type == 'user') {
                                                            $name = DB::table('users')
                                                                ->where('id', $tagged_user->id)
                                                                ->value('name');
                                                        } elseif ($tagged_user->type == 'seller') {
                                                            $name = DB::table('sellers')
                                                                ->where('id', $tagged_user->id)
                                                                ->value(DB::raw("CONCAT(f_name, ' ', l_name)"));
                                                        } else {
                                                            $name = null;
                                                        }
                                                    @endphp

                                                    @if (!empty($name))
                                                        <small class="text-muted">
                                                            @if ($key > 0)
                                                                ,
                                                            @endif
                                                        </small>
                                                        <a class="text-black" href="#">{{ $name }}</a>
                                                    @endif
                                                @endforeach
                                            @endif
                                            @if ($post->activity_id > 0)
                                                <small class="text-muted">-</small>

                                                <!-- Feeling and activity -->
                                                @if ($post->activity_id > 0)
                                                    @php
                                                        $feeling_and_activities = DB::table('feeling_and_activities')
                                                            ->where('feeling_and_activity_id', $post->activity_id)
                                                            ->first();
                                                    @endphp
                                                    @if ($feeling_and_activities->type == 'activity')
                                                        {{ $feeling_and_activities->title }}
                                                    @else
                                                        <span class="text-muted">{{ translate('feeling') }}</span>
                                                        <b> {{ $feeling_and_activities->title }} </b>
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                                        <!-- END POST VIEW -->
                                        <div class="e_comment">
                                            <div class="entry-footer">
                                                <div class="footer-share d-flex justify-content-between">
                                                    <span class="entry-react post-react">
                                                        
                                                        <a href="javascript:void(0)"
                                                            onclick="handleReaction('post', 'like', 'toggle', {{ $post->id }},false)"
                                                            id="my_post_reacts{{ $post->id }}">
                                                            @include('partials.post_reacts', [
                                                                'my_react' => true,
                                                            ])
                                                        </a>
                                                        <ul class="react-list">
                                                            <li><a href="javascript:void(0)"
                                                                    onclick="handleReaction('post', 'like', 'update', {{ $post->id }},false)">
                                                                    <img src="{{ asset('images/like.svg') }}"
                                                                        alt="Like"></a></li>
                                                            <li><a href="javascript:void(0)"
                                                                    onclick="handleReaction('post', 'love', 'update', {{ $post->id }},false)">
                                                                    <img src="{{ asset('images/love.svg') }}"
                                                                        alt="Love"></a></li>
                                                            <li><a href="javascript:void(0)"
                                                                    onclick="handleReaction('post', 'haha', 'update', {{ $post->id }},false)">
                                                                    <img src="{{ asset('images/haha.svg') }}"
                                                                        alt="Haha"></a></li>
                                                            <li><a href="javascript:void(0)"
                                                                    onclick="handleReaction('post', 'sad', 'update', {{ $post->id }},false)">
                                                                    <img src="{{ asset('images/sad.svg') }}"
                                                                        alt="Sad"></a></li>
                                                            <li><a href="javascript:void(0)"
                                                                    onclick="handleReaction('post', 'angry', 'update', {{ $post->id }},false)">
                                                                    <img src="{{ asset('images/angry.svg') }}"
                                                                        alt="Angry"></a></li>
                                                        </ul>
                                                    </span>
                                                    <span class="entry-react">
                                                        <a href="javascript:void(0)"
                                                            onclick="$('#user-comments-{{ $post->id }}').toggle();">
                                                            <img width="19px" src="{{ asset('images/comment2.svg') }}">
                                                            Comments
                                                        </a>
                                                    </span>
                                                    <span class="entry-react">
                                                        <a href="javascript:void(0)"
                                                            onclick="openShare({{ $post->id }})">
                                                            <img width="19px" src="{{ asset('images/share2.svg') }}">
                                                            Share
                                                        </a>
                                                    </span>
                                                </div>
                                                <div
                                                    class="entry-meta py-2 d-flex justify-content-between align-items-center">
                                                    <a href="javascript:void(0)" id="post_reacts{{ $post->id }}"
                                                        style="display: inline-block">
                                                        @include('partials.post_reacts', [
                                                            'post_react' => true,
                                                        ])
                                                    </a>
                                                    <div class="post-comment mt-2">
                                                        <ul>
                                                            <li><a href="javascript:void(0)"
                                                                    onclick="$('#user-comments-{{ $post->id }}').toggle();"
                                                                    data-post-id="{{ $post->id }}"><span
                                                                        id="post_comment_count{{ $post->id }}">{{ $post->comments->count() }}</span>
                                                                    Comments</a></li>
                                                            <li><a href="javascript:void(0)"><span> 0 </span>Share</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <!-- Comment Start -->
                                    <div class="user-comments s_comment d-hidden bg-white"
                                        id="user-comments-{{ $post->id }}">
                                        @php
                                            $comments = DB::table('comments')
                                                ->leftJoin('users', function ($join) {
                                                    $join
                                                        ->on('comments.user_id', '=', 'users.id')
                                                        ->where('comments.user_type', '=', 'user');
                                                })
                                                ->leftJoin('sellers', function ($join) {
                                                    $join
                                                        ->on('comments.user_id', '=', 'sellers.id')
                                                        ->where('comments.user_type', '=', 'seller');
                                                })
                                                ->where('comments.is_type', 'post')
                                                ->where('comments.id_of_type', $post->id)
                                                ->where('comments.parent_id', 0)
                                                ->select(
                                                    'comments.*',
                                                    DB::raw(
                                                        "COALESCE(users.name, CONCAT(sellers.f_name, ' ', sellers.l_name)) as name",
                                                    ),
                                                    DB::raw('COALESCE(users.image, sellers.image) as image'),
                                                )
                                                ->orderBy('comments.id', 'DESC')
                                                ->take(1)
                                                ->get();
                                            $total_comments = DB::table('comments')
                                                ->where('comments.is_type', 'post')
                                                ->where('comments.id_of_type', $post->id)
                                                ->where('comments.parent_id', 0)
                                                ->get()
                                                ->count();
                                        @endphp
                                        <ul class="comment-wrap p-3 pt-0 pb-0 list-unstyled"
                                            id="comments{{ $post->id }}">
                                            @include('partials.comments', [
                                                'comments' => $comments,
                                                'post_id' => $post->id,
                                                'type' => 'post',
                                                'preview' => false,
                                            ])
                                        </ul>

                                        @if ($comments->count() < $total_comments)
                                            <a class="btn view_btn_text p-3 pt-0"
                                                onclick="loadMoreComments(this, {{ $post->id }}, 0, {{ $total_comments }},'post',false)">View
                                                more</a>
                                        @endif
                                        <div class="comment-form d-flex pb-3">
                                            <img src="{{ getStorageImages(path: auth('seller')->user()->image_full_url, type: 'avatar') }}"
                                                alt="" class="rounded-circle img-fluid h-39" width="40px">
                                            <form action="javascript:void(0)" class="w-100 ms-2" method="post">
                                                <input class="form-control py-3"
                                                    onkeypress="postComment(this, 0, {{ $post->id }}, 0,'post',false);"
                                                    rows="1" placeholder="Write Comments">
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <hr>
            </div>


        </div>



    </div>
    <form class="ajaxForm" id="createPostForm" action="{{ route('events.create_post') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="event_id" name="event_id" value="{{ $event->id }}">

        <div class="modal fade post_creates" id="createPost" tabindex="-1" aria-labelledby="createPostLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-3">

                    <!-- Modal Header -->
                    <div class="modal-header border-0">
                        <h5 class="modal-title">Create Post</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body">

                        <!-- User Info -->
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ getStorageImages(path: auth('seller')->user()->image_full_url, type: 'avatar') }}"
                                width="50" height="50" class="rounded-circle border me-2" alt="User Avatar">
                            <h6 class="ml-2 font-size-15">
                                {{ (auth('seller')->user()->f_name ?? '') . ' ' . (auth('seller')->user()->l_name ?? '') }}
                            </h6>
                        </div>

                        <!-- Post Description -->
                        <div class="mb-3">
                            <textarea name="description" class="form-control rounded" id="post_article" rows="4"
                                placeholder="What's on your mind, {{ (auth('seller')->user()->f_name ?? '') . ' ' . (auth('seller')->user()->l_name ?? '') }}?"></textarea>
                        </div>

                        <!-- Error Container -->
                        <div id="errorContainer" class="alert alert-danger d-none"></div>

                        <!-- File Upload (Dropzone) -->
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

                            <!-- Mobile Preview Image Upload -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Upload a preview (for mobile app)</label>
                                <input type="file" class="form-control" name="mobile_app_image"
                                    id="mobile_app_image">
                            </div>
                        </div>
                        <div class="post-inner py-3" id="tab-tag">
                            <h4 class="h5"> <a href="javascript:void(0)"
                                    onclick="$('#tab-tag').removeClass('current')" class="prev-btn"><i
                                        class="fa fa-long-arrow-left"></i></a>Tag People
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
                    </div>



                    <!-- Modal Footer -->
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
    @include('web-views.modal')
@endsection
@push('script')
@include('partials.scripts')
    <script>
        var cta = $(".modal-footer .btn");
        cta.click(function() {
            var tab_id = $(this).attr('data-tab');
            cta.removeClass('current');
            $('.post-inner').removeClass('current');
            $(this).addClass('current');
            $("#" + tab_id).addClass('current');
        });
        $(".post-inner span.close-btn").on("click", function() {
            $(".post-inner").removeClass('current');
        });
        function addFeelingActivity(feeling_and_activity_id, title, icon, iconExt) {
            if (iconExt == 'png' || iconExt == 'jpg' || iconExt == 'ico') {
                var icon = "<img src='<?php echo asset('images'); ?>/" + icon + "'>";
            } else {
                var icon = '<i class="+' + icon + '+"></i>';
            }
            if ($('#feeling_and_activities > #feeling_and_activities_label' + feeling_and_activity_id).length > 0) {
                $('#feeling_and_activities > #feeling_and_activities_label' + feeling_and_activity_id).remove();
                $('#feeling_and_activities > #feeling_and_activity_id' + feeling_and_activity_id).remove();
            } else {
                var label = '<a class="ms-2 my-2" id="feeling_and_activities_label' + feeling_and_activity_id +
                    '" onclick="addFeelingActivity(' + feeling_and_activity_id + ')" href="javascript:void(0)">' + icon +
                    ' ' + title + '</a>';
                var inputField = '<input id="feeling_and_activity_id' + feeling_and_activity_id + '" value="' +
                    feeling_and_activity_id + '" type="hidden" name="feeling_and_activity_id">';

                $('#feeling_and_activities').html(label + inputField);
            }
        }
        $(document).ready(function() {
            $(document).on("click", ".dropdown-toggle-btn", function(event) {
                event.stopPropagation();
                var postId = $(this).data("post-id");
                var dropdownMenu = $("#dropdownMenu_" + postId);
                $(".dropdown-menu").not(dropdownMenu).hide();
                dropdownMenu.toggle();
            });
            $(document).on("click", function(event) {
                if (!$(event.target).closest(".dropdown-toggle-btn, .dropdown-menu").length) {
                    $(".dropdown-menu").hide();
                }
            });
            $(document).on("click", ".dropdown-menu li", function() {
                $(this).closest(".dropdown-menu").hide();
            });
        });
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".close-btn").forEach(button => {
                button.addEventListener("click", function() {
                    let modal = this.closest(".modal, .custom-modal, .modal-overlay");
                    if (modal) {
                        modal.style.display = "none";
                    }
                });
            });
            document.querySelectorAll(".modal-overlay").forEach(overlay => {
                overlay.addEventListener("click", function(event) {
                    if (event.target === overlay) {
                        overlay.style.display = "none";
                    }
                });
            });
        });
    </script>
@endpush
