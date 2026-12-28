<?php

namespace App\Http\Controllers\Vendor;

use App\Actions\Sourcing\DestroyQuote;
use App\Actions\Sourcing\GetQuote;
use App\Actions\Sourcing\GetQuotes;
use App\Actions\Sourcing\GetRfqProducts;
use App\Contracts\Repositories\SourceQuotesRepositoryInterface;
use App\Http\Requests\Admin\NotificationRequest;
use App\Services\NotificationService;
use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\SourcingQuoteRequest;
use App\Actions\Sourcing\CreateQuote;
use App\Events\QuoteStatusUpdateEvent;
use App\Traits\PushNotificationTrait;
use App\Actions\Sourcing\UpdateQuote;
use App\Enums\QuoteStatus;
use Illuminate\Http\Request;
use App\Models\SourcingRfq;
use App\Models\SourcingQuote;

class QuoteController extends Controller
{
    use PushNotificationTrait;

    public function __construct(
        private readonly SourceQuotesRepositoryInterface $quotesRepo,
        private readonly NotificationRepositoryInterface $notificationRepo,
        private readonly NotificationService             $notificationService,
    )
    {

    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sellerId = auth('seller')->user()->id;
        $quotes = GetQuotes::run($sellerId, $request);

        return View('vendor-views.quote.index',compact('quotes'));
    }

    /**
     * Show the form for creating a new quote.
     */
    public function create()
    {
        $sellerId = auth('seller')->user()->id;
        $products = GetRfqProducts::run($sellerId);
        return View('vendor-views.quote.create',compact('products'));
    }

    /**
     * Store a newly created quote.
     */
    public function store(SourcingQuoteRequest $request)
    {
        $validated = $request->validated();
        $validated['price'] = round($validated['price'] * 100);
        $create = CreateQuote::run($validated, 'seller');

        if ($request->ajax()) {
            if ($create['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $create['message'],
                    'redirect' => route('vendor.sourcing.quote.index')
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $create['message']
            ], 422);
        }

        CreateQuote::run($validated);
        return redirect()->route('vendor.sourcing.quote.index')->with('success','Quote is created successfully');
    }

    /**
     * Display the specified quote.
     */
    public function show(string $id)
    {
        $quote = GetQuote::run($id);

        $rfq = SourcingRfq::with(['customer', 'quotes', 'inquiries'])
            ->find($quote->sourcing_rfq_id);

        return View('vendor-views.quote.view',compact('quote', 'rfq'));
    }

    /**
     * Show the form for editing the specified quote.
     */
    public function edit(string $id)
    {
        // Optional: Load edit view
        $quote = GetQuote::run($id);
        return View('vendor-views.quote.edit',compact('quote'));
    }

    /**
     * Update the specified quote.
     */
    public function update(SourcingQuoteRequest $request, string $id)
    {
        // This is your custom updateYourQuote logic
        $validated = $request->validated();
        $update = UpdateQuote::run($validated, $id);

        return redirect()->route('vendor.sourcing.quote.index')->with('success','Quote is updated successfully');
    }

    /**
     * Remove the specified quote.
     */
    public function destroy(string $id)
    {
        // Optional: Implement quote deletion
        DestroyQuote::run($id);
        return redirect()->route('vendor.sourcing.quote.index')->with('danger','Quote is deleted successfully');
    }

    public function approve(Request $request)
    {
        // approve fund
        $id = $request->id;
        $this->quotesRepo->approveQuote($id);

        return response()->json([
            'success' => true,
            'message' => "Quote approved."
        ]);
    }

    public function reject(Request $request)
    {
        $user = auth('seller')->user();

        $id = $request->id;

        $quote = SourcingQuote::with(['seller', 'rfq', 'product'])->findOrFail($id);

        if (!$quote) {
            return response()->json([
                'success' => false,
                'message' => "Quote not found."
            ], 404);
        }

        $rfq = $quote->rfq;
        $seller = $quote->seller;

        if ($rfq->customer_id !== $user->id) {
            throw new \Exception("Unauthorized action.");
        }

        $quote->status = QuoteStatus::REJECTED;
        $quote->save();

        $data = [
            'userName' => $seller['f_name'],
            'userType' => 'vendor',
            'seller' => $seller->toArray(),
            'quote' => $quote->toArray(),
            'rfq' => $rfq->toArray(),
            'templateName' => 'quote-rejected',
            'subject' => translate('Quotation not approved'),
            'title' =>  translate('Quotation not approved'),
        ];

        $notificationData = [
            'title' => translate('Quotation not approved'),
            'description' => translate('Your quotation for the product ') . $quote->product['name'] . translate(' has been rejected by the buyer.'),
            'image' => '',
        ];
        
        $notification = $this->notificationRepo->add(data: $this->notificationService->getNotificationAddData(request: $notificationData));

        $this->sendPushNotificationToTopic($notification);

        // try {
        //     $this->sendPushNotificationToTopic($notification);
        // } catch (\Exception $e) {
        //    // Toastr::warning(translate('push_notification_failed'));
        // }

        event(new QuoteStatusUpdateEvent(email: $seller['email'], data: $data));

        return response()->json([
            'success' => true,
            'message' => "Quote rejected."
        ]);
    }
}
