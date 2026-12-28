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
        <div class="card">
            <div class="card-body">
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
                            @if(filled($inquiries))
                                @foreach($inquiries as $inquiry)
                                    <tr>
                                        <td>
                                            <div class="left-content-card">
                                                <!-- Header info on top -->
                                                <h4 class="subtitle mb-3">
                                                    <span class="mr-3">{{ now()->parse($inquiry->created_at)->format('d/m/Y') }}</span>
                                                    <span>{{ $inquiry->id }}</span>
                                                </h4>

                                                <!-- Image and content side-by-side -->
                                                <div class="d-flex align-items-start">
                                                    @if(! empty($quote->image))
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
                                                        <h4 class="subtitle">{{ \Str::words($inquiry->detailed_requirements,3) }}</h4>

                                                        <!-- Hidden full text -->
                                                        <p class="full-text" style="display: none;">
                                                            {{ $inquiry->detailed_requirements }}
                                                        </p>

                                                        <!-- Action links -->
                                                        <a href="#" class="view-more mr-2">View more...</a>
                                                        <!-- <a href="#" class="edit-inline">Edit</a> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="info">
                                                <h4 class="subtext"><span class="mr-3">{{ $inquiry->qty }} unit/<br>{{ $inquiry->qty == 1 ? \Str::singular($inquiry->qty_type) : \Str::plural($inquiry->qty_type) }}</h4>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="info">
                                                <h4 class="subtext">{{ $inquiry->total_inquiries }}</h4>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="info">
                                                <div>
                                                    <h6 class="subtext text-success">{{ \Str::ucfirst($inquiry->status) }}</h6>
                                                </div>
                                                <div class="mt-2">
                                                    <a href="#" class="btn btn--primary px-4 px-md-5 btn-md">Chat</a>
                                                </div>
                                                <div class="mt-2">
                                                    <a href="#">Open Requests</a>
                                                </div>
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