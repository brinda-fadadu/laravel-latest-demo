@extends('layouts.back-end.app-seller')

@section('title', translate('update_custom_information_block'))
@push('script')
    @foreach ($editorConfig->getStyles() as $style)
        <link rel="stylesheet" href="{{ $style }}">
    @endforeach
    <script>
        window.editorConfig = @json($editorConfig ?? []);
    </script>
    <script src="{{ asset('assets/front-end/js/editor-config.js') }}"></script>
    @endpush

@section('content')

    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop-info.png') }}" alt="">
                {{ $title }}
            </h2>
        </div>
        
        @if ($canEdit) 
       
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('vendor.shop-pages.shop-pages-update', $page->id) }}" method="post"  id="shop-page-add">
                            @csrf
                            <div class="form-group">
                                <div class="row items-align-center">
                                    <div class="col-md-6 mt-2">
                                        <input type="hidden" id="id" name="id">
                                        <label for="link" class="title-color">{{ translate('title')}}*</label>
                                        <input type="text" name="title" class="form-control" id="title"
                                        placeholder="{{ translate('enter_title') }}" required value="{{ old('title', $page->title) }}">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <div class="d-flex gap-10 justify-content-end flex-wrap">
                                            <button type="submit" id="actionBtn" class="btn btn--primary px-4">{{ translate('update_title')}}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @endif

        <div class="row">
            <div id="{{ str_replace('#', '', $editorConfig->container ?? 'editor') }}"></div>

          
        </div>
    </div>
@endsection

@push('script')
    @foreach ($editorConfig->getScripts() as $script)
        <script src="{{ $script }}"></script>
    @endforeach
@endpush

