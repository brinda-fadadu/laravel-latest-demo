@extends('layouts.back-end.app')

@section('title', translate('Producer Spotlight Section Settings'))

@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .image-preview-wrapper {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background: #f8f9fa;
            margin-bottom: 15px;
        }
        .image-preview {
            max-width: 100%;
            max-height: 400px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .upload-label {
            cursor: pointer;
            color: #007bff;
            font-weight: 500;
        }
        .upload-label:hover {
            text-decoration: underline;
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

                <form action="{{ route('admin.business-settings.home-page.update.spotlight-deals') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="section_id" value="{{ $sectionId }}">
                    <div class="card-body">
                        
                        <!-- Section Title (Green Label) -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Section Label')}} <span class="text-danger">*</span></label>
                            <input type="text" name="section_label" class="form-control" 
                                   value="{{ $settings['section_label'] ?? 'Producer Spotlight' }}" 
                                   placeholder="e.g., Producer Spotlight" required>
                            <small class="text-muted">{{translate('The green label text that appears above the main title')}}</small>
                        </div>

                        <!-- Main Title -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Main Title')}} <span class="text-danger">*</span></label>
                            <input type="text" name="main_title" class="form-control" 
                                   value="{{ $settings['main_title'] ?? 'Support Local Farms. Eat Real Food.' }}" 
                                   placeholder="Enter main title" required>
                            <small class="text-muted">{{translate('The main heading for this section')}}</small>
                        </div>

                        <!-- Content Text -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Content Text')}} <span class="text-danger">*</span></label>
                            <textarea name="content_text" class="form-control" rows="4" required>{{ $settings['content_text'] ?? 'Discover fresh, local produce from farms near you. Every purchase builds a stronger community and a healthier you.' }}</textarea>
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

                        <!-- Main Image -->
                        <div class="mb-4">
                            <label class="form-label">{{translate('Main Image')}} <span class="text-danger">*</span></label>
                            <div class="image-preview-wrapper">
                                <label for="mainImage" class="upload-label">
                                    <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                                    <p class="mb-0">{{translate('Click to upload image')}}</p>
                                    <small class="text-muted">{{translate('Recommended size: 800x600px')}}</small>
                                </label>
                                <input type="file" id="mainImage" name="main_image" accept="image/*" class="d-none">
                                @if(isset($settings['main_image']) && $settings['main_image'])
                                    <img src="{{ dynamicStorage(path: 'storage/app/public/homepage/' . $settings['main_image']) }}" 
                                         id="mainImagePreview" class="image-preview" alt="Main Image">
                                @else
                                    <img src="" id="mainImagePreview" class="image-preview d-none" alt="Preview">
                                @endif
                            </div>
                            <small class="text-muted">{{translate('Upload an image showing local farmers or fresh produce')}}</small>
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

            <!-- Preview Section -->
            {{-- <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">{{translate('Section Preview')}}</h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <p class="text-success fw-semibold" id="preview-label">{{ $settings['section_label'] ?? 'Producer Spotlight' }}</p>
                            <h2 class="fw-bold mb-3" id="preview-title">{{ $settings['main_title'] ?? 'Support Local Farms. Eat Real Food.' }}</h2>
                            <p class="text-muted mb-3" id="preview-content">{{ $settings['content_text'] ?? 'Discover fresh, local produce from farms near you. Every purchase builds a stronger community and a healthier you.' }}</p>
                            <button class="btn btn-outline-dark" id="preview-button">{{ $settings['button_text'] ?? 'Shop Now' }}</button>
                        </div>
                        <div class="col-md-6">
                            @if(isset($settings['main_image']) && $settings['main_image'])
                                <img src="{{ dynamicStorage(path: 'storage/app/public/homepage/' . $settings['main_image']) }}" 
                                     class="img-fluid rounded" alt="Preview Image" id="preview-image">
                            @else
                                <div class="bg-light rounded p-5 text-center" id="preview-image-placeholder">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                    <p class="text-muted mt-2">{{translate('Image preview will appear here')}}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            // Image preview functionality
            $('#mainImage').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#mainImagePreview').removeClass('d-none').attr('src', e.target.result);
                        $('#preview-image-placeholder').addClass('d-none');
                        $('#preview-image').removeClass('d-none').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Live preview updates
            $('input[name="section_label"]').on('input', function() {
                $('#preview-label').text($(this).val());
            });

            $('input[name="main_title"]').on('input', function() {
                $('#preview-title').text($(this).val());
            });

            $('textarea[name="content_text"]').on('input', function() {
                $('#preview-content').text($(this).val());
            });

            $('input[name="button_text"]').on('input', function() {
                $('#preview-button').text($(this).val());
            });

            // Form validation
            $('form').submit(function(e) {
                const mainImage = $('#mainImage')[0];
                const existingImage = '{{ $settings["main_image"] ?? "" }}';
                
                if (!mainImage.files.length && !existingImage) {
                    e.preventDefault();
                    toastr.error('{{translate("Please upload a main image")}}');
                    return false;
                }
                
                // Check file size (5MB = 5 * 1024 * 1024 bytes)
                if (mainImage.files.length > 0) {
                    const fileSize = mainImage.files[0].size;
                    const maxSize = 5 * 1024 * 1024; // 5MB in bytes
                    
                    if (fileSize > maxSize) {
                        e.preventDefault();
                        toastr.error('{{translate("Image size must not exceed 5MB")}}');
                        return false;
                    }
                }
            });
        });
    </script>
@endpush