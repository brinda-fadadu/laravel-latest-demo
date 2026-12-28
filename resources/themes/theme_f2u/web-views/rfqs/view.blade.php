@extends('layouts.front-end.app')

@section('title', translate('View_Your_Request'))

@push('css_or_js')
    <style>
        .info-label {
            font-weight: bold;
            color: #6c757d;
        }
    </style>
@endpush

@section('content')
<div class="container py-2 py-md-4 p-0 p-md-2 user-profile-container px-5px">
    <div class="row">
        @include('web-views.partials._profile-aside')
        <section class="col-lg-9 __customer-profile customer-profile-wishlist px-0">
            <div class="mb-3 d-lg-none text-right">
                <button class="profile-aside-btn btn btn--primary px-2 rounded px-2 py-1">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <div class="card __card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <h5 class="mb-0 fs-16 font-bold">{{ translate('View Your Request') }}</h5>
                        @if ($rfq->status !== 'closed')
                            <a href="{{ route('sourcing.rfqs.edit', ['rfq' => $rfq->id]) }}" class="btn btn-sm btn--primary">
                                <i class="fas fa-edit me-1"></i> {{ translate('Edit') }}
                            </a>
                        @endif
                    </div>

                    <table class="table __table __table-2 text-center">
                        <tbody>
                            <tr id="rfq-row">
                                <td>
                                    <div class="left-content-card text-start">
                                        <span class="d-block fs-13 font-semibold">
                                            <span class="mr-3" id="rfq-date">{{ \Carbon\Carbon::parse($rfq->created_at)->format('d/m/Y') }}</span>
                                            <span id="rfq-code">{{ str_pad($rfq->id, 6, '0', STR_PAD_LEFT) }}</span>
                                        </span>

                                        <div class="d-flex align-items-start mt-2">
                                            <div class="mr-3">
                                                <img src="{{ $rfq->full_path ?? dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}" alt="cart" id="rfq-image" class="mr-3 rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                            </div>

                                            <div class="info">
                                                <span class="d-block fs-13 font-semibold" id="rfq-name">{{ $rfq->product_name }}</span>

                                                <div class="full-text" style="display: none;" id="rfq-details">
                                                    <span class="d-block fs-13 font-semibold">{{ $rfq->detailed_requirements }}</span>
                                                </div>
                                                <a id="rfq-edit" href="{{ route('sourcing.rfqs.edit', $rfq->id) }}" class="fs-13 font-semibold text-primary edit-inline btn-edit">{{ translate('Edit') }}</a>
                                                <p>
                                                    <button class="btn btn--primary mt-1 btn-close-quote" onclick="closeRfq({{$rfq->id}})"  style="min-width: 140px;" type="button">
                                                        <span class="btn-text">{{ translate('Close Request') }}</span>
                                                        <span class="btn-loader d-none">
                                                            <i class="fas fa-spinner fa-spin"></i>
                                                        </span>
                                                    </button>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="info text-start" id="rfq-qty">
                                        <span class="d-block fs-13 font-semibold">{{ $rfq->qty }} {{ ucfirst($rfq->qty_type) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="info text-start">
                                        <span class="d-block fs-13 font-semibold" id="rfq-quotes">{{ $rfq->quotes->count() }} {{ translate('Quote') }}</span>
                                        <span class="d-block fs-13 font-semibold text-success" id="rfq-new-quotes">
                                            {{ $rfq->quotes->where('status', 'new')->count() }} {{ translate('New') }}/
                                            {{ $rfq->quotes->where('status', 'approved')->count() }} {{ translate('Approved') }}/
                                            {{ $rfq->quotes->where('status', 'rejected')->count() }} {{ translate('Rejected') }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="info text-start">
                                        <span class="d-block fs-13 font-semibold" id="rfq-status">{{ ucfirst($rfq->status) }}</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- Quotes Table --}}
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <h6 class="mb-0">{{ translate('Quotes Received') }}</h6>
                    </div>
                    <table class="table table-bordered" id="comparison-quote-table">
                        <thead>
                            <tr>
                                <td width="15%"></td>
                                @foreach($rfq->quotes as $quote)
                                <td>
                                    <div class="flex flex-column items-center">
                                        {{ $quote->seller->shop->name }}<br>
                                        <button class="btn btn--primary mt-1 btn-sm open-chat" data-toggle="modal" data-target="#dynamic_chatting_modal" data-user-type="customer" data-chat-type="quote">
                                            {{ translate('Chat') }}
                                        </button>
                                    </div>
                                </td>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ translate('Product') }}</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>{{ translate('Product Information') }}</strong></td>
                            </tr>
                            <tr>
                                <td>{{ translate('Unit Price') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ "$" . number_format($quote->unit_price, 2) }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>{{ translate('Shipping Price') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ ucfirst($quote->shipping_expense) }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>{{ translate('Brief') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ $quote->what_can_you_offer }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>{{ translate('Why us?') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ $quote->why_you }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>{{ translate('Amount') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ $quote->amount }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td colspan="2"><strong>{{ translate('Vendor Information') }}</strong></td>
                            </tr>
                            <tr>
                                <td>{{ translate('Business Type') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ $quote->seller->shop?->businessCategory?->name }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>{{ translate('Primary Metric') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ $quote->seller->shop?->primary_metric }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>{{ translate('Secondary Metric') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ $quote->seller->shop?->secondary_metric }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>{{ translate('Categories') }}</td>
                                @foreach($rfq->quotes as $quote)
                                <td>{{ implode(', ', $quote->product?->ordered_categories->pluck('name')->toArray()) }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td></td>
                                @foreach($rfq->quotes as $quote)
                                <td>
                                    @if (strtolower($quote->status) === 'pending')
                                    <form id="approval-of-quotation-form" action="{{ route('sourcing.quotes.approve', $quote->id)}}" method="POST">
                                        @csrf
                                        <button id="btn-approve-{{$quote->id}}" class="btn btn-sm btn-primary" onclick="approveQuotation({{$quote->id}})" type="button">
                                            {{ translate('Approve') }}
                                        </button>
                                    </form>
                                    <form id="reject-of-quotation-form" action="{{ route('sourcing.quotes.reject')}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quote_id" value="{{$quote->id}}">
                                        <button id="btn-reject-{{$quote->id}}" class="btn btn-sm btn-danger btn-reject ml-2" onclick="rejectQuotation({{$quote->id}})" data-quote_id="{{$quote->id}}">
                                            {{ translate('Reject') }}
                                        </button>
                                    </form>
                                    @else
                                    <strong>{{ $quote->status }}</strong>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

@include('layouts.front-end.partials.modal._dynamic-chatting')

@endsection

<script>
    const approveQuotation = (id) => {

        const button = document.getElementById(`btn-approve-${id}`);
        button.disabled = true;

        const form = document.getElementById('approval-of-quotation-form');

        form.submit();

        button.disabled = false;
    }

    const rejectQuotation = (quote_id) => {

        //let quote_id = $(this).data('quote_id');
        let reject_url = $('#reject-quote-url').data('url');

        $('.btn-reject').prop('disabled', true);
        $('.btn-approve').prop('disabled', true);
        
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
            },
            url: reject_url,
            type: 'POST',
            data: {
                id: quote_id
            },
            success: function (response) {
                toastr.success(response?.message);

                window.location.reload();
            }
        });
    }

    const closeRfq = (id) => {
        let close_url = $('#update-rfq-url').data('url');

         Swal.fire({
            title: 'Close Request',
            text: 'Are you sure you want to close this Request?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                let close_url = $('#update-rfq-url').data('url');

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                        Accept: 'application/json',
                    },
                    url: close_url,
                    type: 'PUT',
                    data: {
                        id: id,
                        status: 'closed'
                    },
                    success: function(response) {
                        $.ajax({
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                                Accept: 'application/json',
                            },
                            url: close_url,
                            type: 'PUT',
                            data: {
                                id: id,
                                status: 'closed'
                            },
                            success: function(response) {
                                toastr.success(response?.message);
                                window.location.href = '/sourcing/rfqs'
                            }
                        })
                    }
                })
            }
        })
    }
</script>