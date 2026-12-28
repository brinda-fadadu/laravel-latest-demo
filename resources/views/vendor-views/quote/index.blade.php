@extends('layouts.back-end.app-seller')

@section('title', translate('my_quotes'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                {{ translate('sourcing_request') }}
            </h2>
        </div>

        @include('vendor-views.sourcing.sourcing-inline-menu')
        @include('vendor-views.sourcing.sourcing-search-form')

        <div class="card">
            <div class="card-body">
                @include('vendor-views.partials._notifications')
                <div class="table-responsive">
                    <table id="datatable"
                           class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 __table">
                        <thead class="thead-light thead-50 text-capitalize">
                            <tr>
                                <th>{{ translate('details') }}</th>
                                <th>{{ translate('qty') }}</th>
                                <th>{{ strtoupper(translate('ppu')) }}</th>
                                <th>{{ translate('status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (filled($quotes))
                                @foreach ($quotes as $quote)
                                    <tr>
                                        <td>
                                            <div class="left-content-card">
                                                <!-- Header info on top -->
                                                <h4 class="subtitle mb-3">
                                                    <span
                                                          class="mr-3">{{ now()->parse($quote->created_at)->format('m/d/Y') }}</span>
                                                    <span>{{ str_pad($quote->rfq->id, 6, '0', STR_PAD_LEFT) }}</span>
                                                </h4>

                                                <!-- Image and content side-by-side -->
                                                <div class="d-flex align-items-start">
                                                    @if (!empty($quote->image))
                                                        <img src="{{ dynamicAsset(path: 'storage/' . $quote->image) }}"
                                                             alt="cart"
                                                             class="mr-3 rounded-circle"
                                                             style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}"
                                                             alt="cart"
                                                             class="mr-3 rounded-circle"
                                                             style="width: 50px; height: 50px; object-fit: cover;">
                                                    @endif

                                                    <div class="info">
                                                        <h4 class="subtitle">{{ \Str::words($quote->rfq->product_name, 3) }}
                                                        </h4>

                                                        <!-- Hidden full text -->
                                                        <p class="full-text" style="display: none;">
                                                            {{ $quote->detailed_requirements }}
                                                        </p>

                                                        <!-- Action links -->
                                                        <a href="{{ route('vendor.sourcing.quote.show', $quote->id) }}"
                                                           class="view-more">View</a>
                                                        @if (strtolower($quote->status) === 'pending')
                                                            <span class="mx-2 border boder-right"></span>
                                                            <a href="{{ route('vendor.sourcing.quote.edit', $quote->id) }}"
                                                               class="edit-inline">Edit</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="info">
                                                <h4 class="subtext">{{ $quote->rfq->qty }}
                                                    unit/<br>{{ $quote->rfq->qty == 1 ? \Str::singular($quote->rfq->qty_type) : \Str::plural($quote->rfq->qty_type) }}
                                                </h4>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="info">
                                                <h4 class="subtext">${{ number_format($quote->unit_price, 2, '.', ',') }}</h4>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="info">
                                                <span class="subtext">
                                                    @if (count($quote->rfq->inquiries) === 0)
                                                        @php
                                                            switch ($quote->status) {
                                                                case 'rejected':
                                                                    $statusClass = 'text-danger';
                                                                    break;
                                                                case 'pending':
                                                                    $statusClass = 'text-primary';
                                                                    break;
                                                                default:
                                                                    $statusClass = 'text-success';
                                                                    break;
                                                            }
                                                        @endphp
                                                        <span
                                                              class="{{ $statusClass }} fw-bold">{{ \Str::ucfirst($quote->status) }}</span>

                                                        @if ($quote->is_approved && $quote->rfq()->exists() && !$quote->hasGeneratedOrder())
                                                            <div class="mt-2">
                                                                <a href="{{ route('vendor.sourcing.quotes.generate-order.create', $quote) }}"
                                                                   class="btn btn--primary">{{ translate('generate_order') }}</a>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <span
                                                              class="text-success fw-bold">{{ translate('Applied') }}</span>
                                                    @endif
                                                </span>

                                                <div class="mt-2">
                                                    @if (count($quote->rfq->inquiries) === 0)
                                                        {{-- <a href="{{ route('vendor.messages.index',['type'=>'customer']) }}" class="btn btn--primary px-4 px-md-5 btn-md">
                                                            {{ translate('Chat') }}
                                                        </a> --}}
                                                        <button
                                                                class="btn btn--primary px-4 px-md-5 btn-md open-chat"
                                                                data-toggle="modal"
                                                                data-target="#dynamic_chatting_modal"
                                                                {{-- data-seller="{{ auth('seller')->user() }}" --}}
                                                                {{-- data-quotes="{{ $quote }}" --}}
                                                                {{-- data-seller='@json($quote->seller)' --}}
                                                                data-seller="{{ base64_encode(json_encode($quote->seller)) }}"
                                                                data-quotes="{{ base64_encode(json_encode($quote)) }}"
                                                                {{-- data-user-type="{{ $quote->rfq?->simplified_type === 'seller' ? 'vendor' : $quote->rfq?->simplified_type }}" --}}
                                                                data-user-type="vendor"
                                                                data-chat-type="quote">
                                                            {{ translate('Chat') }}
                                                        </button>
                                                    @else
                                                        {{-- <form action="{{ route('vendor.sourcing.inquiry.store') }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="sourcing_rfq_id" value="{{ $quote->id }}">
                                                            <button type="submit"
                                                                    class="btn btn--primary px-4 px-md-5 btn-md"
                                                                    @if ($quote->status !== 'posted') disabled @endif>
                                                                {{ translate('Apply') }}
                                                            </button>
                                                        </form> --}}
                                                    @endif
                                                </div>
                                                {{-- <div class="mt-2">
                                                    <a href="#">Open Request</a>
                                                </div> --}}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-lg-end">
                        {{ $quotes->links() }}
                    </div>
                </div>
                @if (count($quotes) == 0)
                    @include(
                        'layouts.back-end._empty-state',
                        ['text' => 'no_quote_found'],
                        ['image' => 'default']
                    )
                @endif
            </div>
        </div>
    </div>
    @include('layouts.front-end.partials.modal._dynamic-chatting')
@endsection
