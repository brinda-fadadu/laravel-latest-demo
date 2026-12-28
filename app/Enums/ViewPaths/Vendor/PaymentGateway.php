<?php

namespace App\Enums\ViewPaths\Vendor;

enum PaymentGateway
{
    const CONNECT_PAYMENT_GATEWAY = [
        URI => 'payment-gateways',
    ];

    const DISCONNECT_PAYMENT_GATEWAY = [
        URI => 'payment-gateways',
    ];
}