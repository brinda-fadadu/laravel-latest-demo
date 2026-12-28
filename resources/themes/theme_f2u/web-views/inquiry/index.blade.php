@extends('layouts.front-end.app')

@section('title', translate('inquiries'))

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
            color: #67ae29;
            border-bottom: 2px solid #67ae29;
        }

        .active-tab {
            color: #67ae29;
            border-bottom: 2px solid #67ae29;
            font-weight: bold;
        }
    </style>
@endpush

@section('content')
    <div class="container py-2 py-md-4 p-0 p-md-2 user-profile-container px-5px">
        <div class="row">
            @include('web-views.partials._profile-aside')
            <section class="col-lg-9 __customer-profile customer-profile-wishlist px-0">
                @include('web-views.partials._sourcing-inline-menu')
                <div class="mb-3 d-lg-none text-right">
                    <button class="profile-aside-btn btn btn--primary px-2 rounded px-2 py-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="... [SVG path unchanged] ..." fill="white"/>
                        </svg>
                    </button>
                </div>
                <div class="card __card h-100">
                    <div class="card-body">
                        @include('web-views.partials._notifications')
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <h5 class="mb-0 fs-16 font-bold">{{ translate('Inquiries') }}</h5>
                        </div>

                        @if ($inquiries->count() > 0)
                            <div class="table-responsive">
                                <table class="table __table __table-2 text-center">
                                    <thead class="thead-light fs-13 font-semibold">
                                        <tr>
                                            <td><span class="d-block spandHeadO text-start text-capitalize">{{ translate('details') }}</span></td>
                                            <td><span class="d-block spandHeadO text-start text-capitalize">{{ translate('qty') }}</span></td>
                                            <td><span class="d-block spandHeadO text-start text-capitalize">{{ translate('vendor') }}</span></td>
                                            <td><span class="d-block spandHeadO text-start text-capitalize">{{ translate('status') }}</span></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($inquiries as $inquiry)
                                            <tr>
                                                <td>
                                                    <div class="left-content-card text-start">
                                                        <span class="d-block fs-13 font-semibold">
                                                            <span class="mr-3">{{ \Carbon\Carbon::parse($inquiry->created_at)->format('M d Y') }}</span>
                                                            <span>{{ str_pad($inquiry->id, 6, '0', STR_PAD_LEFT) }}</span>
                                                        </span>

                                                        <div class="d-flex align-items-start mt-2">
                                                            <div class="mr-3">
                                                                @if(!empty($inquiry->image))
                                                                    <img src="{{ dynamicAsset(path: 'storage/'.$inquiry->image) }}" 
                                                                            alt="product image" 
                                                                            class="mr-3 rounded-circle" 
                                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                                @else
                                                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}" 
                                                                            alt="default image" 
                                                                            class="mr-3 rounded-circle" 
                                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                                @endif
                                                            </div>

                                                            <div class="info">
                                                                <span class="d-block fs-13 font-semibold">
                                                                    {{ \Str::words($inquiry->product_name, 3) }}
                                                                </span>
                                                                <div class="full-text" style="display: none;">
                                                                    <span class="d-block fs-13 font-semibold">{{ $inquiry->product_name }}</span>
                                                                </div>
                                                                <a href="#" class="view-more mr-2 fs-13 font-semibold text-primary edit-inline">View more...</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="info text-start">
                                                        <span class="d-block fs-13 font-semibold">
                                                            {{ $inquiry->qty }} unit/<br>
                                                            {{ $inquiry->qty == 1 ? \Str::singular($inquiry->qty_type) : \Str::plural($inquiry->qty_type) }}
                                                        </span>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="info text-start">
                                                        <span class="d-block fs-13 font-semibold">
                                                            {{ $inquiry->seller_name ?? '' }}
                                                        </span>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="info text-start">
                                                        <span class="d-block fs-13 font-semibold text-success">
                                                            {{ \Str::ucfirst($inquiry->status) }}
                                                        </span>
                                                        @if($inquiry->inquired)
                                                            <a href="{{ route('vendor.messages.index', ['type'=>'customer']) }}" class="btn btn--primary btn-md mt-1 btn-sm">
                                                                {{ translate('Chat') }}
                                                            </a>
                                                        @else
                                                            <form action="{{ route('vendor.sourcing.inquiry.store') }}" method="POST" class="d-inline">
                                                                @csrf
                                                                <input type="hidden" name="sourcing_rfq_id" value="{{ $inquiry->id }}">
                                                                <button type="submit" class="btn btn--primary btn-md mt-1 btn-sm" @if($inquiry->status !== 'posted') disabled @endif>
                                                                    {{ translate('Apply') }}
                                                                </button>
                                                            </form>
                                                        @endif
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
                        @else
                            <div class="d-flex justify-content-center align-items-center h-100">
                                <div class="d-flex flex-column justify-content-center align-items-center gap-3">
                                    <img src="{{theme_asset(path: 'assets/front-end/img/empty-icons/nodata.svg')}}" alt="" width="70">
                                    <h5 class="fs-14 mt-4">{{translate('Sorry_No_inquiry_found_to_show_you')}}!</h5>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
