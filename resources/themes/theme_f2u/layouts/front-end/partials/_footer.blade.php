<div class="_inline-9 rtl mt-7">
    <div class="position-relative">
        <div class="position-absolute px-0 px-md-5 z-index-1 t-md--62 r-0 l-0 t--102">
            <div class="container">
                <div class="row rounded-lg align-items-center p-4 bg-light-green">
                    <div class="col-12 col-md-6">
                        <h2>{{ translate('newsletter') }}</h2>
                        <div class="font-weight-light pb-2 pb-md-0">
                            {{ translate('subscribe_to_our_new_channel_to_get_latest_updates') }}
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <form action="{{ route('subscription') }}" method="post">
                            @csrf
                            <div class="input-group">
                                <input type="email" class="form-control"
                                       name="subscription_email"
                                       placeholder="{{ translate('your_Email_Address') }}"
                                       aria-label="{{ translate('your_Email_Address') }}"
                                       aria-describedby="basic-addon2" required="required">
                                <div class="input-group-append">
                                    <button class="btn text-white bg-black border-black"
                                            type="submit">{{ translate('subscribe') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <footer class="font-small px-0 px-md-5 text-white bg-dark-green">
            <div class="px-md-5 px-lg-3 px-4 d-flex flex-column align-items-center container">
                <div class="row pb-5 mt-7">
                    <div class="col-12 col-md-3 mb-3 mb-md-0 mt-3">
                        <a href="{{ route('home') }}" class="align-items-center">
                            <img
                                 class="{{ Session::get('direction') === 'rtl' ? 'right-align' : '' }}"
                                 src="/themes/theme_f2u/public/assets/img/logo/primary_logo.png"
                                 alt="{{ $web_config['company_name'] }}" />
                        </a>
                    </div>
                    <div class="col-md-7 offset-md-2 mt-md-3">
                        <div class="row">
                            <div class="col-12 col-md-4 d-flex flex-column mb-3 mb-md-0">
                                <h6 class="text-white font-weight-bold mb-0 align-items-center text-uppercase">
                                    {{ translate('special') }}</h6>

                                <ul class="widget-list mt-md-2-5 mt-4">

                                    @php
                                        $flash_deals = \App\Models\FlashDeal::where([
                                            'status' => 1,
                                            'deal_type' => 'flash_deal',
                                        ])
                                            ->whereDate('start_date', '<=', date('Y-m-d'))
                                            ->whereDate('end_date', '>=', date('Y-m-d'))
                                            ->first();
                                    @endphp

                                    @if (isset($flash_deals))
                                        <li class="widget-list-item mt-1">
                                            <a class="widget-list-link"
                                               href="{{ route('flash-deals', [$flash_deals['id']]) }}">
                                                {{ translate('flash_deal') }}
                                            </a>
                                        </li>
                                    @endif

                                    <li class="widget-list-item mt-1">
                                        <a class="widget-list-link"
                                           href="{{ route('products', ['data_from' => 'featured', 'page' => 1]) }}">
                                            {{ translate('featured_products') }}
                                        </a>
                                    </li>
                                    <li class="widget-list-item">
                                        <a class="widget-list-link"
                                           href="{{ route('products', ['data_from' => 'latest', 'page' => 1]) }}">
                                            {{ translate('latest_products') }}
                                        </a>
                                    </li>
                                    <li class="widget-list-item">
                                        <a class="widget-list-link"
                                           href="{{ route('products', ['data_from' => 'best-selling', 'page' => 1]) }}">
                                            {{ translate('best_selling_product') }}
                                        </a>
                                    </li>
                                    <li class="widget-list-item">
                                        <a class="widget-list-link"
                                           href="{{ route('products', ['data_from' => 'top-rated', 'page' => 1]) }}">
                                            {{ translate('top_rated_product') }}
                                        </a>
                                    </li>

                                </ul>
                            </div>
                            <div class="col-12 col-md-3 d-flex flex-column mb-3 mb-md-0">
                                <h6 class="text-white font-weight-bold mb-0 text-uppercase">
                                    {{ translate('account_&_shipping_info') }}
                                </h6>

                                @php
                                    $refund_policy = getWebConfig(name: 'refund-policy');
                                    $return_policy = getWebConfig(name: 'return-policy');
                                    $cancellation_policy = getWebConfig(name: 'cancellation-policy');
                                    $shippingPolicy = getWebConfig(name: 'shipping-policy');
                                @endphp
                                @if (auth('customer')->check())
                                    <ul class="widget-list mt-4">
                                        <li class="widget-list-item">
                                            <a class="widget-list-link" href="{{ route('user-account') }}">
                                                {{ translate('profile_info') }}
                                            </a>
                                        </li>

                                        <li class="widget-list-item">
                                            <a class="widget-list-link" href="{{ route('track-order.index') }}">
                                                {{ translate('track_order') }}
                                            </a>
                                        </li>

                                        @if (isset($refund_policy['status']) && $refund_policy['status'] == 1)
                                            <li class="widget-list-item">
                                                <a class="widget-list-link" href="{{ route('refund-policy') }}">
                                                    {{ translate('refund_policy') }}
                                                </a>
                                            </li>
                                        @endif

                                        @if (isset($return_policy['status']) && $return_policy['status'] == 1)
                                            <li class="widget-list-item">
                                                <a class="widget-list-link" href="{{ route('return-policy') }}">
                                                    {{ translate('return_policy') }}
                                                </a>
                                            </li>
                                        @endif

                                        @if (isset($cancellation_policy['status']) && $cancellation_policy['status'] == 1)
                                            <li class="widget-list-item">
                                                <a class="widget-list-link" href="{{ route('cancellation-policy') }}">
                                                    {{ translate('cancellation_policy') }}
                                                </a>
                                            </li>
                                        @endif

                                        @if (isset($shippingPolicy['status']) && $shippingPolicy['status'] == 1)
                                            <li class="widget-list-item">
                                                <a class="widget-list-link" href="{{ route('shipping-policy') }}">
                                                    {{ translate('Shipping_Policy') }}
                                                </a>
                                            </li>
                                        @endif
                                        <li class="widget-list-item">
                                            <a class="widget-list-link" href="{{ route('account-tickets') }}">
                                                <span><i class="fa fa-user-o mr-2 mt-2 mb-2"></i>
                                                    {{ translate('support_ticket') }} </span>
                                            </a>
                                        </li>
                                    </ul>
                                @else
                                    <ul class="widget-list mt-4">
                                        <li class="widget-list-item">
                                            <a class="widget-list-link"
                                               href="{{ route('customer.auth.login') }}">{{ translate('profile_info') }}</a>
                                        </li>
                                        <li class="widget-list-item">
                                            <a class="widget-list-link"
                                               href="{{ route('customer.auth.login') }}">{{ translate('wish_list') }}</a>
                                        </li>

                                        <li class="widget-list-item">
                                            <a class="widget-list-link"
                                               href="{{ route('track-order.index') }}">{{ translate('track_order') }}</a>
                                        </li>


                                        @if (isset($refund_policy['status']) && $refund_policy['status'] === 1)
                                            <li class="widget-list-item">
                                                <a class="widget-list-link"
                                                   href="{{ route('refund-policy') }}">{{ translate('refund_policy') }}</a>
                                            </li>
                                        @endif

                                        @if (isset($return_policy['status']) && $return_policy['status'] === 1)
                                            <li class="widget-list-item">
                                                <a class="widget-list-link"
                                                   href="{{ route('return-policy') }}">{{ translate('return_policy') }}</a>
                                            </li>
                                        @endif

                                        @if (isset($cancellation_policy['status']) && $cancellation_policy['status'] === 1)
                                            <li class="widget-list-item">
                                                <a class="widget-list-link"
                                                   href="{{ route('cancellation-policy') }}">{{ translate('cancellation_policy') }}</a>
                                            </li>
                                        @endif

                                        @if (isset($shippingPolicy['status']) && $shippingPolicy['status'] === 1)
                                            <li class="widget-list-item">
                                                <a class="widget-list-link" href="{{ route('shipping-policy') }}">
                                                    {{ translate('shipping_Policy') }}
                                                </a>
                                            </li>
                                        @endif

                                        <li class="widget-list-item">
                                            <a class="widget-list-link"
                                               href="{{ route('account-tickets') }}"><i
                                                   class="fa fa-user-o mr-2 mt-2 mb-2"></i>{{ translate('support_ticket') }}
                                            </a>
                                        </li>
                                    </ul>
                                @endif
                            </div>
                            <div class="col-12 col-md-5 d-flex flex-column">
                                <h6 class="text-white font-weight-bold mb-4 text-uppercase">
                                    {{ translate('download_our_app') }}</h6>
                                @if ((isset($web_config['ios']) && $web_config['ios']['status']) || (isset($web_config['android']) && $web_config['android']['status']))
                                    <div class="d-flex flex-wrap gap-2 mt-3 mb-3">
                                        @if (isset($web_config['ios']) && $web_config['ios']['status'])
                                            <div class="mb-2">
                                                <a href="{{ $web_config['ios']['link'] }}"
                                                   role="button">
                                                    <img width="100" class="img-fluid"
                                                         src="{{ theme_asset(path: 'assets/front-end/png/apple_app.png') }}"
                                                         alt="Download iOS App">
                                                </a>
                                            </div>
                                        @endif
                                        @if (isset($web_config['android']) && $web_config['android']['status'])
                                            <div class="mb-2">
                                                <a href="{{ $web_config['android']['link'] }}" role="button">
                                                    <img width="100" class="img-fluid"
                                                         src="{{ theme_asset(path: 'assets/front-end/png/google_app.png') }}"
                                                         alt="Download Android App">
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                <div
                                     class="max-sm-100 d-flex flex-wrap mt-3 mb-md-3">
                                    @if ($web_config['social_media'])
                                        @foreach ($web_config['social_media'] as $item)
                                            <span class="social-media ">

                                                @if ($item->name == 'twitter')
                                                    <a class="social-btn text-white sb-light sb-{{ $item->name }} mr-2 mb-2 d-flex justify-content-center align-items-center"
                                                       target="_blank" href="{{ $item->link }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" x="0px"
                                                             y="0px"
                                                             width="16"
                                                             height="16" viewBox="0 0 24 24">
                                                            <g opacity=".3">
                                                                <polygon fill="#fff" fill-rule="evenodd"
                                                                         points="16.002,19 6.208,5 8.255,5 18.035,19"
                                                                         clip-rule="evenodd">
                                                                </polygon>
                                                                <polygon
                                                                         points="8.776,4 4.288,4 15.481,20 19.953,20 8.776,4">
                                                                </polygon>
                                                            </g>
                                                            <polygon fill-rule="evenodd"
                                                                     points="10.13,12.36 11.32,14.04 5.38,21 2.74,21"
                                                                     clip-rule="evenodd">
                                                            </polygon>
                                                            <polygon fill-rule="evenodd"
                                                                     points="20.74,3 13.78,11.16 12.6,9.47 18.14,3"
                                                                     clip-rule="evenodd">
                                                            </polygon>
                                                            <path
                                                                  d="M8.255,5l9.779,14h-2.032L6.208,5H8.255 M9.298,3h-6.93l12.593,18h6.91L9.298,3L9.298,3z"
                                                                  fill="currentColor">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                @elseif ($item->name == 'linkedin')
                                                    <a class="social-btn text-white sb-light sb-{{ $item->name }} mr-2 mb-2 d-flex justify-content-center align-items-center"
                                                       target="_blank" href="{{ $item->link }}">
                                                       <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.473 0 16 .513
                                                                16 1.146v13.708c0 .633-.526 1.146-1.175
                                                                1.146H1.175C.527 16 0 15.487 0
                                                                14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837
                                                                0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822
                                                                0-1.358.54-1.358 1.248 0 .694.52 1.248 1.327
                                                                1.248h.015zm4.908 8.212V9.359c0-.228.016-.457.084-.621.184-.456.604-.93
                                                                1.309-.93.922 0 1.29.702 1.29 1.731v3.855h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274
                                                                0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169H6.651c.03.678
                                                                0 7.225 0 7.225h2.401z"/>
                                                        </svg>

                                                    </a>
                                                @elseif ($item->name == 'instagram')
                                                    <a class="social-btn text-white sb-light sb-{{ $item->name }} mr-2 mb-2 d-flex justify-content-center align-items-center"
                                                       target="_blank" href="{{ $item->link }}">


                                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M8 0C5.8 0 5.5 0 4.7.1 3.9.2 3.3.3 2.7.5c-.6.2-1 .5-1.5 1s-.8.9-1 1.5c-.2.6-.4 1.2-.4 2C0 5.5 0 5.8 0 8s0 2.5.1 3.3c.1.8.2 1.4.4 2 .2.6.5 1.1 1 1.5s.9.8 1.5 1c.6.2 1.2.4 2 .4.8.1 1.1.1 3.3.1s2.5 0 3.3-.1c.8-.1 1.4-.2 2-.4.6-.2 1.1-.5 1.5-1s.8-.9 1-1.5c.2-.6.4-1.2.4-2 .1-.8.1-1.1.1-3.3s0-2.5-.1-3.3c-.1-.8-.2-1.4-.4-2-.2-.6-.5-1.1-1-1.5s-.9-.8-1.5-1c-.6-.2-1.2-.4-2-.4C10.5 0 10.2 0 8 0zm0 1.4c2.2 0 2.4 0 3.2.1.8.1 1.3.2 1.6.3.4.1.7.3 1 .6.3.3.5.6.6 1 .1.3.3.8.3 1.6.1.8.1 1 .1 3.2s0 2.4-.1 3.2c-.1.8-.2 1.3-.3 1.6-.1.4-.3.7-.6 1-.3.3-.6.5-1 .6-.3.1-.8.3-1.6.3-.8.1-1 .1-3.2.1s-2.4 0-3.2-.1c-.8-.1-1.3-.2-1.6-.3-.4-.1-.7-.3-1-.6-.3-.3-.5-.6-.6-1-.1-.3-.3-.8-.3-1.6-.1-.8-.1-1-.1-3.2s0-2.4.1-3.2c.1-.8.2-1.3.3-1.6.1-.4.3-.7.6-1 .3-.3.6-.5 1-.6.3-.1.8-.3 1.6-.3.8-.1 1-.1 3.2-.1zM8 3.9a4.1 4.1 0 1 0 0 8.2 4.1 4.1 0 0 0 0-8.2zm0 6.7a2.6 2.6 0 1 1 0-5.2 2.6 2.6 0 0 1 0 5.2zm4.2-6.9a1 1 0 1 0 0-2.1 1 1 0 0 0 0 2.1z"/>
                                                        </svg>
                                                    </a>
                                                @elseif ($item->name == 'google-plus')
                                                    <a class="social-btn text-white sb-light sb-{{ $item->name }} mr-2 mb-2 d-flex justify-content-center align-items-center"
                                                       target="_blank" href="{{ $item->link }}">


                                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="currentColor" aria-label="Google Plus">
                                                        <path d="M21.6 10.23h-1.98v1.98h-1.98v1.98h1.98v1.98h1.98v-1.98h1.98v-1.98h-1.98v-1.98zM8.55 10.23v2.58h3.66c-.15.96-1.11 2.82-3.66 2.82-2.2 0-3.99-1.82-3.99-4.06s1.8-4.06 3.99-4.06c1.25 0 2.08.53 2.56.99l1.75-1.68c-1.14-1.07-2.62-1.72-4.31-1.72-3.57 0-6.48 2.92-6.48 6.48s2.91 6.48 6.48 6.48c3.73 0 6.2-2.62 6.2-6.31 0-.42-.05-.74-.12-1.06H8.55z"/>
                                                        </svg>

                                                    </a>
                                                @elseif ($item->name == 'pinterest')
                                                    <a class="social-btn text-white sb-light sb-{{ $item->name }} mr-2 mb-2 d-flex justify-content-center align-items-center"
                                                       target="_blank" href="{{ $item->link }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="currentColor" aria-label="Pinterest">
                                                        <path d="M12 0C5.372 0 0 5.372 0 12c0 4.99 3.066 9.25 7.397 11.035-.102-.94-.195-2.385.04-3.414.214-.9 1.379-5.74 1.379-5.74s-.354-.708-.354-1.753c0-1.64.952-2.868 2.137-2.868 1.007 0 1.493.756 1.493 1.66 0 1.01-.643 2.52-.975 3.924-.277 1.178.588 2.139 1.742 2.139 2.09 0 3.696-2.203 3.696-5.383 0-2.807-2.019-4.77-4.9-4.77-3.341 0-5.297 2.5-5.297 5.084 0 1.014.39 2.103.878 2.695.098.118.112.22.083.338-.091.37-.296 1.178-.336 1.34-.053.225-.171.273-.397.165-1.48-.686-2.41-2.86-2.41-4.608 0-3.75 2.724-7.196 7.854-7.196 4.13 0 7.345 2.945 7.345 6.873 0 4.188-2.636 7.564-6.295 7.564-1.234 0-2.395-.64-2.792-1.403 0 0-.598 2.277-.743 2.83-.268 1.031-.99 2.064-1.485 2.855C9.16 23.72 10.56 24 12 24c6.628 0 12-5.372 12-12S18.628 0 12 0z"/>
                                                        </svg>


                                                    </a>
                                                 @elseif ($item->name == 'facebook')
                                                    <a class="social-btn text-white sb-light sb-{{ $item->name }} mr-2 mb-2 d-flex justify-content-center align-items-center"
                                                       target="_blank" href="{{ $item->link }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" aria-label="Facebook">
                                                        <circle cx="12" cy="12" r="12" fill="#1877F2"/>
                                                        <path d="M15.6 12.7h-2.3v8h-3.3v-8H8.9v-2.8h1.1V8.6c0-1 .3-1.8.8-2.4.5-.6 1.3-.9 2.3-.9h2.5v2.8h-1.6c-.4 0-.6.2-.7.3-.1.2-.1.3-.1.6v1.2h2.5l-.3 2.8z" fill="#fff"/>
                                                        </svg>



                                                    </a>
                                                @else
                                                    <a class="social-btn text-white sb-light sb-{{ $item->name }} mr-2 mb-2"
                                                       target="_blank" href="{{ $item->link }}">
                                                        <i class="{{ $item->icon }}"
                                                           aria-hidden="true"></i>
                                                    </a>
                                                @endif
                                            </span>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row w-100">
                    <div class="col-12">
                        <div
                             class="d-md-flex justify-content-md-between pt-3 pb-3 pb-md-0 border-top border-light">
                            <p class="text-sm widget-list-link">{{ $web_config['copyright_text'] }}</p>
                            <div class="d-flex justify-content-between">
                                <a class="widget-list-link"
                                   href="{{ route('terms') }}">{{ translate('terms_&_conditions') }}</a>
                                <a class="widget-list-link ml-5" href="{{ route('privacy-policy') }}">
                                    {{ translate('Privacy_Policy') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    @php
        $cookie = $web_config['cookie_setting'] ? json_decode($web_config['cookie_setting']['value'], true) : null;
    @endphp
    @if ($cookie && $cookie['status'] === 1)
        <section id="cookie-section"></section>
    @endif
</div>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap');

    .bg-light-green {
        background: #F0F7EA;
    }

    .bg-dark-green {
        background: #0D261E;
    }

    .bg-black {
        background: #0D261E;
    }

    .border-black {
        border-color: #0D261E;
    }

    .r-0 {
        right: 0;
    }

    .l-0 {
        left: 0;
    }

    .z-index-1 {
        z-index: 1
    }

    .t-md--62 {
        top: -62px;
    }

    .mt-7 {
        margin-top: 7rem;
    }

    @media only screen and (min-width: 320px) {
        .mt-md-2-5 {
            margin-top: 2.5rem;
        }
    }

    @media only screen and (max-width: 480px) {
        .t--102 {
            top: -102px;
        }
    }
</style>
