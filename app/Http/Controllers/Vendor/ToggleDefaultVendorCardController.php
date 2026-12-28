<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\VendorCard;
use App\Services\PaymentGateway\Stripe;
use App\Services\VendorService;
use Illuminate\Http\Request;

class ToggleDefaultVendorCardController extends Controller
{
    public function __construct(private VendorService $vendorService, private Stripe $stripe)
    {
        
    }
    public function __invoke(VendorCard $vendorCard)
    {
        $vendor = Seller::find(auth('seller')->id());

        $this->vendorService->makeDefaultPaymentMethod($vendor, $vendorCard);

        $this->stripe->updateCustomerDefaultPaymentMethod($vendor->stripe_customer_id, $vendorCard->payment_method_id);

        return back();
    }
}
