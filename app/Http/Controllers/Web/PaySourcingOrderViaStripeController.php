<?php

namespace App\Http\Controllers\Web;

use App\Enums\PaymentGateway;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Seller;
use App\Models\SourcingQuote;
use App\Models\SourcingRfq;
use App\Models\User;
use App\Services\GatewayLogService;
use App\Services\PaymentGateway\Stripe;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Stripe\Exception\InvalidRequestException;

class PaySourcingOrderViaStripeController extends Controller
{
    public function __construct(public Stripe $stripe) {}

    public function create(SourcingQuote $quote, $orderId)
    {
        $order = Order::with('quote')->find($orderId);

        if($order->payment_status === 'paid') {
            return redirect()->route('sourcing.rfqs.index');
        }

        $intent = $this->stripe->setupIntents([
            'customer' => [],
            'payment_method_types' => ['card'],
        ]);

        return view('web-views.rfqs.payments.stripe', [
            'intent' => $intent,
            'stripeKey' => $this->stripe->getPublishableKey(),
            'total' => $order->order_amount / 100, // need to be careful with the amount since database is using double while stripe is using integer
            'order' => $order,
            'quote' => $quote
        ]);
    }

    public function store(SourcingQuote $quote, $orderId, Request $request)
    {
        $customer = User::find(auth('customer')->id());

        $order = Order::find($orderId);

        if ($order->payment_status === 'paid') {
            return redirect()->route('sourcing.rfqs.index');
        }

        $seller = Seller::findOrFail($order->seller_id);

        $amount = $order->order_amount;

        $gatewayService = new GatewayLogService(PaymentGateway::STRIPE->value);

        try {
            if ($seller->hasStripeAccount() && $request->filled('payment_method_id')) {
                $response = $this->stripe->handleCustomerPayment($customer, $amount, $request->payment_method_id, $seller);

                if ($response->status === 'succeeded') {

                    $gatewayService->logSuccessfulPayment($customer, [
                        'seller_id' => $seller->id,
                        'amount' => $amount,
                    ]);

                    $order->update([
                        'order_status' => 'confirmed',
                        'payment_status' => 'paid',
                        'payment_method' => PaymentGateway::STRIPE->value
                    ]);

                    //add event on order for notification and email

                    Toastr::success('Successfully paid order.');

                    return redirect()->route('sourcing.rfqs.index');

                } else {
                    $gatewayService->logFailedPayment($customer, [
                        'seller_id' => $seller->id,
                        'amount' => $amount,
                    ], 'Payment failed. Please try again.');

                    Toastr::error('Payment failed. Please try again.');

                    return back();
                }
            }
        } catch (InvalidRequestException $e) {
            $message = $e->getMessage();
            Toastr::error($message);

            $gatewayService->logFailedPayment($customer, [
                'seller_id' => $seller->id,
                'amount' => $amount,
            ], $message);

            return back();
        } catch (\Exception $e) {

            $gatewayService->logFailedPayment($customer, [
                'seller_id' => $seller->id,
                'amount' => $amount,
            ], $e->getMessage());

            Toastr::error($e->getMessage());

            return back();
        }
    }
}
