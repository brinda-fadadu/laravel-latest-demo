@php
    use Illuminate\Support\Facades\Session;
@endphp
@extends('layouts.back-end.app-seller')
@section('title', translate('social_media'))
@section('content')
    @php($direction = Session::get('direction'))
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
                        <h5 class="mb-0">{{ translate('social_media') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="social-media-connections">
                            @foreach($platforms as $platformKey => $platform)
                                <div class="social-platform-item mb-3 p-3 border rounded" data-platform="{{ $platformKey }}">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="platform-icon" style="width: 40px; height: 40px; background: {{ $platform['color'] }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 18px;">
                                                <i class="{{ $platform['icon'] }}"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $platform['name'] }}</h6>
                                                <small class="text-muted connection-status" data-platform="{{ $platformKey }}">
                                                    {{ translate('not_connected') }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="connection-actions">
                                            @if($platformKey === 'twitter' || $platformKey === 'youtube' || $platformKey === 'facebook' || $platformKey === 'instagram' || $platformKey === 'linkedin')
                                                <button class="btn btn-sm btn-outline-primary connect-btn"
                                                        data-platform="{{ $platformKey }}"
                                                        data-route="{{ route('vendor.shop-settings.social-media-oauth-connect', $platformKey) }}"
                                                        title="{{ translate('click_to_connect_network') }}">
                                                    <i class="tio-add"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline-secondary connect-btn"
                                                        data-platform="{{ $platformKey }}"
                                                        data-route="{{ route('vendor.shop-settings.social-media-oauth-connect', $platformKey) }}"
                                                        title="{{ translate('not_available') }}"
                                                        disabled
                                                        style="cursor: not-allowed; opacity: 0.5;">
                                                    <i class="tio-add"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-sm btn-outline-danger disconnect-btn d-none"
                                                    data-platform="{{ $platformKey }}"
                                                    data-id=""
                                                    title="{{ translate('disconnect') }}">
                                                <i class="tio-delete"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="connected-account-info mt-2 d-none" data-platform="{{ $platformKey }}">
                                        <small class="text-success">
                                            <i class="tio-checkmark-circle"></i>
                                            <span class="account-name"></span>
                                        </small>
                                        {{-- Show Post button only for platforms that support posting (currently only YouTube) --}}
                                        @if(in_array($platformKey, $platformsWithPostButton ?? []))
                                        <div class="mt-2 d-flex gap-2">
                                            <button class="btn btn-sm btn-primary post-to-social-btn"
                                                    data-platform="{{ $platformKey }}"
                                                    data-id=""
                                                    title="{{ translate('post_to_social_media') }}">
                                                <i class="tio-send"></i> {{ translate('post') }}
                                            </button>
                                            {{-- <button class="btn btn-sm btn-info invite-followers-btn"
                                                    data-platform="{{ $platformKey }}"
                                                    data-id=""
                                                    title="{{ translate('invite_followers') }}">
                                                <i class="tio-user-add"></i> {{ translate('invite') }}
                                            </button> --}}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 d-flex align-items-center gap-2">
                            <i class="tio-wifi"></i>
                            {{ translate('web') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <h4 class="mb-3">{{ translate('connect_your_web_or_business_page') }}</h4>
                        <p class="text-muted">
                            {{ translate('extract_analytics_related_to_your_web_and_improve_your_strategy_based_on_the_data') }}
                        </p>
                        <button class="btn btn--primary mt-3">
                            {{ translate('connect_a_web_page') }}
                        </button>
                    </div>
                </div>
            </div> --}}
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ translate('add_social_media_link')}}</h5>
                    </div>
                    <div class="card-body">
                        <form data-changed="false" action="{{ route('vendor.shop-settings.social-media-store') }}" method="post" style="text-align: {{$direction === "rtl" ? 'right' : 'left'}};" id="social-media-links">
                            @csrf
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="name" class="title-color">{{translate('name')}}</label>
                                        <select class="form-control w-100" name="name" id="name" required>
                                            <option value="">{{'---'.translate('select').'---'}}</option>
                                            <option value="instagram">{{translate('instagram')}}</option>
                                            <option value="facebook">{{translate('facebook')}}</option>
                                            <option value="twitter">{{translate('twitter')}}</option>
                                            <option value="linkedin">{{translate('linkedIn')}}</option>
                                            <option value="pinterest">{{translate('pinterest')}}</option>
                                            <option value="google-plus">{{translate('google_plus')}}</option>
                                            <option value="youtube">{{translate('youtube')}}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 mt-2">
                                        <input type="hidden" id="id" name="id">
                                        <label for="link" class="title-color">{{ translate('social_media_link')}}</label>
                                        <input type="url" name="link" class="form-control" id="link"
                                               placeholder="{{translate('enter_Social_Media_Link')}}" required>
                                    </div>
                                    <div class="col-md-12">
                                        <input type="hidden" id="id">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-10 justify-content-end flex-wrap">
                                <button type="submit" id="actionBtn" class="btn btn--primary px-4">{{ translate('save')}}</button>
                                <a id="update" class="btn btn--primary px-4 d--none">{{ translate('update')}}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="px-3 py-4">
                        <h5 class="mb-0 d-flex">{{ translate('social_media_links')}}</h5>
                    </div>
                    <div class="pb-3">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100" id="dataTable"
                                   style="text-align: {{$direction === "rtl" ? 'right' : 'left'}};">
                                <thead class="thead-light thead-50 text-capitalize">
                                    <tr>
                                        <th>{{ translate('sl')}}</th>
                                        <th>{{ translate('name')}}</th>
                                        <th>{{ translate('link')}}</th>

                                        <th>{{ translate('action')}}</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <span id="get-update" data-text="{{translate('update')}}" data-action="{{route('vendor.shop-settings.social-media-update')}}"></span>
    <span id="get-update-view" data-text="{{translate('edit')}}" data-action="{{route('vendor.shop-settings.social-media-edit')}}"></span>
    <span id="get-delete"
          data-confirm="{{translate('are_you_sure_delete_this_social_media').'?'}}"
          data-success="{{translate('social_media_deleted_successfully').'.'}}"
          data-action="{{route('vendor.shop-settings.social-media-delete')}}">
    </span>
    <span id="get-social-media-links-data"
        data-success = "{{translate('social_Media_inserted_Successfully')}}"
        data-info = "{{translate('social_info_updated_successfully')}}"
        data-save = "{{translate('save')}}"
        data-action="{{route('vendor.shop-settings.social-media-store')}}">
    </span>
    <span id="get-fetch-route" data-action="{{route('vendor.shop-settings.fetch')}}"></span>
    <span id="oauth-disconnect-route" data-action="{{route('vendor.shop-settings.social-media-oauth-disconnect')}}"></span>
    <span id="get-connections-route" data-action="{{route('vendor.shop-settings.fetch')}}"></span>
    <span id="post-to-social-route" data-action="{{route('vendor.shop-settings.social-media-post')}}"></span>
    <span id="get-followers-route" data-action="{{route('vendor.shop-settings.social-media-followers')}}"></span>
    <span id="invite-followers-route" data-action="{{route('vendor.shop-settings.social-media-invite')}}"></span>

    <!-- Post to Social Media Modal -->
    <div class="modal fade" id="postToSocialModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ translate('post_to_social_media') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="postToSocialForm" enctype="multipart/form-data">
                        <input type="hidden" id="post_social_media_id" name="social_media_id">
                        <input type="hidden" id="post_platform" name="platform">
                        <div class="form-group">
                            <label>{{ translate('message') }}</label>
                            <textarea class="form-control" id="post_message" name="message" rows="5"
                                      placeholder="{{ translate('what_do_you_want_to_share') }}"></textarea>
                        </div>
                        <div class="form-group" id="image_url_group">
                            <label>{{ translate('image_url') }} ({{ translate('optional') }})</label>
                            <input type="url" class="form-control" id="post_image_url" name="image_url"
                                   placeholder="{{ translate('enter_image_url') }}">
                            <small class="form-text text-muted">{{ translate('enter_a_publicly_accessible_image_url') }}</small>
                        </div>
                        <div class="form-group" id="video_file_group" style="display: none;">
                            <label>{{ translate('video_file') }} ({{ translate('required_for_youtube') }})</label>
                            <input type="file" class="form-control-file" id="post_video_file" name="video_file"
                                   accept="video/*">
                            <small class="form-text text-muted">
                                {{ translate('supported_formats') }}: MP4, MOV, AVI, WMV ({{ translate('max_size') }}: 128MB)
                            </small>
                            <div id="video_file_info" class="mt-2"></div>
                        </div>
                        <div class="form-group">
                            <div id="post_preview" class="border p-3 rounded d-none">
                                <h6>{{ translate('preview') }}</h6>
                                <div id="post_preview_content"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ translate('cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="submitPostBtn">
                        <i class="tio-send"></i> {{ translate('post') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Invite Followers Modal -->
    <div class="modal fade" id="inviteFollowersModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ translate('invite_followers') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="inviteFollowersForm">
                        <input type="hidden" id="invite_social_media_id" name="social_media_id">
                        <div class="form-group">
                            <label>{{ translate('invite_message') }}</label>
                            <textarea class="form-control" id="invite_message" name="invite_message" rows="3">
{{ translate('join_f2u_platform') }}
                            </textarea>
                        </div>
                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label>{{ translate('select_followers') }}</label>
                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="selectAllFollowers">
                                        {{ translate('select_all') }}
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllFollowers">
                                        {{ translate('deselect_all') }}
                                    </button>
                                </div>
                            </div>
                            <div id="followersLoading" class="text-center py-4">
                                <div class="spinner-border" role="status">
                                    <span class="sr-only">{{ translate('loading') }}...</span>
                                </div>
                            </div>
                            <div id="followersList" class="border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                                <p class="text-muted text-center">{{ translate('loading_followers') }}...</p>
                            </div>
                            <div id="noFollowers" class="alert alert-info d-none">
                                {{ translate('no_followers_found') }}
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ translate('cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="submitInviteBtn" disabled>
                        <i class="tio-send"></i> {{ translate('send_invitations') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('script')
    <script src="{{dynamicAsset(path: 'public/assets/back-end/js/vendor/social-media.js')}}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-navigation.js') }}"></script>
    <style>
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .spinning {
            animation: spin 1s linear infinite;
            display: inline-block;
        }
    </style>
    <script>
        $(document).ready(function() {
            // Load connected accounts
            loadConnectedAccounts();

            // Handle connect button click - allow Twitter, YouTube, Facebook, Instagram, LinkedIn
            $('.connect-btn').on('click', function() {
                const platform = $(this).data('platform');
                const route = $(this).data('route');

                // Allow Twitter, YouTube, Facebook, Instagram, LinkedIn to be clicked
                if ((platform === 'twitter' || platform === 'youtube' || platform === 'facebook' || platform === 'instagram' || platform === 'linkedin') && !$(this).prop('disabled')) {
                    window.location.href = route;
                } else {
                    return false;
                }
            });

            // Handle disconnect button click
            $('.disconnect-btn').on('click', function() {
                const platform = $(this).data('platform');
                const id = $(this).data('id');

                if (confirm('{{ translate("are_you_sure_you_want_to_disconnect") }}?')) {
                    $.ajax({
                        url: $('#oauth-disconnect-route').data('action'),
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                updateConnectionStatus(platform, false);
                                toastr.success(response.message);
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function() {
                            toastr.error('{{ translate("something_went_wrong") }}');
                        }
                    });
                }
            });
        });

        function loadConnectedAccounts() {
            $.ajax({
                url: $('#get-fetch-route').data('action') + '?include_oauth=true',
                method: 'GET',
                success: function(data) {
                    if (data && data.length > 0) {
                        data.forEach(function(connection) {
                            if (connection.is_connected && connection.connection_type === 'oauth') {
                                // Use original_name (lowercase platform key) for matching, not translated name
                                const platformKey = connection.original_name || connection.name.toLowerCase();
                                updateConnectionStatus(platformKey, true, connection);
                            }
                        });
                    }
                }
            });
        }

        // Define platforms that support Post button (can be easily modified in future)
        // Currently only YouTube supports posting
        const platformsWithPostButton = ['youtube'];

        function updateConnectionStatus(platform, isConnected, connectionData = null) {
            const platformItem = $('.social-platform-item[data-platform="' + platform + '"]');
            const connectBtn = platformItem.find('.connect-btn');
            const disconnectBtn = platformItem.find('.disconnect-btn');
            const statusText = platformItem.find('.connection-status');
            const accountInfo = platformItem.find('.connected-account-info');
            const accountName = accountInfo.find('.account-name');
            const postBtn = platformItem.find('.post-to-social-btn');
            // const inviteBtn = platformItem.find('.invite-followers-btn');

            if (isConnected && connectionData) {
                connectBtn.addClass('d-none');
                disconnectBtn.removeClass('d-none');
                disconnectBtn.data('id', connectionData.id);

                // Only show and set data for Post button if platform supports posting
                if (platformsWithPostButton.includes(platform) && postBtn.length > 0) {
                    postBtn.data('id', connectionData.id);
                    const postBtnContainer = postBtn.closest('.mt-2');
                    if (postBtnContainer.length > 0) {
                        postBtnContainer.removeClass('d-none');
                    }
                } else if (postBtn.length > 0) {
                    const postBtnContainer = postBtn.closest('.mt-2');
                    if (postBtnContainer.length > 0) {
                        postBtnContainer.addClass('d-none');
                    }
                }
                // inviteBtn.data('id', connectionData.id);
                statusText.html('<span class="text-success">{{ translate("connected") }}</span>');
                accountInfo.removeClass('d-none');
                accountName.text(connectionData.account_name || connectionData.account_username || '');
            } else {
                connectBtn.removeClass('d-none');
                disconnectBtn.addClass('d-none');
                statusText.html('{{ translate("not_connected") }}');
                accountInfo.addClass('d-none');
            }
        }

        // Handle post to social media button
        $(document).on('click', '.post-to-social-btn', function() {
            const socialMediaId = $(this).data('id');
            const platform = $(this).data('platform');

            $('#post_social_media_id').val(socialMediaId);
            $('#post_platform').val(platform);
            $('#post_message').val('');
            $('#post_image_url').val('');
            $('#post_video_file').val('');
            $('#post_preview').addClass('d-none');
            $('#video_file_info').html('');

            // Show/hide fields based on platform
            if (platform === 'youtube') {
                $('#image_url_group').hide();
                $('#video_file_group').show();
            } else {
                $('#image_url_group').show();
                $('#video_file_group').hide();
            }

            $('#postToSocialModal').modal('show');
        });

        // Handle invite followers button
        $(document).on('click', '.invite-followers-btn', function() {
            const socialMediaId = $(this).data('id');

            $('#invite_social_media_id').val(socialMediaId);
            $('#followersList').html('<p class="text-muted text-center">{{ translate("loading_followers") }}...</p>');
            $('#followersLoading').removeClass('d-none');
            $('#noFollowers').addClass('d-none');
            $('#inviteFollowersModal').modal('show');

            // Load followers
            loadFollowers(socialMediaId);
        });

        // Load followers for a social media account
        function loadFollowers(socialMediaId) {
            $.ajax({
                url: $('#get-followers-route').data('action'),
                method: 'GET',
                data: {
                    social_media_id: socialMediaId,
                    limit: 500
                },
                success: function(response) {
                    $('#followersLoading').addClass('d-none');

                    if (response.success && response.followers && response.followers.length > 0) {
                        let html = '';
                        response.followers.forEach(function(follower) {
                            html += `
                                <div class="form-check mb-2">
                                    <input class="form-check-input follower-checkbox" type="checkbox"
                                           value="${follower.id}" id="follower_${follower.id}">
                                    <label class="form-check-label d-flex align-items-center" for="follower_${follower.id}">
                                        ${follower.avatar ? `<img src="${follower.avatar}" class="rounded-circle mr-2" width="32" height="32" onerror="this.style.display='none'">` : ''}
                                        <span>${follower.name || follower.username || 'Unknown'}</span>
                                    </label>
                                </div>
                            `;
                        });
                        $('#followersList').html(html);
                        $('#noFollowers').addClass('d-none');
                        updateInviteButton();
                    } else {
                        $('#followersList').html('');
                        const message = response.message || '{{ translate("no_followers_found") }}';
                        $('#noFollowers').html(`<div class="alert alert-info">${message}</div>`).removeClass('d-none');
                    }
                },
                error: function(xhr) {
                    $('#followersLoading').addClass('d-none');
                    const message = xhr.responseJSON?.message || '{{ translate("failed_to_load_followers") }}';
                    $('#followersList').html(`<div class="alert alert-danger">${message}</div>`);
                    $('#noFollowers').addClass('d-none');
                }
            });
        }

        // Update invite button state
        function updateInviteButton() {
            const checked = $('.follower-checkbox:checked').length;
            $('#submitInviteBtn').prop('disabled', checked === 0);
        }

        // Select/Deselect all followers
        $('#selectAllFollowers').on('click', function() {
            $('.follower-checkbox').prop('checked', true);
            updateInviteButton();
        });

        $('#deselectAllFollowers').on('click', function() {
            $('.follower-checkbox').prop('checked', false);
            updateInviteButton();
        });

        // Update invite button when checkboxes change
        $(document).on('change', '.follower-checkbox', function() {
            updateInviteButton();
        });

        // Handle video file selection
        $('#post_video_file').on('change', function() {
            const file = this.files[0];
            if (file) {
                const fileSize = (file.size / (1024 * 1024)).toFixed(2); // Size in MB
                const maxSize = 128; // 128MB max for YouTube

                if (file.size > maxSize * 1024 * 1024) {
                    toastr.error('{{ translate("file_size_exceeds_limit") }}: ' + maxSize + 'MB');
                    $(this).val('');
                    $('#video_file_info').html('');
                    return;
                }

                $('#video_file_info').html(
                    '<div class="alert alert-info">' +
                    '<strong>' + file.name + '</strong><br>' +
                    '{{ translate("size") }}: ' + fileSize + ' MB<br>' +
                    '{{ translate("type") }}: ' + file.type +
                    '</div>'
                );
            } else {
                $('#video_file_info').html('');
            }
        });

        // Submit post to social media
        $('#submitPostBtn').on('click', function() {
            const btn = $(this);
            const originalText = btn.html();
            const platform = $('#post_platform').val();
            btn.prop('disabled', true).html('<i class="tio-sync"></i> {{ translate("posting") }}...');

            // Create FormData for file uploads
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('social_media_id', $('#post_social_media_id').val());
            formData.append('message', $('#post_message').val());
            formData.append('platform', platform);

            // Add image URL for non-YouTube platforms
            if (platform !== 'youtube') {
                formData.append('image_url', $('#post_image_url').val());
            } else {
                // For YouTube, video file is required
                const videoFile = $('#post_video_file')[0].files[0];

                if (!videoFile) {
                    toastr.error('{{ translate("youtube_requires_video") }}');
                    btn.prop('disabled', false).html(originalText);
                    return;
                }

                formData.append('video_file', videoFile);
            }

            // Validate that at least message or media is provided
            const message = $('#post_message').val();
            const hasImage = $('#post_image_url').val() && platform !== 'youtube';
            const hasVideo = $('#post_video_file')[0].files[0] && platform === 'youtube';

            if (!message && !hasImage && !hasVideo) {
                toastr.error('{{ translate("post_content_required") }}');
                btn.prop('disabled', false).html(originalText);
                return;
            }

            // Show warning for large files
            const videoFile = $('#post_video_file')[0].files[0];
            if (platform === 'youtube' && videoFile && videoFile.size > 10 * 1024 * 1024) {
                const fileSizeMB = (videoFile.size / (1024 * 1024)).toFixed(2);
                toastr.info('{{ translate("large_video_upload_may_take_several_minutes_please_wait") }} (' + fileSizeMB + ' MB)', '', {timeOut: 5000});
            }

            let uploadStartTime = Date.now();
            let lastActivityTime = Date.now();

            $.ajax({
                url: $('#post-to-social-route').data('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                timeout: 0, // No timeout for large video uploads
                xhr: function() {
                    const xhr = new window.XMLHttpRequest();
                    let lastPercent = 0;

                    // Upload progress tracking
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            const percentComplete = (evt.loaded / evt.total) * 100;
                            const roundedPercent = Math.round(percentComplete);
                            lastActivityTime = Date.now();

                            // Only update if percentage changed significantly (avoid too many updates)
                            if (roundedPercent !== lastPercent) {
                                lastPercent = roundedPercent;

                                if (roundedPercent < 100) {
                                    btn.html('<i class="tio-sync spinning"></i> {{ translate("uploading") }}... ' + roundedPercent + '%');
                                } else {
                                    btn.html('<i class="tio-sync spinning"></i> {{ translate("processing") }}...');
                                }
                            }
                        }
                    }, false);

                    // Track download progress (server response)
                    xhr.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable && evt.total > 0) {
                            const percentComplete = (evt.loaded / evt.total) * 100;
                            lastActivityTime = Date.now();
                            if (percentComplete > 0 && percentComplete < 100) {
                                btn.html('<i class="tio-sync spinning"></i> {{ translate("processing") }}... ' + Math.round(percentComplete) + '%');
                            }
                        }
                    }, false);

                    // Monitor for connection issues
                    const activityCheck = setInterval(function() {
                        const timeSinceLastActivity = Date.now() - lastActivityTime;
                        const totalTime = Date.now() - uploadStartTime;

                        // If no activity for 2 minutes but total time is less than 10 minutes, show message
                        if (timeSinceLastActivity > 120000 && totalTime < 600000) {
                            btn.html('<i class="tio-sync spinning"></i> {{ translate("still_processing_please_wait") }}...');
                        }
                    }, 30000); // Check every 30 seconds

                    // Clear interval when request completes
                    xhr.addEventListener("loadend", function() {
                        clearInterval(activityCheck);
                    }, false);

                    return xhr;
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#postToSocialModal').modal('hide');
                        $('#postToSocialForm')[0].reset();
                        $('#video_file_info').html('');
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    let message = '{{ translate("failed_to_post") }}';

                    // Check if it's a timeout error
                    if (textStatus === 'timeout') {
                        message = '{{ translate("upload_took_too_long_please_check_your_youtube_channel_to_see_if_video_was_uploaded") }}';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    } else if (xhr.status === 0) {
                        message = '{{ translate("connection_lost_please_check_your_youtube_channel_video_may_still_be_uploading") }}';
                    } else if (xhr.status >= 500) {
                        message = '{{ translate("server_error_please_try_again") }}';
                    }

                    toastr.error(message, '', {timeOut: 10000});
                },
                complete: function() {
                    btn.prop('disabled', false).html(originalText);
                }
            });
        });

        // Submit invitations
        $('#submitInviteBtn').on('click', function() {
            const btn = $(this);
            const originalText = btn.html();
            const selectedFollowers = $('.follower-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            btn.prop('disabled', true).html('<i class="tio-sync"></i> {{ translate("sending") }}...');

            $.ajax({
                url: $('#invite-followers-route').data('action'),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    social_media_id: $('#invite_social_media_id').val(),
                    follower_ids: selectedFollowers,
                    invite_message: $('#invite_message').val()
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message || `{{ translate("invited_count_followers") }}`.replace('{count}', response.invited_count || selectedFollowers.length));
                        $('#inviteFollowersModal').modal('hide');
                        if (response.errors && response.errors.length > 0) {
                            console.warn('Some invitations failed:', response.errors);
                        }
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || '{{ translate("failed_to_send_invitations") }}';
                    toastr.error(message);
                },
                complete: function() {
                    btn.prop('disabled', false).html(originalText);
                }
            });
        });

        // Preview post
        $('#post_message, #post_image_url, #post_video_file').on('input change', function() {
            updatePreview();
        });

        function updatePreview() {
            const message = $('#post_message').val();
            const imageUrl = $('#post_image_url').val();
            const videoFile = $('#post_video_file')[0].files[0];
            const platform = $('#post_platform').val();

            if (message || imageUrl || videoFile) {
                let preview = '';
                if (videoFile && platform === 'youtube') {
                    const videoUrl = URL.createObjectURL(videoFile);
                    preview += `<div class="mb-2">
                        <video controls class="img-fluid rounded" style="max-height: 200px;">
                            <source src="${videoUrl}" type="${videoFile.type}">
                            {{ translate("your_browser_does_not_support_video_tag") }}
                        </video>
                        <small class="text-muted d-block mt-1">${videoFile.name}</small>
                    </div>`;
                } else if (imageUrl) {
                    preview += `<img src="${imageUrl}" class="img-fluid mb-2 rounded" style="max-height: 200px;" onerror="this.style.display='none'">`;
                }
                if (message) {
                    preview += `<p class="mb-0">${message}</p>`;
                }
                $('#post_preview_content').html(preview);
                $('#post_preview').removeClass('d-none');
            } else {
                $('#post_preview').addClass('d-none');
            }
        }
    </script>
@endpush
