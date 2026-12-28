<?php

namespace App\Services;

use App\Enums\PaymentGateway;
use App\Enums\TransactionType;
use App\Models\BusinessSetting;
use App\Models\Order;
use App\Models\Product;
use App\Models\Seller;
use App\Models\ShippingLabel;
use App\Models\Transaction;
use App\Services\PaymentGateway\Stripe;
use Illuminate\Http\Request;

class TransactionService
{
    public function record(array $products, Order $order, ?string $paymentId = null): Transaction
    {
        $seller = Seller::findOrFail($order->seller_id);

        $sellerGateway = $seller->hasStripeAccount() ? $seller->stripe_account_id : null;

        $paymentMethod = $seller->hasStripeAccount() ? PaymentGateway::STRIPE->value : null;

        if($seller->hasSquareAccount()) {

            $sellerGateway = $seller->square->merchant_id;

            $paymentMethod = PaymentGateway::SQUARE->value;
        }

        return Transaction::create([
            'order_id' => $order->id,
            'payer_id' => auth('customer')->id(),
            'payment_for' => json_encode($products),
            'amount' => $order->order_amount,
            'paid_to' => $sellerGateway,
            'payment_status' => 'paid',
            'payment_method' =>  $paymentMethod,
            'transaction_type' => TransactionType::SALE->value,
            'payment_receiver_id' => $seller->id,
            'payment_id' => $paymentId
        ]);
    }

    public function chargeProcessingFee(Seller $seller, Order $order)
    {
        $salesCommission = BusinessSetting::query()
            ->where('type', 'sales_commission')
            ->first()
            ->value;

        if ($salesCommission) {
            $salesCommission = $salesCommission / 100;
        }

        $amount = ($order->order_amount - $order->shipping_cost) * $salesCommission;

        Transaction::create([
            'name' => 'Processing Fee',
            'description' => '5% fee off each product purchase',
            'payer_id' => $seller->id,
            'amount' => -$amount,
            'transaction_type' => TransactionType::FEE->value,
            'subject_id' => $order->id,
            'subject_type' => get_class($order),
            'payment_status' => 'unsettled',
        ]);
    }

    public function chargeListingFee(Seller $seller, Product $product)
    {
        $amount = 0.20;

        Transaction::create([
            'name' => 'Listing Fee ($0.20 USD)',
            'description' => '$0.20 USD per listing',
            'payer_id' => $seller->id,
            'amount' => -$amount,
            'transaction_type' => TransactionType::FEE->value,
            'subject_id' => $product->id,
            'subject_type' => get_class($product),
            'payment_status' => 'unsettled',
        ]);
    }

    public function chargeShippingLabels(Seller $seller, ShippingLabel $shippingLabel)
    {
        $amount = $shippingLabel->total_cost ?? 0;

        $transaction = Transaction::create([
            'name' => 'Purchasing Shipping Labels',
            'description' => 'Fee based on per shipping label',
            'payer_id' => $seller->id,
            'amount' => -$amount,
            'transaction_type' => TransactionType::FEE->value,
            'subject_id' => $shippingLabel->id,
            'subject_type' => get_class($shippingLabel),
            'payment_status' => 'unsettled',
        ]);

        $payment = (new Stripe())->settlePayment($seller, $amount);

        if($payment->status === 'succeeded') {
            
            $this->recordPayment($seller, $amount);

            $this->markAsSettled($transaction);
        }

    }

    public function chargeWholesaleFee(Seller $seller, $cart, Order $order)
    {
        $wholesaleProcessingFee = app('App\Services\BusinessSettingService')
            ->wholesaleProcessingFee();

        $subtotal = 0;
        $productDiscount = 0;

        foreach ($cart as $item) {
            if (is_array($item) && $item['productType'] === 'wholesale') {
                $subtotal += ($item['price'] * $item['quantity']);
                $productDiscount += $item['discount'];
            }
        }

        $total = ($subtotal - $productDiscount) * $wholesaleProcessingFee;

        if($subtotal > 0) {
            $transaction = Transaction::create([
                'name' => 'Wholesale Fee',
                'description' => 'Fee based on wholesale fee',
                'payer_id' => $seller->id,
                'amount' => -$total,
                'transaction_type' => TransactionType::FEE->value,
                'subject_id' => $order->id,
                'subject_type' => get_class($order),
                'payment_status' => 'unsettled',
            ]);
        }

        if($total > .50) {
            $payment = (new Stripe())->settlePayment($seller, $total);

            if ($payment->status === 'succeeded') {

                $this->recordPayment($seller, $total);

                $this->markAsSettled($transaction);
            }
        }
    }

    public function recordPayment(Seller $seller, $amount)
    {
        $card = $seller->cards()->default()->first();

        return Transaction::create([
            'name' => 'Card Payment',
            'description' => ucfirst($card->brand) . ' ending ' . $card->last_4,
            'payer_id' => $seller->id,
            'amount' => $amount,
            'transaction_type' => TransactionType::PAYMENT->value,
            'payment_status' => 'paid',
            'subject_type' => get_class($card),
            'subject_id' => $card->id
        ]);
    }

    public function markAsSettled(Transaction $transaction)
    {
        $transaction->update([
            'payment_status' => 'paid'
        ]);
    }

    public function totalExpenses(?Seller $seller, ?Request $request): float
    {
        $search = $request->input('search', null);
        return abs(Transaction::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($seller !== null, fn($query) => $query->where('payer_id', $seller->id))
            ->whereIn('transaction_type', [TransactionType::FEE->value])
            ->filterByDateRange($request?->input('date_type', 'this_year'), $request)
            ->sum('amount'));
    }

    public function getOrderTransaction($order)
    {
        return Transaction::where('order_id', $order->id)
            ->where('transaction_type', 'sale')
            ->first();
    }
}