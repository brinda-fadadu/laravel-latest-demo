<?php

namespace App\Services;

use App\Enums\SessionKey;
use App\Traits\CalculatorTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;

class POSService
{
    use CalculatorTrait;

    public function getTotalHoldOrders(): int
    {
        $totalHoldOrders = 0;
        if (session()->has(SessionKey::CART_NAME)) {
            foreach (session(SessionKey::CART_NAME) as $item) {
                if (session()->has($item) && count(session($item)) > 1) {
                    if (isset(session($item)[0]) && is_array(session($item)[0]) && isset(session($item)[0]['customerOnHold']) && session($item)[0]['customerOnHold']) {
                        $totalHoldOrders++;
                    }
                }
            }
        }
        return $totalHoldOrders;
    }

    public function getCartNames(): array
    {
        $cartNames = [];
        if (session()->has(SessionKey::CART_NAME)) {
            foreach (session(SessionKey::CART_NAME) as $item) {
                if (session()->has($item) && count(session($item)) > 1) {
                    $cartNames[] = $item;
                }
            }
        }
        return $cartNames;
    }

    public function UpdateSessionWhenCustomerChange(string $cartId): void
    {
        if (!in_array($cartId, session(SessionKey::CART_NAME) ?? [])) {
            session()->push(SessionKey::CART_NAME, $cartId);
        }
        $cart = session(session(SessionKey::CURRENT_USER));
        $cartKeeper = [];
        if (session()->has(session(SessionKey::CURRENT_USER)) && count($cart) > 0) {
            foreach ($cart as $cartItem) {
                if (is_array($cartItem)) {
                    $cartItem['customerId'] = Str::contains($cartId, 'walking-customer') ? '0' : explode('-', $cartId)[2];
                }
                $cartKeeper[] = $cartItem;
            }
        }
        if (session(SessionKey::CURRENT_USER) != $cartId) {
            $tempCartName = [];
            foreach (session(SessionKey::CART_NAME) as $cartName) {
                if ($cartName != session(SessionKey::CURRENT_USER)) {
                    $tempCartName[] = $cartName;
                }
            }
            session()->put(SessionKey::CART_NAME, $tempCartName);
        }
        session()->forget(session(SessionKey::CURRENT_USER));
        session()->put($cartId, $cartKeeper);
        session()->put(SessionKey::CURRENT_USER, $cartId);
    }

    public function checkConditions(float $amount, float $paidAmount = null, $isPending = false): bool
    {
        $condition = false;
        $cartId = session(SessionKey::CURRENT_USER);
        if (session()->has($cartId)) {
            if (count(session()->get($cartId)) < 1) {
                Toastr::error(translate('cart_empty_warning'));
                $condition = true;
            }
        } else {
            Toastr::error(translate('cart_empty_warning'));
            $condition = true;
        }
        if ($amount <= 0) {
            Toastr::error(translate('amount_cannot_be_lees_then_0'));
            $condition = true;
        }
        if (!$isPending && !is_null($paidAmount) && $paidAmount < $amount) {
            Toastr::error(translate('paid_amount_is_less_than_total_amount'));
            $condition = true;
        }
        return $condition;
    }

    public function getCouponCalculation(object $coupon, float $totalProductPrice, float $productDiscount, float $productTax): array
    {
        $cartId = session(SessionKey::CURRENT_USER);
        $cart = session($cartId, []);

        // Step 1: Calculate subtotal after product discount
        $subtotalAfterProductDiscount = $totalProductPrice - $productDiscount;

        // Step 2: Add tax to get subtotal with tax
        $subtotalWithTax = $subtotalAfterProductDiscount + $productTax;

        // Get extra discount from session
        $extraDiscount = 0;
        $extraDiscountType = $cart['ext_discount_type'] ?? 'amount';
        $extraDiscountValue = $cart['ext_discount'] ?? 0;

        if ($extraDiscountValue > 0) {
            if ($extraDiscountType == 'percent') {
                // Extra discount is calculated on subtotal with tax
                $extraDiscount = ($subtotalWithTax * $extraDiscountValue) / 100;
            } else {
                $extraDiscount = $extraDiscountValue;
            }
        }

        // Calculate amount after extra discount
        $amountAfterExtraDiscount = $subtotalWithTax - $extraDiscount;

        // Apply coupon discount
        if ($coupon['discount_type'] === 'percentage') {
            $discount = min((($amountAfterExtraDiscount / 100) * $coupon['discount']), $coupon['max_discount']);
        } else {
            $discount = min($coupon['discount'], $amountAfterExtraDiscount);
        }

        $total = $amountAfterExtraDiscount - $discount;

        return [
            'total' => $total,
            'discount' => $discount,
            'subtotalAfterExtraDiscount' => $amountAfterExtraDiscount,
        ];
    }

    public function putCouponDataOnSession($cartId, $discount, $couponTitle, $couponBearer, $couponCode, $couponDiscountType = 'amount', $couponOriginalValue = null): void
    {
        $cart = session($cartId, collect([]));
        $cart['coupon_code'] = $couponCode;
        // Store the original percentage value if it's a percentage coupon, otherwise store the calculated amount
        $cart['coupon_discount'] = ($couponDiscountType == 'percent' && $couponOriginalValue !== null) ? $couponOriginalValue : $discount;
        $cart['coupon_discount_type'] = $couponDiscountType;
        $cart['coupon_title'] = $couponTitle;
        $cart['coupon_bearer'] = $couponBearer;
        session()->put($cartId, $cart);
    }

    public function getVariantData(string $type, array $variation, int $quantity): array
    {
        $variationData = [];
        foreach ($variation as $variant) {
            if ($type == $variant['type']) {
                $variant['qty'] -= $quantity;
            }
            $variationData[] = $variant;
        }
        return $variationData;
    }

    public function getSummaryData(): array
    {
        return [
            'cartName' => session(SessionKey::CART_NAME),
            'currentUser' => session(SessionKey::CURRENT_USER),
            'totalHoldOrders' => $this->getTotalHoldOrders(),
            'cartNames' => $this->getCartNames(),
        ];
    }
}
