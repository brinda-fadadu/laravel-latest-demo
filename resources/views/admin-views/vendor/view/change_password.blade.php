@php
    use Illuminate\Support\Facades\Session;
@endphp
@extends('layouts.back-end.app')

@section('title', $seller?->shop->name ?? translate("shop_name_not_found"))

@section('content')
    @php($direction =Session::get('direction'))
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/add-new-seller.png')}}" alt="">
                {{translate('vendor_details')}}
            </h2>
        </div>
        <div class="flex-between d-sm-flex row align-items-center justify-content-between mb-2 mx-1">
            <div>
                @if ($seller->status=="pending")
                    <div class="mt-4 pr-2">
                        <div class="flex-start">
                            <div class="mx-1"><h4><i class="tio-shop-outlined"></i></h4></div>
                            <div><h4>{{translate('vendor_request_for_open_a_shop')}}.</h4></div>
                        </div>
                        <div class="text-center">
                            <form class="d-inline-block" action="{{route('admin.vendors.updateStatus')}}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{$seller->id}}">
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn--primary btn-sm">{{translate('approve')}}</button>
                            </form>
                            <form class="d-inline-block" action="{{route('admin.vendors.updateStatus')}}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{$seller->id}}">
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-danger btn-sm">{{translate('reject')}}</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="page-header">
            <div class="flex-between mx-1 row">
                <div>
                    <h1 class="page-header-title">{{ $seller?->shop->name ?? translate("shop_Name")." : ".translate("update_Please") }}</h1>
                </div>
            </div>
            @include('admin-views.vendor.view.tab', ['seller' => $seller,  'tab' => 'change_password'])
        </div>
        <div class="row g-3">
            <div class="col-md-12">
                
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 text-capitalize"> {{translate('change_password').' '.':'}} </h5>
                            <label class="switcher" for="commission-status">
                            </label>
                        </div>
                        <div class="card-body">
                        <form id="change-password-form" action="{{route('admin.vendors.update-password',['id'=>$seller['id']] )}}" method="post" enctype="multipart/form-data">
                        @csrf @method('patch')
                            <div class="row">

                                <div class="col-md-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <label for="newPassword" class="input-label mb-0">
                                            {{translate('new_password')}}
                                            <span class="text-danger px-1">*</span>
                                        </label>

                                        <span class="input-label-secondary cursor-pointer" data-toggle="tooltip" data-placement="right" title="" data-original-title="{{translate('The_password_must_be_at_least_8_characters_long_and_contain_at_least_one_uppercase_letter').','.translate('_one_lowercase_letter').','.translate('_one_digit_').','.translate('_one_special_character').','.translate('_and_no_spaces').'.'}}">
                                            <img alt="" width="16" src={{dynamicAsset(path: 'public/assets/back-end/img/info-circle.svg') }} alt="" class="m-1">
                                        </span>
                                    </div>
                                    <div class="">
                                        <div class="input-group input-group-merge">
                                            <input type="password" class="js-toggle-password form-control password-check" id="newPassword"
                                                   autocomplete="off" name="password" required minlength="8" placeholder="{{ translate('enter_new_password') }}"
                                                   data-hs-toggle-password-options='{
                                                         "target": "#changePassTarget",
                                                        "defaultClass": "tio-hidden-outlined",
                                                        "showClass": "tio-visible-outlined",
                                                        "classChangeTarget": "#changePassIcon"
                                                }'>
                                            <div id="changePassTarget" class="input-group-append">
                                                <a class="input-group-text" href="javascript:">
                                                    <i id="changePassIcon" class="tio-visible-outlined"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <span class="text-danger pt-1 d-block password-error"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <label for="confirmNewPasswordLabel" class="input-label mb-1">
                                            {{translate('confirm_password')}}
                                            <span class="text-danger px-1">*</span>
                                        </label>
                                    </div>

                                    <div class="">
                                        <div class="mb-3">
                                            <div class="input-group input-group-merge">
                                                <input type="password" class="js-toggle-password form-control"
                                                       name="confirm_password" required id="confirmNewPasswordLabel"
                                                       placeholder="{{ translate('enter_confirm_password') }}"
                                                       autocomplete="off"
                                                       data-hs-toggle-password-options='{
                                                         "target": "#changeConfirmPassTarget",
                                                        "defaultClass": "tio-hidden-outlined",
                                                        "showClass": "tio-visible-outlined",
                                                        "classChangeTarget": "#changeConfirmPassIcon"
                                                }'>
                                                <div id="changeConfirmPassTarget" class="input-group-append">
                                                    <a class="input-group-text" href="javascript:">
                                                        <i id="changeConfirmPassIcon" class="tio-visible-outlined"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <span class="text-danger pt-1 d-block confirm-password-error"></span>

                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn--primary">{{translate('update')}}</button>
                            </div>
                        </form>
                        </div>
                    </div>
            </div>
        </div>
    </div>
@endsection
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('change-password-form');
    const password = document.getElementById('newPassword');
    const confirmPassword = document.getElementById('confirmNewPasswordLabel');
    const errorSpan = document.querySelector('.confirm-password-error');

    form.addEventListener('submit', function (e) {
        console.log('test');
      if (password.value !== confirmPassword.value) {
        
        errorSpan.textContent = 'Passwords do not match.';
        confirmPassword.classList.add('is-invalid');
        e.preventDefault();
      } else {
        errorSpan.textContent = '';
        confirmPassword.classList.remove('is-invalid');
      }
    });
  });
</script>

