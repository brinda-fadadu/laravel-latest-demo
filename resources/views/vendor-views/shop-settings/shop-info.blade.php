@extends('layouts.back-end.app-seller')

@section('title', translate('general_Settings'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop-info.png') }}" alt="">
                {{ translate('shop_setting') }}
            </h2>

        </div>
        @include('vendor-views.shop-settings.shop-settings-inline-menu')

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h4 class="mb-0 text-capitalize">{{ translate('my_shop_info') }} </h4>
                        </div>
                        <div class="d-inline-flex gap-2">
                            <button class="btn btn-block __inline-70 text-capitalize" data-toggle="modal"
                                data-target="#vacation-mode-modal">
                                {{ translate('go_to_vacation_mode') }}
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center flex-wrap gap-5">
                            @if ($shop->image == 'def.png')
                                <div class="text-start">
                                    <img height="200" width="200" class="rounded-circle border"
                                        src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop.png') }}"
                                        alt="">
                                </div>
                            @else
                                <div class="text-start">
                                    <img src="{{ getStorageImages(path: $shop->image_full_url, type: 'backend-basic') }}"
                                        class="rounded-circle border" height="200" width="200" alt="">
                                </div>
                            @endif
                            <div class="">
                                <div class="flex-start">
                                    <h4>{{ translate('name') . ' ' . ':' }} </h4>
                                    <h4 class="mx-1">{{ $shop->name }}</h4>
                                </div>
                                <div class="flex-start">
                                    <h6>{{ translate('phone') . ' ' . ':' }}</h6>
                                    <h6 class="mx-1">{{ $shop->contact }}</h6>
                                </div>
                                <div class="flex-start">
                                    <h6>{{ translate('address') . ' ' . ':' }}</h6>
                                    <h6 class="mx-1">{{ $shop->address }}</h6>
                                </div>
                            </div>
                            <div class=""></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="vacation-mode-modal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content text-start">
                    <form data-changed="false" action="{{ route('vendor.shop.update-vacation', [$shop['id']]) }}" method="post">
                        @csrf
                        <div class="modal-header border-bottom pb-2">
                            <div>
                                <h5 class="modal-title text-capitalize" id="exampleModalLabel">
                                    {{ translate('vacation_mode') }}</h5>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="switcher">
                                        <input type="checkbox" name="vacation_status" class="switcher_input"
                                            id="vacation_close" {{ $shop->vacation_status == 1 ? 'checked' : '' }}>
                                        <span class="switcher_control"></span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" class="close pt-0" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body">
                            <div class="mb-5">
                                *{{ translate('set_vacation_mode_for_shop_means_you_will_be_not_available_receive_order_and_provider_products_for_placed_order_at_that_time') }}
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="text-capitalize">{{ translate('vacation_start') }}</label>
                                    <input type="date" name="vacation_start_date"
                                        value="{{ $shop->vacation_start_date }}" id="start-date-time" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-capitalize">{{ translate('vacation_end') }}</label>
                                    <input type="date" name="vacation_end_date" value="{{ $shop->vacation_end_date }}"
                                        id="end-date-time" class="form-control" required>
                                </div>
                                <div class="col-md-12 mt-2 ">
                                    <label class="text-capitalize">{{ translate('vacation_note') }}</label>
                                    <textarea class="form-control" name="vacation_note" id="vacation_note">{{ $shop->vacation_note }}</textarea>
                                </div>
                            </div>
                            <div class="text-end gap-5 mt-2">
                                <button type="button" class="btn btn-secondary"
                                    data-dismiss="modal">{{ translate('close') }}</button>
                                <button type="submit" class="btn btn--primary">{{ translate('update') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>


@endsection

@push('script')
<script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-navigation.js') }}"></script>
@endpush
