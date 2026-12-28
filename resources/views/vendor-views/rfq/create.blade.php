@extends('layouts.back-end.app-seller')

@section('title', translate('RFQ Details'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .h-70px {
            height: 70px !important;
        }

        .h-200px {
            height: 150px !important;
        }
    </style>
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/select2/css/select2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/file-upload.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .custom_upload_input {
            width: 150px !important;
        }

        .upload_images_area .upload_img_box img {
            object-fit: cover;
        }

        .upload_images_area .upload_img_box {
            width: 150px;
            height: 250px;
            margin-inline-end: 1rem !important;
        }

        .upload_images_area img {
            width: 150px;
            height: 150px;
            margin-inline-end: 1rem !important;
        }

        .visibility-hidden {
            visibility: hidden;
        }
    </style>
@endpush
<x-flatpickr::style />
@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize">{{ translate('RFQ Create') }}</h2>
    </div>

    <div class="card p-3">
        <div class="card-body">
            <div class="">
                <form class="post-form text-start" action="{{ route('vendor.sourcing.rfq.store') }}" method="POST"
                    enctype="multipart/form-data" id="post-form"> @csrf
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <h5 class="mb-0 fs-16 font-bold">{{ translate('Post Your Request') }}</h5>
                    </div>
                    <div class="card p-3">
                        <div class="card-body">
                            <div class="form-system-language-form" id="post-form-div">
                                <div class="row mb-3">
                                    <div class="col-sm-12 col-md-6">
                                        <label class="title-color" for="product_name">
                                            {{ translate('Product_Name') }}
                                        </label>
                                        <input type="text" class="form-control" name="product_name" id="product_name"
                                            placeholder="{{ translate('What are you looking for') }}" required>
                                    </div>
            
                                    <div class="col-sm-12 col-md-6">
                                        <label class="title-color" for="date_required">
                                            {{ translate('respond_by') }}
                                        </label>
                                        <x-flatpickr 
                                            date-format="m/d/Y" 
                                            :min-date="today()"
                                            name="date_required" 
                                            id="date_required"
                                        />
                                    </div>
                                </div>
            
                                <div class="row mb-3">
                                    <div class="col-sm-12 col-md-6">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-7">
                                                <label class="title-color" for="qty">
                                                    {{ translate('Sourcing_Quantity') }}
                                                </label>
                                                <input type="text" class="form-control" name="qty" id="qty"
                                                    placeholder="{{ translate('Enter the amount you need') }}" required>
                                            </div>
                                            <div class="col-sm-12 col-md-5">
                                                <label class="title-color" for="qty_type">&nbsp;</label>
                                                <select class="custom-select" name="qty_type" id="qty_type" data-placeholder="{{ translate('Select Quantity Type') }}">
                                                    @foreach(units() as $unit)
                                                        <option value="{{ $unit }}">{{ $unit }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
            
                                    <div class="col-sm-12 col-md-6">
                                        <label class="title-color" for="frequency">
                                            {{ translate('Frequency') }}
                                        </label>
                                        <select class="custom-select" name="frequency" id="frequency" data-placeholder="{{ translate('Select Frequency') }}">
                                            <option value="daily">Daily</option>
                                            <option value="weekly">Weekly</option>
                                            <option value="monthly">Monthly</option>
                                            <option value="quarterly">Quarterly</option>
                                            <option value="annually">Annually</option>
                                            <option value="one_time">One Time</option>
                                        </select>
                                    </div>
                                </div>
            
                                <div class="form-group pt-4">
                                    {{-- <label class="title-color" for="detailed_requirements">{{ translate('detailed_requirements') }}</label>
                                    <textarea name="detailed_requirements" class="summernote" id="detailed_requirements"></textarea> --}}
                                    <label class="title-color" for="detailed_requirements">{{ translate('detailed_requirements') }}    <span class="text-danger">*</span></label>
                                        <textarea name="detailed_requirements" class="summernote" id="detailed_requirements"
                                            data-error="{{ translate('Please provide detailed requirements') }}"
                                            required>{{ old('detailed_requirements') }}
                                        </textarea>
                                    <div class="invalid-feedback" id="detailed_requirements-error"></div>
                                </div>
            
                                <div>
                                    <div class="custom_upload_input">
                                        <input type="file" name="multiple_files[]"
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
            
                            </div> <!-- end form-system-language-form -->
                        </div> <!-- end card-body -->
                    </div> <!-- end card -->
            
                    <div class="row justify-content-center gap-3 mt-3 mx-1">
                        <button type="submit" class="btn btn--primary px-5">{{ translate('Create Now') }}</button>
                    </div>
                </form>
            </div>
            
        </div>        
    </div>
</div>
@endsection
<x-flatpickr::script />

@push('script')
<script src="{{ dynamicAsset('public/assets/select2/js/select2.min.js') }}"></script>
<script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.js') }}"></script>
<script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/post-add.js') }}"></script>
<script src="{{ theme_asset(path: 'assets/front-end/js/file-uploader.js') }}"></script>
{{-- <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bs-custom-file-input/dist/bs-custom-file-input.min.js') }}"></script> --}}
<script>
    $(document).ready(function() {
        function formatOption(option) {
            if (!option.id) {
                return option.text;
            }
            var imageUrl = $(option.element).data("icon");
            return $('<span><img src="' + window.location.origin + '/images/' + imageUrl +
                '" width="20" height="20" style="margin-right:5px;"/> ' +
                option.text + '</span>');
        }

        $("#activity_feeling").select2({
            templateResult: formatOption,
            templateSelection: formatOption,
            allowClear: true, // Enables the clear (×) button
            placeholder: "Select an Activity or Feeling" // Placeholder text
        });

        $('#delete_file_input').on('click', function () {
            var imgPreview = $('#pre_img_viewer');
            var fileInput = $('#mobile_app_image');
            var deleteButton = $(this);

            imgPreview.attr('src', '').addClass('d-none');
            fileInput.val('');
            deleteButton.addClass('d-none');
        });

        $('#mobile_app_image').on('change', function () {
            var deleteButton = $('#delete_file_input');
            var imgPreview = $('#pre_img_viewer');
            var file = this.files[0];

            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.attr('src', e.target.result).removeClass('d-none');
                    deleteButton.removeClass('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endpush


@push('script')
    
    <script>
        $(document).ready(function() {
            // Initialize summernote
            $('.summernote').summernote({
                height: 200,
                callbacks: {
                    onChange: function(contents) {
                        validateDetailedRequirements();
                    }
                }
            });

            // Form validation
            $('#post-form').on('submit', function(e) {
                let isValid = true;
                
                // Validate detailed requirements
                if (!validateDetailedRequirements()) {
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });

            function validateDetailedRequirements() {
                const content = $('.summernote').summernote('code');
                const strippedContent = content.replace(/<[^>]*>/g, '').trim();
                const errorElement = $('#detailed_requirements-error');
                
                if (!strippedContent) {
                    errorElement.text($('#detailed_requirements').data('error')).show();
                    $('#detailed_requirements').closest('.form-group').addClass('has-error');
                    return false;
                } else {
                    errorElement.hide();
                    $('#detailed_requirements').closest('.form-group').removeClass('has-error');
                    return true;
                }
            }
        });
    </script>

    <style>
        .has-error .note-editor {
            border-color: #dc3545;
        }
        .invalid-feedback {
            display: none;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
@endpush