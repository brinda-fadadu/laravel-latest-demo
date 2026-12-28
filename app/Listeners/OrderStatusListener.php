<?php

namespace App\Listeners;

use App\Events\OrderStatusEvent;
use App\Traits\EmailTemplateTrait;
use App\Traits\PushNotificationTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class OrderStatusListener
{
    use PushNotificationTrait, EmailTemplateTrait;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderStatusEvent $event): void
    {
        $this->sendNotification($event);

        if(!$this->shouldSendEmail($event->key)) {
            return;
        }

        $orderStatusDescription = $this->getOrderStatusDescription($event->key);

        $this->sendingMail(
            sendMailTo: $event->order->customer->email,
            userType: $event->type,
            templateName: 'order-status-update',
            data: [
                'subject' => 'Order Status Updated',
                'order' => $event->order,
                'user' => $event->order->customer,
                'userName' => $event->order->customer->f_name . ' ' . $event->order->customer->l_name,
                'orderId' => $event->order->id,
                'shopName' => $event->order->seller->shop->name,
                'orderStatusDescription' => $orderStatusDescription
            ]
        );
        
    }

    private function sendNotification(OrderStatusEvent $event): void
    {
        $key = $event->key;
        $type = $event->type;
        $order = $event->order;
        $this->sendOrderNotification(key: $key, type: $type, order: $order);
    }

    private function shouldSendEmail(string $key): bool
    {
        $emailTriggers = [
            'processing',
            'out_for_delivery',
            'delivered',
            'canceled',
            'returned',
            'failed'
        ];

        return in_array($key, $emailTriggers);
    }

    private function getOrderStatusDescription(string $key): string
    {
        $descriptions = [
            'processing'        => 'is being processed.',
            'out_for_delivery'  => 'is out for delivery!',
            'delivered'         => 'has been delivered!',
            'canceled'          => 'has been canceled.',
            'returned'          => 'has been returned.',
            'failed'            => 'has failed.'
        ];

        return $descriptions[$key] ?? '';
    }
}
