@php
    // Define variables with fallbacks to prevent errors
    $languages = $languages ?? [];
    $categories = $categories ?? [];
    $brands = $brands ?? [];
    $attributes = $attributes ?? [];
    $subCategories = $subCategories ?? [];
    $subSubCategories = $subSubCategories ?? [];
    $defaultLanguage = $defaultLanguage ?? 'en';
    $colors = $colors ?? [];
    $digitalProductFileTypes = $digitalProductFileTypes ?? [];
    $digitalProductSetting = $digitalProductSetting ?? false;
    $digitalProductAuthors = $digitalProductAuthors ?? [];
    $publishingHouseList = $publishingHouseList ?? [];
    $productAuthorIds = $productAuthorIds ?? [];
    $productPublishingHouseIds = $productPublishingHouseIds ?? [];
    $brandSetting = $brandSetting ?? false;
@endphp
@push('css_or_js')
<style>
    .product-form-tabs .nav-item .nav-link.active {
        border-bottom: 4.5px solid transparent!important;
        border-color: #1455ac!important;
    }
    .product-form-tabs .nav-item .nav-link {
        padding-bottom: 10px!important;
    }
    .input-with-unit {
      position: relative;
    }
    .input-with-unit input {
      padding-right: 2.5rem;
    }
    .input-with-unit .unit {
      position: absolute;
      right: 0.75rem;
      top: 50%;
      transform: translateY(-50%);
      pointer-events: none;
      color: #6c757d;
    }
    .delivery-profile-error {
        display: flex;
        align-items: flex-start;
        padding: 12px 15px;
        margin: 12px 0;
        background-color: rgba(220, 53, 69, 0.08);
        border-left: 4px solid #dc3545;
        border-radius: 4px;
    }

    .delivery-profile-error i {
        color: #dc3545;
        font-size: 18px;
        margin-right: 12px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .delivery-profile-error span {
        color: #dc3545;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.5;
    }
</style>
@endpush
<div class="inline-page-menu my-4">
<ul class="nav nav-tabs product-form-tabs list-unstyled border-0" role="tablist">
    <li class="nav-item">
        <a class="nav-link px-0 pb-3 active" id="basic-tab" data-toggle="tab" href="#basic" role="tab" aria-controls="basic" aria-selected="true">Basic</a>
    </li>
    <li class="nav-item">
        <a class="nav-link px-0 pb-3" id="advanced-tab" data-toggle="tab" href="#advanced" role="tab" aria-controls="advanced" aria-selected="false">Advanced</a>
    </li>
</ul>
</div>
<div class="mt-3 tab-content">
    <div class="card mt-3 rest-part">
        <div class="px-4 pt-3 d-flex justify-content-between">
            <ul class="nav nav-tabs w-fit-content mb-4">
                @foreach($languages as $language)
                <li class="nav-item text-capitalize">
                    <a class="nav-link form-system-language-tab {{ $language == $defaultLanguage? 'active':''}}" href="#"
                        id="{{ $language}}-link">{{getLanguageName($language).'('.strtoupper($language).')'}}</a>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="card-body">
            @foreach($languages as $language)
                <?php
                if (isset($product) && count($product['translations'] ?? [])) {
                    $translate = [];
                    foreach ($product['translations'] as $translation) {
                        if ($translation->locale == $language && $translation->key == "name") {
                            $translate[$language]['name'] = $translation->value;
                        }
                        if ($translation->locale == $language && $translation->key == "description") {
                            $translate[$language]['description'] = $translation->value;
                        }
                    }
                }
                ?>
                <div class="{{ $language != 'en'? 'd-none':''}} form-system-language-form" id="{{ $language}}-form">
                    <div class="form-group">
                        <label class="title-color" for="{{ $language}}_name">
                            {{ translate('product_name') }}
                            ({{strtoupper($language) }})
                            @if($language == 'en')
                            <span class="input-required-icon">*</span>
                            @endif
                        </label>
                        <input type="text" {{ $language == 'en'? 'required':''}} name="name[]"
                            id="{{ $language}}_name"
                            value="{{ $translate[$language]['name'] ?? $product['name'] ?? '' }}"
                            class="form-control" placeholder="{{ translate('new_Product') }}" required>
                    </div>
                    <input type="hidden" name="lang[]" value="{{ $language}}">
                </div>
            @endforeach
        </div>
    </div>
    <div class="tab-pane fade show active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
        <div class="card mt-3 rest-part">
            <div class="card-body">
                @foreach($languages as $language)
                    <?php
                    if (isset($product) && count($product['translations'] ?? [])) {
                        $translate = [];
                        foreach ($product['translations'] as $translation) {
                            if ($translation->locale == $language && $translation->key == "name") {
                                $translate[$language]['name'] = $translation->value;
                            }
                            if ($translation->locale == $language && $translation->key == "description") {
                                $translate[$language]['description'] = $translation->value;
                            }
                        }
                    }
                    ?>
                    <div class="{{ $language != 'en'? 'd-none':''}} form-system-language-form" id="{{ $language}}-form">
                        <div class="form-group pt-4">
                            <label class="title-color">{{ translate('description') }}
                                ({{strtoupper($language) }})</label>
                            <textarea name="description[]" class="summernote">{!! $translate[$language]['description'] ?? $product['details'] ?? '' !!}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-user-big"></i>
                    <h4 class="mb-0">{{ translate('general_setup') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Category -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="name" class="title-color">
                                {{ translate('category') }}
                                <span class="input-required-icon">*</span>
                            </label>
                            <select class="js-example-basic-multiple js-states js-example-responsive form-control action-get-request-onchange"
                                name="category_id"
                                id="category_id"
                                data-url-prefix="{{ url('/vendor/products/get-categories?parent_id=') }}"
                                data-element-id="sub-category-select"
                                data-element-type="select">
                                <option value="0" selected disabled>---{{ translate('select') }}---</option>
                                @foreach($categories as $category)
                                <option value="{{ $category['id']}}" {{ isset($product) && $category->id==$product['category_id'] ? 'selected' : ''}}>{{ $category['defaultName']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Sub Category -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label class="title-color">{{ translate('sub_Category') }}</label>
                            <select
                                class="js-example-basic-multiple js-states js-example-responsive form-control action-get-request-onchange"
                                name="sub_category_id" id="sub-category-select"
                                data-id="{{ $product['sub_category_id'] ?? '' }}"
                                data-url-prefix="{{ url('/vendor/products/get-categories?parent_id=') }}"
                                data-element-id="sub-sub-category-select"
                                data-element-type="select">
                            </select>
                        </div>
                    </div>

                    <!-- Sub Sub Category -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label class="title-color">{{ translate('sub_Sub_Category') }}</label>
                            <select
                                class="js-example-basic-multiple js-states js-example-responsive form-control"
                                data-id="{{ $product['sub_sub_category_id'] ?? '' }}"
                                name="sub_sub_category_id" id="sub-sub-category-select">
                            </select>
                        </div>
                    </div>

                    <!-- Brand -->
                    @if($brandSetting)
                    <div class="col-md-6 col-lg-4 col-xl-3 physical_product_show">
                        <div class="form-group">
                            <label class="title-color">
                                {{ translate('brand') }}
                                <span class="input-required-icon">*</span>
                            </label>
                            <select
                                class="js-example-basic-multiple js-states js-example-responsive form-control"
                                name="brand_id">
                                <option value="{{null}}" selected disabled>---{{ translate('select') }}---
                                </option>
                                @foreach($brands as $brand)
                                <option
                                    value="{{ $brand['id']}}" {{ isset($product) && $brand['id']==$product['brand_id'] ? 'selected' : ''}}>{{ $brand['defaultName']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif

                    <!-- Product Type -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label class="title-color">
                                {{ translate('product_type') }}
                                <span class="input-required-icon">*</span>
                            </label>
                            <select name="product_type" id="product_type" class="form-control" required>
                                <option
                                    value="physical" {{ isset($product) && $product['product_type'] == 'physical' ? 'selected' : ''}}>{{ translate('physical') }}</option>
                                @if($digitalProductSetting)
                                <option
                                    value="digital" {{ isset($product) && $product['product_type'] == 'digital' ? 'selected' : ''}}>{{ translate('digital') }}</option>
                                @endif
                                <option
                                    value="wholesale" {{ isset($product) && $product['product_type'] == 'wholesale' ? 'selected' : ''}}>{{ translate('wholesale') }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Author/Creator/Artist Selection - Digital Only -->
                    <div class="col-md-6 col-lg-4 col-xl-3 digital-product-sections-show">
                        <label class="title-color">
                            {{ translate("Author") }}/{{ translate("Creator") }}/{{ translate("Artist") }}
                        </label>
                        <select class="multiple-select2 form-control" name="authors[]" multiple="multiple" id="mySelect">
                            @foreach($digitalProductAuthors as $authors)
                            <option value="{{ $authors['name'] }}" {{ isset($product) && in_array($authors['id'], $productAuthorIds ?? []) ? 'selected' : '' }}>{{ $authors['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Publishing House Selection - Digital Only -->
                    <div class="col-md-6 col-lg-4 col-xl-3 digital-product-sections-show">
                        <label class="title-color">{{ translate("Publishing_House") }}</label>
                        <select class="multiple-select2 form-control" name="publishing_house[]" multiple="multiple">
                            @foreach($publishingHouseList as $publishingHouse)
                            <option value="{{ $publishingHouse['name'] }}"
                                {{ isset($product) && in_array($publishingHouse['id'], $productPublishingHouseIds ?? []) ? 'selected' : '' }}>{{ $publishingHouse['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Digital Product Delivery Type -->
                    <div class="col-md-6 col-lg-4 col-xl-3" id="digital_product_type_show">
                        <div class="form-group">
                            <label for="digital_product_type"
                                class="title-color">{{ translate("delivery_type") }}</label>
                            <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                title="{{
                                translate('for_Ready_Product_deliveries,_customers_can_pay_&_instantly_download_pre-uploaded_digital_products').' '.
                                translate('For_Ready_After_Sale_deliveries,_customers_pay_first_then_vendor_uploads_the_digital_products_that_become_available_to_customers_for_download') }}">
                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                            </span>
                            <select name="digital_product_type" id="digital_product_type" class="form-control"
                                required>
                                <option value="{{ old('category_id') }}"
                                    {{ isset($product) && !$product['digital_product_type'] ? 'selected' : ''}} disabled>
                                    ---{{ translate('select') }}---
                                </option>
                                <option
                                    value="ready_after_sell" {{ isset($product) && $product['digital_product_type'] == 'ready_after_sell' ? 'selected' : ''}}>{{ translate("ready_After_Sell") }}</option>
                                <option
                                    value="ready_product" {{ isset($product) && $product['digital_product_type'] == 'ready_product' ? 'selected' : ''}}>{{ translate("ready_Product") }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Product SKU -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label class="title-color d-flex justify-content-between gap-2">
                                <span class="d-flex align-items-center gap-2">
                                    {{ translate('product_SKU') }}
                                    <span class="input-required-icon">*</span>
                                    <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                        title="{{ translate('create_a_unique_product_code_by_clicking_on_the_Generate_Code_button') }}">
                                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                    </span>
                                </span>
                                <span class="style-one-pro cursor-pointer user-select-none text--primary action-onclick-generate-number" data-input="#generate_number">
                                    {{ translate('generate_code') }}
                                </span>
                            </label>

                            <input type="text" id="generate_number" name="code" class="form-control"
                                value="{{ isset($product) ? (request('product-gallery') ? ' ' : $product->code) : '' }}" placeholder="{{translate('code')}}" required>
                        </div>
                    </div>

                    <!-- Unit (Physical Only) -->
                    <div class="col-md-6 col-lg-4 col-xl-3 physical_product_show">
                        <div class="form-group">
                            <label class="title-color">{{ translate('unit') }}</label>
                            <select
                                class="js-example-basic-multiple js-states js-example-responsive form-control"
                                name="unit">
                                @foreach(units() as $unit)
                                <option
                                    value={{ $unit}} {{ isset($product) && $product['unit'] == $unit ? 'selected' : ''}}>{{ $unit }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Unit Value (Physical Only) -->
                    <div class="col-md-6 col-lg-4 col-xl-3 physical_product_show">
                        <div class="form-group">
                            <label class="title-color">{{ translate('unit_value') }}</label>
                            <input type="number" id="unit_value" name="unit_value" class="form-control"
                                value="{{ $product->unit_value ?? 1 }}" min="0.01" step="0.01" placeholder="{{translate('Unit_value')}}" required>
                        </div>
                    </div>

                    <!-- Search Tags -->
                    <div class="col-md-9">
                        <div class="form-group">
                            <label class="title-color d-flex align-items-center gap-2">
                                {{ translate('search_tags') }}
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('add_the_product_search_tag_for_this_product_that_customers_can_use_to_search_quickly') }}">
                                    <img width="16" src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}"
                                        alt="">
                                </span>
                            </label>
                            <input type="text" class="form-control" name="tags"
                                value="@if(isset($product)) @foreach($product['tags'] as $tag) {{$tag->tag.','}} @endforeach @endif"
                                data-role="tagsinput">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 rest-part">
            <div class="product-image-wrapper">
                <div class="item-1">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <div>
                                    <label for="name" class="title-color text-capitalize font-weight-bold mb-0">
                                        {{ translate('product_thumbnail') }}
                                        <span class="input-required-icon">*</span>
                                    </label>
                                    <span
                                        class="badge badge-soft-info">{{ THEME_RATIO[theme_root_path()]['Product Image'] }}</span>
                                    <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                        title="{{ translate('add_your_products_thumbnail_in') }} {{ "JPG, PNG or JPEG" }} {{ translate('format_within') }} 10MB">
                                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="custom_upload_input">
                                    <input type="file" name="image" class="custom-upload-input-file action-upload-color-image" id=""
                                        data-imgpreview="pre_img_viewer"
                                        accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*"
                                        data-target-section="#additional_Image_Section"
                                        data-allowed-types="image/jpeg,image/png,image/gif,image/bmp,image/tiff,image/webp"
                                        data-max-size="10"
                                        data-type-error="The Image type must be .jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff,.webp"
                                        data-size-error="Image size should not exceed 10MB.">

                                    @if (isset($product->thumbnail_full_url['path']) && $product->thumbnail_full_url['path'])
                                    <span class="delete_file_input btn btn-outline-danger btn-sm square-btn d-flex">
                                        <i class="tio-delete"></i>
                                    </span>
                                    @else
                                    <span class="delete_file_input btn btn-outline-danger btn-sm square-btn d-none">
                                        <i class="tio-delete"></i>
                                    </span>
                                    @endif
                                    <div class="img_area_with_preview position-absolute z-index-2">
                                        <img id="pre_img_viewer" class="h-auto aspect-1 bg-white" alt=""
                                            src="{{ isset($product) && $product->thumbnail_full_url ? getStorageImages(path:$product->thumbnail_full_url,type:'backend-product') : dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}">
                                    </div>
                                    <!-- <div class="img_area_with_preview position-absolute z-index-2">
                                        <img id="pre_img_viewer" class="h-auto aspect-1 bg-white" alt=""
                                            src="{{ isset($product->thumbnail_full_url['path']) ? getStorageImages(path:$product->thumbnail_full_url,type:'backend-product') : asset('public/assets/back-end/img/default-thumbnail.png') }}">
                                    </div> -->
                                    <div
                                        class="position-absolute h-100 top-0 w-100 d-flex align-content-center justify-content-center">
                                        <div class="d-flex flex-column justify-content-center align-items-center">
                                            <img alt=""
                                                src="{{ dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}"
                                                class="w-75">
                                            <h3 class="text-muted">{{ translate('Upload_Image') }}</h3>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-muted mt-2">{{ translate('image_format') }} : {{ "Jpg, png, jpeg, webp" }} <br>
                                    {{ translate('image_size') }} : {{ translate('max') }} {{ "10 MB" }}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="additional_image_column item-2">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <div>
                                    <label for="name"
                                        class="title-color text-capitalize font-weight-bold mb-0">{{ translate('upload_additional_image') }}
                                        <span class="input-required-icon">*</span>
                                    </label>
                                    <span
                                        class="badge badge-soft-info">{{ THEME_RATIO[theme_root_path()]['Product Image'] ?? '' }}</span>
                                    <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                        title="{{ translate('upload_any_additional_images_for_this_product_from_here') }}.">
                                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                    </span>
                                </div>

                            </div>
                            <p class="text-muted">{{ translate('upload_additional_product_images') }}</p>

                            <div class="coba-area">

                                <div class="row g-2" id="additional_Image_Section">

                                    @if(empty($product->colors))
                                    @foreach ($product->images_full_url ?? [] as $key => $photo)
                                    @php($unique_id = rand(1111,9999))

                                    <div class="col-sm-12 col-md-4" id="addition-image-section-{{$key}}">
                                        <div
                                            class="custom_upload_input custom-upload-input-file-area position-relative border-dashed-2 aspect-1">
                                            @if(request('product-gallery'))
                                            <button class="delete_file_input_css btn btn-outline-danger btn-sm square-btn remove-addition-image-for-product-gallery" data-section-remove-id="addition-image-section-{{$key}}">
                                                <i class="tio-delete"></i>
                                            </button>
                                            @else
                                            <a class="delete_file_input_css btn btn-outline-danger btn-sm square-btn"
                                                href="{{ route('vendor.products.delete-image',['id'=>$product['id'],'name'=>$photo['key']]) }}">
                                                <i class="tio-delete"></i>
                                            </a>
                                            @endif

                                            <div
                                                class="img_area_with_preview position-absolute z-index-2 border-0">
                                                <img id="additional_Image_{{ $unique_id }}" alt=""
                                                    class="h-auto aspect-1 bg-white"
                                                    src="{{ getStorageImages(path:$photo,type: 'backend-product') }}">
                                                @if(request('product-gallery'))
                                                <input type="text" name="existing_images[]" value="{{$photo['key']}}" hidden>
                                                @endif
                                            </div>
                                            <div
                                                class="position-absolute h-100 top-0 w-100 d-flex align-content-center justify-content-center">
                                                <div
                                                    class="d-flex flex-column justify-content-center align-items-center">
                                                    <img alt="" src="{{ dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}"
                                                        class="w-75">
                                                    <h3 class="text-muted">{{ translate('Upload_Image') }}</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif
                                    <div class="col-sm-12 col-md-4">
                                        <div class="custom_upload_input position-relative border-dashed-2 aspect-1">
                                            <input type="file" name="images[]" class="custom-upload-input-file action-add-more-image"
                                                data-index="1" data-imgpreview="additional_Image_1"
                                                accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*"
                                                data-target-section="#additional_Image_Section"
                                                data-allowed-types="image/jpeg,image/png,image/gif,image/bmp,image/tiff,image/webp"
                                                data-max-size="10"
                                                data-type-error="The logo type must be .jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff,.webp"
                                                data-size-error="Image size should not exceed 10MB.">

                                            <span class="delete_file_input delete_file_input_section btn btn-outline-danger btn-sm square-btn d-none">
                                                <i class="tio-delete"></i>
                                            </span>

                                            <div class="img_area_with_preview position-absolute z-index-2 border-0">
                                                <img id="additional_Image_1" class="h-auto aspect-1 bg-white d-none" alt=""
                                                    src="">
                                            </div>
                                            <div
                                                class="position-absolute h-100 top-0 w-100 d-flex align-content-center justify-content-center">
                                                <div
                                                    class="d-flex flex-column justify-content-center align-items-center">
                                                    <img alt=""
                                                        src="{{ dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}"
                                                        class="w-75">
                                                    <h3 class="text-muted">{{ translate('Upload_Image') }}</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" id="color_image" value="{{ json_encode($product->color_images_full_url ?? []) }}">
            <input type="hidden" id="images" value="{{ json_encode($product->images_full_url ?? []) }}">
            <input type="hidden" id="product_id" name="product_id" value="{{ $product['id'] ?? '' }}">
            <input type="hidden" id="remove_url" value="{{ route('vendor.products.delete-image') }}">
        </div>

        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-user-big"></i>
                    <h4 class="mb-0">{{ translate('Pricing') }}</h4>
                </div>
            </div>

            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-6 col-lg-3">
                        <div class="form-group">
                            <div class="d-flex gap-2">
                                <label class="title-color">
                                    {{ translate('unit_price') }}
                                    ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('set_the_selling_price_for_each_unit_of_this_product._This_Unit_Price_section_would_not_be_applied_if_you_set_a_variation_wise_price') }}.">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <input type="number" min="0" step="0.01"
                                placeholder="{{ translate('unit_price') }}"
                                name="unit_price" class="form-control"
                                value="{{ isset($product) && $product ? usdToDefaultCurrency($product['unit_price']) : '' }}" required>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 product-remove-price {{ isset($product) && $product['product_type'] == 'wholesale' ? '' : 'd-none' }}">
                        <div class="form-group">
                            <div
                                class="form-control h-auto min-form-control-height d-flex align-items-center flex-wrap justify-content-between gap-2">
                                <div class="d-flex gap-2">
                                    <label class="title-color text-capitalize"
                                        for="remove_price">{{ translate('remove_price_from_display') }}</label>
                                </div>

                                <div>
                                    <label class="switcher">
                                        <input class="switcher_input" type="checkbox" name="remove_price"
                                            id="remove_price"
                                            {{ isset($product) && $product['remove_price'] ? 'checked' : '' }}>
                                        <span class="switcher_control"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3" id="minimum_order_qty">
                        <div class="form-group">
                            <div class="d-flex gap-2">
                                <label class="title-color" for="minimum_order_qty">
                                    {{ translate('minimum_order_qty') }}
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('set_the_minimum_order_quantity_that_customers_must_choose._Otherwise,_the_checkout_process_would_not_start') }}.">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <input type="number" min="1" value="{{ $product['minimum_order_qty'] ?? 1 }}" step="1"
                                placeholder="{{ translate('minimum_order_quantity') }}"
                                name="minimum_order_qty" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 physical_product_show" id="quantity">
                        <div class="form-group">
                            <div class="d-flex gap-2">
                                <label class="title-color" for="current_stock">
                                    {{ translate('current_stock_qty') }}
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('add_the_Stock_Quantity_of_this_product_that_will_be_visible_to_customers') }}.">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>
                            <input type="number" min="0" value="{{ $product['current_stock'] ?? 0 }}" step="1"
                                placeholder="{{ translate('quantity') }}"
                                name="current_stock" id="current_stock" class="form-control" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="advanced" role="tabpanel" aria-labelledby="advanced-tab">
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-user-big"></i>
                    <h4 class="mb-0">{{ translate('Other Pricing') }}</h4>
                </div>
            </div>

            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                            <div class="d-flex gap-2">
                                <label class="title-color" for="discount_Type">
                                    {{ translate('discount_Type') }}
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('if_Flat,_discount_amount_will_be_set_as_fixed_amount._If_Percentage,_discount_amount_will_be_set_as_percentage.') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <select class="form-control" name="discount_type" id="discount_type">
                                <option
                                    value="flat" {{ isset($product) && $product['discount_type']=='flat'?'selected':''}}>{{ translate('flat') }}</option>
                                <option
                                    value="percent" {{ isset($product) && $product['discount_type']=='percent'?'selected':''}}>{{ translate('percent') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                            <div class="d-flex gap-2">
                                <label class="title-color" for="discount">
                                    {{ translate('discount_amount') }}
                                    <span class="discount_amount_symbol">({{ isset($product) && $product->discount_type=='flat' ? getCurrencySymbol(currencyCode: getCurrencyCode()) : '%' }})</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('add_the_discount_amount_in_percentage_or_a_fixed_value_here') }}.">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <input type="number" min="0"
                                value="{{ isset($product) ? ($product->discount_type=='flat' ? usdToDefaultCurrency($product->discount) : $product->discount) : '' }}" step="0.01"
                                placeholder="{{ translate('ex: 5') }}" name="discount" id="discount"
                                class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                            <div class="d-flex gap-2">
                                <label class="title-color" for="tax">
                                    {{ translate('tax_amount') }}(%)
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('set_the_Tax_Amount_in_percentage_here') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <input type="number" min="0" value="{{ isset($product) ? $product->tax : '' }}" step="0.01"
                                placeholder="{{ translate('tax') }}" name="tax" id="tax"
                                class="form-control">
                            <input name="tax_type" value="percent" class="d-none">
                        </div>
                    </div>
                    <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                            <div class="d-flex gap-2">
                                <label class="title-color" for="tax_model">
                                    {{ translate('tax_calculation') }}
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('set_the_tax_calculation_method_from_here.').' '.translate('select_Include_with_product_to_combine_product_price_and_tax_on_the_checkout.').' '.translate('pick_Exclude_from_product_to_display_product_price_and_tax_amount_separately.') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>
                            <select name="tax_model" id="tax_model" class="form-control">
                                <option
                                    value="include" {{ isset($product) && $product->tax_model == 'include' ? 'selected':'' }}>{{ translate("include_with_product") }}</option>
                                <option
                                    value="exclude" {{ isset($product) && $product->tax_model == 'exclude' ? 'selected':'' }}>{{ translate("exclude_with_product") }}</option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="col-md-6 col-lg-4 physical_product_show" id="shipping_cost">
                        <div class="form-group">
                            <div class="d-flex gap-2">
                                <label class="title-color">
                                    {{ translate('shipping_cost') }}
                                    ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})
                                    <span class="input-required-icon">*</span>
                                </label>

                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('set_the_shipping_cost_for_this_product_here._Shipping_cost_will_only_be_applicable_if_product-wise_shipping_is_enabled.') }}">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>

                            <input type="number" min="0" value="{{ isset($product) ? usdToDefaultCurrency($product->shipping_cost) : '' }}"
                                step="1"
                                placeholder="{{ translate('shipping_cost') }}"
                                name="shipping_cost" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 physical_product_show" id="shipping_cost_multy">
                        <div class="form-group">
                            <div
                                class="form-control h-auto min-form-control-height d-flex align-items-center flex-wrap justify-content-between gap-2">
                                <div class="d-flex gap-2">
                                    <label class="title-color text-capitalize"
                                        for="shipping_cost">{{ translate('shipping_cost_multiply_with_quantity') }}</label>

                                    <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                        title="{{ translate('if_enabled,_the_shipping_charge_will_increase_with_the_product_quantity') }}">
                                        <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                    </span>
                                </div>

                                <div>
                                    <label class="switcher">
                                        <input class="switcher_input" type="checkbox" name="multiply_qty"
                                            id="" {{ isset($product) && $product['multiply_qty'] == 1 ? 'checked':'' }}>
                                        <span class="switcher_control"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-user-big"></i>
                    <h4 class="mb-0">{{ translate('delivery') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    {{ translate('give_shoppers_clear_expectations_about_delivery_time_and_cost_by_making_sure_your_delivery_into_is_accurate,_including_the_delivery_profile_and_your_order_processing_schedule._You_can_make_updates any time in ') }}
                    <a class="text-secondary text-underline" href="{{ route('vendor.business-settings.shipping-method.index') }}">{{ translate('Delivery settings') }}</a>.
                </p>

                <h5 class="mb-3">
                    {{ translate('delivery_option') }}
                    <span class="input-required-icon">*</span>
                </h5>

                <div class="border rounded p-3 mb-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <div class="mb-3 mb-md-0">
                            <input type="hidden" name="delivery_profile_id" id="delivery_profile_id"
                                value="{{ isset($product) && isset($product->deliveryProfile) ? $product->deliveryProfile?->id : '' }}">
                            <div id="delivery-profile-info">
                                @if(isset($product) && isset($product->deliveryProfile))
                                    <h4 data-postage="{{ isset($product) && isset($product->deliveryProfile) ? $product->deliveryProfile->postage_price_type : '' }}"
                                        data-postage-price="{{ isset($product) && isset($product->deliveryProfile) ? $product->deliveryProfile->price_one_item : '' }}"
                                        data-charge-type="{{ isset($product) && isset($product->deliveryProfile) ? $product->deliveryProfile->charge_type : '' }}"
                                        {{ isset($product) && isset($product->deliveryProfile) && is_bool($product->deliveryProfile->free_domestic_delivery) ? 'data-free-domestic=' . ($product->deliveryProfile->free_domestic_delivery ? 'true' : 'false') : '' }}
                                        class="h5">{{ translate($product->deliveryProfile->profile_name ?? 'Default Profile') }}
                                        <span class="badge rounded-pill {{ $product->deliveryProfile->postage_price_type == 'fixed' ? 'bg-light text-muted' : 'bg-secondary text-light' }}">
                                            {{ translate($product->deliveryProfile->postage_price_type ?? 'standard') }}
                                        </span>
                                    </h4>
                                    <p class="my-0 text-muted">{{ translate($product->deliveryProfile->formattedProcessingTime ?? '1-3 days') }} processing time, from {{ translate($product->deliveryProfile->origin_postal_code ?? 'N/A') }}</p>
                                    <p class="my-0 text-muted">
                                        {{ translate($product->deliveryProfile->affects_listings ?? '0') }}
                                        {{ translate('active listings')}}</p>
                                @else
                                    <h4 class="h5">{{ translate('No Profile Selected') }}
                                        <span class="badge rounded-pill bg-light text-muted">
                                            {{ translate('standard') }}
                                        </span>
                                    </h4>
                                    <p class="my-0 text-muted">{{ translate('Please select a delivery profile') }}</p>
                                @endif
                            </div>
                            <div id="delivery-profile-error-message"></div>
                        </div>
                        <div class="d-flex flex-wrap">
                            <button type="button" class="btn btn-sm mr-2 mb-2 mb-md-0" data-toggle="modal" data-target="#deliveryProfilesModal">{{ translate('change') }}</button>
                            @if(isset($product) && isset($product->deliveryProfile))
                                <button type="button" class="btn btn-sm btn-light rounded-pill" id="edit-delivery-profile">
                                    <i class="tio-edit"></i> {{ translate('edit') }}
                                </button>
                            @endif

                            <!-- Delivery Profiles Modal -->
                            <div class="modal fade" id="deliveryProfilesModal" tabindex="-1" role="dialog" aria-labelledby="deliveryProfilesModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="deliveryProfilesModalLabel">{{ translate('Select Delivery Profile') }}</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <div class="list-group" id="deliveryProfilesList">
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mb-4">
                    {{ translate('weight_and_size_are_required_for_calculated_delivery_profiles.') }}
                    {{ translate('this_will_be_used_to_Determine_package_size') }}
                    <a class="text-secondary text-underline">{{ translate('calculated_postage') }}</a>.
                </p>
                <div class="row mb-4">
                    <div class="col-md-6 col-lg-2">
                        <div class="form-group">
                            <label class="title-color" for="weight">
                            {{ translate('item_weight') }}
                            </label>
                            <div class="input-with-unit">
                                <input type="number" min="0" step="0.01"
                                    placeholder="{{ translate('weight') }}"
                                    name="weight"
                                    value="{{ isset($product) ? $product->productDimension?->weight : old('weight') }}"
                                    class="form-control" id="weight">
                                <span class="unit">lb</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12 mb-3">
                    <label class="title-color">
                        {{ translate('item_size_(when_packed)') }}
                        <span class="input-required-icon">*</span>
                    </label>
                    <p class="text-muted small">
                        {{ translate('enter_the_size_of_the_item_After_its_been_prepared_for_packaging_but_not_yet_packaged(for_example: folded,_but_not_boxed)') }}
                    </p>
                    </div>

                    <div class="col-sm-6 col-lg-2 mb-3 mb-md-0">
                        <div class="form-group">
                            <label for="length" class="form-label title-color">{{ translate('length') }}</label>
                            <div class="input-with-unit">
                            <input type="number" class="form-control" id="length" name="length"
                                value="{{ isset($product) ? $product->productDimension?->length : old('length') }}">
                            <span class="unit">in</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-2 mb-3 mb-md-0">
                        <div class="form-group">
                            <label class="form-label title-color" for="width">{{ translate('width') }}</label>
                            <div class="input-with-unit">
                            <input type="number" class="form-control" id="width" name="width"
                                value="{{ isset($product) ? $product->productDimension?->width : old('width') }}">
                            <span class="unit">in</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-2">
                        <div class="form-group">
                            <label class="form-label title-color" for="height">{{ translate('height') }}</label>
                            <div class="input-with-unit">
                            <input type="number" class="form-control" id="height" name="height"
                                value="{{ isset($product) ? $product->productDimension?->height : old('height') }}">
                            <span class="unit">in</span>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn w-100 w-md-auto d-flex align-items-center gap-2" data-toggle="collapse" data-target="#postagePreview">
                    <i class="text-primary tio-lightbulb"></i>
                    <span class="font-weight-bold">{{ translate('preview_postage_cost') }}</span>
                    <i class="fs-5 tio-chevron-down ml-auto"></i>
                </button>

                <div id="postagePreview" class="col-lg-4 collapse mt-3">
                    <div class="card">
                        <div class="card-body" id="postage-preview-card" {{ isset($product) && $product->deliveryProfile ? '' : 'style=display:none' }}>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h4 class="mb-0">{{ translate('see_what_buyers_will_pay_for_postage') }}</h4>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group mb-0">
                                        <label for="buyer_location" class="form-label title-color">{{ translate('if_buyer_lives_in') }}</label>
                                        <select class="form-control" id="buyer_location">
                                            <option value="us">United States</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group mb-0">
                                        <label for="buyer_city" class="form-label title-color">{{ translate('city') }}</label>
                                        <select class="form-control" id="buyer_city">
                                            <option value="New York City|NY|10001">New York City</option>
                                            <option value="Chicago|IL|60628">Chicago</option>
                                            <option value="Los Angeles|CA|90045">LA</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="p-3 bg-light rounded">
                                        <div class="row">
                                            <div class="col-6">
                                                <h5 class="mb-1">{{ translate('postage_price') }}</h5>
                                            </div>
                                            <div class="col-6 text-right">
                                                <h5 class="mb-1">{{ translate('total_Price') }}</h5>
                                            </div>
                                        </div>
                                        <div class="row" id="preview-postage">
                                            <div class="col-6">
                                            </div>
                                            <div class="col-6 text-right">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body" id="postage-preview-message" {{ isset($product) && $product->deliveryProfile ? 'style=display:none' : '' }}>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">
                                    {{ translate('To preview shipping prices, complete your shipping profile settings.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mt-3 rest-part digitalProductVariationSetupSection">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-user-big"></i>
                    <h4 class="mb-0">{{ translate('product_variation_setup') }}</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-2" id="digital-product-type-choice-section">
                    <div class="col-sm-6 col-md-4 col-xxl-3">
                        <div class="multi--select">
                            <label class="title-color">{{ translate('File_Type') }}</label>
                            <select class="js-example-basic-multiple js-select2-custom form-control" name="file-type[]" multiple id="digital-product-type-select">
                                @foreach($digitalProductFileTypes as $FileType)
                                <option value="{{ $FileType }}" {{ isset($product->digital_product_file_types) && in_array($FileType, $product->digital_product_file_types) ? 'selected':'' }}>
                                    {{ translate($FileType) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if(isset($product->digital_product_file_types) && count($product->digital_product_file_types) > 0)
                    @foreach($product->digital_product_file_types as $digitalProductFileTypes)
                    <div class="col-sm-6 col-md-4 col-xxl-3 extension-choice-section">
                        <div class="form-group">
                            <input type="hidden" name="extensions_type[]" value="{{ $digitalProductFileTypes }}">
                            <label class="title-color">
                                {{ $digitalProductFileTypes }}
                            </label>
                            <input type="text" name="extensions[]" value="{{ $digitalProductFileTypes }}" hidden>
                            <div class="">
                                @if(isset($product->digital_product_extensions) && isset($product->digital_product_extensions[$digitalProductFileTypes]))
                                <input type="text" class="form-control" name="extensions_options_{{ $digitalProductFileTypes }}[]"
                                    placeholder="{{ translate('enter_choice_values') }}" data-role="tagsinput"
                                    value="@foreach($product->digital_product_extensions[$digitalProductFileTypes] as $extensions){{$extensions.','}}@endforeach"
                                    onchange="getUpdateDigitalVariationFunctionality()">
                                @else
                                <input type="text" class="form-control" name="extensions_options_{{ $digitalProductFileTypes }}[]"
                                    placeholder="{{ translate('enter_choice_values') }}" data-role="tagsinput"
                                    onchange="getUpdateDigitalVariationFunctionality()">
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endif

                </div>
            </div>
        </div>

        <div class="card mt-3 rest-part" id="digital-product-variation-section"></div>

        <div class="card mt-3 rest-part physical_product_show">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-user-big"></i>
                    <h4 class="mb-0">{{ translate('product_variation_setup') }}</h4>
                </div>
            </div>

            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="mb-3 d-flex align-items-center gap-2">
                                <label class="mb-0 title-color">
                                    {{ translate('select_colors') }} :
                                </label>
                                <label class="switcher">
                                    <input type="hidden" name="colors_active" value="0">
                                    <input type="checkbox" class="switcher_input" id="product-color-switcher"
                                        name="colors_active" value="1" {{ isset($product['colors']) && count($product['colors']) > 0 ? 'checked' : '' }}>
                                    <span class="switcher_control"></span>
                                </label>
                            </div>

                            <select
                                class="js-example-basic-multiple js-states js-example-responsive form-control color-var-select"
                                name="colors[]" multiple="multiple"
                                id="colors-selector" {{ isset($product['colors']) && count($product['colors']) > 0 ? '' : 'disabled' }}>
                                @foreach ($colors as $key => $color)
                                <option
                                    value="{{ $color->code }}" {{ isset($product['colors']) && in_array($color->code, $product['colors']) ? 'selected' : '' }}>
                                    {{ $color['name'] }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="choice_attributes" class="pb-1 title-color">
                                {{ translate('select_attributes') }} :
                            </label>
                            <select
                                class="js-example-basic-multiple js-states js-example-responsive form-control"
                                name="choice_attributes[]" id="choice_attributes" multiple="multiple">
                                @foreach ($attributes as $key => $attribute)
                                @if(isset($product['attributes']) && $product['attributes'] != 'null')
                                <option value="{{ $attribute['id'] }}" {{ in_array($attribute->id, json_decode($product['attributes'], true) ?? []) ? 'selected' : '' }}>
                                    {{ $attribute['name'] }}
                                </option>
                                @else
                                <option value="{{ $attribute['id'] }}">{{ $attribute['name'] }}</option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2 mb-2">
                        <div class="row customer_choice_options mt-2" id="customer_choice_options">
                            @if(isset($product['attributes']) && $product['attributes'] != 'null')
                            @include('vendor-views.product.partials._choices', ['choice_no' => json_decode($product['attributes']), 'choice_options' => json_decode($product['choice_options'], true) ?? []])
                            @endif
                        </div>

                        <div class="sku_combination table-responsive form-group mt-2" id="sku_combination">
                            @if(isset($product['variation']))
                            @include('vendor-views.product.partials._edit-sku-combinations', ['combinations' => json_decode($product['variation'], true) ?? []])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 rest-part">
            <div class="product-image-wrapper">
                <div class="item-2 color_image_column d-none">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <label for="name"
                                    class="title-color text-capitalize font-weight-bold mb-0">{{ translate('colour_wise_product_image') }}</label>
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                    title="{{ translate('add_color_wise_product_images_here') }}.">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </div>
                            <p class="text-muted">{{ translate('must_upload_colour_wise_images_first') }} {{ translate('colour_is_shown_in_the_image_section_top_right.') }} </p>

                            <div id="color-wise-image-area" class="row g-2 mb-4">
                                <div class="col-12">
                                    <div class="row g-2" id="color_wise_existing_image"></div>
                                </div>
                                <div class="col-12">
                                    <div class="row g-2" id="color-wise-image-section"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" id="color_image" value="{{ json_encode($product->color_images_full_url ?? []) }}">
            <input type="hidden" id="images" value="{{ json_encode($product->images_full_url ?? []) }}">
            <input type="hidden" id="product_id" name="product_id" value="{{ $product['id'] ?? '' }}">
            <input type="hidden" id="remove_url" value="{{ route('vendor.products.delete-image') }}">
        </div>
        <div class="card mt-3 rest-part">
            <div class="card-header">
            <div class="d-flex gap-2">
                <i class="tio-user-big"></i>
                <h4 class="mb-0">{{ translate('product_video') }}</h4>
                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                    title="{{ translate('add_the_YouTube_video_link_here._Only_the_YouTube-embedded_link_is_supported') }}.">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                </span>
            </div>
            </div>
            <div class="card-body">
            <div class="mb-3">
                <label class="title-color mb-0">{{ translate('youtube_video_link') }}</label>
                <span class="text-info"> ( {{ translate('optional_please_provide_embed_link_not_direct_link') }}. )</span>
            </div>
            <input type="text" value="{{ old('video_url', $product['video_url'] ?? '') }}" name="video_url"
                placeholder="{{ translate('ex') }} : https://www.youtube.com/embed/5R06LRdUCSE"
                class="form-control">
            </div>
        </div>

        <div class="card mt-3 rest-part">
            <div class="card-header">
                <div class="d-flex gap-2">
                    <i class="tio-user-big"></i>
                    <h4 class="mb-0">
                        {{ translate('seo_section') }}
                        <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                data-placement="top"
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
                            <label class="title-color">
                                {{ translate('meta_Title') }}
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                        data-placement="top"
                                        title="{{ translate('add_the_products_title_name_taglines_etc_here').' '.translate('this_title_will_be_seen_on_Search_Engine_Results_Pages_and_while_sharing_the_products_link_on_social_platforms') .' [ '. translate('character_Limit') }} : 100 ]">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </label>
                            <input type="text" name="meta_title" value="{{ $product?->seoInfo?->title ?? $product->meta_title ?? '' }}" placeholder="{{ translate('meta_Title') }}"
                                    class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="title-color">
                                {{ translate('meta_Description') }}
                                <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                        data-placement="top"
                                        title="{{ translate('write_a_short_description_of_this_shop_product').' '.translate('this_description_will_be_seen_on_Search_Engine_Results_Pages_and_while_sharing_the_products_link_on_social_platforms') .' [ '. translate('character_Limit') }} : 100 ]">
                                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}" alt="">
                                </span>
                            </label>
                            <textarea rows="4" type="text" name="meta_description"
                                        class="form-control">{{ $product?->seoInfo?->description ?? $product->meta_description ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-center">
                            <div class="form-group w-100">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <label class="title-color" for="meta_Image">
                                            {{ translate('meta_Image') }}
                                        </label>
                                        <span
                                            class="badge badge-soft-info">{{ THEME_RATIO[theme_root_path()]['Meta Thumbnail'] }}</span>
                                        <span class="input-label-secondary cursor-pointer" data-toggle="tooltip"
                                                title="{{ translate('add_Meta_Image_in') }} JPG, PNG or JPEG {{ translate('format_within') }} 2MB, {{ translate('which_will_be_shown_in_search_engine_results') }}.">
                                            <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }}"
                                                    alt="">
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <div class="custom_upload_input">
                                        <input type="file" name="meta_image"
                                                class="custom-upload-input-file meta-img action-upload-color-image"
                                                data-imgpreview="pre_meta_image_viewer"
                                                id="meta_image_input"
                                                accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*"
                                                data-target-section="#additional_Image_Section"
                                                data-allowed-types="image/jpeg,image/png,image/gif,image/bmp,image/tiff,image/webp"
                                                data-max-size="10"
                                                data-type-error="The Image type must be .jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff,.webp"
                                                data-size-error="Image size should not exceed 10MB."
                                                >

                                        <span class="delete_file_input btn btn-outline-danger btn-sm square-btn d--none">
                                            <i class="tio-delete"></i>
                                        </span>

                                        @if(request()->segment(3) === 'add')
                                            <div class="img_area_with_preview position-absolute z-index-2 d-flex align-items-center justify-content-center">
                                                <img id="pre_meta_image_viewer" class="h-auto bg-white onerror-add-class-d-none pre-meta-image-viewer" alt=""
                                                    src="{{ dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg-dummy') }}">
                                            </div>
                                        @else
                                            <div class="img_area_with_preview position-absolute z-index-2 d-flex">
                                                <img id="pre_meta_image_viewer" class="h-auto aspect-1 bg-white" alt=""
                                                    src="{{ getStorageImages(path: $product?->seoInfo?->image_full_url['path'] ? $product?->seoInfo?->image_full_url : $product->meta_image_full_url,type: 'backend-banner') }}">
                                            </div>
                                        @endif
                                        <div
                                            class="position-absolute h-100 top-0 w-100 d-flex align-content-center justify-content-center overflow-hidden">
                                            <div
                                                class="d-flex flex-column justify-content-center align-items-center">
                                                <img alt="" class="w-75"
                                                        src="{{ dynamicAsset(path: 'public/assets/back-end/img/icons/product-upload-icon.svg') }}">
                                                <h3 class="text-muted">{{ translate('Upload_Image') }}</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if(request()->segment(3) === 'add')
                    @include('admin-views.product.partials._seo-section')
                @else
                    @include('admin-views.product.partials._seo-update-section')
                @endif

            </div>
        </div>

        @if(request('product-gallery'))
        <input hidden name="existing_thumbnail" value="{{$product->thumbnail_full_url['key']}}">
        <input hidden name="existing_meta_image" value="{{$product?->seoInfo?->image_full_url['key'] ?? $product->meta_image_full_url['key']}}">
        @endif
    </div>
    <div class="row justify-content-end gap-3 mt-3 mx-1">
        <div class="item w-120px flex-grow-0">
            <select class="form-control h-30 py-0" name="status" id="status" value="0">
                <option value="1">{{ translate('save_and_publish') }}</option>
                <option value="0">{{ translate('save_as_draft') }}</option>
            </select>
        </div>
        <button type="button" class="btn btn--primary px-5 product-add-requirements-check" id="product-save" data-action="publish">{{ translate('save') }}</button>
    </div>
</div>
@push('script')
<script>
    $(document).ready(function() {
        // Pass PHP variable to JavaScript
        const productUnitPrice = parseFloat("{{ $product['unit_price'] ?? 0 }}");

        // Core configuration object
        const config = {
            routes: {
                deliveryProfileList: '{{ route("vendor.business-settings.shipping-method.list-delivery-profile") }}',
                shipmentRates: '{{ route("vendor.shippo-api.shipment-rates") }}',
                updateProductProfile: '{{ route("vendor.products.update-product-delivery-profile", $product->id ?? 0) }}',
                deliverySettings: '{{ route("vendor.business-settings.shipping-method.index") }}'
            },
            product: {
                id: '{{ isset($product) ? $product->id : "" }}',
                profileId: '{{ isset($product) && isset($product->deliveryProfile) ? $product->deliveryProfile->id : "0" }}',
                domesticDelivery: Boolean('{{ isset($product) && isset($product->deliveryProfile) ? $product->deliveryProfile->free_domestic_delivery : "" }}'),
            },
            deliveryProfileServices: '{{ isset($product) && isset($product->deliveryProfile) ? json_encode($product->deliveryProfile->formatDeliveryServiceIds) : "" }}',
            shop: {
                name: '{{ $shop?->name }}',
                address: '{{ $shop?->address }}',
                dispatchAddress: JSON.parse('{{ $shop?->dispatchDetail->address ?? "[]" }}'.replace(/&quot;/g, '"')),
            },
            translations: {
                activeListings: '{{ translate("active_listings") }}',
                loading: '{{ translate("Loading...") }}',
                calculating: '{{ translate("Calculating shipping rates...") }}',
                failedFetch: '{{ translate("Failed to fetch shipping rates") }}',
                noShippingRates: '{{ translate("no_shipping_rates_available") }}',
                failedProfiles: '{{ translate("Failed to load delivery profiles") }}',
                changeProfile: '{{ translate("Change delivery profile?") }}',
                changeConfirm: '{{ translate("Are you sure you want to change the delivery profile to") }}',
                yesChange: '{{ translate("Yes, change it!") }}',
                cancel: '{{ translate("Cancel") }}',
                updateSuccess: '{{ translate("Delivery profile updated successfully") }}',
                updateFailed: '{{ translate("Failed to update delivery profile") }}',
                profileSelected: '{{ translate("Delivery profile selected") }}',
                incompatible: `{{ translate("This profile doesn't support international shipping for your item's weight. Please add a supporting mail service or select another profile.") }}`,
                invalidPrice: '{{ translate("Please enter a valid product price greater than zero") }}'
            },
            variables: {
                isChangingDimensions: false,
                dimensionChangeTimeout: null,
                metaFieldsEdited: false
            },
            selectors: {
                dimensionFields: "#weight, #length, #width, #height, [name='unit_price']",
                deliveryProfile: '#delivery_profile_id',
                profileInfo: '#delivery-profile-info',
                errorContainer: '#delivery-profile-error-message',
                previewSection: '#preview-postage',
                profilesList: '#deliveryProfilesList',
                buyerCity: '#buyer_city',
                buyerLocation: '#buyer_location',
                editProfileBtn: '#edit-delivery-profile',
                metaFields: 'input[name="meta_title"], textarea[name="meta_description"]',
                productName: '#en_name',
                advancedTab: '#advanced-tab',
            }
        };

        // Cache DOM elements
        const $elements = {
            profileId: $(config.selectors.deliveryProfile),
            profileInfo: $(config.selectors.profileInfo),
            errorContainer: $(config.selectors.errorContainer),
            previewSection: $(config.selectors.previewSection),
            profilesList: $(config.selectors.profilesList),
            buyerCity: $(config.selectors.buyerCity),
            advancedTab: $(config.selectors.advancedTab),
            productPrice: $('[name="unit_price"]'),
            previewCard: $('#postage-preview-card'),
            previewMessage: $('#postage-preview-message'),
            saveButton: $('#product-save'),
            dimensionFields: $(config.selectors.dimensionFields),
            tabPane: $('.nav-link'),
            productRemovePrice: $('.product-remove-price'),
            isRemovePrice: $('#remove_price'),
            product_type: $('#product_type'),
        };

        // Initialize components
        initializeApplication();

        /**
         * Initialize the application components
         */
        function initializeApplication() {
            initDeliveryProfiles();
            initMetaFieldHandlers();
            initEventListeners();
            if (config.product.id && $elements.advancedTab.hasClass('actve')) getShippingRates();
        }

        /**
         * Initialize all event listeners
         */
        function initEventListeners() {
            let previousValues = {};

            $(config.selectors.editProfileBtn).on('click', redirectToDeliveryProfileEdit);
            $elements.buyerCity.on('change', getShippingRates);

            $elements.dimensionFields.each(function() {
                const key = this.name || this.id;
                previousValues[key] = $(this).val();
            });

            $elements.dimensionFields.on("change input", function() {
                const key = this.name || this.id;
                const currentValue = $(this).val();
                const $this = $(this);

                clearTimeout(config.variables.dimensionChangeTimeout);
                config.variables.dimensionChangeTimeout = setTimeout(function() {
                    if (currentValue !== previousValues[key] && allDimensionsHaveValues()) {
                        getShippingRates();
                        previousValues[key] = currentValue;
                    }
                }, 500);
            });

            $elements.tabPane.on('click', function () {
                setTimeout(() => {
                    if ($(this).attr('href') === '#advanced') {
                        getShippingRates();
                    }
                }, 100);
            });

            $elements.product_type.on('change', function () {
                const currentPrice = productUnitPrice || '';
                const isWholesale = $(this).val() === 'wholesale';
                $elements.productRemovePrice
                    .toggleClass('d-none', !isWholesale)
                    .attr('required', isWholesale ? 'required' : false)
                    .val(isWholesale ? currentPrice : '');

                if (!isWholesale) {
                    $elements.productPrice.val(currentPrice);
                    $elements.isRemovePrice.prop('checked', false);
                }
            });
            
            $elements.isRemovePrice.on('change', function () {
                const isRemovePrice = $(this).val();
                const currenttPrice = productUnitPrice || 0;
                
                if (isRemovePrice && currenttPrice <= 0) {
                    $elements.productPrice.val(0.01);
                }
            });

                
        }

        /**
         * Check if all dimension fields have valid values
         */
        function allDimensionsHaveValues() {
            const profileId = $elements.profileId.val();

            if (profileId && profileId !== '0') {
                let valid = true;

                $elements.dimensionFields.each(function() {
                    const $field = $(this);

                    if ($field.val() === '' || parseFloat($field.val()) <= 0) {
                        return valid = false;
                    }
                    const fieldId = this.name || this.id;
                    // Remove any existing error styling
                    $field.css('border-color', '');
                    $(`.error-message-${fieldId}`).remove();

                    const value = $field.val();
                    const isValid = value && parseFloat(value) > 0;

                    if (!isValid) {
                        valid = false;
                        $field.css('border-color', '#dc3545');
                        const errorMsg = $(`<small class="text-danger error-message error-message-${fieldId}">This field is required and must be greater than zero.</small>`);
                        this.id ? $field.parent().parent().append(errorMsg) : $field.append(errorMsg);
                    }
                });
                return valid;
            }
        }

        /**
         * Initialize delivery profiles functionality
         */
        function initDeliveryProfiles() {
            $.ajax({
                url: config.routes.deliveryProfileList,
                type: 'GET',
                success: function(response) {
                    renderDeliveryProfiles(response.data, config.product.profileId);
                    setupDeliveryProfileSelection();
                },
                error: function() {
                    toastr.error(config.translations.failedProfiles);
                }
            });
        }

        /**
         * Fetch and display shipping rates
         */
        function getShippingRates() {
            const profileInfo = $elements.profileInfo.find('h4');
            const postageType = profileInfo.attr('data-postage');

            if (postageType === 'fixed') {
                deliveryProfileIncompatible();
                updatePostagePreviewFixed(profileInfo.attr('data-charge-type'), profileInfo.attr('data-postage-price'));
                return;
            }
            console.log(allDimensionsHaveValues());

            if (!allDimensionsHaveValues()) {
            // toastr.error(config.translations.invalidPrice);
                return;
            }

            // Parse buyer location data
            const buyerCity = $elements.buyerCity.val().split('|')
            const buyerCountry = $(config.selectors.buyerLocation).val()?.toLocaleUpperCase() || 'US';
            const shopAddress = config.shop.dispatchAddress;

            if (shopAddress.length === 0) {
                toastr.warning(
                    `{{ translate("In order to calculate shipping, you will need to add dispatch details.") }}
                    <a style="color: blue;" href='/vendor/business-settings/shipping-method/index'>{{ translate("Click here") }}</a>`,
                    null, // Optional title, set to null if unused
                    {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 10000,
                        extendedTimeOut: 5000,
                        positionClass: "toast-top-right"
                    }
                );

                return;
            }
            // Show loading indicator
            $elements.previewSection.html(`
                <div class="col-12 text-center py-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">${config.translations.loading}</span>
                    </div>
                    <p class="mt-2">${config.translations.calculating}</p>
                </div>
            `);

            // Request shipping rates
            $.ajax({
                url: config.routes.shipmentRates,
                type: 'GET',
                data: {
                    _token: '{{ csrf_token() }}',
                    toAddress: {
                        name: 'Customer',
                        street1: '',
                        city: buyerCity[0] || '',
                        state: buyerCity[1] || '',
                        zip: buyerCity[2] || '',
                        country: buyerCountry
                    },
                    fromAddress: {
                        name: config.shop.name,
                        street1: shopAddress.street|| '',
                        city: shopAddress.city || '',
                        state: shopAddress.state || '',
                        zip: shopAddress.zip || '',
                        country: shopAddress.country || 'US'
                    },
                    parcel: {
                        length: $('#length').val() || 0,
                        width: $('#width').val() || 0,
                        height: $('#height').val() || 0,
                        distance_unit: 'in',
                        weight: $('#weight').val() || 0,
                        mass_unit: 'lb'
                    },
                    selectedServices: config.deliveryProfileServices ?? []
                },
                success: handleShippingRateResponse,
                error: function(xhr) {
                    handleShippingRateError(xhr.responseJSON?.message || config.translations.failedFetch);
                }
            });
        }

        /**
         * Handle shipping rate API response
         */
        function handleShippingRateResponse(response) {
            console.log('Shipping rates response:', response.data);

            try {
                const data = typeof response === 'string' ? JSON.parse(response) : response;

                if (data.success) {
                    loadPreviewPostageCosts(data.data);
                } else {
                    handleShippingRateError(data.message || config.translations.failedFetch);
                }
            } catch (e) {
                handleShippingRateError(config.translations.failedFetch);
            }
        }

        /**
         * Handle shipping rate error
         */
        function handleShippingRateError(message) {
            toastr.error(message);
            $elements.previewSection.html(`
                <div class="col-12 text-center text-danger">
                    ${message}
                </div>
            `);
        }

        /**
         * Display postage costs in preview section
         */
        function loadPreviewPostageCosts(data) {
            const productPrice = parseFloat($elements.productPrice.val()) || 0;
            const allRates = data.rates || [];
            const isFreeDomesticDelivery = ['true', '1'].includes($elements.profileInfo.find('h4').attr('data-free-domestic'));

            let rates = [];

            // Filter rates for delivery profile services
            if (config.deliveryProfileServices && Array.isArray(config.deliveryProfileServices) && config.deliveryProfileServices.length > 0) {
                rates = allRates.filter(rate =>
                    rate.servicelevel &&
                    rate.servicelevel.token &&
                    config.deliveryProfileServices.includes(rate.servicelevel.token)
                );
            } else {
                rates = allRates;
            }

            if (rates && rates.length > 0) {
                deliveryProfileIncompatible(); // Clear any previous error messages

                // Find cheapest shipping rate
                const cheapestRate = rates.sort((a, b) => parseFloat(a.amount) - parseFloat(b.amount))[0];
                const shippingPrice = parseFloat(cheapestRate.amount) || 0;
                let totalPrice = 0;

                // Get provider info for tooltip
                const provider = cheapestRate.provider || 'Unknown';
                const serviceLevel = cheapestRate.servicelevel?.name || 'Standard';
                let $service = '';

                if (config.product.domesticDelivery || isFreeDomesticDelivery) {
                    totalPrice = productPrice.toFixed(2);
                    $service = `
                        <span class="text-muted postage-price font-weight-bold">
                            FREE
                        </span>`;
                } else {
                    totalPrice = (productPrice + shippingPrice).toFixed(2);
                    $service = `
                        <span class="text-muted postage-price font-weight-bold"
                                data-toggle="tooltip"
                                title="Using ${provider} ${serviceLevel}"
                                style="border-bottom: 1px dashed #6c757d;">
                            USD ${shippingPrice.toFixed(2)}
                        </span>`;
                }
                // Update preview section
                $elements.previewSection.html(`
                    <div class="col-6">
                        ${$service}
                    </div>
                    <div class="col-6 text-right">
                        <span class="text-muted total-price font-weight-bold">USD ${totalPrice}</span>
                    </div>
                `);

                // Initialize tooltip
                $elements.previewSection.find('[data-toggle="tooltip"]').tooltip();
            } else {
                handleNoRatesAvailable(allRates, data.messages || []);
            }
        }

        /**
         * Handle case when no shipping rates are available
         */
        function handleNoRatesAvailable(allRates, messages) {
            // Determine appropriate error message
            let errorMessage = '';

            if (allRates && allRates.length > 0 && config.deliveryProfileServices && config.deliveryProfileServices.length > 0) {
                errorMessage = `${'{{translate("Shipping rates are available but don\'t match your delivery profile\'s services.")}}'}
                    ${'{{ translate("Please update your delivery profile to include more shipping service options or select another profile.") }}'}`;
            } else if (messages && messages.length > 0) {
                errorMessage = messages.map(msg => {
                    if (msg.source === 'USPS') {
                        const parsedMessages = parseErrorMessages(msg.text);
                        return `<strong>${msg.source}:</strong> ${parsedMessages[0] || config.translations.noShippingRates}`;
                    }
                    return `<strong>${msg.source || 'System'}:</strong> ${msg.text || config.translations.noShippingRates}`;
                }).join('<br>');
            } else {
                errorMessage = config.translations.noShippingRates;
            }

            // Update UI with error message
            $elements.previewSection.html(`<div class="col-12 text-muted">${errorMessage}</div>`);
            deliveryProfileIncompatible(errorMessage);
        }

        /**
         * Parse error messages from API response
         */
        function parseErrorMessages(errorString) {
            return errorString
                .replace(/\['/g, '')
                .replace(/^["']\[|["']$/g, '')
                .split(/',\s*'/)
                .map(item => item.replace(/^['"]|['"]$/g, ''));
        }

        /**
         * Update UI for delivery profile compatibility
         */
        function deliveryProfileIncompatible(errorMessage = null) {
            const profileId = $elements.profileId.val();

            if (!profileId) {
                $elements.previewCard.hide();
                $elements.previewMessage.show();
                return;
            }

            $elements.previewCard.show();
            $elements.previewMessage.hide();

            if (!errorMessage) {
                $elements.saveButton.prop('disabled', false);
                $elements.errorContainer.empty();
                return;
            }

            $elements.saveButton.prop('disabled', true);
            $elements.errorContainer.html(`
                <div class="delivery-profile-error">
                    <i class="tio-warning-outlined"></i>
                    <span>${errorMessage}</span>
                </div>
            `);
        }

        /**
         * Redirect to delivery profile edit page
         */
        function redirectToDeliveryProfileEdit() {
            window.location.href = `${config.routes.deliverySettings}?edit_profile=${config.product.profileId}&product_id=${config.product.id}`;
        }

        /**
         * Render delivery profiles list
         */
        function renderDeliveryProfiles(profiles, selectedProfileId) {
            if (!profiles || !profiles.length) return;

            const profilesList = profiles.map(profile => {
                const isSelected = parseInt(profile.id) === parseInt(selectedProfileId);
                const badgeClass = profile.postage_price_type === 'fixed' ? 'bg-light text-muted' : 'bg-secondary text-light';
                const textColor = isSelected ? 'text-white' : 'text-muted';

                return `
                    <a href="#" data-list='${JSON.stringify(profile)}' class="list-group-item list-group-item-action ${isSelected ? 'active' : ''}"
                        data-profile-id="${profile.id}" data-profile-name="${profile.profile_name}"
                        data-postage="${profile.postage_price_type}"
                        data-postage-price="${profile.price_one_item}"
                        ${ profile.postage_price_type === 'calculated' ? `data-free-domestic="${Boolean(profile.free_domestic_delivery)}"` : ''}
                        data-charge-type="${profile.charge_type}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1 ${textColor}">${profile.profile_name}
                                    <span class="badge rounded-pill ${badgeClass}">
                                        ${profile.postage_price_type}
                                    </span>
                                </h5>
                                <p class="mb-1 small ${textColor}">${profile.formatted_processing_time}</p>
                            </div>
                            ${isSelected ? '<span class="badge badge-primary badge-pill">Selected</span>' : ''}
                        </div>
                    </a>
                `;
            }).join('');

            $elements.profilesList.html(profilesList);
        }

        /**
         * Set up delivery profile selection handlers
         */
        function setupDeliveryProfileSelection() {
            $elements.profilesList.on('click', '.list-group-item', function(e) {
                e.preventDefault();
                const $this = $(this);
                const profileId = $this.data('profile-id');
                const profileData = $this.data('list');
                const profileName = $this.data('profile-name');

                // Show loading state
                $this.append('<span class="spinner-border spinner-border-sm ml-2" role="status"></span>');

                Swal.fire({
                    title: config.translations.changeProfile,
                    text: `${config.translations.changeConfirm} "${profileName}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: config.translations.yesChange,
                    cancelButtonText: config.translations.cancel
                }).then((result) => {
                    if (result.value) {
                        updateDeliveryProfile($this, profileId, profileData);
                    } else {
                        $this.find('.spinner-border').remove();
                    }
                });
            });
        }

        /**
         * Update delivery profile for product
         */
        function updateDeliveryProfile($element, profileId, profileData) {
            if (config.product.id) {
                // For existing products, update via AJAX
                $.ajax({
                    url: config.routes.updateProductProfile,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: config.product.id,
                        delivery_profile_id: profileId
                    },
                    success: function() {
                        updateUIForProfileSelection($element, profileData);
                    },
                    error: function(xhr) {
                        $element.find('.spinner-border').remove();
                        toastr.error(xhr.responseJSON?.message || config.translations.updateFailed);
                    }
                });
            } else {
                updateUIForProfileSelection($element, profileData);
            }
        }

        /**
         * Update UI for selected delivery profile
         */
        function updateUIForProfileSelection($element, profileData) {
            // Update list UI
            $elements.profilesList.find('.list-group-item').removeClass('active');
            $elements.profilesList.find('.badge-primary').remove();
            $element.addClass('active').find('.spinner-border').remove();
            $element.find('.d-flex').append('<span class="badge badge-primary badge-pill">Selected</span>');

            // Update form and display
            $elements.profileId.val(profileData.id);
            $('#deliveryProfilesModal').modal('hide');
            toastr.success(config.translations.profileSelected);
            updateDeliveryProfileInfo(profileData);
            getShippingRates();
        }

        /**
         * Update shipping price preview
         */
        function updatePostagePreviewFixed(chargeType, shippingPrice) {
            // Parse prices and validate
            const unitPrice = parseFloat($elements.productPrice.val()) || 0;
            const shipPrice = chargeType == 'Fixed price' ? parseFloat(shippingPrice) || 0 : 0;

            if (unitPrice <= 0) {
                toastr.error(config.translations.invalidPrice);
                return;
            }

            // Calculate total and update display
            const formattedShipping = chargeType == 'Fixed price' ? `USD ${shipPrice.toFixed(2)}` : chargeType;
            const formattedTotal = (shipPrice + unitPrice).toFixed(2);

            $elements.previewSection.html(`
                <div class="col-6">
                    <span class="text-muted postage-price font-weight-bold">
                        ${formattedShipping}
                    </span>
                </div>
                <div class="col-6 text-right">
                    <span class="text-muted total-price font-weight-bold">USD ${formattedTotal}</span>
                </div>
            `);
        }

        /**
         * Update delivery profile information display
         */
        function updateDeliveryProfileInfo(profileData) {
            const badgeClass = profileData.postage_price_type === 'fixed' ? 'bg-light text-muted' : 'bg-primary text-light';

            $elements.profileInfo.html(`
                <h4 class="h5"
                    data-postage="${profileData.postage_price_type}"
                    data-postage-price="${profileData.price_one_item}"
                    ${ profileData.postage_price_type === 'calculated' ? `data-free-domestic="${profileData.free_domestic_delivery}"` : ''}
                    data-charge-type="${profileData.charge_type}">
                        ${profileData.profile_name}
                    <span class="badge rounded-pill ${badgeClass}">
                        ${profileData.postage_price_type}
                    </span>
                </h4>
                <p class="my-0 text-muted">${profileData.processing_time_min}-${profileData.processing_time_max} ${profileData.processing_unit} processing time, from ${profileData.origin_postal_code}</p>
                <p class="my-0 text-muted">${profileData.affects_listings} ${config.translations.activeListings}</p>
            `);
        }

        /**
         * Initialize meta field handlers for SEO optimization
         */
        function initMetaFieldHandlers() {
            // Mark fields as edited when user changes them
            $(config.selectors.metaFields).on('input', function() {
                config.variables.metaFieldsEdited = true;
            });

            // Auto-update meta fields when product details change
            $(config.selectors.productName).on('input change', updateMetaFields);
            $('.summernote').on('summernote.change', updateMetaFields);

            // Initial update
            setTimeout(updateMetaFields, 500);
        }

        /**
         * Update meta fields based on product content
         */
        function updateMetaFields() {
            if (config.variables.metaFieldsEdited) return;

            const productName = $(config.selectors.productName).val() || '';
            let productDescription = '';

            // Extract text content from rich text editor
            if ($('.summernote').length) {
                const editorContent = $('.summernote').first().summernote('code');
                const div = document.createElement('div');
                div.innerHTML = editorContent;
                productDescription = div.textContent || div.innerText || '';
                productDescription = productDescription.substring(0, 160);
            }

            // Update meta fields
            $('input[name="meta_title"]').val(productName);
            $('textarea[name="meta_description"]').val(productDescription);
        }
    });
</script>
@endpush
