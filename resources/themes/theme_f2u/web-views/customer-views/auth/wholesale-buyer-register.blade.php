@extends('layouts.front-end.app')

@section('title', translate('wholesale_buyer_Apply'))

@push('css_or_js')
    <link href="{{ theme_asset(path: 'assets/back-end/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ theme_asset(path: 'assets/back-end/css/croppie.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/plugin/intl-tel-input/css/intlTelInput.css') }}">
@endpush


@section('content')
    <div class="py-5">
        <div class="first-el">
            <section>
                <div class="container">
                    <div class="d-flex flex-column gap-2 align-items-center text-center">
                        <h2 class="section-title-style-2 mb-2 text-capitalize">{{ translate('become_a_wholesale_buyer') }}
                        </h2>
                        <p class="section-sub-title-style-2">{{ translate('are_you_a_wholesale_buyer') }} <br>
                            {{ translate('join_farm_to_you_and_get_access') }}</p>
                    </div>
                    <div class="row justify-content-center registration-form-container border-radius-25 p-xs-1">
                        <div class="col-lg-6 col-md-6 pt-xs-2">
                            <div class="text-center mx-2 border-radius-25 bg-white registration-form-panel mb-4 p-xs-3 start"
                                 id="registration-form-panel">
                                <h6 class="font-size-20">
                                    {{ translate('are_you_a_wholesale_buyer_looking_for_consistent') }}
                                </h6>
                                <p class="font-size-20">
                                    {{ translate('farm_to_you_is_here_for_you') }}
                                </p>
                                <p class="font-size-20 account-login-text">
                                    <a href="{{ route('vendor.auth.login') }}"
                                       class="text-decoration-none account-login-text">{{ translate('have_an_account') }}
                                        {{ translate('login') }}</a>
                                </p>
                                @include('web-views.customer-views.auth.partials.wholesale-buyer-register-form')
                            </div>

                        </div>
                        <div class="col-lg-6 col-md-6 ">
                            @include('web-views.customer-views.auth.partials.why-with-us')
                            @include('web-views.customer-views.auth.partials.three_easy_steps')
                        </div>
                    </div>

                    <div cl="mt-4">
                        <h4 class="section-title-style-4 text-center mt-4 mb-2 text-capitalize">
                            {{ translate('frequently_asked_questions') }}</h4>
                        <p class="text-center">Got questions about becoming a wholesale buyer? Explore our producer FAQ
                            section for answer to any queries you may have about joining our platform as a wholesale buyer.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>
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
          data-lowercase-character="{{ translate('at_least_one_uppercase_letter_') . '(a...z)' . '.' }}"
          data-number="{{ translate('at_least_one_number') . '(0...9)' . '.' }}"
          data-symbol="{{ translate('at_least_one_symbol') . '(!...%)' . '.' }}"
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
    <script></script>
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

    <script src="{{ theme_asset(path: 'assets/front-end/plugin/intl-tel-input/js/intlTelInput.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/country-picker-init.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/country-dial-codes.js') }}"></script>
    <script
            src="https://maps.googleapis.com/maps/api/js?key={{getWebConfig('map_api_key')}}&loading=async&libraries=places&callback=initMap">
    </script>
@endpush
