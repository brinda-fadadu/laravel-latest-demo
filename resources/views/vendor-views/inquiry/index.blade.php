@extends('layouts.back-end.app-seller')

@section('title', translate('inquiries'))

@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            {{ translate('sourcing_request') }}
        </h2>
    </div>

    @include('vendor-views.sourcing.sourcing-inline-menu')
    @include('vendor-views.sourcing.sourcing-search-form')

    {{-- @include('layouts.front-end.partials.modal._chatting', [
        'customer' => $inquiry->customer,
        'user_type' => $inquiry->customer_type,
        'current_user_type' => 'vendor',
    ]); --}}

    <div class="card">
        <div class="card-body">
            @include('vendor-views.partials._notifications')
            <div class="table-responsive">
                <table id="datatable" class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 __table">
                    <thead class="thead-light thead-50 text-capitalize">
                    <tr>
                        <th>{{translate('details')}}</th>
                        <th>{{translate('qty')}}</th>
                        <th>{{translate('vendors')}}</th>
                        <th>{{translate('status')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($inquiries as $inquiry)
                            <tr>
                                <td>
                                    <div class="left-content-card">
                                        <h4 class="subtitle mb-3">
                                            <span class="mr-3">{{ now()->parse($inquiry->created_at)->format('d/m/Y') }}</span>
                                            <span>{{ str_pad($inquiry->id, 6, '0', STR_PAD_LEFT) }}</span>
                                        </h4>

                                        <div class="d-flex align-items-start">
                                            @if(empty($inquiry->image))
                                                <img src="{{ dynamicAsset(path: 'storage/'.$inquiry->image) }}" 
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
                                                <h4 class="subtitle">{{ \Str::words($inquiry->product_name, 3) }}</h4>
                                                <p class="full-text d-none">{{ $inquiry->product_name }}</p>
                                                <a href="#" class="view-more mr-2">View more...</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="info">
                                        <h4 class="subtext">
                                            {{ $inquiry->qty }} unit/<br>{{ Str::plural($inquiry->qty_type, $inquiry->qty) }}
                                        </h4>
                                    </div>
                                </td>

                                <td>
                                    <div class="info">
                                        <h4 class="subtext">{{ $inquiry->total_inquiries ?? 0 }}</h4>
                                    </div>
                                </td>

                                <td>
                                    <div class="info">
                                        <span class="subtext">
                                            @if(!$inquiry->inquired)
                                                @php
                                                    switch ($inquiry->status) {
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
                                                <span class="{{ $statusClass }} fw-bold">{{ \Str::ucfirst($inquiry->status) }}</span>
                                            @else
                                                <span class="text-success fw-bold">{{ translate('Applied') }}</span>
                                            @endif
                                        </span>

                                        <div class="mt-2">
                                            @if($inquiry->inquired)
                                                {{-- <a href="{{ route('vendor.messages.index',['type'=>'customer']) }}" class="btn btn--primary px-4 px-md-5 btn-md">
                                                    {{ translate('Chat') }}
                                                </a> --}}

                                                <button type="button" class="btn btn--primary px-2 px-sm-4 w-100 inquiry-chat"
                                                        {{-- data-toggle="modal" --}}
                                                        {{-- data-target="#chatting_modal" --}}
                                                        data-inquiry="{{ $inquiry->id }}"
                                                        data-customer="{{ $inquiry->customer }}"
                                                        data-type="{{ $inquiry->customer_type }}"
                                                        >
                                                    <img alt=""
                                                        src="{{ theme_asset(path: 'assets/front-end/img/chat-16-filled-icon.png') }}">
                                                    <span class="d-none d-sm-inline-block">
                                                        {{ translate('chat') }}
                                                    </span>
                                                </button>
                                            @else
                                                <form action="{{ route('vendor.sourcing.inquiry.store') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="sourcing_rfq_id" value="{{ $inquiry->id }}">
                                                    <button type="submit"
                                                            class="btn btn--primary px-4 px-md-5 btn-md"
                                                            @if($inquiry->status !== 'posted') disabled @endif>
                                                        {{ translate('Apply') }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        <div class="mt-2">
                                            <a href="#">Open Requests</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="table-responsive mt-4">
                <div class="px-4 d-flex justify-content-lg-end">
                    {{ $inquiries->links() }}
                </div>
            </div>
            @if(count($inquiries)==0)
                @include('layouts.back-end._empty-state',['text'=>'no_quote_found'],['image'=>'default'])
            @endif
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
        $(document).ready( function(){
            $('.inquiry-chat').on("click", function(){
                let _btn = $(this);

                console.log("customer");
                console.log(_btn.data('customer'))
            })
        });
    </script>
@endpush
