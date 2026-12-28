<?php
namespace App\Factories;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Setting;
use App\Services\Connection\SquareGatewayHandler;
use App\Services\Connection\StripeGatewayHandler;
use InvalidArgumentException;

class PaymentGatewayFactory
{
    public function __construct(
        protected StripeGatewayHandler $stripe,
        protected SquareGatewayHandler $square
    ) {}

    public function make(Setting $gateway): PaymentGatewayInterface
    {
        return match ($gateway->key_name) {
            'stripe' => $this->stripe,
            'square' => $this->square,
            default => throw new InvalidArgumentException('Unsupported payment gateway')
        };
    }
}