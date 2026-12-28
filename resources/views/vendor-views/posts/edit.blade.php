@extends('layouts.back-end.app-seller')
@section('title', translate('edit_posts'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                <img src="{{ dynamicAsset('public/assets/back-end/img/inhouse-product-list.png') }}" alt="">
                {{ translate('edit_posts') }}
            </h2>
        </div>

        @include('vendor-views.posts.partials._posts_form', [
            'post' => $post,
            'route' => route('vendor.posts.update', $post->id),
        ])

    </div>
    @include('web-views.modal')
@endsection
