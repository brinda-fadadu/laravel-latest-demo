@extends('layouts.back-end.app')

@section('title', translate('activity_List'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/packaging.svg') }}" width="20" alt="">
                {{ translate('activity_List') }}
            </h2>
        </div>
        <div class="card">
            <div class="card-header flex-wrap gap-10">
                <div class="px-sm-3 py-4 flex-grow-1">
                    @include('partials.reports._date-filter-form')
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <div class="d-flex flex-wrap"></div>
                <div class="table-responsive datatable-custom">
                    <table
                           class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                        <thead class="thead-light thead-50 text-capitalize">
                            <tr>
                                <th>{{ translate('no') }}</th>
                                <th>{{ translate('description') }}</th>
                                <th>{{ translate('type') }}</th>
                                <th>{{ translate('actor') }}</th>
                                <th>{{ translate('date') }}</th>
                                <th>{{ translate('action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activities as $activity)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ Str::limit(strip_tags($activity->description), 50) }}</td>
                                    <td>{{ $activity->log_name }}</td>
                                    <td>{{ $activity->causer?->name }}
                                        <br>
                                        <span class="text-muted">{{ $activity->causer?->email }}</span>
                                    </td>
                                    <td>{{ date('M d, Y H:i:s', strtotime($activity->created_at)) }}</td>
                                    <td class="text-center">
                                        <a class="btn btn-outline--primary square-btn btn-sm mr-1"
                                           title="{{ translate('view') }}"
                                           href="{{ route('admin.activities.show', [$activity->id]) }}">
                                            <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/eye.svg') }}"
                                                 class="svg" alt="">
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="table-responsive mt-4">
                        <div class="d-flex justify-content-lg-end">
                            {{ $activities->appends(request()->all())->links() }}
                        </div>
                    </div>
                    @if (count($activities) == 0)
                        @include(
                            'layouts.back-end._empty-state',
                            ['text' => 'no_activity_found'],
                            ['image' => 'default']
                        )
                    @endif
                </div>
            </div>
        </div>

    </div>
@endsection
