@extends('layouts.front-end.app')

@section('title',  translate('register'))

@push('css_or_js')
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/plugin/intl-tel-input/css/intlTelInput.css') }}">

    <x-seo-meta
        title="Join Our Community | {{ $web_config['company_name'] }}"
        description="{{ meta_description('customer_signup') }}"
        image="{{ $web_config['web_logo']['path'] ?? '' }}"
        url="{{ route('customer.auth.sign-up') }}"
        keywords="join community, sign up, create account, fresh products, local producers, sustainable shopping, farm to table, community member, {{ $web_config['company_name'] }}"
        author="{{ $web_config['company_name'] }}"
        site_name="{{ $web_config['company_name'] }}"
        type="website"
        locale="en_US"
    />
@endpush

@section('content')
    <div class="container py-4 __inline-7 text-align-direction">

        <div class="d-flex flex-column gap-2 align-items-center text-center">
            @if(isset($shop) && $shop)
                <div class="mb-4 text-center" style="color: #000;">
                    <h3 class="mb-3" style="font-size: 24px; font-weight: 600;">You have been invited by vendor</h3>
                    @if(isset($vendorName) && $vendorName)
                        <h4 class="mb-2" style="font-size: 20px; font-weight: 500;">{{ $vendorName }}</h4>
                    @endif
                    @if(isset($shopName) && $shopName)
                        <h4 class="mb-2" style="font-size: 20px; font-weight: 500;">{{ $shopName }}</h4>
                    @endif
                </div>
            @endif

            <h2 class="section-title-style-2 mb-2 text-capitalize">Become a Member </h2>
            <p class="section-sub-title-style-2">Join the Farm To You community, it's completely free. <br>  <br>
                Love fresh, local, and sustainably grown food? Looking for farm-sourced products you can trust? Join Farm To You as a Community Member today.</p>

        </div>
        <div class="login-card">
            <div class="mx-auto __max-w-760">

                <form class="needs-validation_" id="customer-register-form" action="{{ route('customer.auth.sign-up')}}"
                    method="post">
                    @csrf
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('first_name')}}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <input class="form-control text-align-direction" value="{{ old('f_name')}}" type="text" name="f_name"
                                        placeholder="{{ translate('Ex') }}: {{ translate('Jhone') }}"
                                        required >
                                <div class="invalid-feedback">{{ translate('please_enter_your_first_name')}}!</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('last_name') }}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <input class="form-control text-align-direction" type="text" value="{{old('l_name') }}" name="l_name"
                                        placeholder="{{ translate('ex') }}: {{ translate('Doe') }}" required>
                                <div class="invalid-feedback">{{ translate('please_enter_your_last_name') }}!</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('email_address') }}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <input class="form-control text-align-direction" type="email" value="{{old('email') }}" name="email"
                                     placeholder="{{ translate('enter_email_address') }}" autocomplete="off"
                                    required>
                                <div class="invalid-feedback">{{ translate('please_enter_valid_email_address') }}!</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('phone_number') }}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <input class="form-control text-align-direction phone-input-with-country-picker"
                                       type="tel"  value="{{ old('phone') }}"
                                    placeholder="{{ translate('enter_phone_number') }}" required>

                                <input type="hidden" class="country-picker-phone-number w-50" name="phone" readonly>

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('password') }}
                                    <span class="input-required-icon">*</span>
                                    <small class="text-danger mx-1 password-error"></small>
                                </label>
                                <div class="password-toggle rtl">
                                    <input class="form-control text-align-direction" name="password" type="password"
                                        id="si-password" placeholder="{{ translate('minimum_8_characters_long') }}"
                                        required pattern="^[A-Za-z0-9].{7,}$"
                                        title="Must be at least 8 characters and start with a letter or number">
                                    <label class="password-toggle-btn">
                                        <input class="custom-control-input" type="checkbox"><i
                                            class="tio-hidden password-toggle-indicator"></i><span
                                            class="sr-only">{{ translate('show_password') }} </span>
                                    </label>
                                </div>
                            </div>

                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('confirm_password') }}
                                    <span class="input-required-icon">*</span>
                                </label>
                                <div class="password-toggle rtl">
                                    <input class="form-control text-align-direction" name="password_confirmation"
                                        type="password" id="si-confirm-password"
                                        placeholder="{{ translate('minimum_8_characters_long') }}" required
                                        pattern="^[A-Za-z0-9].{7,}$" title="Must match the password">
                                    <label class="password-toggle-btn">
                                        <input class="custom-control-input text-align-direction" type="checkbox">
                                        <i class="tio-hidden password-toggle-indicator"></i>
                                        <span class="sr-only">{{ translate('show_password') }}</span>
                                    </label>
                                </div>
                            </div>

                        </div>

                        @if ($web_config['ref_earning_status'])
                            <div class="col-sm-12">
                                <div class="form-group">
                                <label class="form-label font-semibold">{{ translate('refer_code') }} <small class="text-muted">({{ translate('optional') }})</small></label>
                                <input type="text" id="referral_code" class="form-control"
                                name="referral_code" placeholder="{{ translate('use_referral_code') }}">
                                </div>
                            </div>
                        @endif

                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label font-semibold">{{ translate('are_you_a_wholesale_buyer') }} </label>

                                <span class="d-flex align-items-center gap-3">
                                    <label class="custom-control custom-radio mb-0">
                                    <input type="radio" class="custom-control-input" name="is_wholesale_buyer" value="1" required>
                                        <span class="custom-control-label pl-2">{{ translate('yes') }}</span>
                                    </label>
                                    <label class="custom-control custom-radio mb-0">
                                    <input type="radio" class="custom-control-input" name="is_wholesale_buyer" value="0" required>
                                        <span class="custom-control-label pl-2">{{ translate('no') }}</span>
                                    </label>
                                </span>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('business_name')}}
                                    <span class="input-required-icon wholesale-required d-none">*</span>
                                </label>
                                <input class="form-control text-align-direction wholesale-field" type="text" name="business_name" data-wholesale-required>
                                <div class="invalid-feedback">{{ translate('please_enter_your_business_name')}}!</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('type_of_business')}}
                                    <span class="input-required-icon wholesale-required d-none">*</span>
                                </label>
                                <input class="form-control text-align-direction wholesale-field" type="text" name="type_of_business" data-wholesale-required>
                                <div class="invalid-feedback">{{ translate('please_enter_your_type_of_business')}}!</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold font-size-12">
                                    {{ translate('ein_employer_identification_number') }}
                                </label>
                                <input class="form-control text-align-direction" type="text" value="" name="ein"
                                        placeholder="{{ translate('ex') }}: {{ translate('12-3456789') }}">
                                <div class="invalid-feedback">{{ translate('please_enter_your_ein_employer_identification_number') }}!</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label font-semibold">
                                    {{ translate('resale_certificate') }}
                                </label>
                                <input class="form-control text-align-direction" type="text" name="resale_certificate">
                                <div class="invalid-feedback">{{ translate('please_enter_your_resale_certificate') }}!</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">

                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="rtl">
                                    <label class="custom-control custom-checkbox m-0 d-flex">
                                        <input type="checkbox" class="custom-control-input" name="remember" id="inputChecked">
                                        <span class="custom-control-label">
                                            <span>{{ translate('i_agree_to_Your') }}</span> <a class="font-size-sm text-primary text-force-underline" target="_blank" href="{{ route('terms') }}">{{ translate('terms_and_condition') }}</a>
                                        </span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                @php($recaptcha = getWebConfig(name: 'recaptcha'))
                                @if(isset($recaptcha) && $recaptcha['status'] == 1)
                                    <div id="recaptcha_element" class="w-100" data-type="image"></div>
                                @else
                                    <div class="row">
                                        <div class="col-6 pr-2">
                                        <input type="text" class="form-control border __h-40" name="default_recaptcha_value_customer_regi" value=""
                                                id="customer-register-recaptcha-input"
                                                placeholder="{{ translate('enter_captcha_value') }}" autocomplete="off">
                                        </div>
                                        <div class="col-6 input-icons mb-2 w-100 rounded bg-white">
                                            <a href="javascript:"
                                                class="d-flex align-items-center align-items-center get-regi-recaptcha-verify get-session-recaptcha-auto-fill"
                                                data-link="{{ URL('/customer/auth/code/captcha') }}"
                                                data-session="{{ 'default_recaptcha_id_customer_regi' }}"
                                           data-input="#customer-register-recaptcha-input"
                                        >
                                            <img alt="" src="{{ URL('/customer/auth/code/captcha/1?captcha_session_id=default_recaptcha_id_customer_regi') }}" class="input-field rounded __h-40" id="default_recaptcha_id">
                                                <i class="tio-refresh icon cursor-pointer p-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="web-direction">
                        <div class="mx-auto mt-4 __max-w-356">
                            <button class="w-100 btn btn--primary" id="sign-up" type="submit" disabled>
                                {{ translate('sign_up') }}
                            </button>
                        </div>
                        @if($web_config['social_login_text'])
                            <div class="text-center m-3 text-black-50">
                                <small>{{ translate('or_continue_with') }}</small>
                            </div>
                        @endif
                        <div class="d-flex justify-content-center my-3 gap-2">
                            @if(isset($web_config['customer_login_options']['social_login']) && $web_config['customer_login_options']['social_login'])
                                @foreach ($web_config['customer_social_login_options'] as $socialLoginServiceKey => $socialLoginService)
                                    @if ($socialLoginService && $socialLoginServiceKey != 'apple')
                                        <a class="d-block" href="{{ route('customer.auth.service-login', $socialLoginServiceKey) }}">
                                            <img src="{{theme_asset(path: 'assets/front-end/img/icons/'.$socialLoginServiceKey.'.png') }}" alt="{{ translate($socialLoginServiceKey) }}">
                                        </a>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="text-black-50 mt-3 text-center">
                            <small>
                                {{  translate('Already_have_account ') }}?
                                <a class="text-primary text-underline" href="{{ route('customer.auth.login') }}">
                                    {{ translate('sign_in') }}
                                </a>
                            </small>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@push('css_or_js')
    <style>
        .custom-control-label::after {
        left: -2rem!important;
        }
    </style>
@endpush

@push('script')
<!-- <script>
    document.addEventListener('DOMContentLoaded', function () {
            const toggleButtons = document.querySelectorAll('.password-toggle-btn input[type="checkbox"]');

            toggleButtons.forEach(toggleButton => {
            toggleButton.addEventListener('change', function () {
                const passwordInput = this.closest('.password-toggle').querySelector('input[type="password"], input[type="text"]');
                    if (passwordInput) {
                        passwordInput.type = this.checked ? 'text' : 'password';
                    }
                });
            });
        });
    });
</script> -->
@endpush


@push('script')
    <script>
        $(document).ready(function() {
            // Group the business fields for easy show/hide
        var $businessFields = $('.form-group:has([name="business_name"]), .form-group:has([name="ein"]), .form-group:has([name="resale_certificate"])').closest('.col-sm-6');

            function toggleBusinessFields() {
                var isWholesale = $('input[name="is_wholesale_buyer"]:checked').val();
                if (isWholesale === '1') {
                    $businessFields.show();
                } else {
                    $businessFields.hide();
                }
            }

            // Initial state
            toggleBusinessFields();

            // On radio change
            $('input[name="is_wholesale_buyer"]').on('change', function() {
                toggleBusinessFields();
            });
        });

        $(document).ready(function() {
            // Group the business fields for easy show/hide
        var $businessFields = $('.form-group:has([name="business_name"]), .form-group:has([name="type_of_business"])').closest('.col-sm-6');

            function toggleBusinessFields() {
                var isWholesale = $('input[name="is_wholesale_buyer"]:checked').val();
                if (isWholesale === '1') {
                    $businessFields.show();
                    $('.wholesale-field[data-wholesale-required]').prop('required', true);
                    $('.wholesale-required').removeClass('d-none');
                } else {
                    $businessFields.hide();
                    $('.wholesale-field[data-wholesale-required]').prop('required', false);
                    $('.wholesale-required').addClass('d-none');
                }
            }

            // Initial state
            toggleBusinessFields();

            // On radio change
            $('input[name="is_wholesale_buyer"]').on('change', function() {
                toggleBusinessFields();
            });
        });
    </script>

@endpush

@push('script')
    <!-- @if(isset($recaptcha) && $recaptcha['status'] == 1)
        <script type="text/javascript">
            "use strict";
            var onloadCallback = function () {
                grecaptcha.render('recaptcha_element', {
                    'sitekey': '{{ getWebConfig(name: 'recaptcha')['site_key'] }}'
                });
            };
        </script>
        <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
    @endif -->

    <script src="{{ theme_asset(path: 'assets/front-end/plugin/intl-tel-input/js/intlTelInput.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/country-picker-init.js') }}"></script>
@endpush

