@extends('layouts.front-end.app')

@section('title', translate('Edit_Your_Request'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .h-70px {
            height: 70px !important;
        }
        .h-200px {
            height: 150px !important;
        }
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
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/select2/css/select2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/file-upload.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endpush

@section('content')
<div class="container py-2 py-md-4 p-0 p-md-2 user-profile-container px-5px">
    <div class="row">
        @include('web-views.partials._profile-aside')
        <section class="col-lg-9 __customer-profile customer-profile-wishlist px-0">
            <div class="mb-3 d-lg-none text-right">
                <button class="profile-aside-btn btn btn--primary px-2 rounded px-2 py-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="... [SVG path remains unchanged] ..." fill="white"/>
                    </svg>
                </button>
            </div>
            <div class="card __card h-100">
                <div class="card-body">
                    <form class="post-form text-start" 
                          action="{{ route('sourcing.rfqs.update', ['rfq' => $rfq->id]) }}" 
                          method="POST" 
                          enctype="multipart/form-data" 
                          id="post-form">
                        @csrf
                        @method('PUT')

                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <h5 class="mb-0 fs-16 font-bold">{{ translate('Edit Your Request') }}</h5>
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
                                                placeholder="{{ translate('What are you looking for') }}"
                                                value="{{ old('product_name', $rfq->product_name) }}" required>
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
                                                value="{{ old('date_required', $rfq->date_required) }}"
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
                                                        placeholder="{{ translate('Enter the amount you need') }}"
                                                        value="{{ old('qty', $rfq->qty) }}" required>
                                                </div>
                                                <div class="col-sm-12 col-md-5">
                                                    <label class="title-color" for="qty_type">&nbsp;</label>
                                                    <select class="custom-select" name="qty_type" id="qty_type" data-placeholder="{{ translate('Select Quantity Type') }}">
                                                        <option value="pieces" {{ old('qty_type', $rfq->qty_type) == 'pieces' ? 'selected' : '' }}>
                                                            {{ translate('Pieces') }}
                                                        </option>
                                                        <option value="bulk" {{ old('qty_type', $rfq->qty_type) == 'bulk' ? 'selected' : '' }}>
                                                            {{ translate('Bulk') }}
                                                        </option>
                                                        <option value="box" {{ old('qty_type', $rfq->qty_type) == 'box' ? 'selected' : '' }}>
                                                            {{ translate('Box') }}
                                                        </option>
                                                        <option value="set" {{ old('qty_type', $rfq->qty_type) == 'set' ? 'selected' : '' }}>
                                                            {{ translate('Set') }}
                                                        </option>
                                                        <option value="pack" {{ old('qty_type', $rfq->qty_type) == 'pack' ? 'selected' : '' }}>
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
                                            <select class="custom-select" name="frequency" id="frequency" data-placeholder="{{ translate('Select Frequency') }}">
                                                <option value="daily" {{ old('frequency', $rfq->frequency) == 'daily' ? 'selected' : '' }}>Daily</option>
                                                <option value="weekly" {{ old('frequency', $rfq->frequency) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                                <option value="monthly" {{ old('frequency', $rfq->frequency) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                <option value="quarterly" {{ old('frequency', $rfq->frequency) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                                <option value="annually" {{ old('frequency', $rfq->frequency) == 'annually' ? 'selected' : '' }}>Annually</option>
                                                <option value="one_time" {{ old('frequency', $rfq->frequency) == 'one_time' ? 'selected' : '' }}>One Time</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group pt-4">
                                        <label class="title-color" for="detailed_requirements">{{ translate('detailed_requirements') }} <span class="text-danger">*</span> </label>
                                        <textarea 
                                            name="detailed_requirements" 
                                            class="summernote" id="detailed_requirements"
                                            data-error="{{ translate('Please provide detailed requirements') }}"
                                        >{{ old('detailed_requirements', $rfq->detailed_requirements) }}</textarea>
                                        <div class="invalid-feedback" id="detailed_requirements-error"></div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 col-md-4">
                                            <div class="form-group">
                                                <div class="file-uploader">
                                                    <label for="multiFileUploader">
                                                        <i class="fa-solid fa-cloud-arrow-up text-dark"></i>
                                                        <p>Click to browse</p>
                                                    </label>
                                                    <input type="file" class="fileUploader position-absolute visibility-hidden"
                                                        name="multiple_files[]" id="multiFileUploader"
                                                        accept=".jpg,.jpeg,.png,.gif,.mp4,.mov,.wmv,.avi,.mkv,.webm"/>
                                                    <div class="preview-files">
                                                        <div class="row justify-content-start px-3"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center gap-3 mt-3 mx-1">
                            <button type="submit" class="btn btn--primary px-5">{{ translate('Update Now') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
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
        window.preloadedImage = {
            full_path: "{{ $rfq->full_path ?? '' }}",
            file_name: "{{ basename($rfq->image ?? '') }}"
        };
        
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