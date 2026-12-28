@extends('layouts.back-end.app-seller')
@section('title', translate('add_post'))
@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@section('content')
    <div class="content container-fluid">

        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/inhouse-product-list.png') }}" alt="">
                {{ translate('add_posts') }}
            </h2>
        </div>

        @include('vendor-views.posts.partials._posts_form', [
            'post' => null,
            'route' => route('vendor.posts.store'),
        ])
    </div>
@endsection
