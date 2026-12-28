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
use App\Services\PaymentGateway\Square;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Square\Exceptions\SquareApiException;

class PaySourcingOrderViaSquareController extends Controller
{
    public function __construct(public Square $square) {}

    public function create(SourcingQuote $quote, $orderId)
    {
        $order = Order::with('quote')->find($orderId);

        if ($order->payment_status === 'paid') {
            return redirect()->route('sourcing.rfqs.index');
        }

        return view('web-views.rfqs.payments.square', [
            'appId' => $this->square->getAppId(),
            'sdkUrl' => $this->square->getSdkUrl(),
            'total' => $order->order_amount,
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

        $gatewayService = new GatewayLogService(PaymentGateway::SQUARE->value);

        try {

            if ($seller->hasSquareAccount() && $request->filled('source_id_square')) {

                $this->square->handleCustomerOnDeveloperAccount($customer, $request);
                $response = $this->square->handleCustomerPayment($customer, $amount, $seller);

                if ($response->getPayment()->getStatus() === 'COMPLETED') {

                    $gatewayService->logSuccessfulPayment($customer, [
                        'seller_id' => $seller->id,
                        'amount' => $amount,
                    ]);

                    $order->update([
                        'order_status' => 'confirmed',
                        'payment_status' => 'paid',
                        'payment_method' => PaymentGateway::SQUARE->value
                    ]);

                    //add event here for order notification and mail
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
        } catch (SquareApiException $e) {
            $message = json_decode($e->getErrors()[0], true)['detail'];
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
