<?php

namespace App\Jobs;

use App\Mail\ShippingLabelPurchasedMail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendVendorLabelNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The order instance.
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
        
        if (!$order || !$order->seller || empty($order->seller->email)) {
            Log::warning("Vendor notification skipped - No valid seller email found for Order #" . ($order->id ?? 'unknown'));
            return;
        }
        
        $sellerEmail = $order->seller->email;
        
        try {
            Mail::to($sellerEmail)->send(new ShippingLabelPurchasedMail($order));
            
            if (isset($this->order->shippingLabel)) {
                $this->order->shippingLabel->shipping_label_vendor_notification_sent = true;
                $this->order->shippingLabel->save();
                
                Log::info("Shipping label vendor notification sent", [
                    'order_id' => $order->id,
                    'label_id' => $this->order->shippingLabel->id,
                    'email' => $sellerEmail
                ]);
            } else {
                Log::warning("No shipping label found for Order #{$order->id}, couldn't update notification status");
            }
        } catch (\Exception $e) {
            Log::error("Failed to send vendor shipping label notification", [
                'order_id' => $order->id ?? 'unknown',
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Determine if we should retry
            if ($this->attempts() < $this->tries) {
                $this->release(60 * $this->attempts());
            }
        }
    }
    
    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(\Throwable $exception)
    {
        Log::error("Vendor shipping label notification job failed", [
            'order_id' => $this->order->id ?? 'unknown',
            'exception' => $exception->getMessage()
        ]);
    }
}