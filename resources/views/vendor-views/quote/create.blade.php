@extends('layouts.back-end.app-seller')

@section('title', translate('Create Your Quote'))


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
                {{ translate('Create Your Quote') }}
            </h2>
        </div>
        <form class="post-form text-start" action="{{ route('vendor.sourcing.quote.store') }}" method="POST"
              enctype="multipart/form-data" id="post-form"> @csrf
            <div class="card p-3">
                <div class="card-body">
                    @include('vendor-views.partials._notifications')
                    <div class="row justify-content-center">
                        <div class="col-sm-12 col-md-9">
                            <div class="form-system-language-form" id="post-form-div">

                                <div class="form-group mb-4">
                                    <label class="title-color" for="what_can_you_offer">{{ translate('What can you offer') }} </label>
                                    <textarea name="what_can_you_offer" class="summernote" id="what_can_you_offer">{{ old('what_can_you_offer') }}</textarea>
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label class="title-color" for="why_you">{{ translate('Why You') }}? </label>
                                    <textarea name="why_you" class="summernote" id="why_you">{{ old('why_you') }}</textarea>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-12 col-md-9">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-7">
                                                <label class="title-color" for="price">
                                                    {{ translate('Price') }}
                                                </label>
                                                <input type="number" step="0.01" min="0" class="form-control" name="price" id="price" placeholder="{{ translate('Price') }}" value="{{ old('price') }}">
                                            </div>
                                            <div class="col-sm-12 col-md-5">
                                                <label class="title-color" for="qty_type">&nbsp;</label>
                                                <select class="js-select2-custom form-control" name="qty_type" id="qty_type" data-placeholder="{{ translate('Select Quantity Type') }}">
                                                    @foreach(units() as $unit)
                                                        <option
                                                            value={{ $unit }}
                                                            {{ old('qty_type') == $unit ? 'selected' : ''}}
                                                        >
                                                            {{ $unit }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-12 col-md-9">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-7">
                                                <div class="row mb-3">
                                                    <div class="col-sm-12 col-md-12">
                                                        <label class="title-color" for="sourcing_rfq_id">{{ translate('Product Name') }}</label>
                                                        <select class="js-select2-custom form-control" name="sourcing_rfq_ids[]" id="sourcing_rfq_ids" data-placeholder="{{ translate('Related Product') }}" multiple>
                                                            <option value=""></option>
                                                            @if(filled($products))
                                                                @foreach($products as $id=>$product)
                                                                    <option value="{{ $product['id'] }}">{{ $product['text'] }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-12 col-md-12">
                                                        <label class="title-color" for="shipping_expense">{{ translate('Shipping Expense') }}</label>
                                                        <select class="js-select2-custom form-control" name="shipping_expense" id="shipping_expense" data-placeholder="{{ translate('Included') }}">
                                                            <option value=""></option>
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-5">
                                                <div class="row">
                                                    <div class="col-sm-12 col-md-12">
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
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-end gap-3 mt-3 mx-1">
                <a href="{{ route('vendor.sourcing.quote.index') }}" class="btn btn-secondary px-5">{{ translate('cancel') }}</a>
                <button type="submit"
                        class="btn btn--primary px-5 create-now">{{ translate('Create Now') }}</button>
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
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bs-custom-file-input/dist/bs-custom-file-input.min.js') }}"></script>
    <script>
        var quoteListUrl = "{{ url()->previous() }}";
        $(document).ready(function() {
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

            $(document).on('click', '.respond-now', function (e) {
                e.preventDefault();

                let form = $('#post-form');

                // Sanitize Summernote fields
                $('.summernote').each(function () {
                    let content = $(this).summernote('code');
                    let tempDiv = document.createElement("div");
                    tempDiv.innerHTML = content;
                    let textContent = tempDiv.textContent || tempDiv.innerText || "";

                    if (textContent.trim() === '') {
                        $(this).summernote('code', '');
                    }
                });

                let formData = new FormData(form[0]);
                let url = form.attr('action');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $('.text-danger').remove();
                        $('input, select, textarea').removeClass('is-invalid');
                        $('.select2-container .select2-selection').removeClass('is-invalid');
                        $('.note-editor').removeClass('is-invalid');
                    },
                    success: function (response) {
                        toastr.success(postAddedSuccessfully);

                        // Reset form
                        form.trigger('reset');
                        $('.js-select2-custom').val(null).trigger('change');
                        $('.summernote').summernote('code', '');

                        $('#pre_img_viewer').attr('src', '').addClass('d-none');
                        $('#mobile_app_image').val('');
                        $('#delete_file_input').addClass('d-none');
                        $('#multiFileUploader').val('');
                        $('#previews').html('');
                        $('#lblmultiFileUploader').html(`
                            <i class="fa-solid fa-cloud-arrow-up text-dark"></i>
                            <p>Click to browse</p>
                        `);

                        setTimeout(function(){
                            window.location.href=quoteListUrl;
                        },2000);
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $('.text-danger').remove();
                            $('.is-invalid').removeClass('is-invalid');

                            let firstErrorKey = null;

                            $.each(errors, function (fieldName, messages) {
                                if (!firstErrorKey) firstErrorKey = fieldName;

                                // Normalize dot-notation like sourcing_rfq_ids.0 to sourcing_rfq_ids
                                let baseFieldName = fieldName.replace(/\.\d+$/, '');
                                let field = $('[name="' + baseFieldName + '[]"], [name="' + baseFieldName + '"]');

                                if (field.hasClass('js-select2-custom')) {
                                    field.next('.select2-container').find('.select2-selection').addClass('is-invalid');
                                    if (field.parent().find('.text-danger').length === 0) {
                                        field.parent().append('<div class="text-danger">' + messages[0] + '</div>');
                                    }
                                } else if (field.hasClass('summernote')) {
                                    field.next('.note-editor').addClass('is-invalid');
                                    if (field.parent().find('.text-danger').length === 0) {
                                        field.parent().append('<div class="text-danger">' + messages[0] + '</div>');
                                    }
                                } else {
                                    field.addClass('is-invalid');
                                    if (field.next('.text-danger').length === 0) {
                                        field.after('<div class="text-danger">' + messages[0] + '</div>');
                                    }
                                }
                            });

                            if (firstErrorKey) {
                                let scrollTarget = $('[name="' + firstErrorKey.replace(/\.\d+$/, '') + '[]"], [name="' + firstErrorKey.replace(/\.\d+$/, '') + '"]');
                                if (scrollTarget.length) {
                                    $('html, body').animate({
                                        scrollTop: scrollTarget.offset().top - 100
                                    }, 500);
                                }
                            }

                            toastr.error(xhr.responseJSON.message || "Validation failed.");
                        } else {
                            toastr.error("Something went wrong. Please try again.");
                        }
                    }
                });
            });

        });
    </script>

    <script>
        function cancel() {

            // Reset the form
            var form = $('#post-form');
            form.trigger('reset');

            // Clear Summernote fields
            $('.summernote').each(function () {
                $(this).summernote('code', '');
            });

            // Clear Select2 fields
            $('.js-select2-custom').each(function () {
                $(this).val(null).trigger('change'); // Clears both single and multiple selects
            });

            // Clear image preview
            var imgPreview = $('#pre_img_viewer');
            var delete_file_input = $('#delete_file_input');

            if (imgPreview.length) {
                imgPreview.attr('src', '');
                imgPreview.addClass('d-none');
                delete_file_input.addClass('d-none');
            }

            // Reset file input and preview label
            var lblmultiFileUploader = $('#lblmultiFileUploader');
            var previews = $('#previews');
            var fileInput = $('#multiFileUploader');

            if (previews.length && lblmultiFileUploader.length) {
                fileInput.val('');
                previews.html('');

                lblmultiFileUploader.html(`
                    <i class="fa-solid fa-cloud-arrow-up text-dark"></i>
                    <p>Click to browse</p>
                `);
            }
        }
    </script>
@endpush
