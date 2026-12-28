@extends('layouts.back-end.app-seller')

@section('title', translate('Post_Your_Request'))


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

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                {{ translate('Post_Your_Request') }}
            </h2>
        </div>
        <form class="post-form text-start" action="{{ route('vendor.sourcing.store-your-request') }}" method="POST"
              enctype="multipart/form-data" id="post-form"> @csrf
            <div class="card p-3">
                <div class="card-body">
                    <div class="row justify-content-center">
                        <div class="col-sm-12 col-md-9">
                            <div class="form-system-language-form" id="post-form-div">
                                <div class="row mb-3">
                                    <div class="col-sm-12 col-md-6">
                                        <label class="title-color" for="product_name">
                                            {{ translate('Product_Name') }}
                                        </label>
                                        <input type="text" class="form-control" name="product_name" id="product_name"
                                            placeholder="{{ translate('What are you looking for') }}"
                                            value="{{ old('product_name') }}">
                                    </div>

                                    <div class="col-sm-12 col-md-6">
                                        <label class="title-color" for="date_required">
                                            {{ translate('respond_by') }}
                                        </label>
                                        <input type="date" class="form-control" name="date_required" id="date_required"
                                            value="{{ old('date_required') }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-12 col-md-6">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-7">
                                                <label class="title-color" for="product_name">
                                                    {{ translate('Sourcing_Quantity') }}
                                                </label>
                                                <input type="text" class="form-control" name="sourcing_quantity" id="sourcing_quantity"
                                                    placeholder="{{ translate('Enter the amount you need') }}"
                                                    value="{{ old('sourcing_quantity') }}">
                                            </div>
                                            <div class="col-sm-12 col-md-5">
                                                <label class="title-color" for="quantity_type">&nbsp;</label>
                                                <select class="js-select2-custom form-control" name="quantity_type" id="quantity_type" data-placeholder="{{ translate('Select Quantity Type') }}">
                                                    <option value=""></option>
                                                    <option value="pieces" {{ old('quantity_type') == 'pieces' ? 'selected' : '' }}>
                                                        {{ translate('Pieces') }}
                                                    </option>
                                                    <option value="bulk" {{ old('quantity_type') == 'bulk' ? 'selected' : '' }}>
                                                        {{ translate('Bulk') }}
                                                    </option>
                                                    <option value="box" {{ old('quantity_type') == 'box' ? 'selected' : '' }}>
                                                        {{ translate('Box') }}
                                                    </option>
                                                    <option value="set" {{ old('quantity_type') == 'set' ? 'selected' : '' }}>
                                                        {{ translate('Set') }}
                                                    </option>
                                                    <option value="pack" {{ old('quantity_type') == 'pack' ? 'selected' : '' }}>
                                                        {{ translate('Pack') }}
                                                    </option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <label class="title-color" for="frequency">
                                            {{ translate('Frequency') }}
                                        </label>
                                        <select class="js-select2-custom form-control" name="frequency" id="frequency" data-placeholder="{{ translate('Select Frequency') }}">
                                            <option value=""></option>
                                            <option value="daily" {{ old('frequency') == 'daily' ? 'selected' : '' }}>Daily</option>
                                            <option value="weekly" {{ old('frequency') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                            <option value="monthly" {{ old('frequency') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                            <option value="quarterly" {{ old('frequency') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                            <option value="annually" {{ old('frequency') == 'annually' ? 'selected' : '' }}>Annually</option>
                                            <option value="one_time" {{ old('frequency') == 'one_time' ? 'selected' : '' }}>One Time</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group pt-4">
                                    <label class="title-color" for="detailed_requirements">{{ translate('detailed_requirements') }} </label>
                                    <textarea name="detailed_requirements" class="summernote" id="detailed_requirements">{{ old('detailed_requirements') }}</textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-sm-12 col-md-4">
                                        <div class="form-group">
                                            <div>
                                                <div class="custom_upload_input">
                                                    <input type="file" name="mobile_app_image"
                                                        class="custom-upload-input-file action-upload-color-image"
                                                        id="mobile_app_image"
                                                        data-imgpreview="pre_img_viewer"
                                                        accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">

                                                    <span
                                                        class="delete_file_input btn btn-outline-danger btn-sm square-btn d--none"
                                                        id="delete_file_input">
                                                        <i class="tio-delete"></i>
                                                    </span>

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
                                                    {{ translate('image_format') }} : {{ 'Jpg, png, jpeg, webp,' }}
                                                    <br>
                                                    {{ translate('image_size') }} : {{ translate('max') }} {{ '2 MB' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-end gap-3 mt-3 mx-1">
                <button type="reset" class="btn btn-secondary px-5" onclick="cancel()">{{ translate('cancel') }}</button>
                <button type="button"
                        class="btn btn--primary px-5 product-add-requirements-check">{{ translate('submit') }}</button>
            </div>
        </form>
    </div>
@endsection

@push('script')
    <script>
        let messageAreYouSure = "{{ translate('are_you_sure') }}";
        let messageYesWord = "{{ translate('yes') }}";
        let messageNoWord = "{{ translate('no') }}";
        let messageWantAddPost = "{{ translate('message_want_add_post') }}";
        let postAddedSuccessfully = "{{ translate('Post_added_successfully') }}";
        let redirectRoute = "{{ route('vendor.posts.index') }}";
    </script>
    <script src="{{ dynamicAsset('public/assets/select2/js/select2.min.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/post-add.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/file-uploader.js') }}"></script>
    <script
            src="{{ theme_asset(path: 'public/assets/front-end/vendor/bs-custom-file-input/dist/bs-custom-file-input.min.js') }}">
    </script>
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

    <script>
        function cancel() {

            // Get the form element by its ID
            var form = $('#post-form');

            // Reset the form
            form.trigger('reset');

            var imgPreview = $('#pre_img_viewer');
            var delete_file_input = $('#delete_file_input');

            // Check if imgPreview exists
            if (imgPreview.length) {
                imgPreview.attr('src', ''); // Clear image preview (using jQuery to set the 'src' attribute)
                imgPreview.addClass('d-none'); // Hide image preview by adding 'd-none' class

                delete_file_input.addClass('d-none'); // Hide the delete button by adding 'd-none' class
            }

            var lblmultiFileUploader = $('#lblmultiFileUploader');
            var previews = $('#previews');

            if (previews && lblmultiFileUploader) {
                var fileInput = $('#multiFileUploader');
                // Clear the file input field value
                fileInput.val('');

                previews.html('');

                // Recreate the label
                lblmultiFileUploader.html(`
                        <i class="fa-solid fa-cloud-arrow-up text-dark"></i>
                        <p>Click to browse</p>
                `);

            }

            $('#summernote').summernote('code', ''); // Clear Summernote content

            // Reset the select2 dropdowns (if applicable)
            $('#privacy').val(null).trigger('change'); // Reset privacy select
            $('#tagged_users_id').val(null).trigger('change'); // Reset tagged users select
            $('#activity_feeling').val(null).trigger('change'); // Reset activity feeling select

        }
    </script>
@endpush
