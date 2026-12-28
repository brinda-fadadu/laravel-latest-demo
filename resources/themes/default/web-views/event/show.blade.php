@extends('layouts.front-end.app')
@section('title', translate('Shop Page'))
@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/own.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/custom-new.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/file-upload.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/timeline.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/event/post.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/modal.css') }}" />
@endpush
@section('content')
    <div class="mainbox">
        <img src="{{ asset('storage/events/banner/' . $event->banner) }}" alt="Event Banner" class="top-left-box">
        <div class="box-container event">
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <a class="nav-link active" id="nav-home-tab" data-toggle="tab" data-target="#nav-home" type="button"
                        role="tab" aria-controls="nav-home" aria-selected="true">About</a>
                    <a class="nav-link" id="nav-profile-tab" data-toggle="tab" data-target="#nav-profile" type="button"
                        role="tab" aria-controls="nav-profile" aria-selected="false">Discussion</a>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="content">
                        <div class="section-1">
                            <div class="product">
                                <h1>{{ $event->title }}</h1>
                                <p><strong>Date:</strong> {{ $event->event_date }}</p>
                                <p><strong>Time:</strong> {{ $event->event_time }}</p>
                                <p><strong>Location:</strong> {{ $event->location }}</p>
                                <p><strong>Description:</strong></p>
                                <div>{!! $event->description !!}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                    <div class="newsfeed-form single-entry">
                        <div class="entry-inner current-entry">

                            <div class="create-entry mb-0">
                                <a href="javascript:void(0)" class="author-thumb d-flex align-items-center">
                                    <img src="{{ getStorageImages(path: auth('customer')->user()->image_full_url, type: 'avatar') }}"
                                        width="40px" height="40px" class="rounded-circle" alt="">
                                </a>
                                <button class="btn-trans" data-bs-toggle="modal" data-bs-target="#createPost"
                                    onclick="$('#createPost').modal('show');">
                                    What's on your mind
                                    {{ (auth('customer')->user()->f_name ?? '') . ' ' . (auth('customer')->user()->l_name ?? '') }}?
                                </button>
                                @include('partials.create_post_modal', ['friends' => $friends])
                            </div>
                        </div>
                    </div>
                    <div class="discuss-wrap">
                        <h3 class="h6 m-3">Recent Activity</h3>
                        @foreach ($posts as $post)
                            @php
                                $user_reacts = json_decode($post->user_reacts, true);
                                $tagged_user_ids = json_decode($post->tagged_user_ids);
                            @endphp
                            @include('partials.posts', ['post' => $post, 'preview' => false])
                        @endforeach
                    </div><!--  Single Entry End -->
                </div>
            </div>
        </div>
    </div>
    </div>
    @include('web-views.modal')
@endsection
@push('script')
    <script>
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('tab') === 'discussion') {
                $('#nav-profile-tab').tab('show');
            }
        });
    </script>
    @include('partials.scripts')
    @include('partials.initialize')
@endpush
