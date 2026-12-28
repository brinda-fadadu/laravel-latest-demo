@extends('layouts.back-end.app-seller')

@section('title', translate('Update Your Quote'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ dynamicAsset('public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset('public/assets/select2/css/select2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ theme_asset('public/assets/front-end/css/file-upload.css') }}">
    <style>
        .custom_upload_input {
            width: 150px !important;
        }
        .upload_images_area .upload_img_box img {
            object-fit: cover;
        }
        .upload_images_area .upload_img_box,
        .upload_images_area img {
            width: 150px;
            height: 150px;
            margin-inline-end: 1rem !important;
        }
        .visibility-hidden {
            visibility: hidden;
        }
    </style>
@endpush

@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize">{{ translate('Update Your Quote') }}</h2>
    </div>

    <form class="post-form text-start" action="{{ route('vendor.sourcing.quote.update', ['quote' => request()->quote]) }}" method="POST" enctype="multipart/form-data" id="post-form">
        @csrf
        @method('PUT')

        <div class="card p-3">
            <div class="card-body">
                @include('vendor-views.partials._notifications')
                <div class="row justify-content-center">
                    <div class="col-sm-12 col-md-9">
                        <div class="form-group mb-4">
                            <label for="what_can_you_offer">{{ translate('What can you offer') }}</label>
                            <textarea name="what_can_you_offer" class="summernote" id="what_can_you_offer">{{ old('what_can_you_offer', $quote->what_can_you_offer) }}</textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label for="why_you">{{ translate('Why You') }}</label>
                            <textarea name="why_you" class="summernote" id="why_you">{{ old('why_you', $quote->why_you) }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-7">
                                <label for="price">{{ translate('price') }}</label>
                                <input type="text" class="form-control" name="price" id="price" value="{{ old('price', $quote->unit_price) }}">
                            </div>
                            <div class="col-md-5">
                                <label for="qty_type">{{ translate('Quantity Type') }}</label>
                                <select class="js-select2-custom form-control" name="qty_type" id="qty_type">
                                    @foreach(['pieces', 'bulk', 'box', 'set', 'pack'] as $type)
                                        <option value="{{ $type }}" {{ old('qty_type', $quote->qty_type) == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-7">
                                <label for="product" class="form-label">{{ translate('Product Name') }}</label>
                                <input type="hidden" id="currentProductId" value="{{ $quote->product_id }}">
                                <select class="form-control" name="product" id="product">
                                    <option selected disabled>Select product</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label for="amount">{{ translate('Amount') }}</label>
                                <input type="text" class="form-control" name="amount" id="amount" value="{{ old('amount', $quote->amount) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-7">
                                <label for="shipping_expense" class="mt-3">{{ translate('Shipping Expense') }}</label>

                                <select class="form-control" name="shipping_expense">
                                    <option value="included" {{ (old('shipping_expense', $quote->shipping_expense ?? '') == 'included') ? 'selected' : '' }}>Included</option>
                                    <option value="excluded" {{ (old('shipping_expense', $quote->shipping_expense ?? '') == 'excluded') ? 'selected' : '' }}>Excluded</option>
                                </select>
                            </div>

                            <div class="col-md-5">
                                <label>{{ translate('Upload Image') }}</label>
                                <div class="custom_upload_input position-relative">
                                    <input type="file" name="mobile_app_image" class="custom-upload-input-file" id="mobile_app_image" accept="image/*">
                                    <span class="delete_file_input btn btn-outline-danger btn-sm d--none" id="delete_file_input">
                                        <i class="tio-delete"></i>
                                    </span>
                                    <div class="img_area_with_preview position-absolute z-index-2">
                                        <img id="pre_img_viewer" class="h-auto aspect-1 bg-white {{ $quote->quote_image ? '' : 'd-none' }}" src="{{ $quote->quote_image ? dynamicAsset(path: 'storage/'.$quote->quote_image) : dynamicAsset('public/assets/back-end/img/icons/product-upload-icon.svg') }}" alt="">
                                    </div>
                                    <div class="position-absolute h-100 top-0 w-100 d-flex align-content-center justify-content-center">
                                        <div class="d-flex flex-column justify-content-center align-items-center">
                                            <img alt="" class="w-75" src="{{ dynamicAsset('public/assets/back-end/img/icons/product-upload-icon.svg') }}">
                                            <h3 class="text-muted">{{ translate('Upload_Image') }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-muted mt-2">{{ translate('image_format') }}: Jpg, png, jpeg, webp<br>{{ translate('image_size') }}: max 2 MB</p>
                            </div>
                        </div>

                        <div class="row justify-content-end gap-3 mt-3">
                            <a href="{{ route('vendor.sourcing.quote.index') }}" class="btn btn-secondary px-5">{{ translate('cancel') }}</a>
                            <button type="submit" class="btn btn--primary px-5">{{ translate('Update Now') }}</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('script')
<script src="{{ dynamicAsset('public/assets/select2/js/select2.min.js') }}"></script>
<script src="{{ dynamicAsset('public/assets/back-end/plugins/summernote/summernote.min.js') }}"></script>
<script>
    $(document).ready(function () {
        const currentProductId = $('#currentProductId').val();
        getProducts(currentProductId);

        $('.summernote').summernote({ height: 150 });
        $('.js-select2-custom').select2();

        $('#mobile_app_image').on('change', function () {
            const file = this.files[0];
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#pre_img_viewer').attr('src', e.target.result).removeClass('d-none');
                $('#delete_file_input').removeClass('d-none');
            };
            reader.readAsDataURL(file);
        });

        $('#delete_file_input').on('click', function () {
            $('#pre_img_viewer').attr('src', '').addClass('d-none');
            $('#mobile_app_image').val('');
            $(this).addClass('d-none');
        });
    });

    function cancel() {
        const form = $('#post-form');
        form.trigger('reset');
        $('#pre_img_viewer').attr('src', '').addClass('d-none');
        $('#delete_file_input').addClass('d-none');
        $('.summernote').summernote('code', '');
    }

    function getProducts(quoteProductId = null) {
        $.ajax({
            url: "{{ route('vendor.products.list-items', ['type' => 'all']) }}",
            type: "GET",
            success: function(response) {
                console.log("get products")
                console.log(response)

                const productSelect = $("#product");

                productSelect.empty().append('<option value="">Select Product</option>');

                $.each(response.products, function (key, product) {
                    const isSelected = quoteProductId == product.id ? 'selected' : '';
                    productSelect.append('<option value="' + product.id + '" ' + isSelected + '>' + product.name + '</option>');
                });
            },
            error: function() {
                alert('Failed to fetch products.');
            }
        });
    }

</script>
@endpush
