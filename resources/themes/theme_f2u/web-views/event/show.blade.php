@extends('layouts.front-end.app')
@section('title', ($event->title ?? 'Event') . ' | ' . translate('event_details'))

@push('css_or_js')
    <x-seo-meta
        title="{{ $event->title ?? 'Event' }} | {{ translate('event_details') }}"
        description="{{ !empty($event->description) ? Str::limit(strip_tags($event->description), 160) : 'Join us for ' . ($event->title ?? 'this event') . ' on ' . \Carbon\Carbon::parse($event->event_date ?? now())->format('F j, Y') . ' at ' . ($event->location ?? 'our venue') . '. Don\'t miss this exciting event!' }}"
        image="{{ isset($event->banner) ? asset('storage/events/banner/' . $event->banner) : ($web_config['web_logo']['path'] ?? '') }}"
        url="{{ route('events.show', $event->id ?? 0) }}"
        keywords="{{ $event->title ?? 'event' }}, event, {{ $event->location ?? 'community' }}, {{ \Carbon\Carbon::parse($event->event_date ?? now())->format('F Y') }}, community event, local event, workshop, networking, learning, community gathering, {{ $web_config['company_name'] }}"
        author="{{ ($event->seller->f_name ?? '') . ' ' . ($event->seller->l_name ?? '') }}"
        site_name="{{ $web_config['company_name'] }}"
        type="event"
        locale="en_US"
    />

    {{-- Event Specific Open Graph Tags --}}
    <meta property="event:start_time" content="{{ \Carbon\Carbon::parse($event->event_date . ' ' . $event->event_time)->toISOString() }}">
    <meta property="event:location" content="{{ $event->location }}">
    <meta property="event:organizer" content="{{ $event->seller->f_name . ' ' . $event->seller->l_name }}">

    {{-- Additional Meta Tags --}}
    <meta name="theme-color" content="#28a745">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $event->title }}">
    <meta name="msapplication-TileColor" content="#28a745">
    <meta name="msapplication-config" content="/browserconfig.xml">

@endpush

@section('content')
<?php
    $tz = session('user_timezone', 'UTC');
?>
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
                    <div class="content align-items-start">
                        <h1>{{ $event->title }}</h1>
                        @if ($event->is_recurring)
                            <p><strong>{{ $recurr_message }}</strong></p>
                        @else
                            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date.' '.$event->event_time)->setTimezone($tz)->format('M d, Y') }}</p>
                        @endif
                        <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->event_date.' '.$event->event_time)->setTimezone($tz)->format('g:i A') }}</p>
                        <p><strong>Location:</strong> {{ $event->location }}</p>
                        <p><strong>Description:</strong></p>
                        {!! $event->description !!}
                        <x-clipboard value="{{ route('events.show', $event->id) }}" elementId="event-{{ $event->id }}">
                            <x-slot name="body">
                                <button
                                        type="button"
                                        class="btn btn-outline-primary ml-1">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Copy
                                    Link
                                </button>
                            </x-slot>
                        </x-clipboard>
                        <x-share url="{{ route('events.show', $event->id) }}" />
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
