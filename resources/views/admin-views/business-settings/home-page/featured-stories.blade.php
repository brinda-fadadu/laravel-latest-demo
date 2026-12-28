@extends('layouts.back-end.app')

@section('title', translate('Home Page Sections - Featured Stories'))

@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <style>
        .selection-tabs {
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 20px;
            display: none; /* Hide tabs since we're using select */
        }
        .blog-item {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .blog-item:hover {
            border-color: #007bff;
            box-shadow: 0 2px 8px rgba(0,123,255,0.15);
        }
        .blog-item.selected {
            border-color: #007bff;
            background-color: #f8f9ff;
        }
        .blog-meta {
            font-size: 12px;
            color: #6c757d;
        }
        .selection-method-wrapper {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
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
                    <h5 class="mb-0">{{translate('Featured Stories Selection for Home Page')}}</h5>
                    <small class="text-muted">{{translate('Select featured stories to display on the home page')}}</small>
                </div>

                <form action="{{ route('admin.business-settings.home-page.update.featured-stories') }}" method="post">
                    @csrf
                    <input type="hidden" name="section_id" value="{{ request()->get('section_id') }}">
                    <div class="card-body">
                        <div class="selection-method-wrapper">
                            <label class="form-label fw-bold">{{translate('Selection Method')}}</label>
                            <select class="form-select" id="selection_method" name="selection_method">
                                <option value="individual"{{ ($home_page_blog['selection_method'] ?? '') === 'individual' ? ' selected' : '' }}>{{translate('Individual Selection')}}</option>
                                <option value="category"{{ ($home_page_blog['selection_method'] ?? '') === 'category' ? ' selected' : '' }}>{{translate('By Category')}}</option>
                                <option value="vendor"{{ ($home_page_blog['selection_method'] ?? '') === 'vendor' ? ' selected' : '' }}>{{translate('By Vendor')}}</option>
                                <option value="tags"{{ ($home_page_blog['selection_method'] ?? '') === 'tags' ? ' selected' : '' }}>{{translate('By Tags')}}</option>
                            </select>
                            <small class="text-muted">{{translate('Choose how you want to select blog articles for the home page')}}</small>
                        </div>

                        <!-- Tab Content -->
                        <div class="tab-content" id="selectionTabContent">
                            
                            <!-- Individual Selection -->
                            <div class="tab-pane fade show active" id="individual" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">{{translate('Select Individual Blog Articles')}}</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" placeholder="{{translate('Search blog articles...')}}" id="blogSearch">
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <span class="badge bg-secondary">{{translate('Selected')}}: <span id="selectedCount">0</span></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="blog-list" style="max-height: 400px; overflow-y: auto;">
                                    
                                    @foreach($blogs as $key=>$blog)
                                        <div class="blog-item" data-blog-id="{{ $key }}">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="selected_blogs[]" value="{{ $blog->id }}" id="blog{{ $blog->id }}"  {{ in_array($blog->id, $home_page_blog['selected_blogs'] ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label w-100" for="blog{{ $blog->id }}">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="mb-1">{{$blog->title}}</h6>
                                                            <p class="mb-1 text-muted small">
                                                                {!! mb_strimwidth(
                                                                    Purifier::clean($blog->description, ['HTML.Allowed' => 'b,strong,i,em,u,p,br']),
                                                                    0,
                                                                    100,
                                                                    '...',
                                                                ) !!}
                                                            </p>
                                                            <div class="blog-meta">
                                                                @foreach ($blog->categories as $category)
                                                                    <span class="badge bg-light text-dark me-1">{{ $category->name }}</span>
                                                                @endforeach
                                                                <span class="me-2">{{ $blog->author }}</span>
                                                                <span>{{ $blog->created_at->format('M d, Y') }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Category -->
                            <div class="tab-pane fade" id="category" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">{{translate('Select Categories')}}</label>
                                    <p class="text-muted small">{{translate('Blog articles from selected categories will be displayed on the home page')}}</p>
                                </div>
                                <div class="row">
                                    @foreach ($categories as $category)
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="selected_category" id="cat{{ $category->id }}" value="{{ $category->id }}" {{ $home_page_blog['selected_category'] == $category->id ? 'checked' : '' }}>
                                                <label class="form-check-label" for="cat{{ $category->id }}">
                                                    {{ $category->name }} <span class="badge bg-secondary ms-1">{{ $category->blog_count }}</span>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                </div>
                            </div>

                            <!-- Vendor -->
                            <div class="tab-pane fade" id="vendor" role="tabpanel">
                                
                                 <div class="mb-3">
                                    <label class="form-label">{{translate('Select Vendors')}}</label>
                                    <p class="text-muted small">{{translate('Blog articles from selected vendors will be displayed on the home page')}}</p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" placeholder="{{translate('Search vendor...')}}" id="vendorSearch">
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <span class="badge bg-secondary">{{translate('Selected')}}: <span id="selectedCount">0</span></span>
                                        </div>
                                    </div>
                                </div>
                                @foreach($vendors as $key=>$vendor)
                                    <div class="blog-item" data-blog-id="{{ $key }}">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="selected_vendor" value="{{ $vendor->id }}" id="vendor{{ $vendor->id }}" {{ $home_page_blog['selected_vendor'] == $vendor->id ? 'checked' : '' }}>
                                            <label class="form-check-label w-100" for="vendor{{ $vendor->id }}">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1">{{$vendor->f_name}} {{$vendor->l_name}} ({{ $vendor?->shop?->name }})  <span class="badge bg-secondary ms-1">{{ $vendor->blogs_count }}</span></h6>
                                                        <p class="mb-1 text-muted small">
                                                            
                                                        </p>
                                                        <div class="blog-meta">
                                                            @if(!is_null($vendor?->shop?->category_list))
                                                                @foreach ($vendor?->shop?->category_list ?? [] as $category)
                                                                    <span class="badge bg-light text-dark me-1">{{ $category->name }}</span>
                                                                @endforeach
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                                
                            </div>

                            <!-- Tags -->
                            <div class="tab-pane fade" id="tags" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">{{translate('Select Tags')}}</label>
                                    <p class="text-muted small">{{translate('Blog articles with selected tags will be displayed on the home page')}}</p>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($tags as $tag)
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="selected_tag" value="{{ $tag->id }}" id="tag{{ $tag->id }}" {{ $home_page_blog['selected_tag'] == $tag->id ? 'checked' : '' }}>
                                                <label class="form-check-label" for="tag{{ $tag->id }}">
                                                    {{ $tag->tag }} <span class="badge bg-secondary ms-1">{{ $tag->blog_count }}</span>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                   
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-2 mt-4 float-end">
                            <a href="{{route('admin.business-settings.home-page.home')}}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>{{translate('Back')}}
                            </a>
                            <input class="btn btn--primary " type="submit" name="btn" value="{{ translate('Update Featured Stories Selection') }}">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
        'use strict';
        $(document).ready(function() {
            
            function showSelectedTab() {
                const selectedMethod = $('#selection_method').val();
                
                $('.tab-pane').removeClass('show active');
                
                if (selectedMethod) {
                    $(`#${selectedMethod}`).addClass('show active');
                }
            }
            
            showSelectedTab()
            
            $('#selection_method').on('change', function() {
                showSelectedTab();
            });

            function updateSelectedCount() {
                const count = $('input[name="selected_blogs[]"]:checked').length;
                $('#individual #selectedCount').text(count);
            }

            function updateVendorSelectedCount() {
                const count = $('input[name="selected_vendor"]:checked').length;
                $('#vendor #selectedCount').text(count);
            }

            $('.blog-item input[type="checkbox"]').on('change', function() {
                const blogItem = $(this).closest('.blog-item');
                const checkedCount = $('input[name="selected_blogs[]"]:checked').length;
                
                if ($(this).is(':checked')) {
                    if (checkedCount > 3) {
                        $(this).prop('checked', false);
                        toastr.warning('{{ translate("Maximum 3 blog articles can be selected") }}');
                        return;
                    }
                    blogItem.addClass('selected');
                } else {
                    blogItem.removeClass('selected');
                }
                updateSelectedCount();
            });

            $('.blog-item input[type="radio"][name="selected_vendor"]').on('change', function() {
                const blogItem = $(this).closest('.blog-item');
                
                $('#vendor .blog-item').removeClass('selected');
                
                if ($(this).is(':checked')) {
                    blogItem.addClass('selected');
                }
                updateVendorSelectedCount();
            });

            $('#blogSearch').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('#individual .blog-item').each(function() {
                    const blogTitle = $(this).find('h6').text().toLowerCase();
                    const blogContent = $(this).find('p').text().toLowerCase();
                    
                    if (blogTitle.includes(searchTerm) || blogContent.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            $('#vendorSearch').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('#vendor .blog-item').each(function() {
                    const vendorName = $(this).find('h6').text().toLowerCase();
                    const vendorCategories = $(this).find('.blog-meta .badge').map(function() {
                        return $(this).text().toLowerCase();
                    }).get().join(' ');
                    
                    if (vendorName.includes(searchTerm) || vendorCategories.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            updateSelectedCount();
            updateVendorSelectedCount();
        });
    </script>
@endpush