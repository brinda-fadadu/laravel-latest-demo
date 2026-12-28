<!-- Modal: Confirmation for Deletion -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Deletion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this comment?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#" id="model-comment-delete"
                   class="btn btn-primary modal-delete-btn model-comment-delete" data-id="">Delete</a>
            </div>
        </div>
    </div>
</div>
<!-- Bootstrap 4 Modal -->
<!-- Bootstrap 4 Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-md modal-custom d-flex justify-content-center" role="document">
        <div class="modal-content modal-box">
            <div class="modal-header">
                <h3 class="modal-title" id="shareModalLabel">Share Post</h3>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <!-- Social Media Icons -->
                <div class="social-icons d-flex justify-content-center">
                    <a id="facebookShare" href="#" target="_blank" class="text-primary"><i class="fab fa-facebook"></i></a>
                    <a id="twitterShare" href="#" target="_blank" class="text-info"><i class="fab fa-twitter"></i></a>
                    <a id="linkedinShare" href="#" target="_blank" style="color: #0077b5;"><i class="fab fa-linkedin"></i></a>
                    <a id="telegramShare" href="#" target="_blank" style="color: #0088cc;"><i class="fab fa-telegram"></i></a>
                    <a id="youtubeShare" class="text-danger" href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>

                <!-- Sharing Options -->
                <p class="mt-3">Share the post on</p>
                <div class="share-options">
                    <button class="btn-option">📈 My Timeline</button>
                    <button class="btn-option">💬 Send in Message</button>
                    <button class="btn-option">📂 Share to a Group</button>
                </div>

                <!-- Share Button -->
                <button class="btn-share">Share</button>
            </div>
        </div>
    </div>
</div>



<!-- Bootstrap Custom Modal -->
<div class="modal fade" id="customModal" tabindex="-1" role="dialog"
     aria-labelledby="customModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center" id="customModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="customModalBody" class="modal-body w-100 px-4 pt-3 pb-4">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Alert Modal -->
<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="alertModalLabel">Confirmation</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <h6>Are you sure?</h6>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="javascript:;" id="alertContinueLink" class="btn btn-primary">Continue</a>
            </div>
        </div>
    </div>
</div>
<!-- Report Modal -->
<div class="modal fade" id="report-quick-view" tabindex="-1" role="dialog" aria-labelledby="ReportModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ReportModalLabel">Report Post</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('events.report.save') }}" class="w-100 ms-2" method="post">
                @csrf
                <div class="modal-body" id="report-quick-view-modal">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                    <button class="btn btn--primary string-limit" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="story-create-modal" tabindex="-1" role="dialog" aria-labelledby="story-create-modal"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle me-2"></i>Create new story</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-center py-5">
                    <div class="spinner-border m-5" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="story-modal" tabindex="-1" role="dialog" aria-labelledby="storyModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h5 class="modal-title">Stories</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="d-flex justify-content-center py-5">
                    <div class="spinner-border m-5" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="custom-modal-overlay"></div>
