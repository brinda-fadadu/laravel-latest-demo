@extends('layouts.back-end.app')

@section('title', translate('Home Page Sections - Product'))

@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .selection-tabs {
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 20px;
            display: none; /* Hide tabs since we're using select */
        }
        .product-item, .vendor-item {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .product-item:hover, .vendor-item:hover {
            border-color: #007bff;
            box-shadow: 0 2px 8px rgba(0,123,255,0.15);
        }
        .product-item.selected, .vendor-item.selected {
            border-color: #007bff;
            background-color: #f8f9ff;
        }
        .product-meta {
            font-size: 12px;
            color: #6c757d;
        }
        .selection-method-wrapper {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .vendor-products {
            display: none;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            background: #f8f9fa;
        }
        .vendor-products.show {
            display: block;
        }
        .vendor-product-item {
            border: 1px solid #f0f0f0;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 8px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .vendor-product-item:hover {
            border-color: #007bff;
            box-shadow: 0 2px 8px rgba(0,123,255,0.15);
        }

        .vendor-product-item.selected {
            border-color: #007bff;
            background-color: #f8f9ff;
        }
        .vendor-info {
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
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
    {{-- @include('admin-views.business-settings.home-page-inline-menu') --}}
    
    <div class="row">
        <div class="col-md-12">
             <a href="{{route('admin.business-settings.home-page.home')}}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>{{translate('Back')}}
            </a>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{translate('Product Selection for Home Page')}}</h5>
                    <small class="text-muted">{{translate('Select products to display on the home page')}}</small>
                </div>

                <form action="{{ route('admin.business-settings.home-page.update.product') }}" method="post">
                    @csrf
                    <input type="hidden" name="section_id" value="{{ $sectionId }}">
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="form-label">{{translate('Section Title')}}</label>
                            <input type="text" class="form-control" name="section_title" value="{{ $home_page_product['section_title'] ?? '' }}">
                            <small class="text-muted">{{translate('Title of the section on the home page')}}</small>
                        </div>
                        <div class="selection-method-wrapper">
                            <label class="form-label fw-bold">{{translate('Selection Method')}}</label>
                            <select class="form-select" id="selection_method" name="selection_method">
                                <option value="individual"{{ ($home_page_product['selection_method'] ?? '') === 'individual' ? ' selected' : '' }}>{{translate('Individual Selection')}}</option>
                                <option value="groupings"{{ ($home_page_product['selection_method'] ?? '') === 'groupings' ? ' selected' : '' }}>{{translate('By Product Groupings')}}</option>
                                <option value="category"{{ ($home_page_product['selection_method'] ?? '') === 'category' ? ' selected' : '' }}>{{translate('By Category')}}</option>
                                <option value="vendor"{{ ($home_page_product['selection_method'] ?? '') === 'vendor' ? ' selected' : '' }}>{{translate('By Vendor')}}</option>
                                <option value="vendor_category"{{ ($home_page_product['selection_method'] ?? '') === 'vendor_category' ? ' selected' : '' }}>{{translate('By Vendor + Category')}}</option>
                            </select>
                            <small class="text-muted">{{translate('Choose how you want to select products for the home page')}}</small>
                        </div>

                        <!-- Tab Content -->
                        <div class="tab-content" id="selectionTabContent">
                            
                            <!-- Individual Selection -->
                            <div class="tab-pane fade show active" id="individual" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">{{translate('Select Individual Products')}}</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" placeholder="{{translate('Search products...')}}" id="productSearch">
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <span class="badge bg-secondary">{{translate('Selected')}}: <span id="selectedCount">0</span></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="product-list" style="max-height: 400px; overflow-y: auto;">
                                    
                                    
                                    @foreach($products as $key=>$product)
                                        <div class="product-item" data-product-id="{{ $key }}">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="selected_products[]" value="{{ $product->id }}" id="product{{ $product->id }}" {{ in_array($product->id, $home_page_product['selected_products'] ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label w-100" for="product{{ $product->id }}">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="mb-1">{{$product->name}}</h6>
                                                            <p class="mb-1 text-muted small">
                                                                ${{ $product->unit_price }}
                                                            </p>
                                                            <div class="product-meta">
                                                                @if($product->category)
                                                                    <span class="badge bg-light text-dark me-1">{{ $product->category->name }}</span>
                                                                @endif
                                                                <span class="me-2">{{ $product->added_by }}</span>
                                                                <span>{{ $product->created_at->format('M d, Y') }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Product Groupings -->
                            <div class="tab-pane fade" id="groupings" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">{{translate('Select Product Groupings')}}</label>
                                    <p class="text-muted small">{{translate('Products from selected groupings will be displayed on the home page')}}</p>
                                </div>
                                <div class="row">
                                    
                                </div>
                            </div>

                            <!-- Category -->
                            <div class="tab-pane fade" id="category" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">{{translate('Select Categories')}}</label>
                                    <p class="text-muted small">{{translate('Products from selected categories will be displayed on the home page')}}</p>
                                </div>
                                <div class="row">
                                    
                                    
                                    @foreach ($categories as $category)
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="selected_category" id="cat{{ $category->id }}" value="{{ $category->id }}" {{ ($home_page_product['selected_category'] ?? '') == $category->id ? 'checked' : '' }}>
                                                <label class="form-check-label" for="cat{{ $category->id }}">
                                                    {{ $category->name }} <span class="badge bg-secondary ms-1">{{ $category->product_count ?? 0 }}</span>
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
                                    <p class="text-muted small">{{translate('Select a vendor to display their products on the home page')}}</p>
                                </div>
                                
                               
                                <!-- Vendor Selection Dropdown -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">{{translate('Choose Vendor')}}</label>
                                        <select class="form-control" id="vendorSelect" name="selected_vendor">
                                            <option value="">{{translate('Select a vendor...')}}</option>
                                            @foreach($vendors as $vendor)
                                                <option value="{{ $vendor->id }}" 
                                                        data-products='@json($vendor->products)'
                                                        data-shop-name="{{ $vendor->shop->name ?? '' }}"
                                                        data-categories='@json($vendor->category_list ?? [])'
                                                        data-products-count="{{ $vendor->products_count }}"
                                                        data-joined="{{ $vendor->created_at->format('M d, Y') }}"
                                                        {{ ($home_page_product['selected_vendor'] ?? '') == $vendor->id ? 'selected' : '' }}>
                                                    {{ $vendor->f_name }} {{ $vendor->l_name }} 
                                                    @if($vendor->shop && $vendor->shop->name)
                                                        ({{ $vendor->shop->name }})
                                                    @endif
                                                    - {{ $vendor->products_count }} {{translate('products')}}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">{{translate('Select a vendor to see their products below')}}</small>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span class="badge bg-secondary">{{translate('Selected Vendor')}}: <span id="vendorSelectedCount">{{ ($home_page_product['selected_vendor'] ?? '') ? '1' : '0' }}</span></span>
                                    </div>
                                </div>

                                <!-- Selected Vendor Info -->
                                <div class="vendor-info" id="vendorInfo" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h6 class="mb-1" id="vendorName"></h6>
                                            <div class="product-meta">
                                                <span class="me-3" id="vendorJoined"></span>
                                                <span id="vendorCategories"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <span class="badge bg-primary" id="vendorProductCount"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vendor Products Display -->
                                <div class="vendor-products" id="vendorProducts">
                                    <h6 class="text-muted mb-3">{{translate('Products from selected vendor')}}:</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">{{translate('Select products to display on home page')}}</small>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <span class="badge bg-secondary">{{translate('Selected Products')}}: <span id="vendorProductSelectedCount">0</span></span>
                                        </div>
                                    </div>
                                    <div class="row" id="productsList">
                                        <!-- Products will be populated here -->
                                    </div>
                                </div>
                            </div>

                            <!-- Vendor Category Combination -->
                            <div class="tab-pane fade" id="vendor_category" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">{{translate('Select Vendor + Category Combination')}}</label>
                                    <p class="text-muted small">{{translate('Products from selected vendor and category combination will be displayed on the home page')}}</p>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">{{translate('Vendor')}}</label>
                                        <select class="form-control" name="combination_vendor">
                                            <option value="">{{translate('Select Vendor')}}</option>
                                            @foreach($vendors ?? [] as $vendor)
                                                <option value="{{$vendor->id}}" {{ ($home_page_product['combination_vendor'] ?? '') == $vendor->id ? 'selected' : '' }}>{{$vendor->shop->name ?? $vendor->f_name . ' ' . $vendor->l_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{translate('Category')}}</label>
                                        <select class="form-control" name="combination_category">
                                            <option value="">{{translate('Select Category')}}</option>
                                            @foreach($categories ?? [] as $category)
                                                <option value="{{$category->id}}" {{ ($home_page_product['combination_category'] ?? '') == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <div class="form-group mb-2 mt-4 float-end">
                            <a href="{{route('admin.business-settings.home-page.home')}}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>{{translate('Back to Home')}}
                            </a>
                            <input class="btn btn--primary" type="submit" name="btn" value="{{ translate('Update Product Selection') }}">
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
                    if (selectedMethod === 'vendor_category')  {
                        $(`#category`).addClass('show active');
                        $(`#vendor`).addClass('show active');
                    } else {
                        $(`#${selectedMethod}`).addClass('show active');
                    }

                }
            }
            
            showSelectedTab();
            
            $('#selection_method').on('change', function() {
                showSelectedTab();
            });

            function updateSelectedCount() {
                const count = $('input[name="selected_products[]"]:checked').length;
                $('#selectedCount').text(count);
            }

            function updateVendorSelectedCount() {
                const count = $('#vendorSelect').val() ? 1 : 0;
                $('#vendorSelectedCount').text(count);
            }

            // Handle product selection in individual tab
            $(document).on('change', '.product-item input[type="checkbox"]', function() {
                const productItem = $(this).closest('.product-item');
                const checkedCount = $('input[name="selected_products[]"]:checked').length;
                
                if ($(this).is(':checked')) {
                    if (checkedCount > 12) {
                        $(this).prop('checked', false);
                        toastr.warning('{{ translate("Maximum 12 products can be selected") }}');
                        return;
                    }
                    productItem.addClass('selected');
                } else {
                    productItem.removeClass('selected');
                }
                updateSelectedCount();
            });

            // Handle vendor selection dropdown
            $('#vendorSelect').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const vendorId = $(this).val();
                
                if (vendorId) {
                    // Get vendor data from option attributes
                    const products = selectedOption.data('products');
                    const shopName = selectedOption.data('shop-name');
                    const categories = selectedOption.data('categories');
                    const productsCount = selectedOption.data('products-count');
                    const joined = selectedOption.data('joined');
                    
                    // Show vendor info
                    $('#vendorName').text(selectedOption.text().split(' - ')[0]);
                    $('#vendorJoined').text('{{translate("Joined")}}: ' + joined);
                    $('#vendorProductCount').text(productsCount + ' {{translate("products")}}');
                    
                    // Show categories
                    let categoriesHtml = '';
                    if (categories && categories.length > 0) {
                        categories.forEach(function(category) {
                            categoriesHtml += `<span class="badge bg-light text-dark me-1">${category.name}</span>`;
                        });
                    }
                    $('#vendorCategories').html(categoriesHtml);

                    getProducts(vendorId);
                    
                    // Show products with checkboxes
                    // let productsHtml = '';
                    // if (products && products.length > 0) {
                    //     products.forEach(function(product) {
                    //         const isChecked = '{{ json_encode($home_page_product["selected_vendor_products"] ?? []) }}'.includes(product.id.toString()) ? 'checked' : '';
                    //         productsHtml += `
                    //             <div class="col-md-6 mb-2">
                    //                 <div class="vendor-product-item product-item" data-product-id="${product.id}">
                    //                     <div class="form-check">
                    //                         <input class="form-check-input vendor-product-checkbox" type="checkbox" 
                    //                             name="selected_vendor_products[]" value="${product.id}" 
                    //                             id="vendorProduct${product.id}" ${isChecked}>
                    //                         <label class="form-check-label w-100" for="vendorProduct${product.id}">
                    //                             <div class="d-flex align-items-center">
                    //                                 <div class="bg-light me-2" style="width: 40px; height: 40px; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                    //                                     <i class="tio-image text-muted"></i>
                    //                                 </div>
                    //                                 <div>
                    //                                     <h6 class="mb-0 small">${product.name.length > 25 ? product.name.substring(0, 25) + '...' : product.name}</h6>
                    //                                     <small class="text-muted">$${product.unit_price}</small>
                    //                                     ${product.category ? `<br><small class="badge bg-light text-dark">${product.category.name}</small>` : ''}
                    //                                 </div>
                    //                             </div>
                    //                         </label>
                    //                     </div>
                    //                 </div>
                    //             </div>
                    //         `;
                    //     });
                    // } else {
                    //     productsHtml = '<div class="col-12"><p class="text-muted text-center py-3">{{translate("No products found for this vendor")}}</p></div>';
                    // }
                    
                    // $('#productsList').html(productsHtml);
                    // $('#vendorInfo').show();
                    // $('#vendorProducts').addClass('show');
                    
                    // // Update count after rendering
                    // updateVendorProductSelectedCount();
                } else {
                    // Hide vendor info and products
                    $('#vendorInfo').hide();
                    $('#vendorProducts').removeClass('show');
                    $('#productsList').html('');
                }
                
                updateVendorSelectedCount();
            });

            // Add new function to update vendor product selection count
            function updateVendorProductSelectedCount() {
                const count = $('.vendor-product-checkbox:checked').length;
                $('#vendorProductSelectedCount').text(count);
            }

            function getProducts(vendorId) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    }
                });
                $.ajax({
                    url: '{{ route('admin.business-settings.home-page.get.products') }}',
                    method: 'POST',
                    data: {vendorId: vendorId},
                    success: function (response) {
                        const products = response;
                        let productsHtml = '';
                        if (products && products.length > 0) {
                            products.forEach(function(product) {
                                productsHtml += `
                                    <div class="col-md-6 mb-2">
                                        <div class="vendor-product-item product-item" data-product-id="${product.id}">
                                            <div class="form-check">
                                                <input class="form-check-input vendor-product-checkbox" type="checkbox" 
                                                    name="selected_vendor_products[]" value="${product.id}" 
                                                    ${product.is_selected ? 'checked' : ''}
                                                    id="vendorProduct${product.id}">
                                                <label class="form-check-label w-100" for="vendorProduct${product.id}">
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-light me-2" style="width: 40px; height: 40px; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                           
                                                        <img src="${product.img}" alt="${product.name}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0 small">${product.name.length > 25 ? product.name.substring(0, 25) + '...' : product.name}</h6>
                                                            <small class="text-muted">$${product.unit_price}</small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        } else {
                            productsHtml = '<div class="col-12"><p class="text-muted text-center py-3">{{translate("No products found for this vendor")}}</p></div>';
                        }
                        $('#productsList').html(productsHtml);
                        $('#vendorInfo').show();
                        $('#vendorProducts').addClass('show');
                        updateVendorProductSelectedCount();
                    }
                });
            }

            // Handle vendor product selection
            $(document).on('change', '.vendor-product-checkbox', function() {
                const productItem = $(this).closest('.vendor-product-item');
                const checkedCount = $('.vendor-product-checkbox:checked').length;
                
                if ($(this).is(':checked')) {
                    if (checkedCount > 12) {
                        $(this).prop('checked', false);
                        toastr.warning('{{ translate("Maximum 12 products can be selected") }}');
                        return;
                    }
                    productItem.addClass('selected');
                } else {
                    productItem.removeClass('selected');
                }
                updateVendorProductSelectedCount();
            });


            // Show products for initially selected vendor
            if ($('#vendorSelect').val()) {
                $('#vendorSelect').trigger('change');
            }

            $('#productSearch').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('#individual .product-item').each(function() {
                    const productTitle = $(this).find('h6').text().toLowerCase();
                    const productMeta = $(this).find('.product-meta').text().toLowerCase();
                    
                    if (productTitle.includes(searchTerm) || productMeta.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            updateSelectedCount();
            updateVendorSelectedCount();
            updateVendorProductSelectedCount();

        });
    </script>
@endpush