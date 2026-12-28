@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/select2/css/select2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/front-end/css/file-upload.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .visibility-hidden {
            visibility: hidden;
        }
    </style>
@endpush
@php
    function checkSelected($post, $friend)
    {
        $taggedUsers = json_decode($post->tagged_user_ids ?? '[]', true);

        return collect($taggedUsers)->contains(function ($user) use ($friend) {
            return $user['id'] === $friend->id && $user['type'] === $friend->type;
        })
            ? 'selected'
            : '';
    }
@endphp
<form class="post-form text-start" action="{{ $route }}" method="POST"
      enctype="multipart/form-data" id="post-form">

    @if ($post)
        @method('PUT')
    @endif
    @csrf
    <div class="card">
        <div class="card-body">
            <div class="form-system-language-form" id="post-form-div">
                <div class="form-group pt-4">
                    <label class="title-color" for="post_description">{{ translate('post_description') }} <span
                              class="input-required-icon">*</span></label>
                    <textarea name="description" class="summernote" id="summernote">{{ old('description', $post?->description) }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group" style="display:none;">
                            <label class="title-color" for="privacy">
                                {{ translate('privacy') }}
                                <span class="input-required-icon">*</span>
                            </label>
                            <select class="js-select2-custom form-control select2-hidden-accessible" name="privacy"
                                    id="privacy">
                                <option value="" disabled >{{ translate('Select Privacy') }}</option>
                                <option value="public"
                                        {{ old('privacy', $post?->privacy) === 'public' ? 'selected' : 'selected' }}>
                                    {{ translate('Public') }}
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <div>
                                    <label for="mobile_app_image"
                                           class="title-color text-capitalize font-weight-bold mb-0">
                                        {{ translate('Upload a preview (for mobile application)') }}
                                    </label>
                                    <span
                                          class="badge badge-soft-info">{{ THEME_RATIO[theme_root_path()]['Product Image'] }}</span>
                                    <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                          title="{{ translate('add_your_products_thumbnail_in') }} JPG, PNG or JPEG {{ translate('format_within') }} 2MB">
                                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}"
                                             alt="">
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="custom_upload_input">
                                    <input type="file" name="mobile_app_image"
                                           class="custom-upload-input-file action-upload-color-image"
                                           id="mobile_app_image"
                                           data-imgpreview="pre_img_viewer"
                                           accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">

                                    @if (!$post)
                                        <span
                                              class="delete_file_input btn btn-outline-danger btn-sm square-btn d--none"
                                              id="delete_file_input">
                                            <i class="tio-delete"></i>
                                        </span>
                                    @endif

                                    <div class="img_area_with_preview position-absolute z-index-2">
                                        <img id="pre_img_viewer"
                                             class="h-auto aspect-1 bg-white {{ $post ? ' ' : 'd-none' }}"
                                             src="{{ $post?->full_path }}"
                                             alt="">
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
                                    {{ 'jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff,.webp' }}
                                    <br>
                                    {{ translate('image_size') }} : {{ translate('max') }} {{ '10 MB' }}
                                </p>
                            </div>
                        </div>

                    </div>
                    <div class="col-sm-12 col-md-8">
                        <div class="form-group">
                            @if ($post)
                                <div class="row g-1">
                                    @foreach ($post->media_files as $media_file)
                                        @if ($media_file->is_video)
                                            <div class="col-auto position-relative"
                                                id="previous-uploaded-img-{{ $media_file->id }}">
                                                <a href="#"
                                                onclick="confirmAction('{{ route('vendor.media.file.delete', $media_file->id) }}', true)"
                                                class="post-edit-img-del"><i class="fa-solid fa-trash"></i></a>
                                                <picture class="editing-items position-relative e_before">
                                                    <video height="60px" class="rounded-5px"
                                                        src="{{ $media_file->full_path }}"
                                                        controls></video>
                                                </picture>
                                            </div>
                                        @else
                                            <div class="col-auto position-relative"
                                                id="previous-uploaded-img-{{ $media_file->id }}">

                                                <a href="#"
                                                onclick="confirmAction('{{ route('vendor.media.file.delete', $media_file->id) }}', true)"
                                                class="post-edit-img-del"><i class="fa-solid fa-trash"></i></a>

                                                <picture class="editing-items position-relative e_before">
                                                    <img height="60px" class="rounded-5px"
                                                        src="{{ $media_file->full_path }}">
                                                </picture>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                            <label class="font-semibold title-color"
                                for="inlineFormCustomSelect">{{ translate('Multiple_post_images') }}</label>
                            <div class="file-uploader">
                                <label for="multiFileUploader" id="lblmultiFileUploader">
                                    <i class="fa-solid fa-cloud-arrow-up text-dark"></i>
                                    <p>Click to browse</p>
                                </label>
                                <input type="file" class="fileUploader position-absolute visibility-hidden"
                                    name="multiple_files[]" id="multiFileUploader"
                                    accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*, .mp4, mov, .wmv, .avi"
                                    multiple />
                                <div class="preview-files">
                                    <div class="row justify-content-start px-3" id="previews"></div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media Post Section -->
                <div class="form-group mt-4">
                    <label class="title-color font-weight-bold mb-3">
                        {{ translate('post_to_social_media') }}
                    </label>
                    <div id="socialMediaLoading" class="text-center py-2" style="display: none;">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">{{ translate('loading') }}...</span>
                        </div>
                    </div>
                    <div id="socialMediaAccountsContainer" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted">{{ translate('select_platforms_to_post') }}:</small>
                            <button type="button" class="btn btn-sm btn-link p-0" id="selectAllSocialAccounts">
                                {{ translate('select_all') }}
                            </button>
                        </div>
                        <div id="socialMediaAccounts" class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                            <!-- Connected accounts will be loaded here -->
                        </div>
                        <div id="socialMediaNoAccounts" class="alert alert-warning mt-2" style="display: none;">
                            {{ translate('no_connected_social_media_accounts') }}.
                            <a href="{{ route('vendor.shop-settings.social-media') }}">{{ translate('connect_accounts') }}</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row justify-content-end gap-3 mt-3 mx-1">
        <button type="reset" class="btn btn-secondary px-5" onclick="cancel()">{{ translate('cancel') }}</button>
        <button type="button"
                class="btn btn--primary px-5 product-add-requirements-check">{{ translate($post ? 'save' : 'submit') }}</button>
    </div>
</form>

@push('script')
    <script>
        let messageAreYouSure = "{{ translate('are_you_sure') }}";
        let messageYesWord = "{{ translate('yes') }}";
        let messageNoWord = "{{ translate('no') }}";
        let messageWantAddPost = "{{ translate('message_want_add_post') }}";
        let postAddedSuccessfully = "{{ translate('Post_added_successfully') }}";
        let redirectRoute = "{{ url()->previous() }}";
        let onEdit = "{{ $post ? true : false }}";
        let connectedSocialMediaUrl = "{{ route('vendor.posts.connected-social-media') }}";
    </script>
    <script src="{{ dynamicAsset(path: 'public/assets/select2/js/select2.min.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.js') }}"></script>
    <script src="{{ dynamicAsset('public/assets/back-end/js/vendor/post-add.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'assets/front-end/js/file-uploader.js') }}"></script>
    <script
            src="{{ dynamicAsset(path: 'public/assets/front-end/vendor/bs-custom-file-input/dist/bs-custom-file-input.min.js') }}">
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

            $('.tio-delete').on('click', function() {
                $('#pre_img_viewer').attr('src', '');
                $('#pre_img_viewer').addClass('d-none');
                $('.delete_file_input').addClass('d-none');
            });

            $('.summernote').summernote({
                height: 150,
                toolbar: [
                    ["style", ["bold", "italic", "underline", "clear"]],
                    ["font", ["strikethrough", "superscript", "subscript"]],
                    ["fontsize", ["fontsize"]],
                    ["color", ["color"]],
                    ["para", ["ul", "ol", "paragraph"]],
                    ["height", ["height"]],
                ],
            });
        });

        function ajaxAction(url, method, formData) {
            console.log(url);
            if (!method) {
                method = 'get';
            }
            $.ajax({
                type: method,
                url: url,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
                },
                data: {
                    formData
                },
                success: function(response) {
                    distributeServerResponse(response);
                }
            });
        }

        function distributeServerResponse(response) {
            if (response) {
                response = JSON.parse(response);
                //For redirect to another url in a new tab
                if (typeof response.open_new_tab !== "undefined" && response.open_new_tab !== 0) {
                    window.open(response.open_new_tab, '_blank');
                }

                //For redirect to another url
                if (typeof response.url !== "undefined" && response.url !== 0) {
                    window.location.href = response.url;
                }

                //For reload after submission
                if (typeof response.reload !== "undefined" && response.reload !== 0) {
                    location.reload();
                }

                //For show element in a specific element
                if (typeof response.elemSelector !== "undefined" && response.elemSelector !== 0) {
                    $(response.elemSelector).html(response.content);
                    $(response.elemSelector).show();
                }

                //for show a element
                if (typeof response.showElem !== "undefined" && response.showElem !== 0) {
                    $(response.showElem).css('display', 'inline-block');
                }


                //for hide a element
                if (typeof response.hideElem !== "undefined" && response.hideElem !== 0) {
                    $(response.hideElem).hide();
                }

                //for fade in a element
                if (typeof response.fadeInElem !== "undefined" && response.fadeInElem !== 0) {
                    $(response.fadeInElem).show();
                }

                //for fade out a element
                if (typeof response.fadeOutElem !== "undefined" && response.fadeOutElem !== 0) {
                    $(response.fadeOutElem).hide();
                }

                //for hide custom modal
                if (typeof response.hideCustomModal !== "undefined" && response.hideCustomModal !== 0) {
                    $('#customModal').removeClass('custom-modal-show');
                }

                //For showing success message
                if (typeof response.errorMessage !== "undefined" && response.errorMessage !== 0) {
                    console.log('Success message ' + response.errorMessage);
                }

                //For showing error message
                if (typeof response.successMessage !== "undefined" && response.successMessage !== 0) {
                    console.log('Error message ' + response.successMessage);
                }

                //For appending elements
                if (typeof response.appendElement !== "undefined" && response.appendElement !== 0) {
                    $(response.appendElement).append(response.content);
                }

                //Fo prepending elements
                if (typeof response.prependElement !== "undefined" && response.prependElement !== 0) {
                    $(response.prependElement).prepend(response.content);
                }

                //For appending elements after a element
                if (typeof response.appendAfterElement !== "undefined" && response.appendAfterElement !== 0) {
                    $(response.appendAfterElement).after(response.content);
                }

                if (typeof response.replaceUrl !== "undefined" && response.replaceUrl !== 0) {
                    window.location.href(response.url);
                }

                //For form validation Error
                if (typeof response.validationError !== "undefined" && response.validationError !== 0) {

                    $('.form-validation-error-label').remove();
                    Object.keys(response.validationError).forEach(key => {
                        if ($("[name=" + key + "]").height() > 0) {
                            $("[name=" + key + "]").after(
                                '<small class="form-validation-error-label">' + response
                                .validationError[key][0] + '</small>');
                        } else {
                            $("input[name='" + key + "[]']").after(
                                '<small class="form-validation-error-label">' +
                                response.validationError[key][0] + '</small>');
                        }
                    });
                }

            }
        }

        function confirmAction(url, is_ajax) {
            $('#alertModal').modal('show');
            if (is_ajax) {
                $('#alertContinueLink')
                    .off('click')
                    .on('click', function() {
                        ajaxAction(url);
                        $('#alertModal').modal('hide');
                    })
                    .attr('href', 'javascript:void(0)');
            } else {
                $('#alertContinueLink')
                    .off('click')
                    .attr('href', url);
            }
        }

        function cancel() {

            if (onEdit) {
                window.location.href = redirectRoute;
            }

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

            // Reset social media checkboxes
            $('.social-media-checkbox').prop('checked', false);
        }

        // Load connected social media accounts on page load
        $(document).ready(function() {
            if (connectedSocialMediaUrl) {
                loadConnectedSocialMediaAccounts();
            }
        });

        // Load connected social media accounts
        function loadConnectedSocialMediaAccounts() {
            $('#socialMediaLoading').show();
            $('#socialMediaAccountsContainer').hide();
            $('#socialMediaNoAccounts').hide();
            $('#socialMediaAccounts').empty();

            $.ajax({
                url: connectedSocialMediaUrl,
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#socialMediaLoading').hide();
                    
                    if (response.success && response.accounts && response.accounts.length > 0) {
                        $('#socialMediaAccountsContainer').show();
                        renderSocialMediaAccounts(response.accounts);
                    } else {
                        $('#socialMediaNoAccounts').show();
                        $('#socialMediaAccountsContainer').show();
                    }
                },
                error: function(xhr) {
                    $('#socialMediaLoading').hide();
                    $('#socialMediaAccountsContainer').show();
                    console.error('Failed to load social media accounts');
                }
            });
        }

        // Render social media account checkboxes
        function renderSocialMediaAccounts(accounts) {
            const accountsHtml = accounts.map(function(account) {
                const platformName = account.name.charAt(0).toUpperCase() + account.name.slice(1);
                const accountName = account.account_name || account.account_username || platformName;
                
                return `
                    <div class="form-check mb-2">
                        <input class="form-check-input social-media-checkbox" 
                               type="checkbox" 
                               name="social_media_platforms[]"
                               value="${account.id}" 
                               id="social-platform-${account.id}"
                               data-platform="${account.name}">
                        <label class="form-check-label" for="social-platform-${account.id}">
                            <strong>${platformName}</strong>
                            ${accountName ? `<small class="text-muted">(${accountName})</small>` : ''}
                        </label>
                    </div>
                `;
            }).join('');

            $('#socialMediaAccounts').html(accountsHtml);
        }

        // Handle select all social accounts
        $(document).on('click', '#selectAllSocialAccounts', function() {
            const allChecked = $('.social-media-checkbox:checked').length === $('.social-media-checkbox').length;
            
            if (allChecked) {
                // Uncheck all
                $('.social-media-checkbox').prop('checked', false);
                $(this).text('{{ translate("select_all") }}');
            } else {
                // Check all
                $('.social-media-checkbox').prop('checked', true);
                $(this).text('{{ translate("deselect_all") }}');
            }
        });

        // Update select all button text when individual checkboxes change
        $(document).on('change', '.social-media-checkbox', function() {
            const total = $('.social-media-checkbox').length;
            const checked = $('.social-media-checkbox:checked').length;
            
            if (checked === total) {
                $('#selectAllSocialAccounts').text('{{ translate("deselect_all") }}');
            } else {
                $('#selectAllSocialAccounts').text('{{ translate("select_all") }}');
            }
        });
    </script>
@endpush
