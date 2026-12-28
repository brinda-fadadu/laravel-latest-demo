<script src="{{ theme_asset(path: 'assets/front-end/js/file-uploader.js') }}"></script>
<script>
    $('#customModal').on('hidden.bs.modal', function() {
        $('#customModal .modal-dialog').removeClass(
            'modal-sm modal-md modal-lg modal-xl modal-xxl custom-modal-md');
    });

    function toggleComments(postId, preview) {
        let commentSectionId = preview ? '#preview-user-comments-' + postId : '#user-comments-' + postId;
        $(commentSectionId).toggle();
    }

    function showCustomModal(url, title, modal_type) {
        if (modal_type) {
            $('#customModal .modal-dialog').attr('class', 'modal-dialog ' + modal_type);
        } else {
            $('#customModal .modal-dialog').addClass('modal-md');
        }
        $('#customModalLabel').text(title);
        $('#customModal').modal('show');
        $.ajax({
            type: 'GET',
            url: url,
            success: function(response) {
                $('#customModalBody').html(response);
            },
            error: function(err) {
                $('#customModalBody').html(
                    '<p class="text-danger text-center">Failed to load content.</p>' + err.responseText);
            }
        });
    }


    function confirmDelete(id, type, preview) {
        let modalText = type === 'post' ?
            'Are you sure you want to delete this post?' :
            'Are you sure you want to delete this comment?';
        $('#confirmDeleteModal .modal-body').text(modalText);
        $('#model-comment-delete').attr('data-id', id).attr('data-type', type).attr('data-preview', preview);
        $('#confirmDeleteModal').modal('show');
    }

    $(document).ready(function() {
        $(document).on("click", ".model-comment-delete", function() {
            let id = $(this).attr("data-id");
            let type = $(this).attr("data-type");
            let preview = $(this).attr("data-preview");
            preview = (preview === 'true' || preview === true);
        
            let deleteUrl = type === 'post' ?
                `/events/post/delete/${id}` :
                `/customer/comment/delete/${id}`;
            $.ajax({
                url: deleteUrl,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    $("#confirmDeleteModal").modal("hide");
                    if (response.success) {
                        if (type === 'post') {
                            $("#postIdentification" + id).remove();
                        } else {
                            if (preview) {
                                $("#preview_comment_" + id).remove();
                            } else {
                                $("#comment_comment_" + id).remove();
                            }
                        }
                    } else {
                        alert("Error deleting " + type);
                    }
                },
                error: function() {
                    alert("An error occurred. Please try again.");
                }
            });
        });

        $(".event-discussion-report-view").on("click", function() {
            let postid = $(this).data("post-id");
            EventReportView(postid);
        });

        function EventReportView(postid) {
            $.get({
                url: "{{ route('event.report.create') }}",
                dataType: "json",
                data: {
                    postid: postid,
                },
                beforeSend: function() {
                    $("#loading").show();
                },
                success: function(data) {
                    $("#report-quick-view-modal").empty().html(data.view);
                    $("#report-quick-view").modal("show");
                },
                complete: function() {
                    $("#loading").hide();
                },
            });
        }
    });

    function openShare(postId) {
        const postUrl = `${window.location.origin}/post/${postId}`;
        document.getElementById("shareModal").dataset.url = postUrl;
        document.getElementById("facebookShare").href =
            `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(postUrl)}`;
        document.getElementById("twitterShare").href =
            `https://twitter.com/intent/tweet?url=${encodeURIComponent(postUrl)}&text=Check this out!`;
        document.getElementById("linkedinShare").href =
            `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(postUrl)}`;
        document.getElementById("telegramShare").href =
            `https://t.me/share/url?url=${encodeURIComponent(postUrl)}&text=Check this out!`;
        document.getElementById("youtubeShare").href = 
            `https://www.youtube.com/channel_switcher?next=%2Fcommunity%3Fshare_url%3D${encodeURIComponent(postUrl)}`;
        $('#shareModal').modal('show');
    }

    function handleReaction(type, react, requestType, postId, preview, responseType = null) {
        $.ajax({
            type: 'POST',
            url: '{{ route('customer.react') }}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                type: type,
                react: react,
                request_type: requestType,
                post_id: postId,
                response_type: responseType
            },
            success: function(response) {
                if (responseType == 'number') {
                    $('#reactNumber' + postId + ' .appendNumber').html(response);
                } else {
                    var user_reacts_response = response.split('<hr>');
                    if (preview) {
                        $('#preview_post_reacts' + postId).html(user_reacts_response[0]);
                    } else {
                        $('#post_reacts' + postId).html(user_reacts_response[0]);
                    }
                    if (preview) {
                        $('#preview_my_post_reacts' + postId).html(user_reacts_response[1]);
                    } else {
                        $('#my_post_reacts' + postId).html(user_reacts_response[1]);
                    }


                }
            },
            error: function(xhr) {
                console.error("Error:", xhr.responseText);
            }
        });
    }

    // Helper function to capitalize first letter
    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }


    function myCommentReact(react, requestType, commentId, preview) {
        $.ajax({
            type: 'POST',
            url: '{{ route('customer.comment.react') }}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                react: react,
                request_type: requestType,
                comment_id: commentId
            },
            success: function(response) {
                var user_reacts_response = response.split('<hr>');
                if (preview) {
                    $("#preview_comment_reacts" + commentId).html(user_reacts_response[0]);
                } else {
                    $('#comment_reacts' + commentId).html(user_reacts_response[0]);
                }
                $('#my_comment_reacts' + commentId).html(user_reacts_response[1]);
            },
            error: function(xhr) {
                console.error("Error:", xhr.responseText);
            }
        });
    }

    function postComment(e, parent_id, post_id, comment_id, type, preview) {
        var key = window.event.keyCode;
        var description = $(e).val();
        if (key === 13 && description != "") {
            $.ajax({
                url: "{{ route('customer.comments.store') }}",
                type: "POST",
                data: {
                    post_id: post_id,
                    description: description,
                    parent_id: parent_id,
                    comment_id: comment_id,
                    type: type,
                    _token: "{{ csrf_token() }}" // Laravel CSRF token
                },
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        if (parent_id === 0) {
                            let newComment = generateCommentHTML(response.comment, preview);
                            if (preview) {
                                $("#preview-comments" + post_id).append(newComment);
                            } else {
                                $("#comments" + post_id).append(newComment);
                            }
                        } else {
                            let newComment = generateChildCommentHTML(response.comment, preview);
                            if (preview) {
                                $("#preview_child_comments" + parent_id).append(newComment);
                            } else {
                                $("#child_comments" + parent_id).append(newComment);
                            }
                        }
                        $(e).val("");
                    }
                }
            });
        }
    }

    function generateCommentHTML(comment, preview) {
        let repliesHtml = "";
        if (comment.replies && comment.replies.length > 0) {
            comment.replies.forEach(reply => {
                let repliReactsId = preview ? `preview_comment_reacts${reply.id}` : `comment_reacts${reply.id}`;
                repliesHtml += `
                <li class="comment-item nested-reply" id="comment_${reply.id}">
                    <div class="d-flex justify-content-between">
                        <div class="d-flex">
                            <div>
                                <a href="#" class="h-39">
                                    <img class="rounded-circle height-40px h-39" src="${reply.user_image}" alt="Profile photo">
                                </a>
                            </div>
                            <div class="avatar-info ms-2">
                                <div class="comment-details">
                                    <div class="comment-content bg-light">
                                        <h4 class="ava-name">${reply.user_name}</h4>
                                        <p>${reply.description}</p>
                                        <a href="javascript:void(0)" id="${repliReactsId}"></a>
                                    </div>
                                    <p class="f-13">${reply.time}</p>
                                </div>
                            </div>
                        </div>
                        <div class="post-controls dropdown dotted" style="margin: 20px;">
                            <a href="javascript:void(0)" id="openDropdown_${reply.id}" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-expanded="false"></a>
                            <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="openDropdown_${reply.id}">
                                <li>
                                    <a href="javascript:void(0)" onclick="confirmDelete(${reply.id}, 'reply', ${preview})" class="dropdown-item">
                                        <i class="fa fa-trash me-1"></i> Delete Reply
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>`;
            });
        }
        let commentReactsId = preview ? `preview_comment_reacts${comment.id}` : `comment_reacts${comment.id}`;
        let commentId = preview ? `preview_comment_${comment.id}` : `comment_${comment.id}`;
        let commentHtml = `
        <li class="comment-item n_comment_item mb-0" id="comment_${commentId}">
            <div class="d-flex justify-content-between">
                <div class="d-flex">
                    <div>
                        <a href="#" class="h-39">
                            <img class="rounded-circle height-40px h-39" src="${comment.user_image}" alt="Profile photo">
                        </a>
                    </div>
                    <div class="avatar-info ms-2">
                        <div class="comment-details n_comment_details">
                            <div class="comment-content bg-light">
                                <h4 class="ava-nave">${comment.user_name}</h4>
                                <p>${comment.description}</p>
                                <a href="javascript:void(0)" id="${commentReactsId}"></a>
                            </div>
                            <ul class="nav">
            <li class="nav-item">
                <p class="f-13">${comment.time}</p>
            </li>
            <li class="nav-item post-react">
                <a class="nav-link" href="javascript:void(0)"
                   onclick="myCommentReact('like', 'toggle', ${comment.id},${preview})"
                   id="my_comment_reacts${comment.id}">
                    <div>
                        <svg class="mt-3px" width="16" height="16" viewBox="0 0 22 22" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 17.1126L9.28881 19.4225C9.71317 19.8075 10.668 20 11.3045 20H15.336C16.6091 20 17.9882 19.1338 18.3065 17.9788L20.8527 10.9528C21.3831 9.6054 20.4283 8.45045 18.837 8.45045H14.5933C13.9568 8.45045 13.4263 7.96921 13.5324 7.29549L14.0629 4.21561C14.2751 3.34939 13.6385 2.38693 12.6837 2.09819C11.835 1.80945 10.7741 2.19444 10.3497 2.77191L6 8.64294"
                                  stroke="#9A98A3" stroke-width="1.5" stroke-miterlimit="10"></path>
                            <path d="M1 17.1838V7.81618C1 6.47794 1.6 6 3 6H4C5.4 6 6 6.47794 6 7.81618V17.1838C6 18.5221 5.4 19 4 19H3C1.6 19 1 18.5221 1 17.1838Z"
                                  stroke="#9A98A3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        Like
                    </div>
                </a>

                <!-- Reaction List -->
                <ul class="react-list">
                    <li><a href="javascript:void(0)" onclick="myCommentReact('like', 'update', ${comment.id},${preview})">
                        <img src="/images/like.svg" class="" alt="Like" style="margin-right: 1px;">
                    </a></li>
                    <li><a href="javascript:void(0)" onclick="myCommentReact('love', 'update', ${comment.id},${preview})">
                        <img src="/images/love.svg" alt="Love" style="width: 30px; margin-top: 2px;">
                    </a></li>
                    <li><a href="javascript:void(0)" onclick="myCommentReact('haha', 'update', ${comment.id},${preview})">
                        <img src="/images/haha.svg" alt="Haha">
                    </a></li>
                    <li><a href="javascript:void(0)" onclick="myCommentReact('sad', 'update', ${comment.id},${preview})">
                        <img src="/images/sad.svg" class="mx-1" alt="Sad">
                    </a></li>
                    <li><a href="javascript:void(0)" onclick="myCommentReact('angry', 'update', ${comment.id},${preview})">
                        <img src="/images/angry.svg" alt="Angry">
                    </a></li>
                </ul>
            </li>

            <!-- Reply Option -->
            <li class="nav-item">
                <a class="nav-link"
                   onclick="$('.parent_comment_reply_fields:not(#reply_field${comment.id})').hide();
                            $('#reply_field${comment.id}').toggle(0);"
                   href="javascript:void(0)">Reply</a>
            </li>
        </ul>
                        </div>
                    </div>
                </div><div class="post-controls dropdown dotted" style="margin: 20px;">
                    <a href="javascript:void(0)" id="openDropdown_${comment.id}" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-expanded="false"></a>
                    <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="openDropdown_${comment.id}">
                        <li>
                            <a href="javascript:void(0)" onclick="confirmDelete(${comment.id}, 'comment', ${preview})" class="dropdown-item">
                                <i class="fa fa-trash me-1"></i> Delete Comment
                            </a>
                        </li>
                    </ul>
                </div>`;

        let childComment = preview ? `preview_child_comments${comment.id}` : `child_comments${comment.id}`;
        commentHtml += `
            </div>
            <ul class="comment-item-nested list-unstyled" id="${childComment}">${repliesHtml}</ul>
            <div class="pl-45px comment-form d-hidden parent_comment_reply_fields" id="reply_field${comment.id}">
                <form action="javascript:void(0)" class="w-100 ms-2" method="post">
                    <input class="form-control" onkeypress="postComment(this, ${comment.id}, ${comment.post_id}, 0, 'post', ${preview});" placeholder="Write your reply">
                </form>
            </div>
        </li>`;

        return commentHtml;
    }

    function generateChildCommentHTML(comment, preview) {

        let commentHtml = `<li class="comment-item n_comment_item c_details mb-0" id="comment_${comment.id}">
        <div class="d-flex justify-content-between">
            <div class="d-flex">
                <!-- Avatar -->
                <div>
                    <a href="#" class="h-39">
                        <img class="rounded-circle h-39" src="${comment.user_image}" alt="Profile photo">
                    </a>
                </div>
                <div class="avatar-info ms-2">
                    <div class="comment-details n_comment_details">
                        <div class="comment-content bg-light p-2 rounded">
                            <h4 class="ava-name">${comment.user_name}</h4>
                            <p>${comment.description}</p>
                            <a href="javascript:void(0)" id="comment_reacts${comment.id}"></a>
                        </div>

                        <ul class="nav">
                            <li class="nav-item">
                                <p class="f-13">${comment.time}</p>
                            </li>
                            <li class="nav-item post-react">
                                <a class="nav-link" href="javascript:void(0)" onclick="myCommentReact('like', 'toggle', ${comment.id},${preview})" id="my_comment_reacts${comment.id}"></a>

                                <ul class="react-list">
                                    <li><a href="javascript:void(0)" onclick="myCommentReact('like', 'update', ${comment.id},${preview})"><img src="/images/like.svg" alt="Like"></a></li>
                                    <li><a href="javascript:void(0)" onclick="myCommentReact('love', 'update', ${comment.id},${preview})"><img src="/images/love.svg" alt="Love"></a></li>
                                    <li><a href="javascript:void(0)" onclick="myCommentReact('haha', 'update', ${comment.id},${preview})"><img src="/images/haha.svg" alt="Haha"></a></li>
                                    <li><a href="javascript:void(0)" onclick="myCommentReact('sad', 'update', ${comment.id},${preview})"><img src="/images/sad.svg" alt="Sad"></a></li>
                                    <li><a href="javascript:void(0)" onclick="myCommentReact('angry', 'update', ${comment.id},${preview})"><img src="/images/angry.svg" alt="Angry"></a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div><div class="post-controls dropdown dotted" style="margin: 20px;">
                <a href="javascript:void(0)" id="openDropdown_${comment.id}" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-expanded="false"></a>
                <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="openDropdown_${comment.id}">
                    <li>
                        <a href="javascript:void(0)" onclick="confirmDelete(${comment.id},'reply',${preview})" class="dropdown-item">
                            <i class="fa fa-trash me-1"></i> Delete Reply
                        </a>
                    </li>
                </ul>
            </div>`;

        commentHtml += `</div></li>`;
        return commentHtml;
    }

    function loadMoreComments(e, postId, parent_id, total_comments, type, preview) {
        let total_loaded_comments;
        if (parent_id == 0) {
            if (preview) {
                total_loaded_comments = $('#preview-comments' + postId + ' > li').length;
            } else {
                total_loaded_comments = $('#comments' + postId + ' > li').length;
            }
        } else {
            if (preview) {
                total_loaded_comments = $('#preview_child_comments' + parent_id + ' > li').length;
            } else {
                total_loaded_comments = $('#child_comments' + parent_id + ' > li').length;
            }
        }
        $.ajax({
            type: 'get',
            url: '{{ route('customer.load_post_comments') }}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
            },
            data: {
                post_id: postId,
                parent_id: parent_id,
                total_loaded_comments: total_loaded_comments,
                type: type,
                preview: preview
            },
            success: function(response) {
                let targetCommentWrap;
                if (parent_id == 0) {
                    targetCommentWrap = preview ?
                        $('#preview-comments' + postId) :
                        $('#comments' + postId);
                } else {
                    targetCommentWrap = preview ?
                        $('#preview_child_comments' + parent_id) :
                        $('#child_comments' + parent_id);
                }
                targetCommentWrap.append(response);
                let total_loaded_comments = targetCommentWrap.children('li').length;
                if (total_loaded_comments >= total_comments) {
                    $(e).hide();
                }
            }
        });
    }

    function closeShare() {
        $('#createPost').modal('hide');
        $("#shareModal").style.display = "none";
        $('#customModal').removeClass('custom-modal-show');
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('overflow', '');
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

    function ajaxAction(url, method, formData) {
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
        $('#alertModal').removeClass('custom-modal-show');
        if (response) {
            response = JSON.parse(response);
            if (typeof response.open_new_tab != "undefined" && response.open_new_tab != 0) {
                window.open(response.open_new_tab, '_blank');
            }
            if (typeof response.url != "undefined" && response.url != 0) {
                window.location.href = response.url;
            }
            if (typeof response.reload != "undefined" && response.reload != 0) {
                location.reload();
            }
            if (typeof response.elemSelector != "undefined" && response.elemSelector != 0) {
                $(response.elemSelector).html(response.content);
                $(response.elemSelector).show();
            }
            if (typeof response.showElem != "undefined" && response.showElem != 0) {
                $(response.showElem).css('display', 'inline-block');
            }
            if (typeof response.hideElem != "undefined" && response.hideElem != 0) {
                $(response.hideElem).hide();
            }
            if (typeof response.fadeInElem != "undefined" && response.fadeInElem != 0) {
                $(response.fadeInElem).show();
            }
            if (typeof response.fadeOutElem != "undefined" && response.fadeOutElem != 0) {
                $(response.fadeOutElem).hide();
            }
            if (typeof response.hideCustomModal != "undefined" && response.hideCustomModal != 0) {
                $('#customModal').removeClass('custom-modal-show');
            }
            if (typeof response.errorMessage != "undefined" && response.errorMessage != 0) {
                console.log('Success message ' + response.errorMessage);
            }
            if (typeof response.successMessage != "undefined" && response.successMessage != 0) {
                console.log('Error message ' + response.successMessage);
            }
            if (typeof response.alertMessage != "undefined" && response.alertMessage != 0) {
                //alert_message(response.alertMessage);
            }
            if (typeof response.appendElement != "undefined" && response.appendElement != 0) {
                $(response.appendElement).append(response.content);
            }
            if (typeof response.prependElement != "undefined" && response.prependElement != 0) {
                $(response.prependElement).prepend(response.content);
            }
            if (typeof response.appendAfterElement != "undefined" && response.appendAfterElement != 0) {
                $(response.appendAfterElement).after(response.content);
            }
            if (typeof response.replaceUrl != "undefined" && response.replaceUrl != 0) {
                window.location.href(response.url);
            }
            if (typeof response.validationError != "undefined" && response.validationError != 0) {
                $('.form-validation-error-label').remove();
                Object.keys(response.validationError).forEach(key => {
                    if ($("[name=" + key + "]").height() > 0) {
                        $("[name=" + key + "]").after('<small class="form-validation-error-label">' + response
                            .validationError[key][0] + '</small>');
                    } else {
                        $("input[name='" + key + "[]']").after('<small class="form-validation-error-label">' +
                            response.validationError[key][0] + '</small>');
                    }
                });
            }
        }
    }
    var cta = $(".modal-footer .btn");
    cta.click(function() {
        var tab_id = $(this).attr('data-tab');
        cta.removeClass('current');
        $('.post-inner').removeClass('current');
        $(this).addClass('current');
        $("#" + tab_id).addClass('current');
    });
    $(".post-inner span.close-btn").on("click", function() {
        $(".post-inner").removeClass('current');
    });

    function addFeelingActivity(feeling_and_activity_id, title, icon, iconExt) {
        if (iconExt == 'png' || iconExt == 'jpg' || iconExt == 'ico') {
            var icon = "<img src='<?php echo asset('images'); ?>/" + icon + "'>";
        } else {
            var icon = '<i class="+' + icon + '+"></i>';
        }
        if ($('#feeling_and_activities > #feeling_and_activities_label' + feeling_and_activity_id).length > 0) {
            $('#feeling_and_activities > #feeling_and_activities_label' + feeling_and_activity_id).remove();
            $('#feeling_and_activities > #feeling_and_activity_id' + feeling_and_activity_id).remove();
        } else {
            var label = '<a class="ms-2 my-2" id="feeling_and_activities_label' + feeling_and_activity_id +
                '" onclick="addFeelingActivity(' + feeling_and_activity_id + ')" href="javascript:void(0)">' + icon +
                ' ' + title + '</a>';
            var inputField = '<input id="feeling_and_activity_id' + feeling_and_activity_id + '" value="' +
                feeling_and_activity_id + '" type="hidden" name="feeling_and_activity_id">';

            $('#feeling_and_activities').html(label + inputField);
        }
    }

    function myReply(preview, replyId) {
        let replyField;
        if (preview) {
            replyField = $("#preview_reply_field" + replyId);
        } else {
            replyField = $("#reply_field" + replyId);
        }
        $(".parent_comment_reply_fields").not(replyField).hide();
        replyField.toggle();
    }

    function tagPeople(user_id, user_type, name) {
        if ($('#taggedUsers > #taggedUserLabel' + user_id).length > 0) {
            $('#taggedUsers > #taggedUserLabel' + user_id).remove();
            $('#taggedUsers > #taggedUserId' + user_id).remove();
        } else {
            var label = '<a class="ms-2 my-2" id="taggedUserLabel' + user_id + '" onclick="tagPeople(' + user_id +
                ', \'' + user_type + '\')" href="javascript:void(0)">' + name + '</a>';

            var inputField = '<input id="taggedUserId' + user_id + '" value=\'' + JSON.stringify({
                id: user_id,
                type: user_type
            }) + '\' type="hidden" name="tagged_users_id[]">';

            $('#taggedUsers').append(label + inputField);
        }
    }

    var timer = 0;

    function searchFriendsForTagging(e, showOn) {
        $('.suggestions-loaging-bar').removeClass('d-none');
        var searchValue = $(e).val();
        clearTimeout(timer);
        timer = setTimeout(function() {
            $.ajax({
                type: 'get',
                url: '{{ url('/search_friends_for_tagging') }}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
                },
                data: {
                    'search_value': searchValue
                },
                success: function(response) {
                    $(showOn).html(response);
                    if (!$('.suggestions-loaging-bar').hasClass('d-none')) {
                        $('.suggestions-loaging-bar').addClass('d-none');
                    }
                }
            });
        }, 1000);
    }
    $('#timelinePostBtn').click(function() {
        $('#timelinePostBtn').addClass('active-own-button');
        $('#groupPostButton').removeClass('active-own-button');
        $('#messageSendButton').removeClass('active-own-button');

        $('#timeline-content-area').removeClass('d-none');
        $('#timeline-content-area').addClass('d-block');
        $('#message-content-area').addClass('d-none');
        $('#group-content-area').addClass('d-none');

        
        $('#ShareButton').removeClass('d-none');
        $('#ShareButton').addClass('d-block');
    });

    $('#messageSendButton').click(function() {
        $('#messageSendButton').addClass('active-own-button');
        $('#groupPostButton').removeClass('active-own-button');
        $('#timelinePostBtn').removeClass('active-own-button');

        $('#message-content-area').removeClass('d-none');
        $('#message-content-area').addClass('d-block');
        $('#group-content-area').addClass('d-none');
        $('#timeline-content-area').addClass('d-none');
        $('#ShareButton').addClass('d-none');
        $('#ShareButton').removeClass('d-block');
    });
</script>
