@extends('layouts.back-end.app')
@section('title', translate('activity_Details'))

@section('content')
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="mb-4">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/packaging.svg') }}" width="22" alt="">
                {{ translate('activity_Details') }}
            </h2>
        </div>

        <!-- Card -->
        <div class="card shadow-sm">
            <div class="card-body">

                <div class="detail-section">
                    <h6 class="detail-label">{{ translate('description') }}</h6>
                    <p class="detail-value">{{ $activity->description }}</p>
                </div>

                <div class="detail-section">
                    <h6 class="detail-label">{{ translate('type') }}</h6>
                    <p class="detail-value">{{ $activity->log_name }}</p>
                </div>

                <div class="detail-section">
                    <h6 class="detail-label">{{ translate('actor') }}</h6>
                    <p class="detail-value">
                        {{ $activity->causer?->name ?? translate('N/A') }}
                        @if ($activity?->causer_type)
                            (<strong>{{ class_basename($activity->causer_type) }}</strong>)
                        @endif
                    </p>
                    <p class="detail-value">{{ $activity->causer?->email }}</p>
                </div>

                <div class="detail-section">
                    <h6 class="detail-label">{{ translate('date') }}</h6>
                    <p class="detail-value">{{ date('M d, Y H:i:s', strtotime($activity->created_at)) }}</p>
                </div>

                <!-- Changes -->
                <div class="detail-section">
                    <h6 class="detail-label mb-3">{{ translate('changes') }}</h6>

                    @if ($activity?->properties->count() > 0)
                        @foreach ($activity->properties as $key => $value)
                            <div class="log-block mb-3">
                                <strong class="log-title">{{ ucfirst($key) }}:</strong>
                                <pre class="log-json">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">{{ translate('N/A') }}</p>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
@push('css_or_js')
    <style>
        .detail-section {
            padding: 16px 0;
            border-bottom: 1px solid #e6e6e6;
        }

        .detail-section:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            font-size: 0.95rem;
            color: #333;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .detail-value {
            font-size: 0.97rem;
            color: #555;
        }

        .log-block {
            background: #f9fafb;
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 6px;
        }

        .log-title {
            margin-bottom: 8px;
            display: block;
            color: #222;
        }

        .log-json {
            background: #1e1e1e;
            color: #c9d1d9;
            padding: 12px;
            border-radius: 6px;
            white-space: pre-wrap;
            font-size: 0.85rem;
        }
    </style>
@endpush
