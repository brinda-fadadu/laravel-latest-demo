<?php

namespace App\Services;

use App\Enums\PaymentGateway;
use App\Enums\SessionKey;
use App\Models\Cart;
use App\Models\CartShipping;
use App\Models\Product;
use App\Models\Seller;
use App\Traits\CalculatorTrait;
use App\Utils\CartManager;
use App\Utils\OrderManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class CartService
{
    use CalculatorTrait;

    /**
     * @param object $request
     * @param object $product
     * @param string|null $colorName
     * @return array
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function getVariantData(object $request, object $product, string $colorName = null): array
    {
        $quantity = 0;
        $price = 0;
        $unitPrice = 0;
        $discount = 0;
        $tax = 0;
        $variation = $this->makeVariation(
            request: $request,
            colorName: $colorName,
            choiceOptions: json_decode($product['choice_options'])
        );

        // Check if custom price is provided
        $useCustomPrice = false;
        $customPrice = null;
        if ($request->has('custom_price') && $request->filled('custom_price') && is_numeric($request['custom_price']) && $request['custom_price'] > 0) {
            $useCustomPrice = true;
            // Convert custom price from default currency to USD for internal storage
            $customPrice = currencyConverter(amount: (float)$request['custom_price'], to: 'USD');
        }

        if ($variation != null) {
            $count = count(json_decode($product->variation));
            for ($i = 0; $i < $count; $i++) {
                if (json_decode($product->variation)[$i]->type == $variation) {
                    $unitPrice = json_decode($product->variation)[$i]->price;
                    $quantity = json_decode($product->variation)[$i]->qty;
                    
                    if ($useCustomPrice) {
                        // Use custom price, no discount
                        $unitPrice = $customPrice;
                        $discount = 0;
                    } else {
                        // Calculate discount on original price
                        $discount = getProductPriceByType(product: $product, type: 'discounted_amount', result: 'value', price: $unitPrice, from: 'panel');
                    }
                    
                    // Calculate tax on price after discount (discounted price)
                    $discountedPrice = $unitPrice - $discount;
                    $tax = $product->tax_model == 'exclude' ? $this->getTaxAmount(price: $discountedPrice, tax: $product['tax']) : 0;
                    $price = $discountedPrice + $tax;
                }
            }
        } else {
            $unitPrice = $product['unit_price'];
            $quantity = $product['current_stock'];
            
            if ($useCustomPrice) {
                // Use custom price, no discount
                $unitPrice = $customPrice;
                $discount = 0;
            } else {
                // Calculate discount on original price
                $discount = getProductPriceByType(product: $product, type: 'discounted_amount', result: 'value', price: $unitPrice, from: 'panel');
            }
            
            // Calculate tax on price after discount (discounted price)
            $discountedPrice = $unitPrice - $discount;
            $tax = $product->tax_model == 'exclude' ? $this->getTaxAmount(price: $discountedPrice, tax: $product['tax']) : 0;
            $price = $discountedPrice + $tax;
        }

        $requestQuantity = (int)$request['quantity'];

        $inCartStatus = 0;
        $cartData = session(SessionKey::CURRENT_USER) ? session()->get(session(SessionKey::CURRENT_USER)) : [];
        if (is_null($cartData)) {
            $cartData = [];
        }
        $inCartData = null;

        if ($product['product_type'] == 'digital' && $request->has('variant_key')) {
            $quantity = $product['current_stock'];
            foreach ($product['digitalVariation'] as $variant) {
                if ($variant['variant_key'] == $request->variant_key) {
                    $unitPrice = $variant['price'];
                    $variation = $variant['variant_key'];
                    
                    if ($useCustomPrice) {
                        // Use custom price, no discount
                        $unitPrice = $customPrice;
                        $discount = 0;
                    } else {
                        // Calculate discount on original price
                        $discount = getProductPriceByType(product: $product, type: 'discounted_amount', result: 'value', price: $unitPrice, from: 'panel');
                    }
                    
                    // Calculate tax on price after discount (discounted price)
                    $discountedPrice = $unitPrice - $discount;
                    $tax = $product['tax_model'] == 'exclude' ? $this->getTaxAmount(price: $discountedPrice, tax: $product['tax']) : 0;
                    $price = $discountedPrice + $tax;
                }
            }
        }

        foreach ($cartData as $cart) {
            if (is_array($cart) && $cart['id'] == $product['id'] && $cart['variant'] == $variation) {
                $inCartStatus = 1;
                
                // Check if this is a custom price item
                $isCustomPriceItem = isset($cart['is_custom_price']) && $cart['is_custom_price'] === true;
                
                if ($isCustomPriceItem) {
                    // For custom price items, use stored discount (0) and calculate tax on custom price
                    $cartDiscount = $cart['discount'] ?? 0;
                    $cartPrice = $cart['price'];
                    $discountedCartPrice = $cartPrice - $cartDiscount;
                    $cartTax = $product->tax_model == 'exclude' ? $this->getTaxAmount(price: $discountedCartPrice, tax: $product['tax']) : 0;
                    $price = $discountedCartPrice + $cartTax;
                } else {
                    // For regular items, calculate discount and tax normally
                    $cartDiscount = getProductPriceByType(product: $product, type: 'discounted_amount', result: 'value', price: $cart['price'], from: 'panel');
                    $cartPrice = $cart['price'];
                    $discountedCartPrice = $cartPrice - $cartDiscount;
                    $cartTax = $product->tax_model == 'exclude' ? $this->getTaxAmount(price: $discountedCartPrice, tax: $product['tax']) : 0;
                    $price = $discountedCartPrice + $cartTax;
                }
                
                $inCartData = [
                    'price' => usdToDefaultCurrency(amount: $price * $cart['quantity']),
                    'discount' => usdToDefaultCurrency($cartDiscount),
                    'tax' => $product->tax_model == 'exclude' ? setCurrencySymbol(amount: usdToDefaultCurrency(amount: $cartTax * $cart['quantity']), currencyCode: getCurrencyCode()) : 'incl.',
                    'quantity' => (int)$cart['quantity'],
                    'variant' => $cart['variant'],
                    'id' => $cart['id'],
                ];
                $requestQuantity = (int)($request['quantity_in_cart'] ?? $cart['quantity']);
            }
        }
        $discountType = getProductPriceByType(product: $product, type: 'discount_type', result: 'string');

        return [
            'price' => setCurrencySymbol(amount: usdToDefaultCurrency(amount: $price * $requestQuantity)),
            'discount' => usdToDefaultCurrency($discount),
            'discount_amount' => $discount,
            'discount_type' => $discountType,
            'discount_text' => $discountType == 'flat' ? translate('save') .' '. usdToDefaultCurrency($discount) : getProductPriceByType(product: $product, type: 'discount', result: 'value').'% '. translate('off'),
            'tax' => $product->tax_model == 'exclude' ? setCurrencySymbol(amount: usdToDefaultCurrency(amount: $tax * $requestQuantity), currencyCode: getCurrencyCode()) : 'incl.',
            'quantity' => ($product['product_type'] == 'physical'|| $product['product_type'] == 'wholesale') ? $quantity : 100,
            'inCartStatus' => $inCartStatus,
            'inCartData' => $inCartData,
            'requestQuantity' => $requestQuantity,
            'total_unit_price' => setCurrencySymbol(amount: usdToDefaultCurrency(amount: $unitPrice)),
            'discounted_unit_price' => setCurrencySymbol(amount: usdToDefaultCurrency(amount: $unitPrice - $discount)),
        ];
    }
    public function updateCartItemsCheckedStatus(int $userId, bool $isChecked): void
    {
        $cartItems = Cart::where('customer_id', $userId)->get();
        foreach ($cartItems as $item) {
            $item->is_checked = $isChecked;
            $item->save();
        }
    }
    public function makeVariation(object $request, string|null $colorName, array $choiceOptions): string
    {
        $variation = '';
        if ($colorName) {
            $variation = $colorName;
        }
        foreach ($choiceOptions as $key => $choice) {
            if ($variation != null) {
                $variation .= '-' . str_replace(' ', '', $request[$choice->name]);
            } else {
                $variation .= str_replace(' ', '', $request[$choice->name]);
            }
        }
        return $variation;
    }

    public function getUserId(): int
    {
        $userId = 0;
        if (Str::contains(session(SessionKey::CURRENT_USER), 'saved-customer')) {
            $userId = explode('-', session(SessionKey::CURRENT_USER))[2];
        }
        return $userId;
    }

    public function getUserType(): string
    {
        $userType = 'walking-customer';
        if (Str::contains(session(SessionKey::CURRENT_USER), 'saved-customer')) {
            $userType = 'saved-customer';
        }
        return $userType;
    }

    public function getNewCartSession(string|int $cartId): void
    {
        if (!session()->has(SessionKey::CURRENT_USER)) {
            session()->put(SessionKey::CURRENT_USER, $cartId);
        }
        if (!session()->has(SessionKey::CART_NAME)) {
            if (!in_array($cartId, session(SessionKey::CART_NAME) ?? [])) {
                session()->push(SessionKey::CART_NAME, $cartId);
            }
        }
    }

    public function getCartKeeper(): void
    {
        $cartId = session(SessionKey::CURRENT_USER);
        $cart = session($cartId);
        $cartKeeper = [];
        if (session()->has($cartId) && count($cart) > 0) {
            foreach ($cart as $cartItem) {
                $cartKeeper[] = $cartItem;
            }
        }
        session()->put(session(SessionKey::CURRENT_USER), $cartKeeper);
    }

    public function getVariationPrice(array $variation, string $variant): float
    {
        $count = count($variation);
        $price = 0;
        for ($i = 0; $i < $count; $i++) {
            if ($variation[$i]->type == $variant) {
                $price = $variation[$i]->price;
            }
        }
        return $price;
    }

    public function getVariationQuantity(array $variation, string $variant): int
    {
        $count = count($variation);
        $productQuantity = 0;
        for ($i = 0; $i < $count; $i++) {
            if ($variation[$i]->type == $variant) {
                $productQuantity = $variation[$i]->qty;
            }
        }
        return $productQuantity;
    }

    public function getCurrentQuantity($variation, $variant, $quantity): int
    {
        $productQuantity = $this->getVariationQuantity($variation, $variant);
        return $productQuantity - $quantity;
    }

    public function addCartDataOnSession(object $product, int $quantity, float $price, float $discount, string $variant, array $variations, bool $isCustomPrice = false): array
    {
        $cartId = session(SessionKey::CURRENT_USER);
        $sessionData = [
            'id' => $product['id'],
            'customerId' => $this->getUserId(),
            'customerOnHold' => false,
            'quantity' => $quantity,
            'price' => $price,
            'name' => $product['name'],
            'productType' => $product['product_type'],
            'image' => $product->thumbnail_full_url,
            'discount' => $discount,
            'tax_model' => $product['tax_model'],
            'variant' => $variant,
            'variations' => $variations,
            'is_custom_price' => $isCustomPrice,
        ];
        if (session()->has($cartId)) {
            $keeper = [];
            foreach (session($cartId) as $item) {
                $keeper[] = $item;
            }
            $keeper[] = $sessionData;

            if (!isset(session()->get($cartId)['add_to_cart_time'])) {
                $keeper += ['add_to_cart_time' => Carbon::now()];
            }
            session()->put($cartId, $keeper);
        } else {
            session()->put($cartId, [$sessionData] + ['add_to_cart_time' => Carbon::now()]);
        }
        return $sessionData;
    }

    public function getQuantityAndUpdateTime(object $request, object $product): int
    {
        $quantity = 0;
        $cartId = session(SessionKey::CURRENT_USER);
        $cart = session($cartId);
        $keeper = [];

        foreach ($cart as $item) {
            if (is_array($item)) {
                $variantCheck = false;
                if (!empty($item['variant']) && ($item['variant'] == $request['variant']) && ($item['id'] == $request['key'])) {
                    $variantCheck = true;
                } elseif (empty($request['variant']) && $item['id'] == $request['key']) {
                    $variantCheck = true;
                }

                if ($variantCheck) {
                    $variant = '';
                    if ($item['variations']) {
                        foreach ($item['variations'] as $value) {
                            if ($variant != null) {
                                $variant .= '-' . str_replace(' ', '', $value);
                            } else {
                                $variant .= str_replace(' ', '', $value);
                            }
                        }
                    }

                    if ($variant != null) {
                        $productQuantity = $this->getVariationQuantity(json_decode($product['variation']), $variant);
                    } else {
                        $productQuantity = $product['current_stock'];
                    }

                    $quantity = $productQuantity - $request['quantity'];
                    if (($product['product_type'] == 'physical' || $product->product_type == 'wholesale') && $quantity < 0) {
                        return $quantity;
                    }
                    $item['quantity'] = $request['quantity'];
                }
                $keeper[] = $item;
            }
        }
        $keeper += ['add_to_cart_time' => Carbon::now()];
        session()->put($cartId, $keeper);
        return $quantity;
    }

    public function getNewCartId(): void
    {
        $cartId = 'walking-customer-' . rand(10, 1000);
        session()->put(SessionKey::CURRENT_USER, $cartId);
        if (!in_array($cartId, session(SessionKey::CART_NAME) ?? [])) {
            session()->push(SessionKey::CART_NAME, $cartId);
        }
    }

    public function getCartSubtotalCalculation(object $product, array $cartItem, array $calculation, bool $excludeNonWholesaleProduct = false): array
    {
        // Check if this is a custom price item
        // For custom prices, use the stored discount (0) instead of recalculating
        if (isset($cartItem['is_custom_price']) && $cartItem['is_custom_price'] === true) {
            $discount = $cartItem['discount'] ?? 0;
        } else {
            // Calculate discount normally for regular prices
            $discount = getProductPriceByType(product: $product, type: 'discounted_amount', result: 'value', price: $cartItem['price'], from: 'panel');
        }

        $discountedPrice = $cartItem['price'] - $discount;

        if ($product['tax_model'] == 'exclude') {
            $taxCalculate = $this->getTaxAmount($discountedPrice, $product['tax']) * $cartItem['quantity'];
            $productSubtotal = ($discountedPrice * $cartItem['quantity']) + $taxCalculate;
        } else {
            $taxCalculate = 0;
            $productSubtotal = $discountedPrice * $cartItem['quantity'];
        }

        return [
            'countItem' => 1,
            'totalQuantity' => $cartItem['quantity'],
            'taxCalculate' => $taxCalculate,
            'totalTaxShow' => $taxCalculate,
            'totalTax' => $taxCalculate,
            'totalIncludeTax' => $product['tax_model'] == 'include' ? $this->getTaxAmount($discountedPrice, $product['tax']) * $cartItem['quantity'] : 0,
            'productSubtotal' => $productSubtotal,
            'subtotal' => $discountedPrice * $cartItem['quantity'],
            'discountOnProduct' => $discount * $cartItem['quantity'],
        ];
    }

    public function getTotalCalculation(array $subTotalCalculation, string $cartName): array
    {
        $baseAmount = $subTotalCalculation['baseAmount'] ?? ($subTotalCalculation['subtotal'] + $subTotalCalculation['discountOnProduct']);
        $productDiscount = $subTotalCalculation['discountOnProduct'];
        $subtotalAfterProductDiscount = $baseAmount - $productDiscount;

        $taxAmount = $subTotalCalculation['totalTax'];
        $subtotalWithTax = $subtotalAfterProductDiscount + $taxAmount;

        $extraDiscount = session()->get($cartName)['ext_discount'] ?? 0;
        $extraDiscountType = session()->get($cartName)['ext_discount_type'] ?? 'amount';

        if ($extraDiscountType == 'percent' && $extraDiscount > 0) {
            $extraDiscount = ($subtotalWithTax * $extraDiscount) / 100;
        }

        $subtotalAfterExtra = $subtotalWithTax - $extraDiscount;

        $couponDiscount = 0;
        if (isset(session()->get($cartName)['coupon_discount'])) {
            $couponDiscount = session()->get($cartName)['coupon_discount'];
        }

        // Apply coupon discount on the amount after extra discount
        if (is_numeric($couponDiscount) && $couponDiscount > 0) {
            if (isset(session()->get($cartName)['coupon_discount_type']) &&
                session()->get($cartName)['coupon_discount_type'] == 'percent') {
                $couponDiscount = ($subtotalAfterExtra * $couponDiscount) / 100;
            }
        }

        $finalTotal = $subtotalAfterExtra - $couponDiscount;

        return [
            'total' => $finalTotal,
            'couponDiscount' => $couponDiscount,
            'extraDiscount' => $extraDiscount,
            'subtotalAfterProductDiscount' => $subtotalAfterProductDiscount,
            'subtotalWithTax' => $subtotalWithTax,
            'subtotalAfterExtra' => $subtotalAfterExtra,
            'taxAmount' => $taxAmount,
            'baseAmount' => $baseAmount,
            'productDiscount' => $productDiscount,
            'totalPrecise' => $finalTotal,
            'couponDiscountPrecise' => $couponDiscount,
            'extraDiscountPrecise' => $extraDiscount,
            'taxAmountPrecise' => $taxAmount
        ];
    }

    public function customerOnHoldStatus($status): void
    {
        $cart = session(session(SessionKey::CURRENT_USER));
        $cartKeeper = [];
        if (session()->has(session(SessionKey::CURRENT_USER)) && count($cart) > 0) {
            foreach ($cart as $cartItem) {
                if (is_array($cartItem)) {
                    $cartItem['customerOnHold'] = $status;
                }
                $cartKeeper[] = $cartItem;
            }
        }
        session()->put(session(SessionKey::CURRENT_USER), $cartKeeper);
    }

    public function checkCurrentStock(string $variant, array $variation, int $productQty, int $quantity): int
    {
        if ($variant != null) {
            $currentQty = $this->getCurrentQuantity(variation: $variation, variant: $variant, quantity: $quantity);
        } else {
            $currentQty = $productQty - $quantity;
        }
        return $currentQty;
    }

    public function checkProductTypeDigital(string|int $cartId): bool
    {
        $cart = session($cartId);
        $isDigitalProduct = false;
        foreach ($cart as $item) {
            if (is_array($item) && $item['productType'] == 'digital') {
                $isDigitalProduct = true;
            }
        }
        return $isDigitalProduct;
    }

    public function getCustomerInfo(object|null $currentCustomerData, int $customerId): array
    {
        if ($currentCustomerData) {
            $customerName = $currentCustomerData['f_name'] . ' ' . $currentCustomerData['l_name'];
            $customerPhone = $currentCustomerData['phone'];
        } else {
            $customerName = "";
            $customerPhone = "";
            session()->forget(session($customerId));
            $this->getNewCartId();
        }
        return [
            'customerName' => $customerName,
            'customerPhone' => $customerPhone
        ];
    }

    public function groupItemsBasedOnSeller(string | null $cartOwnerId = null): Collection
    {
        $items = CartManager::getCartListQuery(type: 'checked');

        return collect($items)
            ->filter(fn($cart) => $cart->customer_id = $cartOwnerId)
            ->groupBy('seller_id');

    }

    public function filterItemsBasedOnSellerPaymentGateway($accountType = PaymentGateway::STRIPE->value, string | null $cartOwnerId = null): Collection
    {
        return $this->groupItemsBasedOnSeller($cartOwnerId)
            ->filter(function ($item, $sellerId) use ($accountType) {
                if ($accountType === PaymentGateway::SQUARE->value) {
                    return Seller::find($sellerId)->hasSquareAccount();
                }
                return Seller::find($sellerId)->hasStripeAccount();
            });
    }

    public function total($carts): float
    {
        $subtotal = 0;

        foreach ($carts as $cart) {
            $subtotalArray = $this->getCartSubtotalCalculation(
                Product::find($cart->product_id),
                $cart->toArray(),
                []
            );
            // have not include coupon discount here because it is calculated on total of all carts less the product discount
            $subtotal += $this->getTotalCalculation($subtotalArray, $cart->name)['total'] ?? 0;
        }

        Log::info('Subtotal', ['subtotal' => $subtotal]);

        return $subtotal + $this->totalShippingFee($carts) - $this->couponDiscount([
            'request' => [
                'coupon_code' => session('coupon_code') ?? null,
            ],
            'carts' => $carts,
            'seller' => Seller::find($carts->first()->seller_id), // since this is already grouped by seller, we can just get the first seller
        ]);
    }

    public function shippingFee(string $cartGroupId, ?string $shippingGroupId)
    {
        $shipping = CartShipping::query()
            ->where('cart_group_id', $cartGroupId)
            ->where('shipping_group_id', $shippingGroupId)
            ->get();

        Log::info('Shipping Cost', ['cost' => $shipping ? $shipping->sum('shipping_cost') : 0]);

        return $shipping ? $shipping->sum('shipping_cost') : 0;
    }

    public function totalShippingFee($carts)
    {
        $total = 0;
        $uniqueShippingGroups = $carts->unique(fn($cart) => $cart->cart_group_id . '|' . $cart->shipping_group_id);
        
        foreach ($uniqueShippingGroups as $cart) {
            $total += $this->shippingFee($cart->cart_group_id, $cart->shipping_group_id);
        }

        return $total;
    }

    public function validateSellersOnCart(string | null $cartOwnerId = null): bool
    {
        $sellers = $this->groupItemsBasedOnSeller($cartOwnerId);

        foreach($sellers as $sellerId => $items) {
            $seller = Seller::findOrFail($sellerId);
            if(!$seller->hasStripeAccount() && !$seller->hasSquareAccount()) {
                throw ValidationException::withMessages([
                    'message' => 'You can only checkout with sellers that support Stripe or Square payment gateway.'
                ]);
            }
        }

        return true;
    }

    public function totalCartPrices(string $paymentGateway){
        $total = 0;

        $cartsOfSellers = $this->filterItemsBasedOnSellerPaymentGateway($paymentGateway, auth('customer')->id());

        foreach ($cartsOfSellers as $cartsOfSeller) {
            $total += $this->total($cartsOfSeller);
        }

        return $total;
    }

    public function transformCartDataForOrder(Request $request, $carts, $paymentRequestId, $paymentGateway, Seller $seller): array
    {
        return [
            'request' => [
                'customer_id' => auth('customer')->id(),
                'is_guest' => 0,
                'guest_id' => null,
                'order_note' => session('checkout.order_notes')?? null,
                'coupon_code' => session('coupon_code') ?? null,
                'address_id' => session('address_id') ?? null,
                'billing_address_id' => session('billing_address_id') ?? null,
                'payment_request_from' => $request->payment_request_from,
            ],
            'payment_method' => $paymentGateway,
            'order_status' => 'confirmed',
            'payment_status' => 'paid',
            'transaction_ref' => $paymentRequestId,
            'order_group_id' => OrderManager::gen_unique_id(),
            'new_customer_id' => auth('customer')->id(),
            'carts' => $carts,
            'seller' => $seller,
            'newCustomerRegister' => auth('customer')->user(),
        ];
    }

    public function getCartShipping(?string $cartGroupId, ?string $shippingGroupId)
    {
        return CartShipping::query()
            ->with('cart')
            ->when($cartGroupId, fn($q) => $q->where('cart_group_id', $cartGroupId))
            ->when($shippingGroupId, fn($q) => $q->where('shipping_group_id', $shippingGroupId))
            ->first();
    }

    public function couponDiscount(array $data)
    {
        $total = 0;

        if ($data['request']['coupon_code'] === null) {
            return 0;
        }

        $coupon = (new CouponService())->getCoupon($data['request']['coupon_code'], $data['seller']->id);

        if($coupon === null) {
            session()->put('coupon_used', false);
            return 0;
        }
        session()->put('coupon_used', true);

        $quantity = 0;

        foreach ($data['carts'] as $cart) {
            if ($coupon->seller_id === '0' || (is_null($coupon->seller_id) && $cart->seller_is === 'admin') || ($coupon->seller_id == $cart->seller_id && $cart->seller_is === 'seller')) {
                $product_subtotal = $cart['price'] * $cart['quantity'];
                $total += $product_subtotal;
                $quantity += $cart['quantity'];
            }
        }
        if($coupon['discount_type'] == 'quantity'){
            if ($quantity >= $coupon['min_purchase']) {
                return intdiv($quantity, $coupon['min_purchase']);
            }
            return 0;
        }
        if ($total >= $coupon['min_purchase']) {
            if ($coupon['discount_type'] === 'percentage') {
                return (($total / 100) * $coupon['discount']) > $coupon['max_discount'] ? $coupon['max_discount'] : (($total / 100) * $coupon['discount']);
            }
            return $coupon['discount'];
        }

        return 0;

    }

    public function productDiscount(array $data)
    {
        $total = $data['carts']->sum(fn($cart) => $cart->discount);
        Log::info('Product Discount', ['product_discount' => $total]);
        return $total;
    }

    public function clearCarts($carts)
    {
        foreach ($carts as $cart) {
            CartManager::cartCleanByCartGroupIds([$cart->cart_group_id]);
        }
    }
}
