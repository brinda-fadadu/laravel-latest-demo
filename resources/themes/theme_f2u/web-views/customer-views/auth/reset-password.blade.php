@extends('layouts.front-end.app')

@section('title', translate('Reset_Password'))

@section('content')
    <div class="container py-4 py-lg-5 my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <h2 class="h3 mb-4">{{ translate('reset_your_password')}}</h2>
                <p class="font-size-md">{{ translate('change_your_password_in_two_easy_steps.')}} {{ translate('this_helps_to_keep_your_new_password_secure.')}}</p>
                <ol class="list-unstyled font-size-md">
                    <li><span class="text-primary mr-2">{{ translate('1')}}.</span>{{ translate('new_Password.')}}</li>
                    <li><span class="text-primary mr-2">{{ translate('2')}}.</span>{{ translate('confirm_Password.')}}
                    </li>
                </ol>
                <div class="card py-2 mt-4">
                    <form class="card-body needs-validation" novalidate method="POST"
                          action="{{ request('customer.auth.password-recovery') }}">
                        @csrf
                        <div class="form-group d-none">
                            <input type="text" name="reset_token" value="{{ $token }}" required>
                        </div>

                        <div class="form-group">
                            <label for="si-password">{{ translate('new_password')}}</label>
                            <div class="password-toggle">
                                <input class="form-control rtl password-check" name="password" type="password" id="si-password"
                                       required placeholder="{{ translate('enter_new_password') }}">
                                <label class="password-toggle-btn">
                                    <input class="custom-control-input" type="checkbox"><i
                                        class="tio-hidden password-toggle-indicator"></i><span
                                        class="sr-only">{{ translate('show_password')}} </span>
                                </label>
                                <small class="text-danger d-none password-error"></small>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="si-confirm-password">{{ translate('confirm_password')}}</label>
                            <div class="password-toggle rtl">
                                <input class="form-control confirm-password-check" name="confirm_password" type="password" id="si-confirm-password"
                                       required placeholder="{{ translate('enter_confirm_password') }}">
                                <label class="password-toggle-btn">
                                    <input class="custom-control-input" type="checkbox"><i
                                        class="tio-hidden password-toggle-indicator"></i><span
                                        class="sr-only">{{ translate('show_password')}} </span>
                                </label>
                                <small class="text-danger d-none confirm-password-error"></small>
                            </div>
                        </div>

                        <button class="btn btn--primary" type="submit">{{ translate('reset_password') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script type="text/javascript">
        "use strict";
        $(document).ready(function() {
            // Password toggle functionality
            $('.password-toggle-btn input[type="checkbox"]').on('change', function() {
                const passwordInput = $(this).closest('.password-toggle').find('input[type="password"], input[type="text"]');
                const eyeIcon = $(this).siblings('.password-toggle-indicator');
                
                if ($(this).is(':checked')) {
                    passwordInput.attr('type', 'text');
                    eyeIcon.removeClass('tio-hidden').addClass('tio-invisible');
                } else {
                    passwordInput.attr('type', 'password');
                    eyeIcon.removeClass('tio-invisible').addClass('tio-hidden');
                }
            });
            
            function validatePassword() {
                let password = $('#si-password').val();
                let passwordError = $('.password-error');
                let passwordInput = $('#si-password');
                
                // Clear previous errors
                passwordError.empty().addClass('d-none');
                passwordInput.removeClass('is-invalid');
                
                if (password.length === 0) {
                    // Empty password - show "Please provide valid password"
                    passwordError.text('{{ translate('please_provide_valid_password.') }}').removeClass('d-none');
                    passwordInput.addClass('is-invalid');
                    return false;
                }
                
                // Check conditions in order of priority
                if (password.length < 8) {
                    // Less than 8 characters
                    passwordError.text('{{ translate('password_must_be_at_least_8_characters') }}').removeClass('d-none');
                    passwordInput.addClass('is-invalid');
                    return false;
                } else if (!/^[A-Za-z0-9]/.test(password)) {
                    // Starts with special character
                    passwordError.text('{{ translate('password_must_start_with_letter_or_number') }}').removeClass('d-none');
                    passwordInput.addClass('is-invalid');
                    return false;
                } else if (!/[a-z]/.test(password)) {
                    passwordError.text('{{ translate('password_must_contain_at_least_one_lowercase_letter') }}').removeClass('d-none');
                    passwordInput.addClass('is-invalid');
                    return false;
                } else if (!/[A-Z]/.test(password)) {
                    passwordError.text('{{ translate('password_must_contain_at_least_one_uppercase_letter') }}').removeClass('d-none');
                    passwordInput.addClass('is-invalid');
                    return false;
                } else if (!/\d/.test(password)) {
                    passwordError.text('{{ translate('password_must_contain_at_least_one_number') }}').removeClass('d-none');
                    passwordInput.addClass('is-invalid');
                    return false;
                } else if (!/[@.#$!%*?&]/.test(password)) {
                    passwordError.text('{{ translate('password_must_contain_at_least_one_special_character') }}').removeClass('d-none');
                    passwordInput.addClass('is-invalid');
                    return false;
                } else if (/\s/.test(password)) {
                    passwordError.text('{{ translate('password_must_not_contain_spaces') }}').removeClass('d-none');
                    passwordInput.addClass('is-invalid');
                    return false;
                }
                
                return true;
            }
            
            function validateConfirmPassword() {
                let password = $('#si-password').val();
                let confirmPassword = $('#si-confirm-password').val();
                let confirmPasswordError = $('.confirm-password-error');
                let confirmPasswordInput = $('#si-confirm-password');
                
                // Clear previous errors
                confirmPasswordError.empty().addClass('d-none');
                confirmPasswordInput.removeClass('is-invalid');
                
                if (confirmPassword.length === 0) {
                    // Empty confirm password
                    confirmPasswordError.text('{{ translate('confirm_password_is_required') }}').removeClass('d-none');
                    confirmPasswordInput.addClass('is-invalid');
                    return false;
                } else if (password !== confirmPassword) {
                    // Passwords don't match
                    confirmPasswordError.text('{{ translate('The_password_and_confirm_password_must_be_match') }}').removeClass('d-none');
                    confirmPasswordInput.addClass('is-invalid');
                    return false;
                }
                
                return true;
            }
            
            // Validate password field
            $('.password-check').on('keyup keypress change blur', function() {
                validatePassword();
                // Also check confirm password when password changes
                if ($('#si-confirm-password').val().length > 0) {
                    validateConfirmPassword();
                }
            });
            
            // Validate confirm password field
            $('.confirm-password-check').on('keyup keypress change blur', function() {
                validateConfirmPassword();
            });
        });
    </script>
@endpush
