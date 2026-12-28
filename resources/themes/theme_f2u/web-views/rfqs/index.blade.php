@extends('layouts.front-end.app')

@section('title', translate('rfq'))

@push('css_or_js')
    <style>
        .tab-link {
            padding: 6px 10px;
            color: #333;
            border-bottom: 2px solid transparent;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .tab-link:hover {
            color: var(--green);
            border-bottom: 2px solid var(--green);
        }

        .active-tab {
            color: var(--green);
            border-bottom: 2px solid var(--green);
            font-weight: bold;
        }

          /* Fix for nested scrollable content */
        .modal-body {
            max-height: calc(100vh - 210px);
            overflow-y: auto;
        }

        /* Prevent background scroll when modal is open */
        body.modal-open {
            overflow: hidden;
            position: fixed;
            width: 100%;
        }
    </style>
@endpush

@section('content')
    <div class="modal fade" id="find-your-next-supplier-modal" tabindex="-1" aria-labelledby="toggle-modal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow-lg" id="open-to-public-modal-content">
                <div class="modal-header border-0 pb-0 d-flex justify-content-end"></div>
                <div class="modal-body px-4 px-sm-5">
                    <div class="d-flex flex-column gap-2 mb-2">
                        <h4 class="title mb-3">{{ translate('Find you next supplier') }}</h4>
                        <div class="messager d-block fs-15">
                            {{ translate('Are you in need of fresh produce or looking for reliable source to meet your supply demand') }}?
                            <br />
                            <br />
                            {{ translate('You\'ve come to the right place! Here, we connect requester with trusted suppliers to ensure you have consistent
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            access to high-quality produce. Whether you\'re a retailer, restaurant, or another producer, our network is designed 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            to cater to your specific needs.') }}
                            <br />
                            <br />
                            {{ translate('How it works') }}
                            <ol>
                                <li>
                                    {{ translate('Submit Your Request: Fill out your simple form detailing your produce needs, including types, quantities and delivery preferrences.') }}
                                </li>
                                <li>
                                    {{ translate('Connect with Suppliers: We\'ll match you with suppliers who meet your criteria, ensuring you have options that suit your requirements.') }}
                                </li>
                                <li>
                                    {{ translate(' Build Lasting Relationship: Establish ongoing partnership with trusted suppliers for your futuer produce needs.') }}
                                </li>
                            </ol>
                            {{ translate('Start connecting with the right sources today') }}
                        </div>
                    </div>
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn--primary min-w-120 mt-3" data-dismiss="modal">
                            {{ translate('ok') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-2 py-md-4 p-0 p-md-2 user-profile-container px-5px">
        <div class="row">
            @include('web-views.partials._profile-aside')
            <section class="col-lg-9 __customer-profile customer-profile-wishlist px-0">
                @include('web-views.partials._sourcing-inline-menu')
                <div class="mb-3 d-lg-none text-right">
                    <button class="profile-aside-btn btn btn--primary px-2 rounded px-2 py-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15"
                             fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="... [SVG path remains unchanged] ..."
                                  fill="white" />
                        </svg>
                    </button>
                </div>
                <div class="card __card h-100">
                    <div class="card-body">
                        @include('web-views.partials._notifications')
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <h5 class="mb-0 fs-16 font-bold">{{ translate('Sourcing Request') }}</h5>
                            <a href="{{ route('sourcing.rfqs.create') }}"
                               class="btn btn--primary btn-sm font-semibold float-end text-capitalize">
                                {{ translate('create') }}
                            </a>
                        </div>

                        @include('web-views.partials._sourcing-search-form')

                        @if ($rfqs->count() > 0)
                            <div class="table-responsive">
                                <table class="table __table __table-2 text-center">
                                    <thead class="thead-light fs-13 font-semibold">
                                        <tr>
                                            <td><span
                                                      class="d-block spandHeadO text-start text-capitalize">{{ translate('details') }}</span>
                                            </td>
                                            <td><span
                                                      class="d-block spandHeadO text-start text-capitalize">{{ translate('qty') }}</span>
                                            </td>
                                            <td><span
                                                      class="d-block spandHeadO text-start text-capitalize">{{ translate('quote_qty') }}</span>
                                            </td>
                                            <td><span
                                                      class="d-block spandHeadO text-start text-capitalize">{{ translate('status') }}</span>
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rfqs as $rfq)
                                            <tr class="rfq-row" data-id="{{ $rfq->id }}">
                                                <td>
                                                    <div class="left-content-card text-start">
                                                        <!-- Header info -->
                                                        <span class="d-block fs-13 font-semibold">
                                                            <span
                                                                  class="mr-3">{{ \Carbon\Carbon::parse($rfq->created_at)->format('M d Y') }}</span>
                                                            <span>{{ str_pad($rfq->id, 6, '0', STR_PAD_LEFT) }}</span>
                                                        </span>

                                                        <!-- Image + content -->
                                                        <div class="d-flex align-items-start mt-2">
                                                            <div class="mr-3">
                                                                @if (!empty($rfq->full_path))
                                                                    <img src="{{ dynamicAsset(path: $rfq->full_path) }}"
                                                                         alt="cart"
                                                                         class="mr-3 rounded-circle"
                                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                                @else
                                                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}"
                                                                         alt="cart"
                                                                         class="mr-3 rounded-circle"
                                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                                @endif
                                                            </div>

                                                            <div class="info">
                                                                <span class="d-block fs-13 font-semibold">
                                                                    {{ \Str::words($rfq->product_name, 3) }}
                                                                </span>

                                                                <!-- Hidden full text -->
                                                                <div class="full-text" style="display: none;">
                                                                    <span
                                                                          class="d-block fs-13 font-semibold">{{ $rfq->detailed_requirements }}</span>
                                                                </div>

                                                                <!-- Actions -->
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <a href="{{ route('sourcing.rfqs.show', $rfq->id) }}"
                                                                       class="view-more fs-13 font-semibold text-primary">View
                                                                        more...</a>
                                                        
                                                                    @if ($rfq->status !== 'closed')
                                                                        <a href="{{ route('sourcing.rfqs.edit', $rfq->id) }}"
                                                                           class="btn-edit fs-13 font-semibold text-primary"
                                                                           data-id="{{ $rfq->id }}">Edit</a>
                                                                    @endif

                                                                    {{-- <p>
                                                                        <button class="btn btn--primary btn-md mt-1 btn-sm btn-close">Close Request</button>
                                                                    </p> --}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="info text-start">
                                                        <span class="d-block fs-13 font-semibold">
                                                            {{ $rfq->qty }} unit/<br>
                                                            {{ $rfq->qty == 1 ? \Str::singular($rfq->qty_type) : \Str::plural($rfq->qty_type) }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="info text-start">
                                                        <span class="d-block fs-13 font-semibold">
                                                            {{ $rfq?->total_quotes ?? 0 }}
                                                            {{ $rfq?->total_quotes <= 1 ? translate('Quote') : translate('Quotes') }}
                                                        </span>
                                                        <span
                                                              class="d-block fs-13 font-semibold text-success">{{ $rfq?->new_quotes ?? 0 }}
                                                            New/{{ $rfq?->approved_quotes ?? 0 }} Approved/{{ $rfq?->rejected_quotes ?? 0 }} Rejected</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="info text-start">
                                                        @php
                                                            $statusClass = match (strtolower($rfq->status)) {
                                                                'approved' => 'text-success',
                                                                'rejected' => 'text-danger',
                                                                default => '',
                                                            };
                                                        @endphp
                                                        <div class="rfq-status">
                                                            <span class="d-block fs-13 font-semibold {{ $statusClass }}">
                                                                {{ \Str::ucfirst($rfq->status) }}
                                                            </span>
                                                        </div>
                                                        {{-- <a href="{{ route('sourcing.rfqs.show', ['rfq' => $rfq->id]) }}" class="btn btn--primary btn-md mt-1 btn-sm">View Quotes</a> --}}
                                                        <button class="btn btn--primary btn-md mt-1 btn-sm view-quote-btn"
                                                                data-rfq_id="{{ $rfq->id }}"
                                                                data-quote_url="{{ route('sourcing.rfq.quotes', ['id' => $rfq->id]) }}"
                                                                data-rfq_url="{{ route('sourcing.rfq.get', ['id' => $rfq->id]) }}"
                                                                data-rfq_show="{{ route('sourcing.rfqs.show', $rfq->id) }}"
                                                                data-rfq_edit="{{ route('sourcing.rfqs.edit', $rfq->id) }}">
                                                            View Quotes
                                                        </button>

                                                        @foreach($rfq->quotes as $quote)
                                                            @if ($quote->orders->count() > 0)
                                                                <div class="list-group mt-4">
                                                                    @foreach ($quote->orders as $order)
                                                                        @if ($quote->readyForPayment($order->id) && $order->seller->hasStripeAccount())
                                                                            <a href="{{ route('sourcing.quotes.orders.stripe-payment.create', [$quote, $order]) }}"
                                                                            class="list-group-item list-group-item-action">
                                                                                <div
                                                                                    class="d-flex w-100 justify-content-between">
                                                                                    <h5 class="mb-1">#{{ $order->id }}
                                                                                    </h5>
                                                                                    <small
                                                                                        class="text-muted">{{ $order->order_status }}</small>
                                                                                </div>
                                                                                <p class="mb-1">
                                                                                    ${{ number_format($order->order_amount, '2') }}
                                                                                </p>

                                                                            </a>
                                                                        @endif

                                                                        @if ($quote->readyForPayment($order->id) && $order->seller->hasSquareAccount())
                                                                            <a href="{{ route('sourcing.quotes.orders.square-payment.create', [$quote, $order]) }}"
                                                                            class="list-group-item list-group-item-action">
                                                                                <div
                                                                                    class="d-flex w-100 justify-content-between">
                                                                                    <h5 class="mb-1">#{{ $order->id }}
                                                                                    </h5>
                                                                                    <small
                                                                                        class="text-muted">{{ $order->order_status }}</small>
                                                                                </div>
                                                                                <p class="mb-1">
                                                                                    ${{ number_format($order->order_amount, '2') }}
                                                                                </p>
                                                                            </a>
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive mt-4">
                                <div class="px-4 d-flex justify-content-lg-end">
                                    {{ $rfqs->links() }}
                                </div>
                            </div>
                        @else
                            <div class="d-flex justify-content-center align-items-center h-100">
                                <div class="d-flex flex-column justify-content-center align-items-center gap-3">
                                    <img src="{{ theme_asset(path: 'assets/front-end/img/empty-icons/nodata.svg') }}"
                                         alt="" width="70">
                                    <h5 class="fs-14 mt-4">{{ translate('Sorry_No_RFQ_found_to_show_you') }}!</h5>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>

    @include('web-views.rfqs.partials.view-quote-modal')

    @include('layouts.front-end.partials.modal._dynamic-chatting')
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            const supplierModalKey = 'supplierModalSeen';
            if (window.location.pathname === '/sourcing/rfqs' && !localStorage.getItem(supplierModalKey)) {
                $('#find-your-next-supplier-modal').modal('show');
            }
            $('#find-your-next-supplier-modal button').on('click', function() {
                localStorage.setItem(supplierModalKey, 'true');
                $('#find-your-next-supplier-modal').modal('hide');
            });

            $(".btn-close-quote").on("click", function() {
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
                        let rfq_id = $('.view-quote-btn').data("rfq_id");
                        let close_url = $('#update-rfq-url').data('url');

                        $.ajax({
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                                Accept: 'application/json',
                            },
                            url: close_url,
                            type: 'PUT',
                            data: {
                                id: rfq_id,
                                status: 'closed'
                            },
                            success: function(response) {
                                toastr.success(response?.message);

                                $('#view-quote-modal').modal('hide')
                                location.reload();
                            }
                        })
                    }
                })
            });

            $('#view-quote-modal').on('hidden.bs.modal', function() {
                $('#rfq-date').text('');
                $('#rfq-code').text('');
                $('#rfq-name').text('');
                $('#rfq-details span').text('');
                $('#rfq-image').attr('src', '');

                $('#rfq-qty span').text('');
                $('#rfq-quotes').text('');
                $('#rfq-new-quotes').text('');
                $('#rfq-status').text('');

                $('.btn-close').show()
                $('.btn-edit').show()
            });

            $(document).on("click", ".btn-approve", function() {

                let quote_id = $(this).data('quote_id');
                let approve_url = $('#approve-quote-url').data('url');

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                    },
                    url: approve_url,
                    type: 'POST',
                    data: {
                        id: quote_id
                    },
                    success: function(producers) {
                        window.location.reload();
                    }
                });
            });

            $(document).on("click", ".btn-reject", function() {

                let quote_id = $(this).data('quote_id');
                let reject_url = $('#reject-quote-url').data('url');

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                    },
                    url: reject_url,
                    type: 'POST',
                    data: {
                        id: quote_id
                    },
                    success: function(producers) {
                        window.location.reload();
                    }
                });
            });

        });
    </script>
@endpush
