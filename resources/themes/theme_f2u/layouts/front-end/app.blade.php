<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">

<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <meta name="_token" content="{{ csrf_token() }}">
    <meta name="robots" content="index, follow">
    <meta property="og:site_name" content="{{ $web_config['company_name'] }}" />

    <meta name="google-site-verification" content="{{ getWebConfig('google_search_console_code') }}">
    <meta name="msvalidate.01" content="{{ getWebConfig('bing_webmaster_code') }}">
    <meta name="baidu-site-verification" content="{{ getWebConfig('baidu_webmaster_code') }}">
    <meta name="yandex-verification" content="{{ getWebConfig('yandex_webmaster_code') }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon/favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('images/favicon/site.webmanifest') }}">

    <link rel="stylesheet" media="screen"
          href="{{ theme_asset(path: 'assets/front-end/vendor/simplebar/dist/simplebar.min.css') }}">
    <link rel="stylesheet" media="screen"
          href="{{ theme_asset(path: 'assets/front-end/vendor/tiny-slider/dist/tiny-slider.css') }}">
    <link rel="stylesheet" media="screen"
          href="{{ theme_asset(path: 'assets/front-end/vendor/drift-zoom/dist/drift-basic.min.css') }}">
    <link rel="stylesheet" media="screen"
          href="{{ theme_asset(path: 'assets/front-end/vendor/lightgallery.js/dist/css/lightgallery.min.css') }}">
    <link rel="stylesheet" media="screen" href="{{ theme_asset(path: 'assets/front-end/css/theme.css') }}">
    <link rel="stylesheet" media="screen" href="{{ theme_asset(path: 'assets/front-end/css/slick.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/back-end/css/toastr.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/master.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/roboto-font.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'css/lightbox.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/back-end/vendor/icon-set/style.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/fonts/fa/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/fonts/fa/css/light.css') }}">
    @stack('css_or_js')

    @include(VIEW_FILE_NAMES['robots_meta_content_partials'])

    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/home.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/responsive1.css') }}" />

    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/style.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/own.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/custom-new.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/story.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/carousel.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/timeline.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/file-upload.css') }}" />
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/event/post.css') }}" />

    <style>
        :root {
            --base: {{ $web_config['primary_color'] }};
            --base-2: {{ $web_config['secondary_color'] }};
            --web-primary: {{ $web_config['primary_color'] }};
            --web-font-color: #171C1A;
            --web-sub-font-color: #616161;
            --web-stroke: #E9E9EA;
            --web-primary-10: {{ $web_config['primary_color'] }}10;
            --web-primary-20: {{ $web_config['primary_color'] }}20;
            --web-primary-40: {{ $web_config['primary_color'] }}40;
            --web-secondary: {{ $web_config['secondary_color'] }};
            --web-direction: {{ Session::get('direction') }};

            --text-align-direction: {{ Session::get('direction') === 'rtl' ? 'right' : 'left' }};
            --text-align-direction-alt: {{ Session::get('direction') === 'rtl' ? 'left' : 'right' }};
        }

        .dropdown-menu:not(.m-0) {
            margin-{{ Session::get('direction') === 'rtl' ? 'right' : 'left' }}: -8px !important;
        }

        @media (max-width: 767px) {
            .navbar-expand-md .dropdown-menu>.dropdown>.dropdown-toggle {
                padding-{{ Session::get('direction') === 'rtl' ? 'left' : 'right' }}: 1.95rem;
            }
        }

        body {
            background: #ffffff;
        }
    </style>

    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/css/custom.css') }}">

    {!! getSystemDynamicPartials(type: 'analytics_script') !!}
    @stack('styles')
    <x-flatpickr::style
        url="{{ theme_asset(path: 'assets/front-end/css/flatpickr.css') }}"
    />
</head>

<body class="toolbar-enabled">
    @include('layouts.front-end.partials._modals')

    @include('layouts.front-end.partials._quick-view-modal')
    @include('layouts.front-end.partials.modal._buy-now')

    @include('layouts.front-end.partials._header_mobile')
    @include('layouts.front-end.partials._alert-message')
    @include('layouts.front-end.partials._alert-notification')

    <span id="authentication-status" data-auth="{{ auth('customer')->check() ? 'true' : 'false' }}"></span>

    <div class="row">
        <div class="col-12 loading-parent">
            <div id="loading" class="d--none">
                <div class="text-center">
                    <img width="200" alt=""
                         src="{{ getStorageImages(path: getWebConfig(name: 'loader_gif'), type: 'source', source: theme_asset(path: 'assets/front-end/img/loader.gif')) }}">
                </div>
            </div>
        </div>
    </div>

    @yield('content')

    <span id="message-otp-sent-again" data-text="{{ translate('OTP_has_been_sent_again.') }}"></span>
    <span id="message-wait-for-new-code" data-text="{{ translate('please_wait_for_new_code.') }}"></span>
    <span id="message-please-check-recaptcha" data-text="{{ translate('please_check_the_recaptcha.') }}"></span>
    <span id="message-please-retype-password" data-text="{{ translate('please_ReType_Password') }}"></span>
    <span id="message-password-not-match" data-text="{{ translate('password_do_not_match') }}"></span>
    <span id="message-password-match" data-text="{{ translate('password_match') }}"></span>
    <span id="message-password-need-longest" data-text="{{ translate('password_Must_Be_6_Character') }}"></span>
    <span id="message-send-successfully" data-text="{{ translate('send_successfully') }}"></span>
    <span id="message-update-successfully" data-text="{{ translate('update_successfully') }}"></span>
    <span id="message-successfully-copied" data-text="{{ translate('successfully_copied') }}"></span>
    <span id="message-copied-failed" data-text="{{ translate('copied_failed') }}"></span>
    <span id="message-select-payment-method" data-text="{{ translate('please_select_a_payment_Methods') }}"></span>
    <span id="message-please-choose-all-options" data-text="{{ translate('please_choose_all_the_options') }}"></span>
    <span id="message-cannot-input-minus-value" data-text="{{ translate('cannot_input_minus_value') }}"></span>
    <span id="message-all-input-field-required" data-text="{{ translate('all_input_field_required') }}"></span>
    <span id="message-no-data-found" data-text="{{ translate('no_data_found') }}"></span>
    <span id="message-minimum-order-quantity-cannot-less-than"
          data-text="{{ translate('minimum_order_quantity_cannot_be_less_than_') }}"></span>
    <span id="message-item-has-been-removed-from-cart"
          data-text="{{ translate('item_has_been_removed_from_cart') }}"></span>
    <span id="message-sorry-stock-limit-exceeded" data-text="{{ translate('sorry_stock_limit_exceeded') }}"></span>
    <span id="message-sorry-the-minimum-order-quantity-not-match"
          data-text="{{ translate('sorry_the_minimum_order_quantity_does_not_match') }}"></span>
    <span id="message-cart" data-text="{{ translate('cart') }}"></span>

    <span id="route-messages-store" data-url="{{ route('messages') }}"></span>
    <span id="route-address-update" data-url="{{ route('address-update') }}"></span>
    <span id="route-coupon-apply" data-url="{{ route('coupon.apply') }}"></span>
    <span id="route-cart-add" data-url="{{ route('cart.add') }}"></span>
    <span id="route-cart-remove" data-url="{{ route('cart.remove') }}"></span>
    <span id="route-cart-variant-price" data-url="{{ route('cart.variant_price') }}"></span>
    <span id="route-cart-nav-cart" data-url="{{ route('cart.nav-cart') }}"></span>
    <span id="route-cart-order-again" data-url="{{ route('cart.order-again') }}"></span>
    <span id="route-cart-updateQuantity" data-url="{{ route('cart.updateQuantity') }}"></span>
    <span id="route-cart-updateQuantity-guest" data-url="{{ route('cart.updateQuantity.guest') }}"></span>
    <span id="route-pay-offline-method-list" data-url="{{ route('pay-offline-method-list') }}"></span>
    <span id="route-customer-auth-sign-up" data-url="{{ route('customer.auth.sign-up') }}"></span>
    <span id="route-searched-products" data-url="{{ url('/searched-products') }}"></span>
    <span id="route-currency-change" data-url="{{ route('currency.change') }}"></span>
    <span id="route-store-wishlist" data-url="{{ route('store-wishlist') }}"></span>
    <span id="route-delete-wishlist" data-url="{{ route('delete-wishlist') }}"></span>
    <span id="route-wishlists" data-url="{{ route('wishlists') }}"></span>
    <span id="route-quick-view" data-url="{{ route('quick-view') }}"></span>
    <span id="route-checkout-details" data-url="{{ route('checkout-details') }}"></span>
    <span id="route-checkout-payment" data-url="{{ route('checkout-payment') }}"></span>
    <span id="route-set-shipping-id" data-url="{{ route('customer.set-shipping-method') }}"></span>
    <span id="route-order-note" data-url="{{ route('order_note') }}"></span>
    <span id="route-product-restock-request" data-url="{{ route('cart.product-restock-request') }}"></span>
    <span id="route-get-session-recaptcha-code"
          data-route="{{ route('get-session-recaptcha-code') }}"
          data-mode="{{ env('APP_MODE') }}"></span>
    <span id="password-error-message" data-max-character="{{ translate('at_least_8_characters') . '.' }}"
          data-uppercase-character="{{ translate('at_least_one_uppercase_letter_') . '(A...Z)' . '.' }}"
          data-lowercase-character="{{ translate('at_least_one_uppercase_letter_') . '(a...z)' . '.' }}"
          data-number="{{ translate('at_least_one_number') . '(0...9)' . '.' }}"
          data-symbol="{{ translate('at_least_one_symbol') . '(!...%)' . '.' }}"></span>
    <span class="system-default-country-code" data-value="{{ getWebConfig(name: 'country_code') ?? 'us' }}"></span>
    <span id="system-session-direction" data-value="{{ session()->get('direction') ?? 'ltr' }}"></span>

    <span id="is-request-customer-auth-sign-up"
          data-value="{{ Request::is('customer/auth/sign-up*') ? 1 : 0 }}"></span>
    <span id="is-customer-auth-active" data-value="{{ auth('customer')->check() ? 1 : 0 }}"></span>

    <span id="storage-flash-deals" data-value="{{ $web_config['flash_deals']['start_date'] ?? '' }}"></span>

    <span id="shop-follow" data-url="{{ route('shop-follow') }}"></span>

    <span id="blog-comment-url" data-url="{{ route('blogs.add_comment') }}"></span>
    <span id="reject-quote-url" data-url="{{ route('sourcing.quotes.reject') }}"></span>
    <span id="vendor-reject-quote-url" data-url="{{ route('vendor.sourcing.quotes.reject') }}"></span>
    <span id="update-rfq-url" data-url="{{ route('sourcing.rfq.updateStatus') }}"></span>
    <span id="getUnseenMessageCountRoute" data-route="{{ route('unseen-message-count') }}"></span>
    <span id="getUnseenNotificationCountRoute" data-route="{{ route('unseen-notification-count') }}"></span>

    @include('layouts.front-end.partials._footer')
    @include('layouts.front-end.partials.modal._dynamic-modals')

    <div class="floating-btn-grp">
        <div class="__floating-btn">
            @php($whatsapp = getWebConfig(name: 'whatsapp'))
            @if (isset($whatsapp['status']) && $whatsapp['status'] == 1)
                <div class="wa-widget-send-button">
                    <a href="https://wa.me/{{ $whatsapp['phone'] }}?text=Hello%20there!" target="_blank">
                        <img src="{{ theme_asset(path: 'assets/front-end/img/whatsapp.svg') }}"
                             class="wa-messenger-svg-whatsapp wh-svg-icon"
                             alt="{{ translate('Chat_with_us_on_WhatsApp') }}">
                    </a>
                </div>
            @endif
        </div>
        <a class="btn-scroll-top btn--primary" href="#top" data-scroll>
            <i class="btn-scroll-top-icon czi-arrow-up"></i>
        </a>
    </div>

    <script src="{{ theme_asset(path: 'assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script
            src="{{ theme_asset(path: 'assets/front-end/vendor/bs-custom-file-input/dist/bs-custom-file-input.min.js') }}">
    </script>
    <script src="{{ theme_asset(path: 'assets/front-end/vendor/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/vendor/tiny-slider/dist/min/tiny-slider.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js') }}">
    </script>
    <script src="{{ theme_asset(path: 'js/lightbox.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/vendor/drift-zoom/dist/Drift.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/vendor/lightgallery.js/dist/js/lightgallery.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/vendor/lg-video.js/dist/lg-video.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/owl.carousel.min.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/back-end/js/toastr.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/theme.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/slick.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/sweet_alert.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/back-end/js/toastr.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/custom.js') }}"></script>

    {!! Toastr::message() !!}

    @include('layouts.front-end.partials._firebase-script')

    <script>
        "use strict";

        @if (Request::is('/') && \Illuminate\Support\Facades\Cookie::has('popup_banner') == false)
            $(document).ready(function() {
                $('#popup-modal').modal('show');
            });
            @php(\Illuminate\Support\Facades\Cookie::queue('popup_banner', 'off', 1))
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error('{{ $error }}', Error, {
                    CloseButton: true,
                    ProgressBar: true
                });
            @endforeach
        @endif

        const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
        const csrfToken = document.getElementById('Firebase_Configuration_Config').getAttribute('data-csrf-token');
        // Send timezone to Laravel via AJAX
        fetch('/set-timezone', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ timezone })
        });

        $(document).mouseup(function(e) {
            let container = $(".search-card");
            if (!container.is(e.target) && container.has(e.target).length === 0) {
                container.hide();
            }
        });

        function route_alert(route, message) {
            Swal.fire({
                title: '{{ translate('are_you_sure') }}?',
                text: message,
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: 'default',
                confirmButtonColor: '{{ $web_config['primary_color'] }}',
                cancelButtonText: '{{ translate('no') }}',
                confirmButtonText: '{{ translate('yes') }}',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    location.href = route;
                }
            })
        }

        @php($cookie = $web_config['cookie_setting'] ? json_decode($web_config['cookie_setting']['value'], true) : null)
        let cookie_content = `
        <div class="cookie-section">
            <div class="container">
                <div class="d-flex flex-wrap align-items-center justify-content-between column-gap-4 row-gap-3">
                    <div class="text-wrapper">
                        <h5 class="title">{{ translate('Your_Privacy_Matter') }}</h5>
                        <div>{{ $cookie ? $cookie['cookie_text'] : '' }}</div>
                    </div>
                    <div class="btn-wrapper">
                        <button class="btn bg-dark text-white cursor-pointer" id="cookie-reject">{{ translate('no_thanks') }}</button>
                        <button class="btn btn-success cookie-accept" id="cookie-accept">{{ translate('i_Accept') }}</button>
                    </div>
                </div>
            </div>
        </div>
    `;
        $(document).on('click', '#cookie-accept', function() {
            document.cookie = '6valley_cookie_consent=accepted; max-age=' + 60 * 60 * 24 * 30;
            $('#cookie-section').hide();
        });
        $(document).on('click', '#cookie-reject', function() {
            document.cookie = '6valley_cookie_consent=reject; max-age=' + 60 * 60 * 24;
            $('#cookie-section').hide();
        });

        $(document).ready(function() {
            if (document.cookie.indexOf("6valley_cookie_consent=accepted") !== -1) {
                $('#cookie-section').hide();
            } else {
                $('#cookie-section').html(cookie_content).show();
            }
        });
        $(document).ready(function() {
            $('.header-cart-checkout').on('click', function(e) {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('cart.checkout-shipping-calculation') }}",
                    dataType: 'json',
                    beforeSend: function() {
                        $('#loading').show();
                        $('.header-cart-checkout').html(
                            '<i class="tio-spinner tio-spin"></i> ' +
                            '{{ translate('processing') }}');
                        $('.header-cart-checkout').prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.success) {
                            window.location.href = '/shop-cart';
                        } else {
                            toastr.error(response.message, '{{ translate('error') }}', {
                                CloseButton: true,
                                ProgressBar: true
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseJSON.message);
                    },
                    complete: function() {
                        $('#loading').hide();
                        $('.header-cart-checkout').prop('disabled', false);
                    }
                });
            });

            $('.view-notification').on('click', function () {
                let notification = $(this).data('notif');
                let url = "/notification-mark-as-read/" + notification.id
                let _this = $(this);
                $.post(url, {
                    _token: '{{ csrf_token() }}',
                    id: notification.id
                }, function (data) {
                    if (data.success) {
                        let unseenCount = parseInt($('.unseenNotificationCount').text());
                        if (unseenCount > 0) {
                            unseenCount -= 1;
                            $('.unseenNotificationCount').text(unseenCount);
                        }
                        _this.find('.badge').remove();
                    }
                    if (notification.link) {
                        window.location.href = notification.link;
                    }
                });
            });
        });
    </script>
    @if (env('APP_MODE') == 'demo')
        <script>
            'use strict'

            function checkDemoResetTime() {
                let currentMinute = new Date().getMinutes();
                if (currentMinute > 55 && currentMinute <= 60) {
                    $('#demo-reset-warning').addClass('active');
                } else {
                    $('#demo-reset-warning').removeClass('active');
                }
            }
            checkDemoResetTime();
            setInterval(checkDemoResetTime, 60000);
        </script>
    @endif

    @stack('script')
    <x-flatpickr::script url="{{ theme_asset(path: 'assets/front-end/js/flatpickr.js') }}"/>
    <script src="{{ dynamicAsset(path: 'public/assets/front-end/js/common-script.js') }}"></script>

    @include('layouts.front-end.partials._intercom')
</body>

</html>
