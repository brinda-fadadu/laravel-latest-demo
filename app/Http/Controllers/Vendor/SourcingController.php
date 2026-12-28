<?php

namespace App\Http\Controllers\Vendor;

use App\Actions\Sourcing\CreateRfq;
use App\Actions\Sourcing\GetInquiries;
use App\Actions\Sourcing\GetRfqs;
use App\Actions\Sourcing\UpdateRfq;
use App\Contracts\Repositories\SourceQuotesRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Enums\ViewPaths\Vendor\Sourcing;
use App\Models\SourcingRfq;
use App\Http\Requests\Vendor\SourcingRfqRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SourcingController extends Controller
{
    protected $sourcingRfq;

    public function __construct(
        private readonly SourceQuotesRepositoryInterface $quotesRepo
    )
    {
        $this->sourcingRfq = new SourcingRfq;
    }

    public function getRfqs(Request $request)
    {
        $sellerId = auth('seller')->user()->id;

        $rfqs = GetRfqs::run(
            request: [
                'status'        => $request->filled('status') ? $request->input('status') : 'posted',
                'customer_type' => $request->filled('customer_type') ? $request->input('customer_type') : 'seller',
                'ownership'     => $request->filled('ownership') ? $request->input('ownership') : 'all',
                'search'        => $request->input('search'),
                'qty_type'      => $request->input('type', ''),
            ],
            sellerId: $sellerId
        );

        return view(Sourcing::RFQ[VIEW], compact('rfqs'));
    }

    public function show(string $id)
    {
        $rfq = $this->sourcingRfq
            ->with(['customer', 'quotes', 'inquiries', 'seller.shop'])
            ->find($id);

        return View('vendor-views.rfq.view',compact('rfq'));
    }

    public function get(string $id)
    {
        $rfq = $this->sourcingRfq
            ->with(['customer', 'quotes', 'inquiries'])
            ->withCount([
                'quotes as new_quotes' => function ($query) {
                     $query->where(function($q) {
                        $q->whereNull('sourcing_rfqs.last_checked')
                        ->orWhereRaw('sourcing_quotes.created_at > COALESCE(sourcing_rfqs.last_checked, sourcing_quotes.created_at)');
                    });
                },
                'quotes as approved_quotes' => function ($query) {
                    $query->where("status", "approved");
                },
                'quotes as rejected_quotes' => function ($query) {
                    $query->where("status", "rejected");
                },
                'quotes as total_quotes'
            ])
            ->find($id);

        $rfq->dynamic_full_path = !is_null($rfq->full_path) ? dynamicAsset(path: $rfq->full_path) : '';

        return $rfq;
    }

    public function create()
    {
        return View('vendor-views.rfq.create');
    }

    public function edit(string $id)
    {
        $rfq = SourcingRfq::findOrFail($id);

        return View('vendor-views.rfq.edit', compact('rfq'));
    }

    public function update(SourcingRfqRequest $request, string $id)
    {
        $validated = $request->validated();

        $update = UpdateRfq::run($validated, $id);
        $data = $update->getData();

        if ($request->wantsJson()) {
            return $update;
        }

        return redirect()
            ->route('vendor.sourcing.rfqs')
            ->with($data->success ? 'success' : 'error', $data->message);
    }

    public function store(SourcingRfqRequest $request)
    {
        $validated = $request->validated();

        $create = CreateRfq::run($validated, 'seller');
        
        return redirect()->route('vendor.sourcing.rfqs')->with($create['success'] ? 'success' : 'error', $create['message']);
    }

    public function quotations(string $id)
    {
        $quotes = $this->quotesRepo->getQuotations($id);
        
        $data = [];

        foreach ($quotes as $quote) {
            $producer = $quote->seller;

            $shipping_price = $quote->shipping_expense == 'excluded' ? $quote->product?->shipping_cost : 'Included';
            $size = $quote->product?->unit_value . " " . $quote->product?->unit;

            $categories_arr = $quote->product?->ordered_categories->pluck('name')->toArray();

            $data[] = [
                'quote_id' => $quote->id,
                'status' => $quote->status,
                'formatted_status' => ucfirst($quote->status),
                'shop' => $producer->shop->name ?? 'N/A',
                'shop_id' => $producer->shop->id ?? '',
                'ratings' => 'N/A',
                'producer' => $producer,
                'product' => '<a href="'.route('product',$quote->product?->slug).'" target="_blank">'.$quote->product?->name.'</a>' ?? 'N/A',
                'unit_price' => $quote->price ? ($quote->price / 100) : 'N/A',
                'shipping_price' => $shipping_price ?? 'N/A',
                'brief' => $quote->what_can_you_offer ?? 'N/A',
                'why_us' => $quote->why_you ?? 'N/A',
                'amount' => $quote->amount,
                'business_category_name' => $producer->shop?->businessCategory?->name,
                'primary_metric' => $producer->shop?->businessCategory?->primary_metric.':'.$producer->shop?->primary_metric,
                'secondary_metric' => $producer->shop?->businessCategory?->secondary_metric.':'.$producer->shop?->secondary_metric,
                'size' => $size ?? 'N/A',
                'business_years' => 'N/A',
                'type' => 'N/A',
                'production' => 'N/A',
                'categories' => $categories_arr ?? 'N/A',
                'certifications' => $producer->shop?->certificates->pluck('name')->toArray() ?? 'N/A',
                // 'button_html' => 'N/A',
                'user' => $quote->rfq?->customer,
                'status' => $quote->status,
            ];
        }

        return $data;
    }
}
