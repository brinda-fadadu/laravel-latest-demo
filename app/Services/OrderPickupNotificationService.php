<?php

namespace App\Services;

use App\Events\OrderPickupEvent;
use App\Models\Order;
use App\Utils\OrderManager;
use Exception;

class OrderPickupNotificationService
{
    /**
     * Send notifications and emails for pickup orders.
     *
     * @param Order $order
     * @return void
     */
    public function sendPickUpNotificationAndMail(Order $order): void
    {
        try {
            $this->sendNotifications($order);

            if ($this->isMailEnabled()) {
                $this->sendEmails($order);
            }
        } catch (Exception $exception) {
            throw new Exception(
                "Error Processing Request: " . $exception->getMessage(),
                $exception->getCode(),
                $exception
            );
        }
    }

    /**
     * Send notifications for pickup orders.
     *
     * @param Order $order
     * @return void
     */
    private function sendNotifications(Order $order): void
    {
        // Notify seller
        event(new OrderPickupEvent(notification: (object) [
            'key'   => 'new_pickup_message',
            'type'  => 'seller',
            'order' => $order,
        ]));

        // Notify customer
        event(new OrderPickupEvent(notification: (object) [
            'key'   => $order->payment_status === 'paid' ? 'confirmed' : 'pending',
            'type'  => 'customer',
            'order' => $order,
        ]));
    }

    /**
     * Send emails for pickup orders.
     *
     * @param Order $order
     * @return void
     */
    private function sendEmails(Order $order): void
    {
        // Email for customer
        $customerEmailData = $this->buildCustomerEmailData($order);
        event(new OrderPickupEvent(email: $order->customer->email, data: $customerEmailData));

        // Email for vendor
        $vendorEmailData = $this->buildVendorEmailData($order);
        event(new OrderPickupEvent(email: $order->seller->email, data: $vendorEmailData));
    }

    /**
     * Check if mail is enabled.
     *
     * @return bool
     */
    private function isMailEnabled(): bool
    {
        $mailConfig = getWebConfig('mail_config');
        if ($mailConfig['status'] == 0) {
            $mailConfig = getWebConfig('mail_config_sendgrid');
        }
        return $mailConfig['status'] == 1;
    }

    /**
     * Build email data for the customer.
     *
     * @param Order $order
     * @return array
     */
    private function buildCustomerEmailData(Order $order): array
    {
        return [
            'subject'        => translate('Pickup Order Confirmation'),
            'title'          => translate('Pickup Order Confirmation'),
            'userType'       => 'customer',
            'templateName'   => 'order-pickup',
            'order'          => $order,
            'orderId'        => $order->id,
            'userName'       => $order->customer?->f_name,
            'shopName'       => $order->seller?->shop?->name ?? getWebConfig('company_name'),
            'shopAddress'    => $order->seller?->shop?->address,
        ];
    }

    /**
     * Build email data for the vendor.
     *
     * @param Order $order
     * @return array
     */
    private function buildVendorEmailData(Order $order): array
    {
        return [
            'subject'           => translate('New Pickup Order'),
            'title'             => translate('New Pickup Order'),
            'userType'          => 'vendor',
            'templateName'      => 'order-pickup',
            'order'             => $order,
            'orderId'           => $order->id,
            'vendorName'        => $order->seller?->f_name,
            'adminName'         => $order->seller?->name,
        ];
    }
}