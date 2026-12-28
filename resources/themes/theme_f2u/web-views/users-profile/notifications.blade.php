@extends('layouts.front-end.app')

@section('title', translate('coupons'))

@section('content')
    <div class="container py-3 py-md-5 user-profile-container">
        <div class="row g-4">
            @include('web-views.partials._profile-aside')

            <section class="col-lg-9 __customer-profile">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
                            <h5 class="fw-bold m-0 fs-5">
                                <i class="fas fa-bell me-2 text-primary"></i>
                                {{translate('notifications')}}
                            </h5>

                            <div class="d-flex gap-2">
                                @if(count($notifications) > 0)
                                    <form action="{{ route('notification.mark-all-as-read') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button id="markAllAsRead" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-check-double me-1"></i> {{translate('mark_all_as_read')}}
                                        </button>
                                    </form>
                                @endif
                                <button class="profile-aside-btn btn btn--primary px-3 py-1.5 d-lg-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7 9.81219C7 9.41419 6.842 9.03269 6.5605 8.75169C6.2795 8.47019 5.898 8.31219 5.5 8.31219C4.507 8.31219 2.993 8.31219 2 8.31219C1.602 8.31219 1.2205 8.47019 0.939499 8.75169C0.657999 9.03269 0.5 9.41419 0.5 9.81219V13.3122C0.5 13.7102 0.657999 14.0917 0.939499 14.3727C1.2205 14.6542 1.602 14.8122 2 14.8122H5.5C5.898 14.8122 6.2795 14.6542 6.5605 14.3727C6.842 14.0917 7 13.7102 7 13.3122V9.81219ZM14.5 9.81219C14.5 9.41419 14.342 9.03269 14.0605 8.75169C13.7795 8.47019 13.398 8.31219 13 8.31219C12.007 8.31219 10.493 8.31219 9.5 8.31219C9.102 8.31219 8.7205 8.47019 8.4395 8.75169C8.158 9.03269 8 9.41419 8 9.81219V13.3122C8 13.7102 8.158 14.0917 8.4395 14.3727C8.7205 14.6542 9.102 14.8122 9.5 14.8122H13C13.398 14.8122 13.7795 14.6542 14.0605 14.3727C14.342 14.0917 14.5 13.7102 14.5 13.3122V9.81219ZM12.3105 7.20869L14.3965 5.12269C14.982 4.53719 14.982 3.58719 14.3965 3.00169L12.3105 0.915687C11.725 0.330188 10.775 0.330188 10.1895 0.915687L8.1035 3.00169C7.518 3.58719 7.518 4.53719 8.1035 5.12269L10.1895 7.20869C10.775 7.79419 11.725 7.79419 12.3105 7.20869ZM7 2.31219C7 1.91419 6.842 1.53269 6.5605 1.25169C6.2795 0.970186 5.898 0.812187 5.5 0.812187C4.507 0.812187 2.993 0.812187 2 0.812187C1.602 0.812187 1.2205 0.970186 0.939499 1.25169C0.657999 1.53269 0.5 1.91419 0.5 2.31219V5.81219C0.5 6.21019 0.657999 6.59169 0.939499 6.87269C1.2205 7.15419 1.602 7.31219 2 7.31219H5.5C5.898 7.31219 6.2795 7.15419 6.5605 6.87269C6.842 6.59169 7 6.21019 7 5.81219V2.31219Z" fill="white"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="row g-3">
                            @forelse($notifications as $notification)
                                <div class="col-12">
                                    <div class="card notification-card border-0 p-3 mb-2 transition-300 hover-shadow {{ empty($notification->notificationSeenBy) ? 'unseen bg-light-subtle border-start border-4 border-primary' : 'bg-white' }} view-notification notification-data-view" data-notif='{{ json_encode($notification) }}'>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="notification-content w-100">
                                                <div class="d-flex align-items-start gap-3">
                                                    <div class="{{ empty($notification->notificationSeenBy) ? 'text-primary' : 'text-muted' }} mt-1">
                                                        <i class="fas fa-bell fa-lg"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        @if(!empty($notification->link))
                                                            <a href="{{ $notification->link }}" class="text-decoration-none">
                                                                <p class="mb-1 fw-bold">{!! $notification->title !!}
                                                                @if(empty($notification->notificationSeenBy))
                                                                    <span class="badge bg-primary ms-2 rounded-pill">{{ translate('New') }}</span>
                                                                @endif
                                                                </p>
                                                                <p class="mb-2">{!! $notification->description !!}</p>
                                                            </a>
                                                        @else
                                                            <p class="mb-1 fw-bold">{!! $notification->title !!}
                                                            @if(empty($notification->notificationSeenBy))
                                                                <span class="badge bg-primary ms-2 rounded-pill">{{ translate('New') }}</span>
                                                            @endif
                                                            </p>
                                                            <p class="mb-2">{!! $notification->description !!}</p>
                                                        @endif
                                                        <small class="text-muted d-flex align-items-center">
                                                            <i class="far fa-clock me-1"></i>
                                                            {{ $notification->created_at->diffForHumans() }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="text-center py-5 empty-state-container">
                                        <img src="{{ theme_asset('assets/img/svg_icon/Notification.svg') }}" alt="{{ translate('notification') }}" class="mb-4 animate-bounce" width="90">
                                        <h4 class="mb-3 text-muted">{{ translate('no_notification_found') }}</h4>
                                        <p class="text-muted opacity-75">{{ translate('you_don\'t_have_any_notification_yet') }}</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <style>
        .transition-300 {
            transition: all 0.3s ease;
        }
        .hover-shadow:hover {
            transform: translateY(-3px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important;
        }
        .animate-bounce {
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
    </style>
@endsection
