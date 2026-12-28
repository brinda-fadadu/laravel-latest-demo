@php
    use Illuminate\Support\Facades\Session;
@endphp
@extends('layouts.back-end.app-seller')
@section('title', translate('shop_certificates'))
@section('content')

    @php($direction = Session::get('direction'))
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop-info.png') }}" alt="">
                {{ translate('shop_certificates') }}
            </h2>

        </div>
        @include('vendor-views.shop-settings.shop-settings-inline-menu')

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ translate('add_shop_certificate') }}</h5>
                    </div>
                    <div class="card-body">
                        <form data-changed="false" action="{{ route('vendor.shop-settings.shop-certificate-store') }}" method="post"
                            style="text-align: {{ $direction === 'rtl' ? 'right' : 'left' }};" id="shop-certificate"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <input type="hidden" id="id" name="id">
                                        <label for="name"
                                            class="title-color text-capitalize d-flex">{{ translate('name') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" placeholder="{{ translate('name') }}"
                                            class="form-control" id="name" required>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <label for="category"
                                            class="title-color text-capitalize d-flex">{{ translate('category') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="category" placeholder="{{ translate('category') }}"
                                            class="form-control" id="category" required>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <label for="description"
                                            class="title-color text-capitalize d-flex">{{ translate('description') }}
                                            <span class="text-danger">*</span></label>
                                        <textarea type="text" rows="4" placeholder="{{ translate('description') }}" name="description"
                                            class="form-control" id="description" required></textarea>

                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <label for="is_public"
                                            class="title-color">{{ translate('is_certificate_public') }}</label>
                                        <label class="switcher">
                                            <input type="checkbox" name="is_public" class="switcher_input" id="is_public"
                                                checked>
                                            <span class="switcher_control"></span>
                                        </label>

                                    </div>
                                </div>


                                <div class="col-md-6 ">
                                    <div class="form-group">
                                        <label for="date_completed"
                                            class="title-color font-weight-medium d-flex">{{ translate('date_completed') }}
                                            <span class="text-danger">*</span></label>
                                        <input id="date_completed" type="date" name="date_completed" required
                                            class="form-control"
                                            placeholder="{{ translate('date_completed') }}">
                                    </div>

                                </div>
                                <div class="col-md-6 ">
                                    <div class="form-group">
                                        <label for="date_of_expiry"
                                            class="title-color font-weight-medium d-flex">{{ translate('date_of_expiry') }}</label>
                                        <input id="date_of_expiry" type="date" name="date_of_expiry"
                                             class="form-control"
                                            placeholder="{{ translate('date_of_expiry') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class=" h-100">
                                        <div>
                                            <h5 class="mb-0 text-capitalize d-flex align-items-center gap-2">
                                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/footer-logo.png') }}"
                                                    alt="">
                                                {{ translate('icon') }}
                                            </h5>


                                        </div>
                                        <div class="mt-2 d-flex flex-column justify-content-around">
                                            <div class="d-flex justify-content-center">
                                                <img class="upload-img-view upload-img-icon" id="viewer-icon"
                                                    src="{{ getStorageImages(path: '', type: 'shop-certificate') }}"
                                                    alt="{{ translate('shop_certificate') }}" />
                                            </div>
                                            <div class="position-relative mt-4">
                                                <input type="file" name="icon" id="icon-upload"
                                                    class="custom-file-input image-input" data-image-id="viewer-icon"
                                                    accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">
                                                <label class="custom-file-label text-capitalize"
                                                    for="icon-upload">{{ translate('choose_file') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class=" h-100">
                                        <div>
                                            <h5 class="mb-0 text-capitalize d-flex align-items-center gap-2">
                                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/footer-logo.png') }}"
                                                    alt="">
                                                {{ translate('document_url') }}
                                            </h5>


                                        </div>
                                        <div class="mt-2 d-flex flex-column justify-content-around">
                                            <div class="d-flex justify-content-center">
                                                <img class="upload-img-view upload-img-document__url" id="viewer-document"
                                                    src="{{ getStorageImages(path: '', type: 'shop-certificate') }}"
                                                    alt="{{ translate('shop_certificate') }}" />
                                            </div>
                                            <div class="position-relative mt-4">
                                                <input type="file" name="document_url" id="document-upload"
                                                    class="custom-file-input image-input" data-image-id="viewer-document"
                                                    accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*">
                                                <label class="custom-file-label text-capitalize"
                                                    for="document-upload">{{ translate('choose_file') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-10 justify-content-end flex-wrap mt-2">
                                <button type="submit" id="actionBtn"
                                    class="btn btn--primary px-4">{{ translate('save') }}</button>
                                <a id="update" class="btn btn--primary px-4 d--none">{{ translate('update') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mt-3">
                <div class="card">
                    <div class="px-3 py-4">
                        <h5 class="mb-0 d-flex">{{ translate('shop_certificates') }}</h5>
                    </div>
                    <div class="pb-3">
                        <div class="table-responsive">
                            <table
                                class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100"
                                id="dataTable" style="text-align: {{ $direction === 'rtl' ? 'right' : 'left' }};">
                                <thead class="thead-light thead-50 text-capitalize">
                                    <tr>
                                        <th>{{ translate('sl') }}</th>
                                        <th>{{ translate('name') }}</th>
                                        <th>{{ translate('category') }}</th>
                                        <th>{{ translate('document') }}</th>
                                        <th>{{ translate('date_completed') }}</th>
                                        <th>{{ translate('date_expiry') }}</th>

                                        <th>{{ translate('action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <span id="get-update" data-text="{{translate('update')}}" data-action="{{route('vendor.shop-settings.shop-certificate-update')}}"></span>
    <span id="get-update-view" data-text="{{translate('edit')}}" data-action="{{route('vendor.shop-settings.shop-certificate-edit')}}"></span>
    <span id="get-fetch-route" data-action="{{ route('vendor.shop-settings.shop-certificate-fetch') }}"></span>
    <span id="get-delete" data-confirm="{{ translate('are_you_sure_delete_this_shop_certificate') . '?' }}"
        data-success="{{ translate('social_certificate_deleted_successfully') . '.' }}"
        data-action="{{ route('vendor.shop-settings.shop-certificate-delete') }}">
    </span>
    <span id="get-shop-certificate-data" data-success = "{{ translate('shop_certificate_inserted_Successfully') }}"
        data-info = "{{ translate('shop_certificate_updated_successfully') }}" data-save = "{{ translate('save') }}"
        data-action="{{ route('vendor.shop-settings.shop-certificate-store') }}"
        data-icon="{{ getStorageImages(path: "", type: "shop-certificate") }}">
    </span>
@endsection
@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-certificate.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-navigation.js') }}"></script>
@endpush
