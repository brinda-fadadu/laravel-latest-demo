@extends('layouts.back-end.app')

@section('title', translate('Blog Add'))
@push('css_or_js')
    <link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/intl-tel-input/css/intlTelInput.css') }}">
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/add-new-blog.png')}}" alt="">
                {{translate('add_new_blog')}}
            </h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('admin.blog.store') }}" method="post" enctype="multipart/form-data" class="text-start" id="form-blog">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-0 page-header-title text-capitalize d-flex align-items-center gap-2 border-bottom pb-3 mb-3">
                                <i class="tio-user"></i>
                                {{translate('general_information')}}
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title"
                                               class="title-color">{{translate('title')}}</label>
                                        <input type="text" name="title" class="form-control" id="title"
                                               placeholder="{{translate('ex'). ':'. translate('Blog about website')}}"
                                               value="{{old('title')}}" required minlength="50" maxlength="120">
                                    </div>
                                    <div class="form-group">
                                        <label for="slug" class="title-color">{{translate('slug')}}</label>
                                        <input type="text" name="slug" class="form-control" id="slug"
                                               placeholder="{{translate('ex'). ':'. translate('blog-about-website')}}"
                                               value="{{old('slug')}}" required readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="description" class="title-color">{{translate('description')}}</label>
                                        <textarea name="description" id="description" class="summernote form-control" rows="3" required>{{old('description')}}</textarea>
                                        <div class="invalid-feedback">
                                            Description must be at least 180 characters.
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="categories" class="title-color">{{translate('category')}}</label>
                                        <select name="categories[]" id="categories" class="form-control select-multiple" multiple required>
                                            <option value="" disabled>---{{ translate('select') }}---</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category['id']}}" {{ (old('categories') && in_array($category['id'],old('categories'))) ? 'selected' : ''}}>{{ $category['defaultName']}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="tags" class="title-color">{{translate('tag')}}</label>
                                        <select name="tags[]" id="tags" class="form-control tags-multiple" multiple required >
                                            @foreach($tags as $tag)
                                                <option value="{{ $tag['id']}}" {{ (old('tags') && in_array($tag['id'],old('tags'))) ? 'selected' : ''}}>{{ $tag['name']}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="author" class="title-color">{{translate('author')}}</label>
                                        <input type="text" name="author" class="form-control" id="author"
                                               placeholder="{{translate('ex'). ':'. translate('John_Doe')}}"
                                               value="{{old('author')}}" required>
                                    </div>
                                    <!-- <div class="form-group">
                                        <label for="image" class="title-color">{{translate('image')}}</label>
                                        <div class="mb-3">
                                            <input class="form-control form-control-user phone-input-with-country-picker"
                                                   type="file" id="image" name="image"
                                                   placeholder="{{ translate('enter_phone_number') }}" required>
                                            <div class="">
                                                <input type="text" class="country-picker-phone-number w-50" value="{{old('phone')}}" name="phone" hidden  readonly>
                                            </div>
                                        </div>
                                    </div> -->
                                    
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="text-center mb-3">
                                            <img class="upload-img-view" id="viewer"
                                                 src="{{ old('image') ? dynamicAsset(path: old('image')) : dynamicAsset(path: 'public/assets/back-end/img/400x400/img2.jpg') }}"
                                                 alt=""/>
                                        </div>
                                        <label for="customFileUpload" class="title-color">{{translate('blog_image')}}</label>
                                        <span class="text-info">( {{translate('ratio').' '.'1:1'}} )</span>
                                        <div class="form-group">
                                            <div class="custom-file text-left">
                                                <input type="file" name="image" id="custom-file-upload" class="custom-file-input image-input"
                                                       data-image-id="viewer"
                                                       accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*" required>
                                                <label class="custom-file-label" for="custom-file-upload">{{translate('choose_file')}}</label>
                                            </div>
                                        </div>
                                    </div>
                                     <!-- <div class="form-group">
                                        <label class="title-color" for="exampleFormControlInput1">{{translate('identity_image')}}</label>
                                        <div>
                                            <div class="row select-multiple-image"></div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-start gap-3">
                                <button type="submit" class="btn btn--primary px-4">{{translate('submit')}}</button>
                                <button type="reset" id="reset" class="btn btn-secondary px-4">{{translate('reset')}}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <span id="get-multiple-image-data"
          data-image="{{dynamicAsset(path: "public/assets/back-end/img/400x400/img2.jpg")}}"
          data-width="100%"
          data-group-class="col-6 col-lg-4"
          data-row-height="auto"
          data-max-count="5"
          data-field="identity_image[]">
</span>
@endsection

@push('script')
    <script src="{{dynamicAsset(path: 'public/assets/back-end/js/spartan-multi-image-picker.js')}}"></script>
    <script src="{{dynamicAsset(path: 'public/assets/back-end/js/select-multiple-image.js')}}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/intl-tel-input/js/intlTelInput.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/country-picker-init.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.js') }}"></script>

<script>
    document.getElementById('title').addEventListener('input', function () {
        let title = this.value;
        let slug = title.toLowerCase().trim()
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    document.getElementById('slug').value = slug;
});

$(document).ready(function () {
    $('.select-multiple').select2();

    $('.tags-multiple').select2({
        placeholder: 'Select Tags',
        tags: true,
        tokenSeparators: [',']
    })

    $('.summernote').summernote({
        'height': 150,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['insert', ['link']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
        ]
    });

    $('#description').on('summernote.change', function(we, contents) {
        let text = $('<div>').html(contents).text().trim();
        if (text.length < 180) {
            $(this).closest('.form-group').find('.note-editor').addClass('is-invalid');
        } else {
            $(this).closest('.form-group').find('.note-editor').removeClass('is-invalid');
        }
    });

    $('#form-blog').on('submit', function(e) {
        let text = $('<div>').html($('#description').summernote('code')).text().trim();
        if (text.length < 180) {
            e.preventDefault();
            $('#description').next('.note-editor').addClass('is-invalid');
        }
    });

});
</script>

    @endpush
