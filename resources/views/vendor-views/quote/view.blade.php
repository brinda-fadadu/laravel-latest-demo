@extends('layouts.back-end.app-seller')

@section('title', translate('Quote Details'))

@push('css_or_js')
    <link href="{{ dynamicAsset('public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <style>
        .view-label {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .view-value {
            margin-bottom: 15px;
        }
        .img-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
    </style>
@endpush

@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize">{{ translate('RFQ Details') }}</h2>
    </div>

    <div class="card p-3">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-start gap-4">
        
                <div class="m-4">
                    @if(!empty($rfq->full_path))
                        <img src="{{ dynamicAsset(path: $rfq->full_path) }}" 
                             alt="cart" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}" 
                             alt="cart" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                    @endif
                </div>
        
                <div class="flex-grow-1">
                    @if($rfq)
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="info-label">{{ translate('Product Name') }}</div>
                                <p>{{ $rfq->product_name }}</p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="info-label">{{ translate('respond_by') }}</div>
                                <p>{{ \Carbon\Carbon::parse($rfq->date_required)->toFormattedDateString() }}</p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="info-label">{{ translate('Sourcing Quantity') }}</div>
                                <p>{{ $rfq->qty }} {{ ucfirst($rfq->qty_type) }}</p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="info-label">{{ translate('Frequency') }}</div>
                                <p>{{ ucfirst(str_replace('_', ' ', $rfq->frequency)) }}</p>
                            </div>
                            <div class="col-12 mb-2">
                                <div class="info-label">{{ translate('Detailed Requirements') }}</div>
                                <div>{!! $rfq->detailed_requirements !!}</div>
                            </div>
                
                            @if($rfq->files && count($rfq->files))
                                <div class="col-12 mb-2">
                                    <div class="info-label">{{ translate('Attachments') }}</div>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($rfq->files as $file)
                                            <a href="{{ asset('storage/' . $file->path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-download"></i> {{ basename($file->path) }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-danger">RFQ data is not available.</p>
                    @endif
                </div>                
        
            </div>
        </div>        
    </div>

    <div class="mb-3 mt-4">
        <h2 class="h1 mb-0 text-capitalize">{{ translate('Quote Details') }}</h2>
    </div>

    <div class="card p-3">
        <div class="card-body">
            <div class="row justify-content-center">
                <div class="col-sm-12 col-md-9">
                      <div class="view-section">
                        <div class="view-label">{{ translate('Store name') }}</div>
                        <div class="view-value">{!! $quote->seller->shop->name ?? 'N/A' !!}</div>
                    </div>
                    <div class="view-section">
                        <div class="view-label">{{ translate('What can you offer') }}</div>
                        <div class="view-value">{!! $quote->what_can_you_offer !!}</div>
                    </div>

                    <div class="view-section">
                        <div class="view-label">{{ translate('Why You') }}</div>
                        <div class="view-value">{!! $quote->why_you !!}</div>
                    </div>

                    <div class="view-section">
                        <div class="view-label">{{ translate('Price') }}</div>
                        <div class="view-value">{{ number_format($quote->unit_price, 2) }}</div>
                    </div>

                    <div class="view-section">
                        <div class="view-label">{{ translate('Amount') }}</div>
                        <div class="view-value">{{ $quote->amount }}</div>
                    </div>

                    <div class="view-section">
                        <div class="view-label">{{ translate('Quantity Type') }}</div>
                        <div class="view-value">{{ $quote->qty_type ? ucfirst($quote->qty_type) : 'N/A' }}</div>
                    </div>

                    <div class="view-section">
                        <div class="view-label">{{ translate('Product') }}</div>
                        <div class="view-value">
                            <a href="{{route('product',$quote->product->slug)}}" target="_blank" class="product-name">
                                {{ $quote->product->name ?? 'N/A' }}
                            </a>
                        </div>

                    <div class="view-section">
                        <div class="view-label">{{ translate('Shipping Expense') }}</div>
                        <div class="view-value">{{ ucfirst($quote->shipping_expense) }}</div>
                    </div>

                    <div class="view-section">
                        <div class="view-label">{{ translate('Uploaded Image') }}</div>
                        @if($quote->quote_image)
                            <img class="img-preview" src="{{ dynamicAsset('storage/' . $quote->quote_image) }}" alt="Uploaded Image">
                        @else
                            <p class="text-muted">{{ translate('No image uploaded.') }}</p>
                        @endif
                    </div>

                    <div class="mt-4">
                        @if(strtolower($quote->status) === 'pending')
                            <a href="{{ route('vendor.sourcing.quote.edit', $quote->id) }}" class="btn btn--primary">{{ translate('Edit') }}</a>
                        @endif
                        <a href="{{ route('vendor.sourcing.quote.index') }}" class="btn btn-secondary">{{ translate('Back to List') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection