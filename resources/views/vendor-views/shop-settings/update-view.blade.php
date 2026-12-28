@extends('layouts.back-end.app-seller')

@section('title', translate('shop_Edit'))
@push('css_or_js')
    <link rel="stylesheet"
          href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/intl-tel-input/css/intlTelInput.css') }}">
@endpush

@section('content')

    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop-info.png') }}" alt="">
                {{ translate('shop_setting') }}
            </h2>
        </div>
        @include('vendor-views.shop-settings.shop-settings-inline-menu')

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-2">
                    <div class="card-header">
                        <div>
                            <h4 class="mb-0 text-capitalize">{{ translate('my_shop_info') }} </h4>
                        </div>
                        {{-- <div class="d-inline-flex gap-2">
                            <button class="btn btn-block __inline-70 text-capitalize" data-toggle="modal"
                                    data-target="#vacation-mode-modal">
                                {{ translate('go_to_vacation_mode') }}
                            </button>
                        </div> --}}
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
        <div class="row">
            @if ($shop->google_place_id)
                <div class="col-md-12">
                    <div class="">
                        <div class="mb-2 ml-auto">
                            <form data-changed="false" action="{{ route('vendor.shop.sync-with-google', [$shop->id]) }}"
                                  method="POST" id="sync-with-google" data-from="shop">
                                @csrf
                                <div class="ml-auto">
                                    <button class="btn btn--primary">{{ translate('sync_With_Google') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-12">
                <div class="card mb-2">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="tio-notifications-alert mr-1"></i>
                            {{ translate('temporary_close') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('vendor.shop.close-shop-temporary', [$shop['id']]) }}" method="POST"
                              id="temporary-close-form" data-from="shop">
                            @csrf
                            <div class="row g-2 align-items-center">
                                <div class="col-md-8 col-xl-9">
                                    <p class="m-0">
                                        *{{ translate('by_turning_on_temporary_close_mode_your_shop_will_be_shown_as_temporary_off_in_the_website_and_app_for_the_customers._they_cannot_purchase_or_place_order_from_your_shop') }}
                                    </p>


                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div
                                         class="d-flex justify-content-between align-items-center border rounded mb-2 px-3 py-2">
                                        <h5 class="mb-0 font-weight-bold">{{ translate('temporary_close') }}</h5>

                                        <label class="switcher ml-auto mb-0">
                                            <input type="checkbox" class="switcher_input toggle-switch-message"
                                                   name="status" value="1" id="temporary-close"
                                                   {{ isset($shop->temporary_close) && $shop->temporary_close == 1 ? 'checked' : '' }}
                                                   data-modal-id="toggle-status-modal"
                                                   data-toggle-id="temporary-close"
                                                   data-on-image="maintenance_mode-on.png"
                                                   data-off-image="maintenance_mode-off.png"
                                                   data-on-title="{{ translate('want_to_enable_the_Temporary_Close') . '?' }}"
                                                   data-off-title="{{ translate('want_to_disable_the_Temporary_Close') . '?' }}"
                                                   data-on-message="<p>{{ translate('if_you_enable_this_option_your_shop_will_be_shown_as_temporarily_closed_in_the_user_app_and_website_and_customers_cannot_add_products_from_your_shop') }}</p>"
                                                   data-off-message="<p>{{ translate('if_you_disable_this_option_your_shop_will_be_open_in_the_user_app_and_website_and_customers_can_add_products_from_your_shop') }}</p>">

                                            <span class="switcher_control"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <form data-changed="false" action="{{ route('vendor.shop-settings.shop-update', [$shop->id]) }}"
                      method="POST" class="text-start"
                      enctype="multipart/form-data"
                      id="shop-info-settings"
                >
                    @csrf
                    <!-- Shop info -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0 text-capitalize d-flex gap-2">
                                <i class="tio-briefcase"></i>
                                {{ translate('shop_information') }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 col-lg-4">
                                    <div class="form-group">
                                        <label for="name"
                                               class="title-color text-capitalize d-flex">{{ translate('shop_name') }}
                                            <span
                                                  class="text-danger">*</span></label>
                                        <input type="text" name="name" value="{{ $shop->name }}"
                                               class="form-control" id="shop_name" required>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="form-group">
                                        <label for="name"
                                               class="title-color d-flex">{{ translate('contact') }}</label>
                                        <div class="mb-3">
                                            <input class="form-control form-control-user phone-input-with-country-picker"
                                                   type="tel" id="exampleInputPhone"
                                                   value="{{ $shop->contact ?? old('phone') }}"
                                                   placeholder="{{ translate('enter_phone_number') }}" required>
                                            <div class="">
                                                <input type="text" class="country-picker-phone-number w-50"
                                                       value="{{ $shop->contact }}" name="contact" hidden readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-lg-4">
                                    <div class="form-group">

                                        <i class="fa fa-map-marker"></i>
                                        <label for="address" class="title-color">{{ translate('address') }} <span
                                                  class="text-danger">*</span></label>
                                        <input type="text" rows="4" name="address" class="form-control"
                                               id="address" required value="{{ $shop->address }}" placeholder="{{ translate('enter') . ' ' . translate('address') }}"/>
                                        <input type="hidden" id="google_place_id" name="google_place_id" value="{{ $shop->google_place_id ?? '' }}">
                                        <input type="hidden" id="city" name="city" value="{{$shop->city}}">
                                        <input type="hidden" id="state" name="state" value="{{$shop->state}}">
                                        <input type="hidden" id="zip_code" name="zip" value="{{$shop->zip}}">
                                        <input type="hidden" id="street_address" name="street_address" value="{{$shop->street_address}}">
                                        <input type="hidden" id="country" name="country" value="{{$shop->country}}">
                                        <input type="hidden" id="timezone" name="timezone" value="{{$shop->timezone}}">
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="form-group">
                                        <label for="business_category_id" class="title-color text-capitalize d-flex">
                                            {{ translate('business category') }} <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control w-100" name="business_category_id"
                                                id="business_category_id" required>
                                            <option value=""
                                                    {{ !isset($shop->business_category_id) ? 'selected' : '' }}>
                                                {{ '---' . translate('select') . '---' }}
                                            </option>
                                            @foreach ($businessCategories as $category)
                                                <option value="{{ $category->id }}"
                                                        {{ $shop->business_category_id === $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4" id="primary_metric_container" style="{{ !$shop->business_category_id ? 'display: none;' : '' }}">
                                    <div class="form-group">
                                        <label for="primary_metric" id="primary_metric_label" class="title-color text-capitalize d-flex">
                                            {{ translate('primary_metric') }}
                                        </label>
                                        <input id="primary_metric" type="text"
                                               value="{{ $shop->primary_metric }}"
                                               class="form-control w-100 primary_metric" name="primary_metric">
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4" id="secondary_metric_container" style="{{ !$shop->business_category_id ? 'display: none;' : '' }}">
                                    <div class="form-group">
                                        <label for="secondary_metric" id="secondary_metric_label" class="title-color text-capitalize d-flex">
                                            {{ translate('secondary_metric') }}
                                        </label>
                                        <input id="secondary_metric" type="text"
                                               value="{{ $shop->secondary_metric }}"
                                               class="form-control w-100 secondary_metric" name="secondary_metric">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xxl-4 col-sm-6 mb-3">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h5 class="mb-0 text-capitalize d-flex align-items-center gap-2">
                                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/footer-logo.png') }}"
                                             alt="">
                                        {{ translate('upload_banner') }}
                                    </h5>
                                    <span
                                          class="badge badge-soft-info">{{ THEME_RATIO[theme_root_path()]['Store cover Image'] }}</span>

                                </div>
                                <div class="card-body d-flex flex-column justify-content-around">
                                    <div class="d-flex justify-content-center">
                                        <img class="upload-img-view upload-img-view__banner" id="viewer-banner"
                                             src="{{ getStorageImages(path: $shop->banner_full_url, type: 'backend-banner') }}"
                                             alt="{{ translate('banner_image') }}" />
                                    </div>
                                    <div class="position-relative mt-4">
                                        <input type="file" name="banner" id="banner-upload"
                                               class="custom-file-input image-input" data-image-id="viewer-banner"
                                               accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">
                                        <label class="custom-file-label text-capitalize"
                                               for="website-footer-logo">{{ translate('choose_file') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-sm-6 mb-3">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h5 class="mb-0 text-capitalize d-flex align-items-center gap-2">
                                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/footer-logo.png') }}"
                                             alt="">
                                        {{ translate('upload_image') }}
                                    </h5>


                                </div>
                                <div class="card-body d-flex flex-column justify-content-around">
                                    <div class="d-flex justify-content-center">
                                        <img class="upload-img-view" id="viewer"
                                             src="{{ getStorageImages(path: $shop->image_full_url, type: 'backend-basic') }}"
                                             alt="{{ translate('image') }}" />
                                    </div>
                                    <div class="position-relative mt-4">
                                        <input type="file" name="image" id="custom-file-upload"
                                               class="custom-file-input image-input" data-image-id="viewer"
                                               accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">
                                        <label class="custom-file-label text-capitalize"
                                               for="website-footer-logo">{{ translate('choose_file') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (theme_root_path() == 'theme_aster' || theme_root_path() == 'theme_f2u')
                            <div class="col-xxl-4 col-sm-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0 text-capitalize d-flex align-items-center gap-2">
                                            <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/footer-logo.png') }}"
                                                 alt="">
                                            {{ translate('upload_secondary_banner') }}
                                        </h5>
                                        <span
                                              class="badge badge-soft-info">{{ translate('ratio') . ' ' . '( 6:1 )' }}</span>

                                    </div>
                                    <div class="card-body d-flex flex-column justify-content-around">
                                        <div class="d-flex justify-content-center">
                                            <img class="upload-img-view upload-img-view__banner" id="viewer-bottom-banner"
                                                 src="{{ getStorageImages(path: $shop->bottom_banner_full_url, type: 'backend-banner') }}"
                                                 alt="{{ translate('banner_image') }}" />
                                        </div>
                                        <div class="position-relative mt-4">
                                            <input type="file" name="bottom_banner" id="bottom-banner-upload"
                                                   class="custom-file-input image-input"
                                                   data-image-id="viewer-bottom-banner"
                                                   accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">
                                            <label class="custom-file-label text-capitalize"
                                                   for="website-footer-logo">{{ translate('choose_file') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if (theme_root_path() == 'theme_fashion')
                            <div class="col-xxl-4 col-sm-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0 text-capitalize d-flex align-items-center gap-2">
                                            <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/footer-logo.png') }}"
                                                 alt="">
                                            {{ translate('upload_offer_banner') }}
                                        </h5>
                                        <span
                                              class="badge badge-soft-info">{{ translate('ratio') . ' ' . '( 7:1 )' }}</span>

                                    </div>
                                    <div class="card-body d-flex flex-column justify-content-around">
                                        <div class="d-flex justify-content-center">
                                            <img class="upload-img-view upload-img-view__banner" id="viewer-offer-banner"
                                                 src="{{ getStorageImages(path: $shop->offer_banner_full_url, type: 'backend-banner') }}"
                                                 alt="{{ translate('banner_image') }}" />
                                        </div>
                                        <div class="position-relative mt-4">
                                            <input type="file" name="offer_banner" id="offer-banner-upload"
                                                   class="custom-file-input image-input"
                                                   data-image-id="viewer-offer-banner"
                                                   accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">
                                            <label class="custom-file-label text-capitalize"
                                                   for="website-footer-logo">{{ translate('choose_file') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit"
                                class="btn btn--primary text-capitalize px-4">{{ translate('save_information') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="vacation-mode-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content text-start">
                <form action="{{ route('vendor.shop.update-vacation', [$shop['id']]) }}" method="post">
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
                                       value="{{ $shop->vacation_start_date }}" id="start-date-time"
                                       class="form-control"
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
@endsection


@push('script')
@endpush


@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/intl-tel-input/js/intlTelInput.js') }}"></script>
    <script
            src="https://maps.googleapis.com/maps/api/js?key={{getWebConfig('map_api_key')}}&loading=async&libraries=places&callback=initShopAddressDetailMap">
    </script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/google-maps.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/country-picker-init.js') }}"></script>
    <script>
        @php
            // Ensure we get all fields including primary_metric and secondary_metric
            $categoriesArray = $businessCategories->map(function($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'primary_metric' => $category->primary_metric,
                    'secondary_metric' => $category->secondary_metric,
                ];
            })->toArray();
            $categoriesJson = json_encode($categoriesArray);
        @endphp
        window.categoriesJson = {!! $categoriesJson !!};
    </script>
    <script src="{{ dynamicAsset(path: 'public/assets/front-end/js/shop-settings.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-navigation.js') }}"></script>
@endpush
