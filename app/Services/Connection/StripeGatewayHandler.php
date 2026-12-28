<?php

namespace App\Services\Connection;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\PaymentGateway;
use App\Models\Seller;
use App\Models\Setting;
use App\Services\PaymentGateway\Stripe;

class StripeGatewayHandler implements PaymentGatewayInterface
{
    public function __construct(protected Stripe $stripe) {}

    public function store(Seller $seller): string
    {
        $account = $this->stripe->createAccount();

        $seller->update([
            'stripe_account_id' => $account->id
        ]);

        return $this->stripe->createLink($account->id)->url;
    }

    public function destroy(Seller $seller): void
    {
        if ($seller->hasStripeAccount()) {
            $this->stripe->deleteAccount();

            $seller->update([
                'stripe_account_id' => null,
                'finished_stripe_onboarding' => 0,
            ]);
        }

        if($seller->isRegisteredAsCustomer()) {

            $this->stripe->deleteCustomerAccount($seller->stripe_customer_id);

            $seller->update([
                'stripe_customer_id' => null
            ]);
        }
    }
}