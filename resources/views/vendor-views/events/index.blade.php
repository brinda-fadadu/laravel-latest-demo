@extends('layouts.back-end.app-seller')
@section('title', translate('events'))
@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">

        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/inhouse-product-list.png') }}" alt="">
                {{ translate('events') }}
                <span class="badge badge-soft-dark radius-50 fz-14 ml-1">
                    {{ $eventList->total() }}
                </span>
            </h2>
        </div>


        <div class="row mt-20">
            <div class="col-md-12">
                <div class="card">
                    <div class="px-3 py-4">
                        <div class="row align-items-center">
                            <div class="col-lg-4">
                                <form action="{{ url()->current() }}" method="GET">
                                    <div class="input-group input-group-custom input-group-merge">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="tio-search"></i>
                                            </div>
                                        </div>
                                        <input id="datatableSearch_" type="search" name="searchValue"
                                               class="form-control"
                                               placeholder="{{ translate('search_by_event_name') }}"
                                               aria-label="Search events"
                                               value="{{ request('searchValue') }}">

                                        <button type="submit" class="btn btn--primary">{{ translate('search') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="col-lg-8 mt-3 mt-lg-0 d-flex flex-wrap gap-3 justify-content-lg-end">
                                <a href="{{ route('vendor.events.create') }}" class="btn btn--primary">
                                    <i class="tio-add"></i>
                                    <span class="text">{{ translate('add_new_event') }}</span>
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="datatable"
                               class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                            <thead class="thead-light thead-50 text-capitalize">
                                <tr>
                                    <th>{{ translate('SL') }}</th>
                                    <th class="text-capitalize">{{ translate('event_title') }}</th>
                                    <th class="text-left text-capitalize">{{ translate('description') }}</th>
                                    <th class="text-left text-capitalize">{{ translate('event_date_time') }}</th>
                                    <th class="text-left text-capitalize">{{ translate('location') }}</th>
                                    <th class="text-right">{{ translate('action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eventList as $key => $event)
                                    <tr>
                                        <th scope="row">{{ $eventList->firstItem() + $key }}</th>
                                        <td class="text-left">
                                            <a href="{{ route('vendor.events.show', [$event['id']]) }}"
                                               class="media align-items-center gap-2">
                                                <img src="{{ asset('storage/events/banner/' . $event->banner) }}"
                                                     class="avatar border object-fit-cover" alt="">
                                                <div>
                                                    <div class="media-body title-color hover-c1">
                                                        {{ $event['title'] }}
                                                    </div>
                                                </div>
                                            </a>
                                        </td>
                                        <td class="text-left">
                                            {!! Str::limit($event['description'], 50) !!}
                                        </td>

                                        <td class="text-left align-middle">
                                            <div class="d-flex align-items-center gap-2">
                                                @if($event->is_recurring)
                                                    <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($event->next_recurring_date)->setTimezone($event->timezone)->format('M d Y  H:i A') }}</span>
                                                    <span class="badge bg-warning text-dark" title="Recurring Event">
                                                        <i class="tio-repeat nav-icon me-1"></i>
                                                    </span>
                                                @else
                                                    <span class="fw-semibold text-dark">{{ $event->admin_event_time->format('M d Y  H:i A') }}</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="text-left">
                                            {{ $event['location'] }}
                                        </td>

                                        <td class="text-right" style="float: right">
                                            <div class="d-flex justify-content-center gap-2">

                                                <a class="btn btn-outline-info btn-sm square-btn"
                                                   title="{{ translate('view') }}"
                                                   href="{{ route('vendor.events.show', [$event['id']]) }}">
                                                    <i class="tio-invisible"></i>
                                                </a>

                                                <a class="btn btn-outline--primary btn-sm square-btn"
                                                   title="{{ translate('edit') }}"
                                                   href="{{ route('vendor.events.edit', $event['id']) }}">

                                                    <i class="tio-edit"></i>
                                                </a>
                                                <span class="btn btn-outline-danger btn-sm square-btn delete-data"
                                                      title="{{ translate('delete') }}"
                                                      data-id="event-{{ $event['id'] }}">
                                                    <i class="tio-delete"></i>
                                                </span>
                                            </div>
                                            <form action="{{ route('vendor.events.destroy', [$event['id']]) }}"
                                                  method="post" id="event-{{ $event['id'] }}">
                                                @csrf @method('delete')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive mt-4">
                        <div class="px-4 d-flex justify-content-lg-end">
                            {{ $eventList->links() }}
                        </div>
                    </div>

                    @if (count($eventList) == 0)
                        @include(
                            'layouts.back-end._empty-state',
                            ['text' => 'no_events_found'],
                            ['image' => 'default']
                        )
                    @endif
                </div>
            </div>
        </div>

    </div>
@endsection
@push('script_2')
@endpush
