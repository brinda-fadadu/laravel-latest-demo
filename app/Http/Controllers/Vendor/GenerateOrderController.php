<?php

namespace App\Http\Controllers\Vendor;

use App\Events\OrderPlacedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\GenerateOrderRequest;
use App\Mail\OrderPending;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatusHistoryLog;
use App\Models\OrderTransaction;
use App\Models\Product;
use App\Models\ShippingAddress;
use App\Models\SourcingQuote;
use App\Repositories\NotificationRepository;
use App\Traits\PushNotificationTrait;
use App\Traits\StorageTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Mail;

class GenerateOrderController extends Controller
{
    use StorageTrait, PushNotificationTrait;

    public function __construct(private bool $isPaid = false) {}

    public function create(SourcingQuote $quote)
    {
        $products = Product::where('user_id', auth('seller')->id())->get();

        return view('vendor-views.quote.orders.create',[
            'quote' => $quote,
            'products' => $products
        ]);
    }
    
    public function store(SourcingQuote $quote, GenerateOrderRequest $request, NotificationRepository $notificationRepo) 
    {
        if(!$quote->is_approved) {
            Toastr::error(translate('Unable to generate order. Quote is not yet approved!'));
            return back();
        }

        if($quote->hasGeneratedOrder()) {
            Toastr::success('Order for this request has already created!');
            return back();
        }

        try {
            $shippingAddress = ShippingAddress::query()
                ->where('customer_id', $quote->rfq->customer->id)
                ->where('is_default', 1)
                ->first();

            $order = Order::create([
                'customer_id' => $quote->rfq->customer->id,
                'is_guest' => 0,
                'customer_type' => 'customer',
                'order_status' => 'pending',
                'payment_status' => $this->isPaid ? 'paid' : 'unpaid',
                'transaction_ref' => null,
                'order_amount' => $request->order_amount,
                'paid_amount' => 0,
                'admin_commission' => 0,
                'shipping_address' => $shippingAddress?->id,
                'shipping_address_data' => $shippingAddress ?? null,
                'sourcing_quote_id' => $quote->id,
                'seller_id' => $quote->seller_id,
                'seller_is' => 'seller',
                'discount_amount' => $request->discount_amount ?? 0,
                'rate_amount' => $request->rate_amount
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $quote->product_id,
                'seller_id' => $quote->seller_id,
                'product_details' => $quote->product,
                'qty' => 1, // since this is a bulk order and price is already computed
                'delivery_status' => 'pending',
                'payment_status' => $this->isPaid ? 'paid' : 'unpaid',
                'price' => $quote->price
            ]);

            OrderTransaction::create([
                'seller_id' => $quote->seller_id,
                'seller_is' => 'seller',
                'order_amount' => $request->order_amount,
                'received_by' => 'admin',
                'status' => 'hold',
                'customer_id' => $quote->rfq->customer->id,
                'payment_method' => null,
                'transaction_id' => null,
                'order_id' => $order->id
            ]);

            OrderStatusHistoryLog::create([
                'order_id' => $order->id,
                'status' => 'UNKNOWN',
                'status_details' => translate('Order_Placed_Successfully'),
                'created_by' => auth('customer')->check() ? $quote->rfq->customer->id : null
            ]);

            $notification = $notificationRepo->add([
                'title' => 'Pending Order',
                'description' => 'Seller has created new order for your Request #' . $quote->rfq->id . ' regarding "' . $quote->rfq->product_name . '". Please review the details.',
                'image' => $quote->full_path ?? null,
                'sent_by_role' => 'seller',
                'sent_to' => $quote->rfq->customer_id,
                'sent_by' => $quote->seller_id,
                'notification_count' => 1,
                'link' => '/account-order-details?id=' . $order->id,
                'status' => 1,
            ]);

            $this->sendPushNotificationToTopic($notification);

            Mail::to($order->customer)->send(new OrderPending($order));

        } catch (\Exception $e) {
            Toastr::error($e->getMessage());
        }

        Toastr::success('Successfully generated order from sourcing!');

        return redirect()->route('vendor.sourcing.quote.index');
    }
}
