@extends('layouts.back-end.app')

@section('title', translate('Explore Categories Section Settings'))

@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .selection-method-wrapper {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .blog-item, .social-post-item {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .blog-item:hover, .social-post-item:hover {
            border-color: #007bff;
            box-shadow: 0 2px 8px rgba(0,123,255,0.15);
        }
        .blog-item.selected, .social-post-item.selected {
            border-color: #007bff;
            background-color: #f8f9ff;
        }
        .post-meta {
            font-size: 12px;
            color: #6c757d;
        }
        .vendor-posts {
            display: none;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            background: #f8f9fa;
        }
        .vendor-posts.show {
            display: block;
        }
        .vendor-info {
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .tag-item {
            display: inline-block;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 5px 10px;
            margin: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .tag-item:hover {
            background: #e9ecef;
        }
        .tag-item.selected {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }

        /**preview**/
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            padding: 40px 20px;
        }
        
        .social-section {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        
        .section-header {
            margin-bottom: 40px;
        }
        
        .section-subtitle {
            color: #67ae29;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        
        .section-title {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .post-card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: white;
        }
        
        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .post-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }
        
        .post-card.large {
            grid-row: span 2;
        }
        
        .post-card.large .post-image {
            height: 520px;
        }
        
        .post-overlay {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            padding: 8px;
            backdrop-filter: blur(10px);
        }
        
        .social-icon {
            width: 24px;
            height: 24px;
            fill: #67ae29;
        }
        
        .pagination-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
        }
        
        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #ddd;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .dot.active {
            background-color: #67ae29;
        }
        
        @media (max-width: 768px) {
            .posts-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .post-card.large .post-image {
                height: 250px;
            }
            
            .section-title {
                font-size: 24px;
            }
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
    {{-- @include('admin-views.business-settings.home-page-inline-menu') --}}
    
    <div class="row">
        <div class="col-md-12">
            <a href="{{route('admin.business-settings.home-page.home')}}" class="btn btn-secondary mb-2">
                <i class="fas fa-arrow-left me-2"></i>{{translate('Back')}}
            </a>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{translate('Explore Categories for Home Page')}}</h5>
                    <small class="text-muted">{{translate('Select explore categories to display on the home page')}}</small>
                </div>

                <form action="{{ route('admin.business-settings.home-page.update.explore-categories') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="section_id" value="{{ $sectionId }}">
                    <div class="card-body">
                        <!-- Primary Image Upload -->
                        <div class="form-group mb-4">
                            <label class="title-color d-flex align-items-center gap-2">
                                {{translate('Primary Image')}}
                                <span class="text-danger">*</span>
                            </label>
                            <div class="custom-file">
                                <input type="file" name="primary_image" class="custom-file-input" id="primaryImage" accept="image/*">
                                <label class="custom-file-label" for="primaryImage">{{translate('Choose file')}}</label>
                            </div>
                            <div class="mt-2">
                                <img id="primaryImagePreview" src="{{ $home_page_explore_categories['image'] }}" 
                                    alt="Preview" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                            </div>
                        </div>

                        <!-- Button Text -->
                        <div class="form-group mb-4">
                            <label class="title-color">
                                {{translate('Button Text')}}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="button_text" class="form-control" 
                                value="{{ $home_page_explore_categories['button_text'] ?? 'View All' }}" 
                                placeholder="{{translate('Enter button text')}}" required>
                        </div>

                        <!-- Main Text -->
                        <div class="form-group mb-4">
                            <label class="title-color">
                                {{translate('Main Text')}}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="main_text" class="form-control" 
                                value="{{ $home_page_explore_categories['main_text'] ?? 'Explore Categories' }}" 
                                placeholder="{{translate('Enter main text')}}" required>
                        </div>

                         <!-- Show Default Categories -->
                        <div class="form-group mb-4">
                            <label class="title-color d-flex align-items-center gap-2">
                                {{translate('Show Default Categories')}}
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="show_default_categories" 
                                       id="showDefaultCategories" value="1"
                                       {{ ($home_page_explore_categories['show_default_categories'] ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="showDefaultCategories">
                                    {{translate('Enable to show default categories')}}
                                </label>
                            </div>
                            <small class="text-muted">{{translate('When enabled, default categories will be displayed if custom categories are not selected')}}</small>
                        </div>

                        <!-- Category Set 1 -->
                        <div class="form-group mb-4">
                            <label class="title-color d-flex align-items-center gap-2">
                                {{translate('Category Set 1')}}
                                <span class="text-danger">*</span>
                                <small class="text-muted">({{translate('Select 4 categories')}})</small>
                            </label>
                            @php($categorySet1 = array_map('intval', $home_page_explore_categories['category_set_1'] ?? []))
                            <select name="category_set_1[]" class="form-control select2" multiple="multiple" 
                                    data-placeholder="{{translate('Select categories')}}" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ in_array((int)$category->id, $categorySet1, true) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-info">{{translate('Hold Ctrl/Cmd to select multiple categories')}}</small>
                        </div>

                        <!-- Category Set 2 -->
                        <div class="form-group mb-4">
                            <label class="title-color d-flex align-items-center gap-2">
                                {{translate('Category Set 2')}}
                                <span class="text-danger">*</span>
                                <small class="text-muted">({{translate('Select 4 categories')}})</small>
                            </label>
                            @php($categorySet2 = array_map('intval', $home_page_explore_categories['category_set_2'] ?? []))
                            <select name="category_set_2[]" class="form-control select2" multiple="multiple" 
                                    data-placeholder="{{translate('Select categories')}}" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ in_array((int)$category->id, $categorySet2, true) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-info">{{translate('Hold Ctrl/Cmd to select multiple categories')}}</small>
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
                maximumSelectionLength: 4
            });

            // Image preview
            $('#primaryImage').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#primaryImagePreview').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Validate category selections
            $('form').submit(function(e) {
                const set1 = $('select[name="category_set_1[]"]').val();
                const set2 = $('select[name="category_set_2[]"]').val();

                if (!set1 || set1.length !== 4) {
                    e.preventDefault();
                    toastr.error('{{translate("Please select exactly 4 categories for Set 1")}}');
                    return false;
                }

                if (!set2 || set2.length !== 4) {
                    e.preventDefault();
                    toastr.error('{{translate("Please select exactly 4 categories for Set 2")}}');
                    return false;
                }
            });
        });
    </script>
@endpush