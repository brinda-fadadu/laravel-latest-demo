@extends('layouts.front-end.app')

@section('title', translate('vendor_Apply'))

@push('css_or_js')
    <link href="{{ theme_asset(path: 'assets/back-end/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ theme_asset(path: 'assets/back-end/css/croppie.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/plugin/intl-tel-input/css/intlTelInput.css') }}">
    
    <x-seo-meta
        title="Producer Registration | {{ $web_config['company_name'] }}"
        description="{{ meta_description('vendor_registration') }}"
        image="{{ $web_config['web_logo']['path'] ?? '' }}"
        url="{{ route('vendor.auth.registration.index') }}"
        keywords="producer registration, farm registration, vendor signup, agricultural business, local producers, farm to table, direct sales, agricultural marketplace, farm business, producer application, {{ $web_config['company_name'] }}"
        author="{{ $web_config['company_name'] }}"
        site_name="{{ $web_config['company_name'] }}"
        type="website"
        locale="en_US"
    />
@endpush


@section('content')

    <form id="seller-registration" action="{{ route('vendor.auth.registration.index') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="py-5">
            <div class="first-el">
                <section>
                    <div class="container">
                        <div class="d-flex flex-column gap-2 align-items-center text-center">
                            <h2 class="section-title-style-2 mb-2 text-capitalize">{{  translate('producer_registration') }}</h2>
                            <p class="mb-4 section-sub-title-style-2">{{  translate('looking_to_connect_directly_with_buyers_who_value_fresh') }}</p>
                        </div>
                        <div class="align-items-center text-center">

                            <div class="justify-content-center">
                                <div class="row justify-content-center mb-5">
                                    <div class="col-lg-8 col-md-8">
                                        <div class="embed-responsive embed-responsive-16by9">
                                            <iframe class="embed-responsive-item"
                                                src="https://drive.google.com/file/d/1t3R1w0ZFjLfrOch_d1ucb9A4ZDdoca-6/preview"
                                                            title="Producer Registration Guide"
                                                            frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen>
                                            </iframe>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center registration-form-container border-radius-25 p-xs-1">
                            <div class="col-lg-6 col-md-6 pt-xs-2" >
                                <div class="text-center mx-2 border-radius-25 bg-white registration-form-panel mb-4 p-xs-3 start" id="registration-form-panel">
                                    <h6 class="font-size-20">
                                        {{ translate('are_you_a_producer_with_a_farm_ranch_or_specialty_product') }}
                                    </h6>
                                    <p class="font-size-20">
                                        {{ translate('farm_to_you_is_here_for_you') }}
                                    </p>
                                    <p class="font-size-20 account-login-text">
                                        <a href="{{route('vendor.auth.login')}}" class="text-decoration-none account-login-text" >{{ translate('have_an_account') }} {{ translate('login') }}</a>
                                    </p>

                                    <div class="form row justify-content-center" >
                                        <div class="text-start col-lg-10 col-md-10" >
                                            <div class="col-sm-12">
                                                <div class="mb-4">
                                                    <label for="email">
                                                        {{ translate('email') }}
                                                        <span class="text-danger">*</span>
                                                        <span class="text-danger fs-12 mail-error"></span>
                                                    </label>
                                                    <input class="form-control" type="email" id="email" name="email"
                                                        placeholder="{{ translate('Ex: example@gmail.com') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="mb-4">
                                                    <label for="tel">
                                                        {{ translate('phone') }}
                                                        <span class="text-danger">*</span>
                                                        <span class="text-danger fs-12 phone-error"></span>
                                                    </label>
                                                    <div>
                                                        <input class="form-control form-control-user phone-input-with-country-picker"
                                                            type="tel"
                                                               placeholder="{{ translate('enter_phone_number') }}"
                                                               required>
                                                        <input type="hidden" class="country-picker-phone-number w-50"
                                                            name="phone" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="mb-4">
                                                    <label for="password">
                                                        {{ translate('password') }}
                                                    </label>
                                                    <div class="password-toggle rtl">
                                                        <input class="form-control text-align-direction" name="password"
                                                            type="password" id="password"
                                                            placeholder="{{ translate('minimum_8_characters_long') }}"
                                                            required pattern="^[A-Za-z0-9].{7,}$"
                                                            title="Must be at least 8 characters and start with a letter or number">
                                                        <label class="password-toggle-btn">
                                                            <input class="custom-control-input" type="checkbox">
                                                            <i class="tio-hidden password-toggle-indicator"></i>
                                                            <span class="sr-only">{{ translate('show_password') }} </span>
                                                        </label>
                                                    </div>
                                                    <span class="text-danger fs-12 password-error d-block mt-1"></span>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="mb-4">
                                                    <label for="password" class="text-capitalize">
                                                        {{ translate('confirm_password') }}
                                                        <span class="text-danger fs-12 confirm-password-error"></span>
                                                    </label>
                                                    <div class="password-toggle rtl">
                                                        <input class="form-control text-align-direction"
                                                            name="confirm_password" type="password" id="confirm_password"
                                                            placeholder="{{ translate('confirm_password') }}" required
                                                            pattern="^[A-Za-z0-9].{7,}$"
                                                            title="Must be at least 8 characters and start with a letter or number">
                                                        <label class="password-toggle-btn">
                                                            <input class="custom-control-input " type="checkbox"><i
                                                                class="tio-hidden password-toggle-indicator"></i><span
                                                                class="sr-only">{{ translate('show_password') }} </span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex justify-content-end">
                                                    <button type="button"
                                                        class="btn btn--primary proceed-to-next-btn text-capitalize">{{ translate('lets_get_started') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-6 col-md-6 ">

                                @include('web-views.seller-view.auth.partial.why-with-us')
                                @include('web-views.seller-view.auth.partial.three_easy_steps')

                            </div>

                        </div>
                    </div>
                </section>

                @include('web-views.seller-view.auth.partial.faq')

                {{-- @include('web-views.seller-view.auth.partial.why-with-us')
                @include('web-views.seller-view.auth.partial.business-process')
                @include('web-views.seller-view.auth.partial.download-app')
                @include('web-views.seller-view.auth.partial.faq') --}}
            </div>
            @include('web-views.seller-view.auth.partial.vendor-information-form')
        </div>
    </form>


    <div class="modal fade registration-success-modal" tabindex="-1" aria-labelledby="toggle-modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0 d-flex justify-content-end">
                    <button type="button" class="btn-close border-0" data-dismiss="modal" aria-label="Close"><i
                            class="tio-clear"></i></button>
                </div>
                <div class="modal-body px-4 px-sm-5 pt-0">
                    <div class="d-flex flex-column align-items-center text-center gap-2 mb-2">
                        <img src="{{ theme_asset(path: 'assets/front-end/img/congratulations.png') }}" width="70"
                            class="mb-3 mb-20" alt="">
                        <h5 class="modal-title">{{ translate('congratulations_your_producer_account_is_all_set') }}</h5>
                        <div class="text-center">
                            {{ translate('start_managing_your_store') . ', ' . translate('adding_products') . ', ' . translate(' and_reaching_your_customers_today') }}.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <span id="verify-identity-route" data-action="{{ route('vendor.auth.registration.verify-identity') }}"></span>
    <span id="get-confirm-and-cancel-button-text" data-sure ="{{ translate('are_you_sure') . '?' }}"
          data-message="{{ translate('want_to_apply_as_a_vendor') . '?' }}"
          data-confirm="{{ translate('yes') }}" data-cancel="{{ translate('no') }}"></span>
    <span id="proceed-to-next-validation-message"
          data-max-character="{{ translate('at_least_8_characters') . '.' }}"
        data-uppercase-character="{{ translate('at_least_one_uppercase_letter_') . '(A...Z)' . '.' }}"
        data-lowercase-character="{{ translate('at_least_one_lowercase_letter_') . '(a...z)' . '.' }}"
        data-number="{{ translate('at_least_one_number') . '(0...9)' . '.' }}"
        data-symbol="{{ translate('at_least_one_symbol') . '(!...%)' . '.' }}"
        data-first-character="{{ translate('password_must_start_with_letter_or_number') . '.' }}"
        data-minimum-character="{{ translate('minimum_8_characters_long') . '.' }}"
        data-mail-error="{{ translate('please_enter_your_email') . '.' }}"
        data-mail-taken-error="{{ translate('email_already_taken') . '.' }}"
        data-phone-taken-error="{{ translate('phone_already_taken') . '.' }}"
        data-password-min-8-char-error="{{ translate('minimum_8_characters_long') . '.' }}"
        data-phone-error="{{ translate('please_enter_your_phone_number') . '.' }}"
        data-phone-invalid-error="{{ translate('please_enter_valid_phone_number') . '.' }}"
        data-valid-mail="{{ translate('please_enter_a_valid_email_address') . '.' }}"
        data-enter-password="{{ translate('please_enter_your_password') . '.' }}"
        data-enter-confirm-password="{{ translate('please_enter_your_confirm_password') . '.' }}"
        data-password-not-match="{{ translate('passwords_do_not_match') . '.' }}">
    </span>
@endsection

@push('css_or_js')



    <style>
        .accordion .card-header button:focus {
            box-shadow: none;
        }

        .accordion .card-header button[aria-expanded="true"] i {
            transform: rotate(45deg);
        }

        .accordion .card-header button[aria-expanded="false"] i {
            transform: rotate(0deg);
        }

        .accordion .card-header:hover {
            background-color: #f8f9fa !important;
        }

    </style>

@endpush

@push('script')
<script>
</script>
@endpush

@push('script')


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle accordion icon rotation
            const accordionButtons = document.querySelectorAll('#faqAccordion button[data-toggle="collapse"]');

            accordionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';

                    // Toggle icon rotation
                    if (isExpanded) {
                        icon.style.transform = 'rotate(0deg)';
                    } else {
                        icon.style.transform = 'rotate(45deg)';
                    }
                });
            });
        });
    </script>
    @isset($web_config['recaptcha']['status'])
        @if ($web_config['recaptcha']['status'] == '1')
            <script type="text/javascript">
                "use strict";
                var onloadCallback = function() {
                    let reg_id = grecaptcha.render('recaptcha-element-vendor-register', {
                        'sitekey': '{{ $web_config['recaptcha']['site_key'] }}'
                    });
                    $('#recaptcha-element-vendor-register').attr('data-reg-id', reg_id);
                };
            </script>
            <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
        @endif
        <script>
            $('#vendor-apply-submit').on('click', function() {
                @if ($web_config['recaptcha']['status'] == '1')
                    var response = grecaptcha.getResponse($('#recaptcha-element-vendor-register').attr('data-reg-id'));
                    if (response.length === 0) {
                        toastr.error("{{ translate('please_check_the_recaptcha') }}");
                    } else {
                        submitRegistration();
                    }
                @else
                    if ($('#default-recaptcha-id-vendor-register').val() != '') {
                        submitRegistration();
                    } else {
                        toastr.error("{{ translate('please_check_the_recaptcha') }}");
                    }
                @endif
            });
        </script>
    @endisset
    <script src="{{ theme_asset(path: 'assets/front-end/plugin/intl-tel-input/js/intlTelInput.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/country-picker-init.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/country-dial-codes.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/vendor-registration.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{getWebConfig('map_api_key')}}&loading=async&libraries=places&callback=initMap"></script>
@endpush
