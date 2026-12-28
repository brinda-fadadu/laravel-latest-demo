<?php

namespace App\Http\Controllers\Vendor;

use App\Enums\PaymentGateway;
use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Services\GatewayLogService;
use App\Services\PaymentGateway\Stripe;
use Illuminate\Http\Request;

class StripeConnectionHandleRefreshController extends Controller
{
    protected GatewayLogService $gatewayService;

    public function __construct()
    {
        $this->gatewayService = new GatewayLogService(PaymentGateway::STRIPE->value);
    }

    public function __invoke(Stripe $stripe)
    {
        $seller = Seller::find(auth('seller')->id());

        $this->gatewayService->logFailedConnection($seller, ['finished_stripe_onboarding' => false]);

        return redirect()->away($stripe->createLink($seller->stripe_account_id)->url);

    }
}
