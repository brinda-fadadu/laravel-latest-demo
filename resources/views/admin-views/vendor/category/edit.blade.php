@extends('layouts.back-end.app')

@section('title', translate('category'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <h2 class="h1 mb-0">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/brand-setup.png') }}" class="mb-1 mr-1" alt="">
                {{ translate('vendor_Category') }}
                {{ translate('update') }}
            </h2>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">

                    <div class="card-body text-start">
                        <form action="{{ route('admin.vendors.category.update', [$category['id']]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <ul class="nav nav-tabs w-fit-content mb-4">
                              @foreach($languages as $lang)
                                <li class="nav-item text-capitalize">
                                    <span
                                      class="nav-link form-system-language-tab cursor-pointer {{ $lang == $defaultLanguage? 'active':''}}"
                                      id="{{ $lang}}-link">
                                      {{ getLanguageName($lang).'('.strtoupper($lang).')'}}
                                    </span>
                                </li>
                              @endforeach
                            </ul>
                            <div class="row">
                              <div class="col-lg-6">
                                <div>
                                    @foreach($languages as $lang)
                                        <div
                                            class="form-group {{ $lang != $defaultLanguage ? 'd-none':''}} form-system-language-form"
                                            id="{{ $lang}}-form">
                                            <label class="title-color">{{ translate('category_Name') }}
                                                <span
                                                    class="text-danger">*</span> ({{strtoupper($lang) }})</label>
                                            <input type="text" name="name[]" class="form-control"
                                                value="{{ $lang==$defaultLanguage?$category['name']:($translate[$lang]['name']??'') }}"
                                                    placeholder="{{ translate('new_Category') }}" {{ $lang == $defaultLanguage? 'required':''}}>
                                        </div>
                                        <input type="hidden" name="lang[]" value="{{ $lang}}">
                                    @endforeach
                                </div>
                                <div class="form-group">
                                    <label class="title-color">{{ translate('primary_metric') }}<span
                                    class="text-danger">*</span></label>
                                    <input type="text" name="primary_metric" class="form-control"
                                         value="{{ $category['primary_metric'] ?? '' }}"
                                         placeholder="{{ translate('primary_metric') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="title-color">{{ translate('secondary_metric') }}<span
                                    class="text-danger">*</span></label>
                                    <input type="text" name="secondary_metric" class="form-control"
                                         value="{{ $category['secondary_metric'] ?? '' }}"
                                         placeholder="{{ translate('secondary_metric') }}" required>
                                </div>
                                
                                <!-- Category Icon Section -->
                                <div class="form-group">
                                    <label class="title-color">{{ translate('category_icon') }}</label>
                                    <div class="custom-file">
                                        <input type="file" name="icon" id="customFileUpload" class="custom-file-input"
                                            accept=".jpg, .png, .jpeg, .gif, .bmp, .webp, .svg"
                                            onchange="document.getElementById('icon-preview').src = window.URL.createObjectURL(this.files[0])">
                                        <label class="custom-file-label" for="customFileUpload">{{ translate('choose_file') }}</label>
                                    </div>
                                    <div class="mt-2">
                                        <div class="d-flex align-items-center">
                                          @if($category['icon'] != 'def.png')
                                            <div class="icon-preview-box border rounded p-2 mr-3">
                                                <img id="icon-preview" src="{{ getStorageImages(path: $category->icon_full_url, type: 'shop-category') }}"
                                                    alt="{{ translate('shop_categoy_icon') }}"
                                                    class="img-fluid" style="max-height: 50px; max-width: 100px;">
                                            </div>
                                          @endif
                                        </div>
                                        <p class="text-muted mt-1">
                                            {{ translate('recommended_size') }}: 32x32 px
                                            <br>
                                            {{ translate('accepted_formats') }}: JPG, PNG, JPEG, GIF, SVG
                                        </p>
                                    </div>
                                </div>
                                <!-- End Category Icon Section -->
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group h-75">
                                    <label class="title-color">{{ translate('description') }}<span
                                    class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control h-100" rows="9"
                                          placeholder="{{ translate('category_description') }}" required>{{ $category['description'] ?? '' }}</textarea>
                                </div>
                              </div>
                            </div>
                            <div class="d-flex justify-content-end gap-3">
                              <button type="reset" id="reset" class="btn btn-secondary px-4">
                                {{ translate('reset') }}
                              </button>
                              <button type="submit" class="btn btn--primary px-4">
                                {{ translate('update') }}
                              </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/products-management.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Update custom file input label with selected filename
            $('#customFileUpload').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(fileName || "{{ translate('choose_file') }}");
            });
            
            // Reset preview on form reset
            $('#reset').click(function() {
                $('#icon-preview').attr('src', '{{ isset($category["icon"]) ? asset("storage/app/public/category/icons/" . $category["icon"]) : dynamicAsset(path: "public/assets/back-end/img/icons/placeholder-image.png") }}');
                $('.custom-file-label').html("{{ translate('choose_file') }}");
            });
        });
    </script>
@endpush