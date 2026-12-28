<?php

namespace App\Http\Controllers\Web;

use App\Enums\QuoteStatus;
use App\Events\RFQApproved;
use App\Http\Controllers\Controller;
use App\Models\SourcingQuote;
use App\Services\CustomerService;
use App\Services\NotificationService;
use Brian2694\Toastr\Facades\Toastr;
use League\CommonMark\Extension\SmartPunct\Quote;

class ApproveQuotationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * Handle the approval of a sourcing quote.
     * 
     * This invokable controller method approves a quote by updating its status,
     * sends notifications, and dispatches an event for other system components.
     * 
     * @param SourcingQuote $quote The quote model to be approved
     * @return \Illuminate\Http\RedirectResponse
     */
    public function __invoke(SourcingQuote $quote, CustomerService $customerService)
    {
        try {
            // Update the quote status to approved in the database
            $quote->update(['status' => QuoteStatus::APPROVED]);
            
            // Send notification to relevant parties using the notification service
            $this->notificationService->approveQuote($quote);

            $customerService->attachCustomerToSeller($quote->rfq->customer, $quote->seller);
            
            // Dispatch event for other listeners to respond to the approval
            RFQApproved::dispatch($quote);
            
            // Display success message to the user
            Toastr::success('Sourcing Quote has been approved!');
            
            // Return to the previous page
            return back();
        } catch (\Exception $e) {
            // Handle any exceptions that occur during the approval process
            Toastr::error('Failed to approve quote. Please try again.');
            return back()->withErrors($e->getMessage());
        }
    }
}
