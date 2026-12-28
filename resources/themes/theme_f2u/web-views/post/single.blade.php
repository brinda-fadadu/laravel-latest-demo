@extends('layouts.front-end.app')
@section('title', 'All Post')
@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:image" content="{{ $web_config['web_logo']['path'] }}" />
    <meta property="og:title" content="Brands of {{ $web_config['company_name'] }}" />
    <meta property="og:url" content="{{ env('APP_URL') }}">
    <meta property="og:description"
        content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)), 0, 160) }}">
    <meta property="twitter:card" content="{{ $web_config['web_logo']['path'] }}" />
    <meta property="twitter:title" content="Brands of {{ $web_config['company_name'] }}" />
    <meta property="twitter:url" content="{{ env('APP_URL') }}">
    <meta property="twitter:description"
        content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)), 0, 160) }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/own.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/custom-new.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/story.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/carousel.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/timeline.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/file-upload.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/event/post.css') }}" />
    <style>
        .color-plate {
            display: flex;
            gap: 10px;
            justify-content: center;
            padding: 10px;
            flex-wrap: wrap;
        }

        .color-plate a {
            width: 30px;
            /* Increase size if needed */
            height: 30px;
            display: inline-block;
            border-radius: 50%;
            margin-right: 5px;
            border: 2px solid #fff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: transform 0.2s ease-in-out;
        }

        /* Ensure colors are visible */
        .color-plate a:nth-child(1) {
            background-color: #f00;
        }

        .color-plate a:nth-child(2) {
            background-color: #5a2ff9;
        }

        .color-plate a:nth-child(3) {
            background-color: #ff7856;
        }

        .color-plate a:nth-child(4) {
            background-color: #f92fd7;
        }

        .color-plate a:nth-child(5) {
            background-color: #2f94f9;
        }

        .color-plate a:nth-child(6) {
            background-color: #000;
        }

        .color-plate a:hover {
            transform: scale(1.2);
        }

        .modal-body .color-plate {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            padding: 15px;
        }

        .modal-content {
            overflow: visible;
        }

        .avatar-img {
            width: 100px;
            height: 181px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .d-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 50px;
            width: 50px;
            overflow: hidden;
            border-radius: 50%;
        }

        .d-avatar img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        #storiesSection .owl-item {
            /* width: 101px !important; */
            height: 196px !important;
        }

        .story-detail {
            height: 100px;
        }

        .owl-prev,
        .owl-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: #007bff;
            color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
        }

        .owl-prev {
            left: -50px;
        }

        .owl-next {
            right: -50px;
        }

        .story-create-item {
            position: relative;
            width: 100%;
            height: 225px;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            overflow: hidden;
        }

        .plus-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.8);
            color: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .ct-story {
            margin-top: 10px;
            font-weight: bold;
            color: #333;
        }
    </style>
@endpush
@section('content')
    <div class="container mb-md-4 my-4">
        <div class="row">
            @if(!auth('admin')->check())
                @include('partials.post_left_aside')
            @endif
            <section class="col-lg-9">
                <div class="row mx-n2 __min-h-200px">
                    <div class="col-lg-12 col-sm-12 order-3 order-lg-2">
                        @include('web-views.story.index')
                        @include('partials.create_post')
                    </div>
                
                    <div class="col-lg-12 col-sm-12 order-3 order-lg-2">
                        <div id="timeline-posts">
                            {{-- @foreach ($posts as $post) --}}
                                @php
                                    $user_reacts = json_decode($post->user_reacts, true);
                                @endphp
                                @include('partials.posts', [
                                    'type' => 'user_post',
                                    'post' => $post,
                                    'preview' => false,
                                ])
                            {{-- @endforeach --}}
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('web-views.modal')
@endsection
@push('script')

    @include('web-views.story.scripts')
    @include('partials.scripts')
@endpush
