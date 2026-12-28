<aside class="col-lg-4 pt-4 pt-lg-2 px-max-md-0 order-summery-aside">
    <div class="__cart-total __cart-total_sticky">
        <div class="cart_total p-0">
            <!-- Savings message will be inserted here dynamically -->
            <div id="savings-message-container"></div>

            <div class="d-flex justify-content-between">
                <span class="cart_title">{{translate('sub_total')}}</span>
                <span class="cart_value" id="summary-subtotal">
                    {{ webCurrencyConverter(amount: 0) }}
                </span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="cart_title">{{translate('tax')}}</span>
                <span class="cart_value" id="summary-tax">
                    {{ webCurrencyConverter(amount: 0) }}
                </span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="cart_title">{{translate('shipping')}}</span>
                <span class="cart_value" id="summary-shipping">
                    {{ webCurrencyConverter(amount: 0) }}
                </span>
            </div>
            <div class="d-flex justify-content-between" id="summary-calculate" style="display: none!important">
                <span class="cart_title">
                    <input type="text" class="form-control" id="summary-zipcode" name="zipcode" placeholder="{{translate('zipcode')}}" value="{{ session('zipcode') ?? '' }}" required>
                </span>
                <span class="d-flex align-items-center">
                    <a type="button" id="summary-calculate-shipping" class="text-primary text-decoration-underline">
                        Calculate Shipping
                    </a>
                </span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="cart_title">{{translate('discount_on_product')}}</span>
                <span class="cart_value" id="summary-discount">
                    - {{ webCurrencyConverter(amount: 0) }}
                </span>
            </div>
            
            <!-- Coupon container - will be populated dynamically -->
            <div id="coupon-container" class="pt-2">
                <form class="needs-validation coupon-code-form" action="javascript:" method="post" novalidate
                      id="coupon-code-ajax">
                    <div class="d-flex form-control rounded-pill ps-3 p-1">
                        <img width="24" src="{{theme_asset(path: 'assets/front-end/img/icons/coupon.svg')}}" alt="">
                        <input class="input_code border-0 px-2 text-dark bg-transparent outline-0 w-100"
                               type="text" name="code" placeholder="{{translate('coupon_code')}}" required>
                        <button class="btn btn--primary rounded-pill text-uppercase py-1 fs-12" type="button" id="apply-coupon-code">
                                {{translate('apply')}}
                            </button>
                    </div>
                    <div class="invalid-feedback">{{translate('please_provide_coupon_code')}}</div>
                </form>
            </div>
            
            <hr class="my-2">
            <div class="d-flex justify-content-between">
                <span class="cart_title text-primary font-weight-bold">{{translate('total')}}</span>
                <span class="cart_value" id="summary-total">
                    {{ webCurrencyConverter(amount: 0) }}
                </span>
            </div>
        </div>

        <!-- Company reliability section -->
        <div id="company-reliability-container" class="pt-5"></div>

        <div class="pt-4">
            <a class="btn btn--primary btn-block proceed_to_next_button action-checkout-function custom-disabled">{{translate('proceed_to_Checkout')}}</a>
        </div>

        <div class="d-flex justify-content-center mt-3">
            <a href="{{route('products')}}" class="d-flex align-items-center gap-2 text-primary font-weight-bold">
                <i class="tio-back-ui fs-12"></i> {{translate('continue_Shopping')}}
            </a>
        </div>
    </div>
</aside>

<div class="bottom-sticky3 bg-white p-3 shadow-sm w-100 d-lg-none">
    <div class="d-flex justify-content-center align-items-center fs-14 mb-2">
        <div class="product-description-label fw-semibold text-capitalize">{{translate('total_price')}} :</div>
        &nbsp; <strong class="text-base" id="mobile-summary-total">$0.00</strong>
    </div>
    <!-- <a data-route="{{ Route::currentRouteName() }}" -->
       <!-- class="btn btn--primary btn-block proceed_to_next_button text-capitalize custom-disabled action-checkout-function">{{translate('proceed_to_checkout')}}</a> -->
</div>

<!-- Data attributes for JS -->
<span id="cart-subtotal" data-value="0"></span>
<span id="cart-tax" data-value="0"></span>
<span id="cart-shipping" data-value="0"></span>
<span id="cart-discount" data-value="0"></span>
<span id="cart-coupon-discount" data-value="0"></span>
<span id="cart-order-discount" data-value="0"></span>
<span id="currency-symbol" data-value="{{ session('currency_symbol') ?? '$' }}"></span>
<span id="currency-position" data-value="{{ session('currency_position') ?? 'left' }}"></span>