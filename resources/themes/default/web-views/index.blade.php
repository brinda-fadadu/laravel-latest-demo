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
@endpush
@section('content')
    <div class="mainbox">
        {{-- <img src="{{ asset('storage/events/banner/' . $event->banner) }}" alt="Event Banner" class="top-left-box"> --}}
        <div class="box-container event">
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                    <div class="discuss-wrap">
                        @php
                            $user_reacts = json_decode($post->user_reacts, true);
                        @endphp
                        @include('partials.posts', ['post' => $post, 'preview' => false])
                    </div><!--  Single Entry End -->
                </div>
            </div>
        </div>
    </div>
    @include('web-views.modal')
@endsection
@push('script')
@include('partials.scripts')
@endpush
