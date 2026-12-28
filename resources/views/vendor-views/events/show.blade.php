@extends('layouts.back-end.app-seller')

@section('title', translate('event_details'))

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
        <div class="card card-top-bg-element">
            <div class="card-body">
                <div>
                    <div class="media flex-nowrap flex-column flex-sm-row gap-3 flex-grow-1 align-items-center align-items-md-start">
                        <div class="d-flex flex-column align-items-center __min-w-165px">
                            <div class="position-relative">
                                <a class="aspect-1 float-left overflow-hidden"
                                   href="{{ asset('storage/events/banner/'.  $event->banner) }}"
                                   data-lightbox="product-gallery-{{ $event->id }}">
                                    <img class="avatar avatar-170 rounded-0 img-fit"
                                         src="{{ asset('storage/events/banner/'.  $event->banner) }}"
                                         alt="">
                                </a>
                            </div>
                        </div>

                        <div class="d-block flex-grow-1 w-max-md-100">
                            <div class="d-flex flex-wrap justify-content-between align-items-center">

                                <ul class="nav nav-tabs w-fit-content mb-2">

                                </ul>
                                <div class="pb-4 " >
                                    <a href="{{ route('vendor.events.edit', [$event->id]) }}" class="btn btn-sm btn--primary">{{translate('Edit')}} <i class="tio-edit"></i> </a>
                                </div>
                            </div>

                            <div class="d-block mt-5">

                                <div class="lang-form" id="event-form">
                                    <div class="d-flex">
                                        <h2 class="pb-1 text-gulf-blue">{{ $event->title }}</h2>
                                    </div>
                                    <hr>
                                    <div class="">
                                        <label class="text-gulf-blue font-weight-bold"> {{ translate('event_date_time').' : ' }}</label>
                                        
                                        @if($event->is_recurring)
                                            {{ \Carbon\Carbon::parse($event->next_recurring_date)->setTimezone($event->timezone)->format('d M Y  H:i A') }}
                                        @else
                                            {{ $event->admin_event_time->format('d M Y  H:i A') }}
                                        @endif
                                        <br>
                                        <label class="text-gulf-blue font-weight-bold"> {{ translate('event_location').' : ' }}</label>
                                        {{ $event->location }}
                                        <br>
                                        <label class="text-gulf-blue font-weight-bold"> {{ translate('privacy').' : ' }}</label>
                                        <span class="__badge badge {{ $event->privacy == 'public' ? 'badge-soft-success' : 'badge-soft-danger' }}">
                                            {{ ucfirst($event->privacy) }}
                                        </span>
                                        <br>
                                        <label class="text-gulf-blue font-weight-bold">{{ translate('description').' : ' }}</label>
                                        <div class="rich-editor-html-content">
                                            {!! $event->description !!}
                                        </div>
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
@endsection
@push('script')
    <script>
        'use strict';

    </script>
@endpush
