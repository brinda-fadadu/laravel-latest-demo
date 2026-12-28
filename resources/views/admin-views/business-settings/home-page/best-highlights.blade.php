@extends('layouts.back-end.app')

@section('title', translate('Our Best Hightlights Section'))

@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/css/select2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/back-end/css/style.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/front-end/css/style.css') }}">

    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/style.css') }}">
        <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/home.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/customcss-new-design.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/home_new.css') }}" />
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
        <div class="col-12">
            @include('web-views.partials.home._highlights_section', ['featuredProductsList' => $featuredProductsList])
            
        </div>
        <div class="col-md-12">
            <a href="{{route('admin.business-settings.home-page.home')}}" class="btn btn-secondary mb-2">
                <i class="fas fa-arrow-left me-2"></i>{{translate('Back')}}
            </a>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{translate('Social Post Selection for Home Page')}}</h5>
                    <small class="text-muted">{{translate('Select social posts to display on the home page')}}</small>
                </div>

            <form action="{{ route('admin.business-settings.home-page.update.best-highlights') }}" method="post">
                    @csrf
                    <input type="hidden" name="section_id" value="{{ $sectionId }}">
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="form-label">{{translate('Section Title')}}</label>
                            <input type="text" class="form-control" name="section_title" value="{{ $home_page_social_post['section_title'] ?? 'Latest Posts' }}">
                            <small class="text-muted">{{translate('Title of the social post section on the home page')}}</small>
                        </div>

                        <div class="selection-method-wrapper">
                            <label class="form-label fw-bold">{{translate('Selection Method')}}</label>
                            <select class="form-select" id="selection_method" name="selection_method">
                                <option value="individual"{{ ($home_page_social_post['selection_method'] ?? '') === 'individual' ? ' selected' : '' }}>{{translate('Individual Selection')}}</option>
                                <option value="vendor"{{ ($home_page_social_post['selection_method'] ?? '') === 'vendor' ? ' selected' : '' }}>{{translate('By Vendor')}}</option>
                            </select>
                            <small class="text-muted">{{translate('Choose how you want to select social posts for the home page')}}</small>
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
                                 
                                    @foreach($posts as $key=>$article)
                                        <div class="blog-item" data-article-id="{{ $key }}">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="selected_posts[]" value="{{ $article->id }}" id="article{{ $article->id }}" {{ in_array($article->id, $home_page_social_post['selected_posts'] ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label w-100" for="article{{ $article->id }}">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                           <p class="mb-1 text-muted small">{{ Str::limit(preg_replace('/\s+/', ' ', trim(strip_tags(html_entity_decode($article->description)))), 50) }}</p>
                                                            <div class="post-meta">
                                                                @if($article->seller?->name)
                                                                    <span class="me-2">{{ $article->seller->name }}</span>
                                                                    <span>, {{ $article->posted_on->format('M d, Y') }}</span>
                                                                @else
                                                                    <span>{{ $article->posted_on->format('M d, Y') }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Vendor Selection -->
                            <div class="tab-pane fade" id="vendor" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">{{translate('Select Social Posts from Specific Vendor')}}</label>
                                    <p class="text-muted small">{{translate('Select a vendor to display their social posts on the home page')}}</p>
                                </div>
                                
                                <!-- Vendor Selection Dropdown -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">{{translate('Choose Vendor')}}</label>
                                        <select class="form-control" id="vendorSelect" name="selected_vendor">
                                            <option value="">{{translate('Select a vendor...')}}</option>
                                            @foreach($vendors as $vendor)
                                                <option value="{{ $vendor->id }}" 
                                                        data-posts='@json($vendor->social_posts)'
                                                        data-shop-name="{{ $vendor->shop->name ?? '' }}"
                                                        data-posts-count="{{ $vendor->posts_count }}"
                                                        data-joined="{{ $vendor->created_at->format('M d, Y') }}"
                                                        {{ ($home_page_social_post['selected_vendor'] ?? '') == $vendor->id ? 'selected' : '' }}>
                                                    {{ $vendor->f_name }} {{ $vendor->l_name }} 
                                                    @if($vendor->shop && $vendor->shop->name)
                                                        ({{ $vendor->shop->name }})
                                                    @endif
                                                    - {{ $vendor->posts_count }} {{translate('posts')}}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">{{translate('Select a vendor to see their social posts below')}}</small>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span class="badge bg-secondary">{{translate('Selected Vendor')}}: <span id="vendorSelectedCount">{{ ($home_page_social_post['selected_vendor'] ?? '') ? '1' : '0' }}</span></span>
                                    </div>
                                </div>

                                <!-- Selected Vendor Info -->
                                <div class="vendor-info" id="vendorInfo" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h6 class="mb-1" id="vendorName"></h6>
                                            <div class="post-meta">
                                                <span class="me-3" id="vendorJoined"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <span class="badge bg-primary" id="vendorPostCount"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vendor Social Posts Display -->
                                <div class="vendor-posts" id="vendorPosts">
                                    <h6 class="text-muted mb-3">{{translate('Social posts from selected vendor')}}:</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">{{translate('Select posts to display on home page')}}</small>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <span class="badge bg-secondary">{{translate('Selected Posts')}}: <span id="vendorPostSelectedCount">0</span></span>
                                        </div>
                                    </div>
                                    <div class="row" id="postsList">
                                        <!-- Posts will be populated here -->
                                    </div>
                                </div>
                            </div>

                        <div class="form-group mb-2 mt-4 float-end">
                            <a href="{{route('admin.business-settings.home-page.home')}}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>{{translate('Back to Home')}}
                            </a>
                            <input class="btn btn--primary" type="submit" name="btn" value="{{ translate('Update Best Highlights Selection') }}">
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
        'use strict';
        $(document).ready(function() {
            
            function showSelectedTab() {
                const selectedMethod = $('#selection_method').val();
                
                $('.tab-pane').removeClass('show active');
                
                if (selectedMethod) {
                    $(`#${selectedMethod}`).addClass('show active');
                }
            }
            
            showSelectedTab();
            
            $('#selection_method').on('change', function() {
                showSelectedTab();
            });

            function updateSelectedCount() {
                const count = $('input[name="selected_posts[]"]:checked').length;
                $('#selectedCount').text(count);
            }

            function updateVendorSelectedCount() {
                const count = $('#vendorSelect').val() ? 1 : 0;
                $('#vendorSelectedCount').text(count);
            }

            function updateVendorPostSelectedCount() {
                const count = $('.vendor-post-checkbox:checked').length;
                $('#vendorPostSelectedCount').text(count);
            }

            // Handle blog article selection in individual tab
            $(document).on('change', '.blog-item input[type="checkbox"]', function() {
                const blogItem = $(this).closest('.blog-item');
                const checkedCount = $('input[name="selected_posts[]"]:checked').length;
                
                if ($(this).is(':checked')) {
                    if (checkedCount > 10) {
                        $(this).prop('checked', false);
                        toastr.warning('{{ translate("Maximum 10 posts can be selected") }}');
                        return;
                    }
                    blogItem.addClass('selected');
                } else {
                    blogItem.removeClass('selected');
                }
                updateSelectedCount();
            });

            // Handle vendor selection dropdown
            $('#vendorSelect').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const vendorId = $(this).val();
                
                if (vendorId) {
                    // Get vendor data from option attributes
                    const posts = selectedOption.data('posts');
                    const shopName = selectedOption.data('shop-name');
                    const postsCount = selectedOption.data('posts-count');
                    const joined = selectedOption.data('joined');
                    
                    // Show vendor info
                    $('#vendorName').text(selectedOption.text().split(' - ')[0]);
                    $('#vendorJoined').text('{{translate("Joined")}}: ' + joined);
                    $('#vendorPostCount').text(postsCount + ' {{translate("posts")}}');

                    getSocialPosts(vendorId);
                    
                    updateVendorPostSelectedCount();
                } else {
                    // Hide vendor info and posts
                    $('#vendorInfo').hide();
                    $('#vendorPosts').removeClass('show');
                    $('#postsList').html('');
                }
                
                updateVendorSelectedCount();
            });

            function formatDate(dateString) {
                const date = new Date(dateString);
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                return months[date.getMonth()] + ' ' + date.getDate() + ', ' + date.getFullYear();
            }

            function getSocialPosts(vendorId) {
                $.ajax({
                    url: '{{ route('admin.business-settings.home-page.get.social-posts') }}',
                    method: 'GET',
                    data: { vendor_id: vendorId, section_id: '{{ $sectionId }}' },
                    success: function(response) {
                        let posts = response;
                        let postsHtml = '';
                        console.log('posts.length');
                        console.log(posts.length);
                        if (posts && posts.length > 0) {
                            posts.forEach(function(post) {
                                const sellerName = post.seller && post.seller.name ? post.seller.name : '';
                                const dateFormatted = formatDate(post.posted_on);
                                postsHtml += `
                                    <div class="col-md-12 mb-2">
                                        <div class="social-post-item" data-post-id="${post.id}">
                                            <div class="form-check">
                                                <input class="form-check-input vendor-post-checkbox" type="checkbox" 
                                                       name="selected_vendor_posts[]" value="${post.id}" 
                                                       id="vendorPost${post.id}" ${post.is_selected ? 'checked' : ''}>
                                                <label class="form-check-label w-100" for="vendorPost${post.id}">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="flex-grow-1">
                                                            <p class="mb-1">${post.description ? (post.description.length > 50 ? post.description.substring(0, 50) + '...' : post.description) : ''}</p>
                                                            <div class="post-meta">
                                                                ${sellerName ? `<span class="me-2">${sellerName}</span><span>, ${dateFormatted}</span>` : `<span>${dateFormatted}</span>`}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        } else {
                            postsHtml = '<div class="col-12"><p class="text-muted text-center py-3">{{translate("No posts found for this vendor")}}</p></div>';
                        }
                        $('#postsList').html(postsHtml);
                        $('#vendorInfo').show();
                        $('#vendorPosts').addClass('show');
                        updateVendorPostSelectedCount();

                    },
                    error: function() {
                        toastr.error('{{ translate("Failed to fetch social posts") }}');
                    }
                });
            }

            // Handle vendor post selection
            $(document).on('change', '.vendor-post-checkbox', function() {
                const postItem = $(this).closest('.social-post-item');
                const checkedCount = $('.vendor-post-checkbox:checked').length;
                
                if ($(this).is(':checked')) {
                    if (checkedCount > 6) {
                        $(this).prop('checked', false);
                        toastr.warning('{{ translate("Maximum 6 posts can be selected") }}');
                        return;
                    }
                    postItem.addClass('selected');
                } else {
                    postItem.removeClass('selected');
                }
                updateVendorPostSelectedCount();
            });

            // Handle tag selection
            $(document).on('click', '.tag-item', function() {
                const checkbox = $(this).find('input[type="checkbox"]');
                const isChecked = checkbox.prop('checked');
                
                checkbox.prop('checked', !isChecked);
                
                if (!isChecked) {
                    $(this).addClass('selected');
                } else {
                    $(this).removeClass('selected');
                }
                
                updateSelectedTagsPreview();
            });

            function updateSelectedCount() {
                const count = $('input[name="selected_posts[]"]:checked').length;
                $('#selectedCount').text(count);
            }

            function updateSelectedTagsPreview() {
                const selectedTags = [];
                $('input[name="selected_tags[]"]:checked').each(function() {
                    selectedTags.push('#' + $(this).val());
                });
                
                if (selectedTags.length > 0) {
                    $('#selectedTagsPreview').html(selectedTags.join(', '));
                } else {
                    $('#selectedTagsPreview').html('<small class="text-muted">{{translate("No tags selected")}}</small>');
                }
            }

            // Show posts for initially selected vendor
            if ($('#vendorSelect').val()) {
                $('#vendorSelect').trigger('change');
            }

            // Initialize selected tags
            $('input[name="selected_tags[]"]:checked').each(function() {
                $(this).closest('.tag-item').addClass('selected');
            });
            updateSelectedTagsPreview();

            $('#blogSearch').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('#individual .blog-item').each(function() {
                    const articleTitle = $(this).find('h6').text().toLowerCase();
                    const articleMeta = $(this).find('.post-meta').text().toLowerCase();
                    
                    if (articleTitle.includes(searchTerm) || articleMeta.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            updateSelectedCount();
            updateVendorSelectedCount();
            updateVendorPostSelectedCount();
        });

         // Simple pagination functionality
        const dots = document.querySelectorAll('.dot');
        const posts = document.querySelectorAll('.post-card');
        
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                // Remove active class from all dots
                dots.forEach(d => d.classList.remove('active'));
                // Add active class to clicked dot
                dot.classList.add('active');
                
                // Here you could add logic to show different sets of posts
                console.log(`Showing page ${index + 1}`);
            });
        });
        
        // Add hover effects
        posts.forEach(post => {
            post.addEventListener('mouseenter', () => {
                post.style.transform = 'translateY(-5px)';
            });
            
            post.addEventListener('mouseleave', () => {
                post.style.transform = 'translateY(0)';
            });
        });
    </script>
@endpush