@extends('layouts.back-end.app-seller')
@section('title', translate('add_events'))
@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/select2/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .custom_upload_input {
            max-width: 250px !important;
        }
    </style>
@endpush
<x-flatpickr::style />
@section('content')
    <div class="content container-fluid">

        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/inhouse-product-list.png') }}" alt="">
                {{ translate('add_events') }}
            </h2>
        </div>

        <form class="event-form text-start" action="{{ route('vendor.events.store') }}" method="POST"
              enctype="multipart/form-data" id="event-form"> @csrf
            <div class="card">
                <div class="card-body">
                    <div class="form-system-language-form" id="event-form-div">
                        <div class="form-group">
                            <label class="title-color" for="title">{{ translate('event_title') }}
                                <span class="input-required-icon">*</span>
                            </label>

                            <input type="text" name="title" id="title" class="form-control"
                                   placeholder="{{ translate('please_enter_event_title') }}">
                        </div>
                        <div class="row g-2">
                            <div class="col-sm-12 col-md-6">
                                <div class="">
                                    <input type="checkbox" name="is_recurring" id="is_recurring" onclick="handleRecurringCheckbox(this);">
                                    <label for="is_recurring" class="title-color">
                                        {{ translate('is_recurring') }}
                                    </label>
                                </div>
                            </div>
                        </div>



                         @include('partials.recurring-rules-details')
                        
                        <div class="row g-2 " >
                            <div class="col-sm-12 col-md-4 single-event">
                                <div class="form-group">
                                    <label for="event_date" class="title-color">
                                        {{ translate('event_date') }}
                                        <span class="input-required-icon">*</span>
                                    </label>
                                    <x-flatpickr
                                        date-format="m/d/Y"
                                        :min-date="today()"
                                        name="event_date"
                                        id="event_date"
                                    />
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <div class="form-group">
                                    <label for="name" class="title-color">
                                        {{ translate('event_time') }}
                                        <span class="input-required-icon">*</span>
                                    </label>
                                    <input type="time" name="event_time" class="form-control">
                                </div>
                            </div>

                            
                        </div>

                        <div class="row g-2">
                           

                            <div class="col-sm-12 col-md-4">
                                <div class="form-group">
                                    <label for="location" class="title-color">
                                        {{ translate('Location') }}
                                        <span class="input-required-icon">*</span>
                                    </label>
                                    <input type="text" name="location" id="autocomplete" class="form-control"
                                           placeholder="Choose Location">
                                    <input type="hidden" name="timezone" id="timezone">
                                </div>
                            </div>
                        </div>

                        <div class="form-group pt-4">
                            <label class="title-color" for="event_description">{{ translate('event_description') }}
                            </label>
                            <textarea name="description" class="summernote ">{{ old('details') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 col-md-4">
                                <div class="form-group">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                        <div>
                                            <label for="name" class="title-color text-capitalize font-weight-bold mb-0">
                                                {{ translate('thumbnail') }}
                                                <span class="input-required-icon">*</span>
                                            </label>
                                            <span
                                                  class="badge badge-soft-info">{{ THEME_RATIO[theme_root_path()]['Product Image'] }}</span>
                                            <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                                  title="{{ translate('add_your_products_thumbnail_in') }} JPG, PNG or JPEG {{ translate('format_within') }} 10MB">
                                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}"
                                                     alt="">
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="custom_upload_input">
                                            <input type="file" name="image"
                                                   class="custom-upload-input-file action-upload-color-image" id=""
                                                   data-imgpreview="pre_img_viewer"
                                                   accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">

                                            <div class="img_area_with_preview position-absolute z-index-2">
                                                <img id="pre_img_viewer" class="h-auto aspect-1 bg-white d-none"
                                                     src="" alt="">
                                            </div>
                                            <div
                                                 class="position-absolute h-100 top-0 w-100 d-flex align-content-center justify-content-center">
                                                <div class="d-flex flex-column justify-content-center align-items-center">
                                                    <img alt="" class="w-75"
                                                         src="{{ dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}">
                                                    <h3 class="text-muted">{{ translate('Upload_Image') }}</h3>
                                                </div>
                                            </div>
                                        </div>

                                        <p class="text-muted mt-2">
                                            {{ translate('image_format') }} :
                                            {{ 'jpg, .webp, .png, .jpeg, .gif, .bmp, .tif' }}
                                            <br>
                                            {{ translate('image_size') }} : {{ translate('max') }} {{ '10 MB' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <label class="title-color" for="privacy">
                                    {{ translate('privacy') }}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <select class="js-select2-custom form-control"name="privacy"  style="display:none;">
                                    <option value="" disabled >{{ translate('Select Privacy') }}</option>
                                    <option value="public" {{ old('privacy') == 'public' ? 'selected' : ''  }}>Public
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('partials.recurring-rule')
            <div class="row justify-content-end gap-3 mt-3 mx-1">
                <button type="reset" class="btn btn-secondary px-5">{{ translate('reset') }}</button>
                <button type="button"
                        class="btn btn--primary px-5 product-add-requirements-check">{{ translate('submit') }}</button>
            </div>
        </form>

    </div>
@endsection
<x-flatpickr::script />
@push('script')
    <script>
        let messageAreYouSure = "{{ translate('are_you_sure') }}";
        let messageYesWord = "{{ translate('yes') }}";
        let messageNoWord = "{{ translate('no') }}";
        let messageWantAddEvent = "{{ translate('message_want_add_event') }}";
        let eventAddedSuccessfully = "{{ translate('Event_added_successfully') }}";

        function handleRecurringCheckbox(checkbox) {
            if (checkbox.checked) {
                $('#recurring-rule').modal('show');
            } else {
                // Hide recurring details when unchecked
                $('.recurring-details').hide();
            }
        }
    </script>

    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/spartan-multi-image-picker.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/event-add.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{getWebConfig('map_api_key')}}&loading=async&libraries=places&callback=initMap"></script>

    <script>
        google.maps.event.addDomListener(window, 'load', initialize);

        function initMap() {
            var input = document.getElementById('autocomplete');
            var autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();
                if (!place.geometry || !place.geometry.location) {
                    return;
                }
                const lat = place.geometry.location.lat();
                const lng = place.geometry.location.lng();
                const timestamp = Math.floor(Date.now() / 1000); // current time in seconds
                const apiKey = "AIzaSyCi13kIXghPduvQuzRIneh9WVBZ61W3-T8"; // Replace with your actual key

                const url = `https://maps.googleapis.com/maps/api/timezone/json?location=${lat},${lng}&timestamp=${timestamp}&key=${apiKey}`;

                fetch(url)
                .then(response => response.json())
                .then(data => {
                    $("#timezone").val(data.timeZoneId);
                })
                .catch(error => {
                    console.error("Timezone fetch failed:", error);
                });
            });
        }
    </script>
@endpush
