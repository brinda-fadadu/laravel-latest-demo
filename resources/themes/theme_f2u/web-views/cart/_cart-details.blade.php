<h3 class="mt-4 mb-3 text-center text-lg-left mobile-fs-20 fs-18 font-bold">Shopping cart</h3>

<div class="row g-3 mx-max-md-0 mb-3">
    <section class="col-lg-8 px-max-md-0">
        <!-- Empty Cart State -->
        <div class="card mb-4" style="display: none;">
            <div class="card-body py-3 py-md-5">
                <div class="py-md-4">
                    <div class="text-center text-capitalize">
                        <img class="mb-3 mw-100" src="assets/front-end/img/icons/empty-cart.svg" alt="" style="max-width: 200px;">
                        <p class="text-capitalize fs-16 fs-md-18">Your Cart is Empty!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Desktop and Mobile View -->
        <div class="table-responsive">
            <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table __cart-table">
                <thead class="thead-light d-none d-lg-table-header-group">
                    <tr class="">
                        <th class="font-weight-bold __w-45">
                            <div class="pl-3">
                                Product
                            </div>
                        </th>
                        <th class="font-weight-bold pl-0 __w-15p text-capitalize">Unit price</th>
                        <th class="font-weight-bold __w-15p">
                            <span class="pl-3">Qty</span>
                        </th>
                        <th class="font-weight-bold __w-15p text-end">
                            <div class="pr-3">
                                Total
                            </div>
                        </th>
                    </tr>
                </thead>
                <!-- Cart Item Group -->
            </table>
        </div>

        <!-- Order note section -->
        <div class="px-2 px-md-0 mt-3 mt-md-0">
            <form method="get">
                <div class="mb-lg-3">
                    <div class="row">
                        <div class="col-12">
                            <label for="order_note" class="form-label input-label fs-14 fs-md-16 font-semibold">
                                Order note
                                <span class="input-label-secondary">(optional)</span>
                            </label>
                            <textarea class="form-control w-100 border-aliceblue h-100-200 fs-14 fs-md-16" id="order_note"
                                      name="order_note" placeholder="Add any special instructions for your order..." rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Order summary section placeholder -->
    <!-- <aside class="col-lg-4 pt-4 pt-lg-2 px-max-md-0 order-summery-aside">
        <div class="__cart-total __cart-total_sticky">
            <div class="cart_total p-0">
            </div>
        </div>
    </aside> -->

    @include('web-views.partials._order-summary')

    <span id="route-customer-set-shipping-method" data-url="/customer/set-shipping-method"></span>
    <span id="route-action-checkout-function" data-route="shop-cart"></span>
    <span id="route-cart-items" data-url="{{ route('cart.cart-items') }}"></span>
    <span id="route-update-quantity" data-url="{{ route('cart.updateQuantityAjax') }}"></span>
    <span id="route-update-cart-items" data-url="{{ route('cart.select-cart-items-ajax') }}"></span>
    <span id="route-remove-cart-item" data-url="{{ route('cart.remove') }}"></span>
</div>
@push('script')
<!-- Include the Order Summary module before cart-details-management.js -->
<script src="{{ theme_asset(path: 'assets/front-end/js/cart-details-management.js') }}"></script>

<script>
$(document).ready(function() {
    // Then initialize cart manager
    if (window.CartManager) {
        const cartConfig = {
            endpoints: {
                cartItems: document.querySelector('#route-cart-items')?.dataset.url || '/cart/cart-items',
                updateQuantity: document.querySelector('#route-update-quantity')?.dataset.url || '/cart/updateQuantityAjax',
                updateCartItemsByShop: document.querySelector('#route-update-cart-by-shop')?.dataset.url || '/cart/update-cart-by-shop',
                updateCartItems: document.querySelector('#route-update-cart-items')?.dataset.url || '/cart/select-cart-items-ajax',
                setShippingMethod: document.querySelector('#route-customer-set-shipping-method')?.dataset.url || '/customer/set-shipping-method',
                checkoutValidation: document.querySelector('#route-checkout-validation')?.dataset.url || '/cart/checkout-check',
                removeCartItem: document.querySelector('#route-remove-cart-item')?.dataset.url || '/cart/remove'
            },
            orderValues: {
                subTotal: parseFloat($('#cart-subtotal').data('value') || 0),
                totalTax: parseFloat($('#cart-tax').data('value') || 0),
                initialShippingCost: parseFloat($('#cart-shipping').data('value') || 0),
                productDiscount: parseFloat($('#cart-discount').data('value') || 0),
                couponDiscount: parseFloat($('#cart-coupon-discount').data('value') || 0),
                orderWiseDiscount: parseFloat($('#cart-order-discount').data('value') || 0),
                currencySymbol: $('#currency-symbol').data('value') || '$',
                currencyPosition: $('#currency-position').data('value') || 'left'
            }
        };

        CartManager.init(cartConfig);
    }
});
</script>

<!-- To render the order summary in a different place, you can use -->

@endpush

