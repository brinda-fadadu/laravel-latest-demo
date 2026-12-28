@extends('layouts.back-end.app-seller')

@section('title', translate($type=='new-request'?'pending_products':($type=='approved'?'approved_products':'product_list')))

@section('content')
    <div class="content container-fluid">

        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/inhouse-product-list.png') }}" alt="">
                {{ translate($type=='new-request'?'pending_for_approval_products':($type=='approved'?'approved_products':'product_list')) }}
                <span class="badge badge-soft-dark radius-50 fz-14 ml-1">
                    {{ $products->total() }}
                </span>
            </h2>
        </div>

        @include('vendor-views.product.partials._index_filter', [
            'categories' => $categories,
            'subCategory' => $subCategory,
            'subSubCategory' => $subSubCategory,
            'request' => request(),
            'type' => $type,
            'component' => '',
            'product_type' => ''
        ]);

        @include('vendor-views.product.partials._index_table', [
            'products' => $products,
            'type' => $type,
        ]);

    </div>
    <span id="message-select-word" data-text="{{ translate('select') }}"></span>
@endsection
