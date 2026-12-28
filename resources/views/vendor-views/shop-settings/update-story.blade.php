@extends('layouts.back-end.app-seller')

@section('title', translate('update_story'))
@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
@endpush
@section('content')

    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop-info.png') }}" alt="">
                {{ translate('shop_setting') }}
            </h2>
        </div>
        @include('vendor-views.shop-settings.shop-settings-inline-menu')

        <div class="row">

            <div class="col-md-12">
                <form id="shop-story-form" data-changed="false" action="{{ route('vendor.shop-settings.update-shop-story', [$shop->id]) }}" method="POST"
                    class="text-start" enctype="multipart/form-data">
                    @csrf


                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0 text-capitalize d-flex gap-2">
                                <i class="tio-briefcase"></i>
                                {{ translate('shop_story') }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 col-lg-12 d-none">
                                    <div class="form-group">
                                        <label for="title"
                                            class="title-color text-capitalize d-flex">{{ translate('shop_title') }} <span
                                                class="text-danger">*</span></label>

                                        <input type="text" name="title" value="{{ $shop->title ?? '' }}"
                                            class="form-control" id="title">

                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <label for="headline"
                                            class="title-color text-capitalize d-flex">{{ translate('shop_headline') }}
                                            <span class="text-danger">*</span></label>

                                        <input type="text" name="headline" value="{{ $shop->headline }}"
                                            class="form-control" id="headline" required>

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <label for="announcement"
                                            class="title-color text-capitalize d-flex">{{ translate('shop_announcement') }}<span
                                                class="text-danger">*</span> </label>
                                        <textarea class="form-control summernote" id="announcement" name="announcement">{{ $shop->announcement }}</textarea>
                                    </div>

                                </div>

                                <div class="col-sm-6 col-lg-6 d-none">
                                    <div class="form-group">
                                        <label for="description"
                                            class="title-color text-capitalize d-flex">{{ translate('shop_description') }}<span
                                                class="text-danger">*</span> </label>

                                        <textarea type="text" rows="4" name="description" id="description" class="form-control ">{{ $shop->description ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit"
                            class="btn btn--primary text-capitalize px-4">{{ translate('save_information') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.js') }}"></script>
    <script>
        'use strict';
        $(document).on('ready', function() {
            $('.summernote').summernote({
                'height': 150,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                ]
            });

            // Sync summernote content to textarea before form submission
            $('#shop-story-form').on('submit', function(e) {
                // Sync all summernote editors to their textareas
                $('.summernote').each(function() {
                    var content = $(this).summernote('code');
                    $(this).val(content);
                });
            });
        });
    </script>
@endpush


@push('script')
@endpush
@push('script')
<script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-navigation.js') }}"></script>
@endpush
