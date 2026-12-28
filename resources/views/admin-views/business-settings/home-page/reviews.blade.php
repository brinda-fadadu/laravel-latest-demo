@extends('layouts.back-end.app')

@section('title', translate('Reviews Spotlight Section Settings'))

@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .review-selection-card {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .review-selection-card:hover {
            border-color: #007bff;
            box-shadow: 0 2px 8px rgba(0,123,255,0.1);
        }
        .review-selection-card.active {
            border-color: #007bff;
            background-color: #f8f9ff;
        }
        .manual-review-item {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 10px;
        }
        /* Fix Select2 dropdown z-index issue */
        #manualSelectionSection {
            position: relative;
            z-index: 1;
        }
        #manualSelectionSection .form-label {
            position: relative;
            z-index: 2;
            margin-bottom: 8px;
            display: block;
        }
        .select2-container {
            z-index: 1000;
        }
        .select2-dropdown {
            z-index: 1001 !important;
        }
        .select2-container--open {
            z-index: 1002;
        }
        /* Fix Select2 choice remove icon styling - prevent overriding */
        #manualSelectionSection .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #e4e4e4;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 2px 26px 2px 8px !important;
            margin: 2px;
            display: inline-flex;
            align-items: center;
            position: relative;
            max-width: 100%;
        }
        #manualSelectionSection .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            margin-right: 4px;
        }
        #manualSelectionSection .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #666;
            cursor: pointer;
            font-weight: bold;
            margin-left: 4px;
            margin-right: 0;
            padding: 0;
            line-height: 1;
            order: 2;
            flex-shrink: 0;
            width: 16px;
            height: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s;
        }
        #manualSelectionSection .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #d32f2f;
            background-color: rgba(211, 47, 47, 0.1);
        }
        #manualSelectionSection .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            padding: 2px 4px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }
        /* Hide general clear button for multiple select */
        #manualSelectionSection .select2-container--default .select2-selection--multiple .select2-selection__clear {
            display: none !important;
        }
    </style>
@endpush

@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img src="{{dynamicAsset(path: 'public/assets/back-end/img/Pages.png')}}" width="20" alt="">
            {{translate('Home Page Sections')}}
        </h2>
    </div>

    <div class="row">
        <div class="col-md-12">
            <a href="{{route('admin.business-settings.home-page.home')}}" class="btn btn-secondary mb-2">
                <i class="fas fa-arrow-left me-2"></i>{{translate('Back')}}
            </a>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{translate('Reviews Spotlight Section Settings')}}</h5>
                    <small class="text-muted">{{translate('Configure which reviews to display on the home page')}}</small>
                </div>

                <form action="{{ route('admin.business-settings.home-page.update.reviews') }}" method="post">
                    @csrf
                    <input type="hidden" name="section_id" value="{{ $sectionId }}">
                    <div class="card-body">

                        <!-- Section Title -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Section Title')}} <span class="text-danger">*</span></label>
                            <input type="text" name="section_title" class="form-control"
                                   value="{{ $settings['section_title'] ?? 'Our Reviews Spotlight' }}"
                                   placeholder="e.g., Our Reviews Spotlight" required>
                        </div>

                        <!-- Section Description -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Section Description')}}</label>
                            <textarea name="section_description" class="form-control" rows="3"
                                      placeholder="Enter section description (optional)">{{ $settings['section_description'] ?? '' }}</textarea>
                            <small class="text-muted">{{translate('Optional description text to display below the section title')}}</small>
                        </div>

                        <!-- Review Selection Method -->
                        <div class="mb-4">
                            <label class="form-label d-block mb-3">{{translate('Review Selection Method')}} <span class="text-danger">*</span></label>

                            <!-- Random Reviews -->
                            <div class="review-selection-card {{ (($settings['selection_method'] ?? 'random') == 'random') ? 'active' : '' }}"
                                 data-method="random">
                                <input type="radio" name="selection_method" value="random" id="method_random"
                                       {{ (($settings['selection_method'] ?? 'random') == 'random') ? 'checked' : '' }}>
                                <label for="method_random" class="ms-2 fw-bold cursor-pointer">
                                    <i class="fas fa-random text-primary me-2"></i>{{translate('Show Reviews Randomly')}}
                                </label>
                                <p class="text-muted ms-4 mb-0 small">{{translate('Display random reviews on each page load')}}</p>
                            </div>

                            <!-- Latest Reviews -->
                            <div class="review-selection-card {{ (($settings['selection_method'] ?? '') == 'latest') ? 'active' : '' }}"
                                 data-method="latest">
                                <input type="radio" name="selection_method" value="latest" id="method_latest"
                                       {{ (($settings['selection_method'] ?? '') == 'latest') ? 'checked' : '' }}>
                                <label for="method_latest" class="ms-2 fw-bold cursor-pointer">
                                    <i class="fas fa-clock text-success me-2"></i>{{translate('Show Latest Reviews')}}
                                </label>
                                <p class="text-muted ms-4 mb-0 small">{{translate('Display the most recent reviews')}}</p>
                            </div>

                            <!-- Highest Rated Reviews -->
                            <div class="review-selection-card {{ (($settings['selection_method'] ?? '') == 'highest') ? 'active' : '' }}"
                                 data-method="highest">
                                <input type="radio" name="selection_method" value="highest" id="method_highest"
                                       {{ (($settings['selection_method'] ?? '') == 'highest') ? 'checked' : '' }}>
                                <label for="method_highest" class="ms-2 fw-bold cursor-pointer">
                                    <i class="fas fa-star text-warning me-2"></i>{{translate('Show Highest Rated Reviews')}}
                                </label>
                                <p class="text-muted ms-4 mb-0 small">{{translate('Display reviews with the best ratings')}}</p>
                            </div>

                            <!-- Manual Selection -->
                            <div class="review-selection-card {{ (($settings['selection_method'] ?? '') == 'manual') ? 'active' : '' }}"
                                 data-method="manual">
                                <input type="radio" name="selection_method" value="manual" id="method_manual"
                                       {{ (($settings['selection_method'] ?? '') == 'manual') ? 'checked' : '' }}>
                                <label for="method_manual" class="ms-2 fw-bold cursor-pointer">
                                    <i class="fas fa-hand-pointer text-info me-2"></i>{{translate('Select Reviews Manually')}}
                                </label>
                                <p class="text-muted ms-4 mb-0 small">{{translate('Choose specific reviews to display')}}</p>
                            </div>
                        </div>

                        <!-- Manual Review Selection (shown only when manual is selected) -->
                        <div id="manualSelectionSection" class="mb-4" style="display: {{ (($settings['selection_method'] ?? '') == 'manual') ? 'block' : 'none' }};">
                            <label class="form-label d-block mb-2">{{translate('Select Reviews')}} <span class="text-danger">*</span></label>
                            <select name="selected_reviews[]" class="form-control select2" multiple="multiple" style="width: 100%;">
                                @if(isset($reviews))
                                    @foreach($reviews as $review)
                                        <option value="{{ $review->id }}"
                                                {{ in_array($review->id, $settings['selected_reviews'] ?? []) ? 'selected' : '' }}>
                                            {{ $review->customer->f_name ?? 'Unknown' }} -
                                            {{ $review->rating }} ⭐ -
                                            {{ Str::limit($review->comment, 50) }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <small class="text-muted">{{translate('Select specific reviews to display in this section')}}</small>
                        </div>

                        <!-- Number of Reviews to Display -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Number of Reviews to Display')}} <span class="text-danger">*</span></label>
                            <input type="number" name="reviews_count" class="form-control" min="1" max="10"
                                   value="{{ $settings['reviews_count'] ?? 3 }}" required>
                            <small class="text-muted">{{translate('How many reviews to show in the carousel (1-10)')}}</small>
                        </div>

                        <!-- Section Status -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                {{ $settings['is_enabled'] }}
                                <input class="form-check-input" type="checkbox" id="sectionStatus" name="section_status" value="1"
                                       {{ (isset($settings['is_enabled']) && $settings['is_enabled']) ? 'checked' : '' }}>
                                <label class="form-check-label" for="sectionStatus">
                                    {{translate('Enable this section on homepage')}}
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end gap-3">
                            <button type="reset" class="btn btn-secondary">{{translate('Reset')}}</button>
                            <button type="submit" class="btn btn-primary">{{translate('Save Changes')}}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/select2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2({
                placeholder: '{{translate("Select reviews")}}',
                allowClear: false, // Disable general clear button for multiple select
                width: '100%'
            });

            // Handle selection method card clicks
            $('.review-selection-card').click(function() {
                $('.review-selection-card').removeClass('active');
                $(this).addClass('active');
                $(this).find('input[type="radio"]').prop('checked', true);

                const method = $(this).data('method');
                if (method === 'manual') {
                    $('#manualSelectionSection').slideDown();
                } else {
                    $('#manualSelectionSection').slideUp();
                }
            });

            // Handle radio button change
            $('input[name="selection_method"]').change(function() {
                const method = $(this).val();
                if (method === 'manual') {
                    $('#manualSelectionSection').slideDown();
                } else {
                    $('#manualSelectionSection').slideUp();
                }
            });

            // Form validation
            $('form').submit(function(e) {
                const selectionMethod = $('input[name="selection_method"]:checked').val();

                if (selectionMethod === 'manual') {
                    const selectedReviews = $('select[name="selected_reviews[]"]').val();
                    if (!selectedReviews || selectedReviews.length === 0) {
                        e.preventDefault();
                        toastr.error('{{translate("Please select at least one review")}}');
                        return false;
                    }
                }
            });
        });
    </script>
@endpush
