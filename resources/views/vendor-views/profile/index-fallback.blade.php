@extends('layouts.back-end.app-seller')

@section('title', translate('bank_Info_View'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop-info.png') }}" alt="">
                {{ translate('Business_Settings') }}
            </h2>
        </div>

        @include('vendor-views.business-settings.business-settings-inline-menu')

        <div class="mt-4 rounded-lg bg-white p-5 shadow-sm">
  
            <div class="section-body mt-3">
                <div class="alert alert-danger" role="alert">
                    {{ translate($message) }}
                </div>   
            </div>   
  
        </div>
    </div>
@endsection