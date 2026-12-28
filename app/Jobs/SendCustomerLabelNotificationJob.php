<?php

namespace App\Jobs;

use App\Mail\CustomerShippingLabelMail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendCustomerLabelNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The shipping label instance.
     *
     * @var \App\Models\Order
     */
    protected $order;

    /**
     * Number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 60;

    /**
     * Create a new job instance.
     *
     * @param  \App\Models\Order  $order
     * @return void
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->onQueue('emails');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $order = $this->order;
        
        if (!$order || !isset($order->customer) || empty($order->customer['email'])) {
            Log::warning("Customer notification skipped - No valid customer email found for Order #" . ($order->id ?? 'unknown'));
            return;
        }
        
        $customerEmail = $order->customer['email'];

        try {
            Mail::to($customerEmail)->send(new CustomerShippingLabelMail($order));
            
            $this->order->shippingLabel->shipping_label_customer_notification_sent = true;
            $this->order->shippingLabel->save();
            
            Log::info("Shipping label customer notification sent", [
                'order_id' => $order->id,
                'label_id' => $this->order->shippingLabel->id ?? 'unknown',
                'email' => $customerEmail
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to send customer shipping label notification", [
                'order_id' => $order->id ?? 'unknown',
                'label_id' => $this->order->shippingLabel->id ?? 'unknown',
                'exception' => $e->getMessage()
            ]);
            
            // Determine if we should retry
            if ($this->attempts() < $this->tries) {
                $this->release(60 * $this->attempts());
            }
        }
    }
}