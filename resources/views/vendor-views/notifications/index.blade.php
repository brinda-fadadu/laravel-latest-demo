@extends('layouts.back-end.app-seller')

@section('title', 'Notifications')

@push('css_or_js')
<style>
    .notification-card {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        margin-bottom: 10px;
    }
    
    .notification-card.unseen {
        border-left: 4px solid var(--primary);
    }
    
    .notification-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .unseen .notification-icon {
        background-color: rgba(var(--primary-rgb), 0.1);
        color: var(--primary);
    }
    
    .seen .notification-icon {
        background-color: #f5f5f5;
        color: #6c757d;
    }
    
    .notification-time {
        font-size: 12px;
        color: #6c757d;
    }
    
    .empty-notification {
        padding: 3rem 0;
    }
    
    .empty-notification img {
        opacity: 0.7;
        max-width: 150px;
        margin-bottom: 1.5rem;
    }
</style>
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h1 class="page-header-title d-flex align-items-center gap-2">
                        <i class="tio-notifications text-primary"></i>
                        <span>{{ __('Notifications') }}</span>
                    </h1>
                    <p class="text-muted">{{ __('Stay updated with your latest activities') }}</p>
                </div>
                
                @if($notifications->count() > 0)
                <div>
                    <form action="{{ route('vendor.notification.mark-all-as-read') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="tio-checkmark-circle mr-1"></i> {{ __('Mark all as read') }}
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        <!-- End Page Header -->

        <div class="card">
            <div class="card-header">
                <div class="row justify-content-between align-items-center flex-grow-1">
                    <div class="col">
                        <h5 class="d-flex align-items-center gap-2">
                            <i class="tio-notification-outlined"></i>
                            {{ __('Notification List') }}
                        </h5>
                    </div>
                    
                    <div class="col-auto">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary px-2 dropdown-toggle" type="button" data-toggle="dropdown">
                                <i class="tio-filter-outlined"></i> {{ __('Filter') }}
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('vendor.notification.notification', ['filter' => 'all']) }}">{{ __('All') }}</a>
                                <a class="dropdown-item" href="{{ route('vendor.notification.notification', ['filter' => 'unseen']) }}">{{ __('Unseen') }}</a>
                                <a class="dropdown-item" href="{{ route('vendor.notification.notification', ['filter' => 'seen']) }}">{{ __('Seen') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($notifications as $notification)
                        <div class="col-12">
                            <div class="card notification-card p-3 {{ empty($notification->notificationSeenBy) ? 'unseen' : 'seen' }} view-notification notification-data-view" data-notif='{{ json_encode($notification) }}'>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="flex-grow-1">
                                        @if(!empty($notification->link))
                                            <a href="{{ $notification->link }}" class="text-decoration-none">
                                                <h6 class="mb-1 font-weight-bold">{!! $notification->title !!}</h6>
                                                <p class="mb-1 text-muted">{!! $notification->description !!}</p>
                                            </a>
                                        @else
                                            <h6 class="mb-1 font-weight-bold">{!! $notification->title !!}</h6>
                                            <p class="mb-1 text-muted">{!! $notification->description !!}</p>
                                        @endif
                                        <div class="d-flex align-items-center justify-content-between mt-2">
                                            <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                                            @if(empty($notification->notificationSeenBy))
                                                <span class="badge badge-soft-primary">{{ __('New') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-notification text-center">
                                <img src="{{ theme_asset('assets/img/svg_icon/Notification.svg') }}" alt="{{ translate('notification') }}" class="img-fluid">
                                <h5 class="mb-2 font-weight-bold">{{ translate('no_notification_found') }}</h5>
                                <p class="text-muted">{{ translate('you_don\'t_have_any_notification_yet') }}</p>
                                <button class="btn btn-primary mt-3">{{ __('Refresh') }}</button>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            
            @if($notifications->count() > 0)
            <div class="card-footer border-0 pt-0">
                <div class="d-flex justify-content-center">
                    {!! $notifications->links() !!}
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection