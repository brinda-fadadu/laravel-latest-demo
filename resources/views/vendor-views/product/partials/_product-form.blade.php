@php
    // Define variables with fallbacks
    $languages = $languages ?? [];
    $categories = $categories ?? [];
    $brands = $brands ?? [];
    $attributes = $attributes ?? [];
    $subCategories = $subCategories ?? [];
    $subSubCategories = $subSubCategories ?? [];
    $translations = $translations ?? [];
    $gallery = $gallery ?? false;

    // Default language
    if(!isset($defaultLanguage)) {
        $defaultLanguage = \App\Utils\Helpers::default_lang();
    }
@endphp

<!-- Tabbed Form -->
<ul class="nav nav-tabs product-form-tabs" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="basic-tab" data-toggle="tab" href="#basic" role="tab" aria-controls="basic" aria-selected="true">{{ translate('Basic') }}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="advanced-tab" data-toggle="tab" href="#advanced" role="tab" aria-controls="advanced" aria-selected="false">{{ translate('Advanced') }}</a>
    </li>
</ul>
<div class="tab-content">
    <!-- Basic Tab Content -->
    <div class="tab-pane fade show active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
        <!-- Language section -->
        <div class="card">
            <div class="px-4 pt-3 d-flex justify-content-between">
                <ul class="nav nav-tabs w-fit-content mb-4">
                    @foreach($languages as $language)
                        <li class="nav-item text-capitalize">
                            <a class="nav-link form-system-language-tab {{ $language == $defaultLanguage ? 'active' : '' }}"
                                href="#" id="{{ $language }}-link">
                                {{ getLanguageName($language).'('.strtoupper($language).')' }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                @if($gallery)
                    <a class="btn btn--primary btn-sm text-capitalize h-100" href="{{ route('vendor.products.product-gallery') }}">
                        {{ translate('add_info_from_gallery') }}
                    </a>
                @endif
            </div>

            <div class="card-body">
                @foreach($languages as $language)
                    <div class="{{ $language != $defaultLanguage ? 'd-none' : '' }} form-system-language-form" id="{{ $language }}-form">
                        <div class="form-group">
                            <label class="title-color" for="{{ $language }}_name">
                                {{ translate('product_name') }} ({{ strtoupper($language) }})
                                @if($language == $defaultLanguage)
                                    <span class="input-required-icon">*</span>
                                @endif
                            </label>
                            <input type="text" {{ $language == $defaultLanguage ? 'required' : '' }}
                                name="name[]" id="{{ $language }}_name"
                                class="form-control {{ $language == $defaultLanguage ? 'product-title-default-language' : '' }}"
                                placeholder="{{ translate('new_product') }}"
                                value="{{ isset($translations[$language]['name']) ? $translations[$language]['name'] : '' }}">
                        </div>
                        <input type="hidden" name="lang[]" value="{{ $language }}">
                        <div class="form-group pt-4">
                            <label class="title-color" for="{{ $language }}_description">
                                {{ translate('description') }} ({{ strtoupper($language) }})
                            </label>
                            <textarea name="description[]" class="summernote {{ $language == $defaultLanguage ? 'product-description-default-language' : '' }}" id="{{ $language }}_description">
                                {{ isset($translations[$language]['description']) ? $translations[$language]['description'] : '' }}
                            </textarea>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- General setup section -->
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-settings"></i>
                    <h4 class="mb-0">{{ translate('general_setup') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="category_id" class="title-color">
                                {{ translate('category') }}
                                <span class="input-required-icon">*</span>
                            </label>
                            <select class="js-example-basic-multiple form-control action-get-request-onchange"
                                    name="category_id"
                                    id="category_id"
                                    data-url-prefix="{{ url('/vendor/products/get-categories?parent_id=') }}"
                                    data-element-id="sub-category-select"
                                    data-element-type="select" required>
                                <option value="0" selected disabled>---{{ translate('select') }}---</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category['id'] }}"
                                        {{ isset($product) && isset($product['category_id']) && $product['category_id'] == $category['id'] ? 'selected' : '' }}>
                                        {{ $category['defaultName'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="sub-category-select" class="title-color">{{ translate('sub_category') }}</label>
                            <select class="js-example-basic-multiple form-control action-get-request-onchange"
                                    name="sub_category_id" id="sub-category-select"
                                    data-url-prefix="{{ url('/vendor/products/get-categories?parent_id=') }}"
                                    data-element-id="sub-sub-category-select"
                                    data-element-type="select">
                                <option value="0" selected disabled>---{{ translate('select') }}---</option>
                                @if(isset($product) && isset($product['sub_category_id']) && $product['sub_category_id'])
                                    @foreach($subCategories as $subCategory)
                                        <option value="{{ $subCategory['id'] }}"
                                            {{ $product['sub_category_id'] == $subCategory['id'] ? 'selected' : '' }}>
                                            {{ $subCategory['defaultName'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="sub-sub-category-select" class="title-color">{{ translate('sub_sub_category') }}</label>
                            <select class="js-example-basic-multiple form-control"
                                    name="sub_sub_category_id" id="sub-sub-category-select">
                                <option value="0" selected disabled>---{{ translate('select') }}---</option>
                                @if(isset($product) && isset($product['sub_sub_category_id']) && $product['sub_sub_category_id'])
                                    @foreach($subSubCategories as $subSubCategory)
                                        <option value="{{ $subSubCategory['id'] }}"
                                            {{ $product['sub_sub_category_id'] == $subSubCategory['id'] ? 'selected' : '' }}>
                                            {{ $subSubCategory['defaultName'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="product_type" class="title-color">{{ translate('product_type') }}</label>
                            <select name="product_type" id="product_type" class="form-control" required>
                                <option value="physical" {{ isset($product) && isset($product['product_type']) && $product['product_type'] == 'physical' ? 'selected' : '' }}>
                                    {{ translate('physical') }}
                                </option>
                                <option value="wholesale" {{ isset($product) && isset($product['product_type']) && $product['product_type'] == 'wholesale' ? 'selected' : '' }}>
                                    {{ translate('wholesale') }}
                                </option>
                                <option value="digital" {{ isset($product) && isset($product['product_type']) && $product['product_type'] == 'digital' ? 'selected' : '' }}>
                                    {{ translate('digital') }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="brand_id" class="title-color">{{ translate('brand') }}</label>
                            <select class="js-example-basic-multiple form-control" name="brand_id" id="brand_id">
                                <option value="0" selected disabled>---{{ translate('select') }}---</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand['id'] }}"
                                        {{ isset($product) && isset($product['brand_id']) && $product['brand_id'] == $brand['id'] ? 'selected' : '' }}>
                                        {{ $brand['defaultName'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label class="title-color">{{ translate('product_unit') }}</label>
                            <select class="js-example-basic-multiple form-control" name="unit">
                                @if(function_exists('units'))
                                    @foreach(units() as $unit)
                                        <option value="{{ $unit }}"
                                            {{ isset($product) && isset($product['unit']) && $product['unit'] == $unit ? 'selected' : '' }}>
                                            {{ translate($unit) }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Basic pricing fields -->
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-dollar"></i>
                    <h4 class="mb-0">{{ translate('basic_pricing') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Unit Price -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0">
                                    {{ translate('unit_price') }}
                                    ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('set_the_selling_price_for_each_unit_of_this_product') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <input type="number" min="0" step="0.01"
                                placeholder="{{ translate('unit_price') }}" name="unit_price"
                                value="{{ isset($product) && isset($product['unit_price']) ? usdToDefaultCurrency($product['unit_price']) : old('unit_price') }}" class="form-control" required>
                        </div>
                    </div>

                    <!-- Minimum Order Quantity -->
                    <div class="col-md-4" id="minimum_order_qty">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0" for="minimum_order_qty">
                                    {{ translate('minimum_order_qty') }}
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('set_the_minimum_order_quantity_that_customers_must_choose') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <input type="number" min="1" value="{{ isset($product) && isset($product['minimum_order_qty']) ? $product['minimum_order_qty'] : 1 }}" step="1"
                                placeholder="{{ translate('minimum_order_quantity') }}" name="minimum_order_qty"
                                id="minimum_order_qty_field" class="form-control" required>
                        </div>
                    </div>

                    <!-- Current Stock Quantity -->
                    <div class="col-md-4 physical_product_show" id="quantity">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0" for="current_stock">
                                    {{ translate('current_stock_qty') }}
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('add_the_Stock_Quantity_of_this_product_that_will_be_visible_to_customers') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <input type="number" min="0" value="{{ isset($product) && isset($product['current_stock']) ? $product['current_stock'] : 0 }}" step="1"
                                placeholder="{{ translate('quantity') }}" name="current_stock" id="current_stock"
                                class="form-control" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product images -->
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-image"></i>
                    <h4 class="mb-0">{{ translate('product_images') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="product-image-wrapper">
                    <div class="item-1">
                        <div class="d-flex gap-2 mb-2">
                            <label for="custom-file-upload" class="title-color">
                                {{ translate('thumbnail') }}
                                <span class="input-required-indicator">*</span>
                            </label>
                            <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                title="{{ translate('this_image_will_be_the_main_thumbnail_image_of_this_product_that_will_be_shown_in_all_places._You_can_upload_square_image_with_size_less_than_2MB') }}">
                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                            </span>
                        </div>
                        <div class="custom-upload-box">
                            <div class="img-area" data-text="{{ translate('upload_image') }}" id="productImg">
                                <div class="img-select">
                                    <img src="{{ isset($product) && isset($product['thumbnail']) ? dynamicStorage(path: 'storage/app/public/product/thumbnail/'.$product['thumbnail']) : dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}" alt="">
                                </div>
                                <div class="img-remove" id="remove-img">
                                    <i class="tio-clear"></i>
                                </div>
                            </div>
                            <input type="file" name="image" id="custom-file-upload" class="custom-file-upload" accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff, .webp, .svg|image/*">
                            @if(isset($product) && isset($product['thumbnail']))
                                <input type="hidden" id="thumbnail_img_value" name="thumbnail_img_value" value="{{ $product['thumbnail'] }}">
                            @endif
                        </div>
                    </div>

                    <div class="item-2">
                        <div class="d-flex gap-2 mb-2">
                            <label class="title-color">
                                {{ translate('additional_images') }}
                            </label>
                            <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                title="{{ translate('in_addition_to_the_thumbnail,_you_can_upload_more_images_of_this_product_from_different_angles_or_with_variations._You_can_upload_square_image_with_size_less_than_2MB') }}">
                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                            </span>
                        </div>

                        <div class="custom-upload-box custom-upload-box-multiple">
                            <div class="row g-2" id="additional-img-show">
                                @if(isset($product) && isset($product['colors']) && $product['colors'] && count(json_decode($product['colors'])) > 0)
                                    @foreach(json_decode($product['colors']) as $key => $color)
                                        @if(isset($product['color_image']) && $product['color_image'])
                                            @php($colorImages = json_decode($product['color_image'], true))
                                            @if($colorImages && isset($colorImages[$color]))
                                                <div class="col-sm-12 col-md-6 col-lg-3">
                                                    <div class="custom-upload-box">
                                                        <div class="img-area">
                                                            <div class="img-select">
                                                                <img src="{{ dynamicStorage(path: 'storage/app/public/product/'.$colorImages[$color]) }}" alt="" class="w-100">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endif
                                    @endforeach
                                @endif
                                @if(isset($product) && isset($product['color_images_full_url']) && $product['color_images_full_url'])
                                    @if(isset($product['color_images_full_url']) && is_array(json_decode($product['color_images_full_url'], true)))
                                        @foreach(json_decode($product['color_images_full_url']) as $key => $photo)
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <div class="custom-upload-box">
                                                    <div class="img-area">
                                                        <div class="img-select">
                                                            <img src="{{ dynamicStorage(path: 'storage/app/public/product/'.$photo) }}" alt="" class="w-100">
                                                        </div>
                                                        <div class="img-remove" id="remove-img-{{ $key }}">
                                                            <i class="tio-clear"></i>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="images[]" value="{{ $photo }}">
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                @endif

                                <div class="col-sm-12 col-md-6 col-lg-3" id="additional-image-box">
                                    <div class="custom-upload-box">
                                        <div class="img-area" data-text="{{ translate('upload_image') }}">
                                            <div class="img-select">
                                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}" alt="">
                                            </div>
                                        </div>
                                        <input type="file" id="additional-image-input" class="custom-file-upload-multiple" accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff, .webp, .svg|image/*" multiple>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Tab Content -->
    <div class="tab-pane fade" id="advanced" role="tabpanel" aria-labelledby="advanced-tab">
        <!-- Advanced pricing fields -->
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-dollar-outlined"></i>
                    <h4 class="mb-0">{{ translate('advanced_pricing') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Purchase Price -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0">
                                    {{ translate('purchase_price') }}
                                    ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})
                                </label>
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('add_the_purchase_price_for_this_product') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>
                            <input type="number" min="0" step="0.01" class="form-control" name="purchase_price"
                                value="{{ isset($product) && isset($product['purchase_price']) ? usdToDefaultCurrency($product['purchase_price']) : old('purchase_price') }}">
                        </div>
                    </div>

                    <!-- Tax -->


                    <!-- Tax Type -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0">
                                    {{ translate('tax_type') }}
                                </label>
                            </div>
                            <select class="form-control" name="tax_type">
                                <option value="percent" {{ isset($product) && isset($product['tax_type']) && $product['tax_type'] == 'percent' ? 'selected' : '' }}>
                                    {{ translate('percent') }}
                                </option>
                                <option value="amount" {{ isset($product) && isset($product['tax_type']) && $product['tax_type'] == 'amount' ? 'selected' : '' }}>
                                    {{ translate('amount') }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Discount -->
                    <div class="col-md-4 mt-3">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0">
                                    {{ translate('discount') }}
                                </label>
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('set_the_discount_percentage_or_amount_for_this_product') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>
                            <input type="number" min="0" step="0.01" class="form-control" name="discount"
                                value="{{ isset($product) && isset($product['discount']) ? $product['discount'] : old('discount') }}">
                        </div>
                    </div>

                    <!-- Discount Type -->
                    <div class="col-md-4 mt-3">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0">
                                    {{ translate('discount_type') }}
                                </label>
                            </div>
                            <select class="form-control" name="discount_type">
                                <option value="percent" {{ isset($product) && isset($product['discount_type']) && $product['discount_type'] == 'percent' ? 'selected' : '' }}>
                                    {{ translate('percent') }}
                                </option>
                                <option value="amount" {{ isset($product) && isset($product['discount_type']) && $product['discount_type'] == 'amount' ? 'selected' : '' }}>
                                    {{ translate('amount') }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Variations -->
        <div class="card mt-3 rest-part physical_product_show">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-settings-outlined"></i>
                    <h4 class="mb-0">{{ translate('product_variations') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <!-- <div class="form-group">
                    <div class="d-flex gap-2 mb-2">
                        <label class="title-color mb-0">
                            {{ translate('colors') }}
                        </label>
                        <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                            title="{{ translate('select_the_colors_this_product_is_available_in') }}">
                            <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                        </span>
                    </div>

                </div> -->
                <div class="row align-items-end">
                    <div class="col-md-6">
                        <div class="mb-3 d-flex align-items-center gap-2">
                            <label for="colors" class="title-color mb-0">
                                {{ translate('select_colors') }} :
                            </label>
                            <label class="switcher">
                                <input type="hidden" name="colors_active" value="0">
                                <input type="checkbox" class="switcher_input" id="product-color-switcher"
                                    value="1"
                                    name="colors_active">
                                <span class="switcher_control"></span>
                            </label>
                        </div>
                        <select
                            class="js-example-basic-multiple js-states js-example-responsive form-control color-var-select"
                            name="colors[]" multiple="multiple" id="colors-selector" disabled>
                            @foreach ($colors as $key => $color)
                                <option value="{{ $color->code }}">
                                    {{ $color['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="choice_attributes" class="title-color">
                            {{ translate('select_attributes') }} :
                        </label>
                        <select class="js-example-basic-multiple js-states js-example-responsive form-control"
                                name="choice_attributes[]" id="choice_attributes" multiple="multiple">
                            @foreach ($attributes as $key => $a)
                                <option value="{{ $a['id'] }}">
                                    {{ $a['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mt-2 mb-2">
                        <div class="row customer_choice_options mt-2" id="customer_choice_options"></div>
                        <div class="form-group sku_combination" id="sku_combination"></div>
                    </div>
                </div>

                <div id="choice-options">
                    @if(isset($product) && in_array($attribute->id, json_decode($product['attributes'])))
                        @foreach(json_decode($product['attributes']) as $key => $attributeId)
                            <?php
                                $attr = \App\Models\Attribute::find($attributeId);
                                if (!$attr) continue;

                                $values = [];
                                if (isset($product['choice_options'])) {
                                    $choiceOptions = json_decode($product['choice_options'], true);
                                    foreach($choiceOptions as $value) {
                                        if(isset($value['attribute_id']) && $value['attribute_id'] == $attributeId) {
                                            $values = $value['values'] ?? [];
                                            break;
                                        }
                                    }
                                }
                            ?>
                            <div class="mb-4 mt-3">
                                <div class="row">
                                    <div class="col-md-3 col-sm-4">
                                        <input type="hidden" name="choice_no[]" value="{{ $attributeId }}">
                                        <input type="text" class="form-control" name="choice[]" value="{{ $attr->name }}" placeholder="{{ translate('Choice Title') }}" readonly>
                                    </div>
                                    <div class="col-md-9 col-sm-8">
                                        <input type="text" class="form-control" name="choice_options_{{ $attribute }}[]" placeholder="{{ translate('Enter choice values') }}" value="{{ implode(',', $values) }}" data-role="tagsinput">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Product Video -->
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-video-camera"></i>
                    <h4 class="mb-0">{{ translate('product_video') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0">
                                    {{ translate('youtube_video_link') }}
                                </label>
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('add_a_YouTube_video_link_for_this_product._Only_YouTube_URLs_are_supported') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>
                            <input type="text" name="video_url" class="form-control" placeholder="{{ translate('ex_https://www.youtube.com/watch?v=8O8jkEcM0R8') }}"
                                value="{{ isset($product) && isset($product['video_url']) ? $product['video_url'] : old('video_url') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0">
                                    {{ translate('video_provider') }}
                                </label>
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('select_the_video_provider._(Currently_only_YouTube_is_supported)') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>
                            <select class="form-control" name="video_provider">
                                <option value="youtube" {{ isset($product) && isset($product['video_provider']) && $product['video_provider'] == 'youtube' ? 'selected' : '' }}>
                                    {{ translate('youtube') }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEO Section -->
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-seeding"></i>
                    <h4 class="mb-0">
                        {{ translate('seo_section') }}
                        <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                            title="{{ translate('add_meta_titles_descriptions_and_images_for_products').', '.translate('this_will_help_more_people_to_find_them_on_search_engines_and_see_the_right_details_while_sharing_on_other_social_platforms') }}">
                            <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                        </span>
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="title-color">{{ translate('meta_title') }}</label>
                            <input type="text" name="meta_title" class="form-control" placeholder="" value="{{ isset($product) && isset($product['meta_title']) ? $product['meta_title'] : old('meta_title') }}">
                        </div>
                        <div class="form-group">
                            <label class="title-color">{{ translate('meta_description') }}</label>
                            <textarea rows="4" name="meta_description" class="form-control">{{ isset($product) && isset($product['meta_description']) ? $product['meta_description'] : old('meta_description') }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="d-flex gap-2 mb-2">
                                <label class="title-color mb-0">
                                    {{ translate('meta_image') }}
                                </label>
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('this_image_will_be_shown_as_your_product_image_in_search_engine_results_and_social_media_shares') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>
                            <div class="custom-upload-box">
                                <div class="img-area" data-text="{{ translate('upload_image') }}">
                                    <div class="img-select">
                                        @if(isset($product) && isset($product['meta_image']) && $product['meta_image'])
                                            <img src="{{ dynamicStorage(path: 'storage/app/public/product/meta/'.$product['meta_image']) }}" alt="">
                                        @else
                                            <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}" alt="">
                                        @endif
                                    </div>
                                </div>
                                <input type="file" name="meta_image" accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff, .webp, .svg|image/*">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Other Settings -->
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-settings-outlined"></i>
                    <h4 class="mb-0">{{ translate('other_settings') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="title-color d-flex">{{ translate('shipping_cost') }}</label>
                            <input type="number" min="0" step="0.01" name="shipping_cost" class="form-control"
                                value="{{ isset($product) && isset($product['shipping_cost']) ? $product['shipping_cost'] : old('shipping_cost') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="title-color d-flex">{{ translate('weight') }}</label>
                            <input type="number" min="0" step="0.01" name="weight" class="form-control"
                                value="{{ isset($product) && isset($product['weight']) ? $product['weight'] : old('weight') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="title-color d-flex">{{ translate('featured') }}</label>
                            <select class="form-control" name="featured">
                                <option value="0" {{ isset($product) && isset($product['featured']) && $product['featured'] == 0 ? 'selected' : '' }}>
                                    {{ translate('no') }}
                                </option>
                                <option value="1" {{ isset($product) && isset($product['featured']) && $product['featured'] == 1 ? 'selected' : '' }}>
                                    {{ translate('yes') }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Submit buttons -->
<div class="d-flex justify-content-end gap-3 mt-3">
    <button type="reset" class="btn btn-secondary">{{ translate('reset') }}</button>
    @if(isset($product))
        <button type="submit" class="btn btn--primary px-4">{{ translate('update') }}</button>
    @else
        <button type="submit" class="btn btn--primary px-4">{{ translate('submit') }}</button>
    @endif
</div>
