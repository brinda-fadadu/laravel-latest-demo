<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Contracts\Repositories\CouponRepositoryInterface;
use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Contracts\Repositories\DigitalProductVariationRepositoryInterface;
use App\Contracts\Repositories\OrderDetailRepositoryInterface;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Contracts\Repositories\StorageRepositoryInterface;
use App\Contracts\Repositories\VendorRepositoryInterface;
use App\Enums\SessionKey;
use App\Enums\ViewPaths\Vendor\POSOrder;
use App\Events\DigitalProductDownloadEvent;
use App\Http\Controllers\BaseController;
use App\Repositories\ShippingAddressRepository;
use App\Services\CartService;
use App\Services\OrderDetailsService;
use App\Services\OrderService;
use App\Services\PaymentGateway\Stripe;
use App\Services\POSService;
use App\Services\TransactionService;
use App\Traits\CalculatorTrait;
use App\Traits\CustomerTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class POSOrderController extends BaseController
{
    use CustomerTrait;
    use CalculatorTrait;


    /**
     * @param ProductRepositoryInterface $productRepo
     * @param CustomerRepositoryInterface $customerRepo
     * @param OrderRepositoryInterface $orderRepo
     * @param OrderDetailRepositoryInterface $orderDetailRepo
     * @param VendorRepositoryInterface $vendorRepo
     * @param DigitalProductVariationRepositoryInterface $digitalProductVariationRepo
     * @param StorageRepositoryInterface $storageRepo
     * @param POSService $POSService
     * @param CartService $cartService
     * @param OrderDetailsService $orderDetailsService
     * @param OrderService $orderService
     */
    public function __construct(
        private readonly ProductRepositoryInterface                 $productRepo,
        private readonly CustomerRepositoryInterface                $customerRepo,
        private readonly OrderRepositoryInterface                   $orderRepo,
        private readonly OrderDetailRepositoryInterface             $orderDetailRepo,
        private readonly VendorRepositoryInterface                  $vendorRepo,
        private readonly DigitalProductVariationRepositoryInterface $digitalProductVariationRepo,
        private readonly StorageRepositoryInterface                 $storageRepo,
        private readonly POSService                                 $POSService,
        private readonly CartService                                $cartService,
        private readonly OrderDetailsService                        $orderDetailsService,
        private readonly OrderService                               $orderService,
        private readonly ShippingAddressRepository                  $shippingAddressRepository,
        private readonly CouponRepositoryInterface                  $couponRepo,
    )
    {
    }

    /**
     * @param Request|null $request
     * @param string|null $type
     * @return View|Collection|LengthAwarePaginator|callable|RedirectResponse|null
     */
    public function index(?Request $request, string $type = null): View|Collection|LengthAwarePaginator|null|callable|RedirectResponse
    {
        return $this->getOrderDetails(id: $type);
    }

    /**
     * @param string $id
     * @return View|RedirectResponse
     */
    public function getOrderDetails(string $id): View|RedirectResponse
    {
        $vendorId = auth('seller')->id();
        $vendor = $this->vendorRepo->getFirstWhere(params: ['id' => $vendorId]);
        $getPOSStatus = getWebConfig('seller_pos');
        if ($vendor['pos_status'] == 0 || $getPOSStatus == 0) {
            Toastr::warning(translate('access_denied!!'));
            return redirect()->back();
        }
        $order = $this->orderRepo->getFirstWhere(params: ['id' => $id], relations: ['details', 'shipping', 'seller']);
        
        return view(POSOrder::ORDER_DETAILS[VIEW], compact('order'));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function placeOrder(Request $request, TransactionService $transactionService): JsonResponse
    {
        $amount = $request['amount'];
        $isPending = $request['pending_order'] === 'on' ? true : false;
        $paidAmount = $request['type'] == 'cash' ? ($request['paid_amount'] ?? 0) : null;
        $cartId = session(SessionKey::CURRENT_USER);
        $condition = $this->POSService->checkConditions(amount: $amount, paidAmount: $paidAmount, isPending: $isPending);
        if ($condition == 'true') {
            return response()->json();
        }
        if ($condition == 'true') {
            return response()->json();
        }
        $userId = $this->cartService->getUserId();
        if ($request['type'] == 'wallet' && $userId != 0) {
            $customerBalance = $this->customerRepo->getFirstWhere(params: ['id' => $userId]) ?? 0;
            if ($customerBalance['wallet_balance'] >= $amount) {
                $this->createWalletTransaction(user_id: $userId, amount: floatval($amount), transaction_type: 'order_place', reference: 'order_place_in_pos');
            } else {
                Toastr::error(translate('need_Sufficient_Amount_Balance'));
                return response()->json();
            }
        }
        $checkProductTypeDigital = $this->cartService->checkProductTypeDigital(cartId: $cartId);
        if ($userId == 0 && $checkProductTypeDigital) {
            return response()->json(['checkProductTypeForWalkingCustomer' => true, 'message' => translate('To_order_digital_product') . ',' . translate('_kindly_fill_up_the_“Add_New_Customer”_form') . '.']);
        }

        $shippingAddress = $this->shippingAddressRepository->getFirstWhere(['customer_id' => $userId, 'is_billing' => 0]);
        $billingAddress = $this->shippingAddressRepository->getFirstWhere(['customer_id' => $userId, 'is_billing' => 1]);

        $cart = session($cartId);
        
        // Get cart data with correct calculations (including coupon discount)
        // We need to calculate the cart data to get the correct coupon discount amount
        $cartController = app(\App\Http\Controllers\Vendor\POS\CartController::class);
        $cartData = $cartController->getCartData(cartName: $cartId);
        
        // Update cart with calculated coupon discount amount
        if (isset($cartData['couponDiscount'])) {
            $cart['coupon_discount_calculated'] = $cartData['couponDiscount'];
        }
        
        $orderId = 100000 + $this->orderRepo->getList()->count() + 1;
        $order = $this->orderRepo->getFirstWhere(params: ['id' => $orderId]);
        if ($order) {
            $orderId = $this->orderRepo->getList(orderBy: ['id' => 'DESC'])->first()->id + 1;
        }

        foreach ($cart as $item) {
            if (is_array($item)) {
                $product = $this->productRepo->getFirstWhere(params: ['id' => $item['id']], relations: ['clearanceSale' => function ($query) {
                    return $query->active();
                }]);
                if ($product) {
                    $tax = $this->getTaxAmount($item['price'], $product['tax']);
                    $price = $product['tax_model'] == 'include' ? $item['price'] : $item['price'];

                    $digitalProductVariation = $this->digitalProductVariationRepo->getFirstWhere(params: ['product_id' => $item['id'], 'variant_key' => $item['variant']], relations: ['storage']);
                    if ($product['product_type'] == 'digital' && $digitalProductVariation) {
                        $price = $product['tax_model'] == 'include' ? $digitalProductVariation['price'] : $digitalProductVariation['price'];

                        if ($product['digital_product_type'] == 'ready_product') {
                            $getStoragePath = $this->storageRepo->getFirstWhere(params: [
                                'data_id' => $digitalProductVariation['id'],
                                "data_type" => "App\Models\DigitalProductVariation",
                            ]);
                            $product['digital_file_ready'] = $digitalProductVariation['file'];
                            $product['storage_path'] = $getStoragePath ? $getStoragePath['value'] : 'public';
                        }
                    } elseif ($product['digital_product_type'] == 'ready_product' && !empty($product['digital_file_ready'])) {
                        $product['storage_path'] = $product['digital_file_ready_storage_type'] ?? 'public';
                    }

                    $orderDetail = $this->orderDetailsService->getPOSOrderDetailsData(
                        orderId: $orderId, item: $item,
                        product: $product, price: $price, tax: $tax
                    );

                    if ($item['variant'] != null) {
                        $type = $item['variant'];
                        $variantStore = [];
                        foreach (json_decode($product['variation'], true) as $variant) {
                            if ($type == $variant['type']) {
                                $variant['qty'] -= $item['quantity'];
                            }
                            $variantStore[] = $variant;
                        }
                        $this->productRepo->update(id: $product['id'], data: ['variation' => json_encode($variantStore)]);
                    }

                    if ($product['product_type'] == 'physical'|| $product['product_type'] == 'wholesale') {
                        $currentStock = $product['current_stock'] - $item['quantity'];
                        $this->productRepo->update(id: $product['id'], data: ['current_stock' => $currentStock]);
                    }
                    $this->orderDetailRepo->add(data: $orderDetail);
                }
            }
        }

        $order = $this->orderService->getPOSOrderData(
            orderId: $orderId,
            cart: $cart,
            amount: $amount,
            paidAmount: $request['type'] == 'cash' ? $paidAmount : $amount,
            paymentType: $request['type'],
            addedBy: 'seller',
            userId: $userId,
            feeAmount: $request['fee_amount'] ?? 0,
            notes: $request['notes'] ?? null,
            shipping_address: $shippingAddress ?? null,
            billing_address: $billingAddress ?? $shippingAddress ?? null
        );
        $saveOrder = $this->orderRepo->add(data: $order);
        if ($checkProductTypeDigital) {
            $order = $this->orderRepo->getFirstWhere(params: ['id' => $orderId], relations: ['details.productAllStatus']);
            $data = [
                'userName' => $order->customer->f_name,
                'userType' => 'customer',
                'templateName' => 'digital-product-download',
                'order' => $order,
                'subject' => translate('download_Digital_Product'),
                'title' => translate('Congratulations') . '!',
                'emailId' => $order->customer['email'],

            ];
            event(new DigitalProductDownloadEvent(email: $order->customer['email'], data: $data));
        }


        $seller = auth('seller')->user();
        $transactionService->chargeWholesaleFee($seller, $cart, $saveOrder);

        session()->forget($cartId);
        session(['last_order' => $orderId]);
        $this->cartService->getNewCartId();

        Toastr::success(translate('order_placed_successfully'));
        return response()->json();
    }

    public function cancelOrder(Request $request): JsonResponse
    {
        session()->remove($request['cart_id']);
        $totalHoldOrders = $this->POSService->getTotalHoldOrders();
        $cartNames = $this->POSService->getCartNames();
        $cartItems = $this->getHoldOrderCalculationData(cartNames: $cartNames);
        return response()->json([
            'message' => $request['cart_id'] . ' ' . translate('order_is_cancel'),
            'status' => 'success',
            'view' => view(POSOrder::CANCEL_ORDER[VIEW], compact('cartItems', 'totalHoldOrders'))->render(),
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getAllHoldOrdersView(Request $request): JsonResponse
    {
        $cartNames = $this->POSService->getCartNames();
        $cartItems = $this->getHoldOrderCalculationData(cartNames: $cartNames);
        $totalHoldOrders = $this->POSService->getTotalHoldOrders();
        if (!empty($request['customer'])) {
            $searchValue = strtolower($request['customer']);
            $filteredItems = collect($cartItems)->filter(function ($item) use ($searchValue) {
                return str_contains(strtolower($item['customerName']), $searchValue) !== false;
            });
            $cartItems = $filteredItems->all();
        }
        return response()->json([
            'flag' => 'inactive',
            'totalHoldOrders' => $totalHoldOrders,
            'view' => view(POSOrder::HOLD_ORDERS[VIEW], compact('totalHoldOrders', 'cartItems'))->render(),
        ]);
    }

    /**
     * @param array $cartNames
     * @return array
     */
    protected function getHoldOrderCalculationData(array $cartNames): array
    {
        $CustomerCartData = [];
        foreach ($cartNames as $cartId) {
            $CustomerData = $this->getCustomerCartData(cartName: $cartId);
            $CartItemData = $this->calculateCartItemsData(cartName: $cartId, customerCartData: $CustomerData);
            $CustomerCartData[$cartId] = array_merge($CustomerData[$cartId], $CartItemData);
        }
        return $CustomerCartData;
    }

    /**
     * @param string $cartName
     * @return array
     */
    protected function getCustomerCartData(string $cartName): array
    {
        $customerCartData = [];
        if (Str::contains($cartName, 'walking-customer')) {
            $currentCustomerInfo = [
                'customerName' => 'Walking Customer',
                'customerPhone' => "",
            ];
            $customerId = 0;
        } else {
            $customerId = explode('-', $cartName)[2];
            $currentCustomerData = $this->customerRepo->getFirstWhere(params: ['id' => $customerId]);
            $currentCustomerInfo = $this->cartService->getCustomerInfo(currentCustomerData: $currentCustomerData, customerId: $customerId);
        }
        $customerCartData[$cartName] = [
            'customerName' => $currentCustomerInfo['customerName'],
            'customerPhone' => $currentCustomerInfo['customerPhone'],
            'customerId' => $customerId,
        ];
        return $customerCartData;
    }


    protected function calculateCartItemsData(string $cartName, array $customerCartData): array
    {
        $cartItemValue = [];
        $subTotalCalculation = [
            'countItem' => 0,
            'totalQuantity' => 0,
            'taxCalculate' => 0,
            'totalTaxShow' => 0,
            'totalTax' => 0,
            'totalIncludeTax' => 0,
            'subtotal' => 0,
            'discountOnProduct' => 0,
            'productSubtotal' => 0,
        ];
        if (session()->get($cartName)) {
            foreach (session()->get($cartName) as $cartItem) {
                if (is_array($cartItem)) {
                    $product = $this->productRepo->getFirstWhere(params: ['id' => $cartItem['id']], relations: ['clearanceSale' => function ($query) {
                        return $query->active();
                    }]);
                    $cartSubTotalCalculation = $this->cartService->getCartSubtotalCalculation(
                        product: $product,
                        cartItem: $cartItem,
                        calculation: $subTotalCalculation
                    );
                    if ($cartItem['customerId'] == $customerCartData[$cartName]['customerId']) {
                        $cartItem['productSubtotal'] = $cartSubTotalCalculation['productSubtotal'];
                        $subTotalCalculation['customerOnHold'] = $cartItem['customerOnHold'];
                        $cartItemValue[] = $cartItem;

                        $subTotalCalculation['countItem'] += $cartSubTotalCalculation['countItem'];
                        $subTotalCalculation['totalQuantity'] += $cartSubTotalCalculation['totalQuantity'];
                        $subTotalCalculation['taxCalculate'] += $cartSubTotalCalculation['taxCalculate'];
                        $subTotalCalculation['totalTaxShow'] += $cartSubTotalCalculation['totalTaxShow'];
                        $subTotalCalculation['totalTax'] += $cartSubTotalCalculation['totalTax'];
                        $subTotalCalculation['totalIncludeTax'] += $cartSubTotalCalculation['totalIncludeTax'];
                        $subTotalCalculation['productSubtotal'] += $cartSubTotalCalculation['productSubtotal'];
                        $subTotalCalculation['subtotal'] += $cartSubTotalCalculation['subtotal'];
                        $subTotalCalculation['discountOnProduct'] += $cartSubTotalCalculation['discountOnProduct'];
                    }
                }
            }
        }
        $totalCalculation = $this->cartService->getTotalCalculation(
            subTotalCalculation: $subTotalCalculation, cartName: $cartName
        );

        $cart = session($cartName, []);
        $feeAmount = $cart['fee_amount'] ?? 0;

        $baseAmount = $subTotalCalculation['subtotal'] + $subTotalCalculation['discountOnProduct'];
        $itemDiscountAmount = $subTotalCalculation['discountOnProduct'];

        $subtotalAfterProductDiscount = $baseAmount - $itemDiscountAmount;

        // Add fees and delivery before tax calculation
        $subtotalWithFee = $subtotalAfterProductDiscount + $feeAmount;

        // Calculate tax on products + fees + delivery
        // First, get tax on products (already calculated - only for exclude tax model)
        $productTaxAmount = $subTotalCalculation['totalTax'];
        
        // Calculate tax on fees and delivery charges
        // Only apply tax on fees if products have excluded tax (taxAmount > 0)
        $taxOnFees = 0;
        if ($productTaxAmount > 0 && $subtotalAfterProductDiscount > 0 && $feeAmount > 0) {
            // Calculate effective tax rate from products (as percentage)
            $effectiveTaxRate = ($productTaxAmount / $subtotalAfterProductDiscount) * 100;
            // Apply tax rate to fees and delivery charges
            $taxOnFees = $this->getTaxAmount($feeAmount, $effectiveTaxRate);
        }
        
        // Total tax = product tax + tax on fees/delivery
        // Note: If tax_model is 'include', productTaxAmount is 0, so no additional tax on fees
        $taxAmount = $productTaxAmount + $taxOnFees;
        $subtotalWithTax = $subtotalWithFee + $taxAmount;

        // Recalculate extra discount on the new subtotalWithTax (with fees and tax on fees)
        // This is necessary because getTotalCalculation() calculated it before fees were added
        $extraDiscount = $cart['ext_discount'] ?? 0;
        $extraDiscountType = $cart['ext_discount_type'] ?? 'amount';
        
        if ($extraDiscountType == 'percent' && $extraDiscount > 0) {
            // Recalculate extra discount on subtotal with fees and tax
            $extraDiscountAmount = ($subtotalWithTax * $extraDiscount) / 100;
        } else {
            // For amount-based discount, use the value from getTotalCalculation
            $extraDiscountAmount = $totalCalculation['extraDiscount'];
        }
        
        $subtotalAfterExtra = $subtotalWithTax - $extraDiscountAmount;

        // Recalculate coupon discount on the new subtotalAfterExtra (with fees and tax on fees)
        // This is necessary because getTotalCalculation() calculated it before fees were added
        $couponDiscount = $cart['coupon_discount'] ?? 0;
        $couponDiscountType = $cart['coupon_discount_type'] ?? 'amount';
        
        if (is_numeric($couponDiscount) && $couponDiscount > 0) {
            if ($couponDiscountType == 'percent') {
                // Recalculate coupon discount on subtotal after extra discount (with fees)
                $couponDiscountAmount = ($subtotalAfterExtra * $couponDiscount) / 100;
            } else {
                // For amount-based discount, use the value from getTotalCalculation
                $couponDiscountAmount = $totalCalculation['couponDiscount'];
            }
        } else {
            $couponDiscountAmount = 0;
        }
        
        $subtotalAfterCoupon = $subtotalAfterExtra - $couponDiscountAmount;

        $finalTotal = $subtotalAfterCoupon;

        return [
            'countItem' => $subTotalCalculation['countItem'],
            'total' => $finalTotal,
            'subtotal' => $subtotalWithFee,
            'taxCalculate' => $subTotalCalculation['taxCalculate'],
            'totalTaxShow' => $subTotalCalculation['totalTaxShow'],
            'totalTax' => $taxAmount,
            'discountOnProduct' => $itemDiscountAmount,
            'productSubtotal' => $subTotalCalculation['productSubtotal'],
            'cartItemValue' => $cartItemValue,
            'couponDiscount' => $couponDiscountAmount,
            'extraDiscount' => $extraDiscountAmount,
            'customerOnHold' => $subTotalCalculation['customerOnHold'] ?? false,
            'feeAmount' => $feeAmount,
        ];
    }

}
