<?php

namespace App\Http\Controllers\Payment_Methods;

use App\Enums\PaymentGateway;
use App\Models\PaymentRequest;
use App\Models\Seller;
use App\Models\User;
use App\Services\CartService;
use App\Services\GatewayLogService;
use App\Services\OrderNotificationService;
use App\Services\OrderService;
use App\Services\PaymentGateway\Square;
use App\Services\TransactionService;
use App\Traits\Processor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SquarePaymentController extends Controller
{
    use Processor;

    protected GatewayLogService $gatewayService;

    public function __construct(
        public Square $square, 
        public CartService $cartService, 
        public OrderService $orderService, 
        public OrderNotificationService $orderNotificationService
    )
    {
    }

    public function create(PaymentRequest $paymentRequest)
    {
        if($this->cartService->totalCartPrices(PaymentGateway::STRIPE->value) > 0) {
            return redirect()->route('checkout.stripe', ['paymentRequest' => $paymentRequest]);
        }
        
        if($this->cartService->totalCartPrices(PaymentGateway::SQUARE->value) === 0) {
            return redirect()->route('home');
        }
        return view('web-views.checkout.square', [
            'paymentRequest' => $paymentRequest,
            'appId' => $this->square->getAppId(),
            'sdkUrl' => $this->square->getSdkUrl(),
            'total' => $this->cartService->totalCartPrices(PaymentGateway::SQUARE->value),
        ]);
    }

    public function store(PaymentRequest $paymentRequest, Request $request)
    {
        $customer = User::find(auth('customer')->id());

        $this->cartService->validateSellersOnCart($customer->id);

        $merchants = $this->cartService
            ->filterItemsBasedOnSellerPaymentGateway(
                PaymentGateway::SQUARE->value, 
                $customer->id
            );

        foreach ($merchants as $merchant => $carts) {

            $seller = Seller::findOrFail($merchant);

            if(!$seller->hasSquareAccount() || !$request->filled('source_id_square')) {
                continue;
            }

            $response = $this->square->handlePayment($seller, $customer, $carts, $request);

            if (!$response) {
                return back();
            }

            $order = $this->orderService->processOrder(
                $request, 
                $carts, 
                $paymentRequest, 
                $seller, 
                PaymentGateway::SQUARE->value
            );

            (new TransactionService)->record(
                // for consistency, decode and encode again
                $order->orderDetails->pluck('product_details')->map(fn($item) => json_decode($item))->toArray(), 
                $order, 
                $response->getPayment()->getId()
            );
        }

        $paymentRequest->update([
            'is_paid' => true,
            'external_redirect_link' => route('web-payment-success'),
        ]);

        return $this->payment_response($paymentRequest, 'success');
    }
}
