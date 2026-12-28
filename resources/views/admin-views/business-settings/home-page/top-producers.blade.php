@extends('layouts.back-end.app')

@section('title', translate('Producer Spotlight Section Settings'))

@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .vendor-selection-wrapper {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            background: #f8f9fa;
            margin-bottom: 15px;
        }
        .vendor-card {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        .vendor-card.selected {
            border-color: #28a745;
            background-color: #f0f9ff;
        }
        .vendor-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
                    <h5 class="mb-0">{{translate('Producer Spotlight Section Settings')}}</h5>
                    <small class="text-muted">{{translate('Configure the producer spotlight section for the home page')}}</small>
                </div>

                <form action="{{ route('admin.business-settings.home-page.update.top-producers') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="section_id" value="{{ $sectionId }}">
                    <div class="card-body">
                        
                        <!-- Section Label (Green Label) -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Section Label')}} <span class="text-danger">*</span></label>
                            <input type="text" name="section_label" class="form-control" 
                                   value="{{ $settings['section_label'] ?? 'Producer Spotlight' }}" 
                                   placeholder="e.g., Producer Spotlight" required>
                            <small class="text-muted">{{translate('The green label text that appears above the main title')}}</small>
                        </div>

                        <!-- Section Title -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Section Title')}} <span class="text-danger">*</span></label>
                            <input type="text" name="section_title" class="form-control" 
                                   value="{{ $settings['section_title'] ?? 'Support Local Farms. Eat Real Food.' }}" 
                                   placeholder="Enter section title" required>
                            <small class="text-muted">{{translate('The main heading for this section')}}</small>
                        </div>

                        <!-- Section Content -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Section Content')}} <span class="text-danger">*</span></label>
                            <textarea name="section_content" class="form-control" rows="4" required>{{ $settings['section_content'] ?? 'Discover fresh, local produce from farms near you. Every purchase builds a stronger community and a healthier you.' }}</textarea>
                            <small class="text-muted">{{translate('Description text that appears below the title')}}</small>
                        </div>

                        <!-- Button Text -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Button Text')}} <span class="text-danger">*</span></label>
                            <input type="text" name="button_text" class="form-control" 
                                   value="{{ $settings['button_text'] ?? 'Shop Now' }}" 
                                   placeholder="e.g., Shop Now" required>
                            <small class="text-muted">{{translate('Text displayed on the action button')}}</small>
                        </div>

                        <!-- Button Link -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Button Link')}} <span class="text-danger">*</span></label>
                            <input type="text" name="button_link" class="form-control" 
                                   value="{{ $settings['button_link'] ?? '/products?name=&data_from=search&page=1' }}" 
                                   placeholder="e.g., /products?name=&data_from=search&page=1" required>
                            <small class="text-muted">{{translate('URL where the button should redirect')}}</small>
                        </div>

                        <!-- Show Default Vendors -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="showDefaultVendors" name="show_default_vendors" value="1" 
                                    {{ (isset($settings['show_default_vendors']) && $settings['show_default_vendors']) ? 'checked' : '' }}>
                                <label class="form-check-label" for="showDefaultVendors">
                                    {{translate('Show Default Vendors')}}
                                </label>
                            </div>
                            <small class="text-muted">{{translate('Enable to show default vendors when no specific vendors are selected')}}</small>
                        </div>

                        <!-- Vendor Selection -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Select Vendors')}} <span class="text-danger">*</span></label>
                            <small class="d-block text-muted mb-2">{{translate('Select up to 3 vendors to feature in this section')}}</small>
                            
                            <div class="vendor-selection-wrapper">
                                <select name="vendors[]" id="vendorSelect" class="form-control select2" multiple="multiple" required>
                                    @foreach($vendors ?? [] as $vendor)
                                        <option value="{{ $vendor?->shop?->id }}" 
                                            {{ in_array($vendor?->shop?->id, $settings['selected_vendors'] ?? []) ? 'selected' : '' }}>
                                            {{ $vendor->f_name }} {{ $vendor->l_name }} - {{ $vendor->shop->name ?? 'N/A' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="text-danger mt-2" id="vendorLimitWarning" style="display: none;">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    {{translate('You can select maximum 3 vendors')}}
                                </div>
                            </div>
                        </div>

                        <!-- Section Status -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="sectionStatus" name="section_status" value="1" 
                                       {{ (isset($settings['section_status']) && $settings['section_status']) ? 'checked' : '' }}>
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
            // Initialize Select2 for vendor selection
            $('#vendorSelect').select2({
                placeholder: '{{translate("Select vendors (max 3)")}}',
                allowClear: true,
                maximumSelectionLength: 3,
                width: '100%'
            });

            // Show warning when trying to select more than 3 vendors
            $('#vendorSelect').on('select2:selecting', function(e) {
                const currentSelections = $(this).val() || [];
                if (currentSelections.length >= 3) {
                    e.preventDefault();
                    $('#vendorLimitWarning').show();
                    setTimeout(function() {
                        $('#vendorLimitWarning').fadeOut();
                    }, 3000);
                }
            });

            $('#vendorSelect').on('change', function() {
                const currentSelections = $(this).val() || [];
                if (currentSelections.length < 3) {
                    $('#vendorLimitWarning').hide();
                }
            });

            // Form validation
            $('form').submit(function(e) {
                const selectedVendors = $('#vendorSelect').val() || [];
                
                if (selectedVendors.length === 0) {
                    e.preventDefault();
                    toastr.error('{{translate("Please select at least one vendor")}}');
                    return false;
                }

                if (selectedVendors.length > 3) {
                    e.preventDefault();
                    toastr.error('{{translate("You can select maximum 3 vendors")}}');
                    return false;
                }
            });
        });
    </script>
@endpush