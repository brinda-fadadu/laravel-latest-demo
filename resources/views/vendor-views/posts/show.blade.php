@extends('layouts.back-end.app-seller')
@section('title', translate('post_details'))
<style>
    .mainbox {
        /* width: 100vw; */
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
        margin-top: 20px;
    }

    .top-left-box {
        width: 100%;
        max-width: 300px;
        display: flex;
        align-items: center;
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

    .post .nav-tabs .nav-link {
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
        gap: 15px;
    }

    .e_comment ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .post-react ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: none;
        align-items: center;
        gap: 5px;
    }

    .post-react ol {
        padding: 0;
        margin: 0;
        gap: 5px;
    }

    .post-react ol li {

        list-style: none;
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
        color: #49484f;
        border: none;
        border-radius: 5px;
    }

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

    .modal-box {
        width: 350px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        position: relative;
    }

    .close-btn {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 20px;
        cursor: pointer;
    }

    .modal-title {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
    }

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
                    {{ translate('post_details') }}
                </h2>
            </div>
        </div>

        <div class="text-start">
            <div class="card card-top-bg-element w-100">
                <div class="card-body">
                    <div>
                        <div class="align-items-md-start w-100">
                            <div class="discuss-wrap">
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
                                                <ul class="dropdown-menu dropdown-menu-right"
                                                    id="dropdownMenu_{{ $post->id }}">

                                                    @if ($post->seller_id === auth('seller')->id())
                                                        <li>
                                                            <a class="dropdown-item"
                                                               href="{{ route('vendor.posts.edit', ['post' => $post]) }}">
                                                                <i class="fa-solid fa-pencil"></i> {{ translate('edit') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item delete-data"
                                                               role="button"
                                                               title="{{ translate('delete') }}"
                                                               data-id="post-{{ $post['id'] }}">
                                                                <i class="tio-delete"></i>{{ translate('delete') }}
                                                            </a>
                                                            <form action="{{ route('vendor.posts.destroy', [$post->id]) }}"
                                                                  method="post" id="post-{{ $post->id }}">
                                                                @csrf @method('delete')
                                                            </form>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>


                                        </div>
                                        <!-- START POST VIEW -->
                                        <div class="entry-content pt-2">
                                            <!-- post description -->

                                            <div>
                                                {!! $post->description !!}
                                            </div>
                                            <x-media-library :post="$post" />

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
                                                    <div class="post-comment">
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
                            </div>
                        </div>
                    </div>
                    <hr>
                </div>
            </div>
        </div>

    </div>

@endsection
@push('script')
    <script>
        'use strict';
    </script>
    @include('partials.scripts')
    <script>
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
    </script>
@endpush
