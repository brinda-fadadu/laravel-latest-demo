@extends('layouts.back-end.app-seller')

@section('title', translate('wholesale'))

@push('css_or_js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endpush

@section('content')

<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            {{ translate('sourcing_request') }}
        </h2>
    </div>

    @include('vendor-views.sourcing.sourcing-inline-menu')

    @include('vendor-views.product.partials._index_filter', [
        'categories' => $categories,
        'subCategory' => $subCategory,
        'subSubCategory' => $subSubCategory,
        'request' => request(),
        'type' => $type,
        'component' => 'sourcing',
        'product_type' => 'wholesale'
    ]);

    @include('vendor-views.product.partials._index_table', [
        'products' => $products,
        'type' => $type,
    ]);
</div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {

        });
    </script>
@endpush
