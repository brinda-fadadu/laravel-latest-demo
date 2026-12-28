<?php

namespace App\Actions\Sourcing;

use App\Models\SourcingQuote;
use Illuminate\Http\Request;
use Lorisleiva\Actions\Concerns\AsAction;

class GetQuotes
{
    use AsAction;
    
    protected $sourcingQuote;

    public function __construct()
    {
        $this->sourcingQuote = new SourcingQuote;
    }

    public function handle(int $sellerId = 0, Request $request)
    {
        $quotes = $this->sourcingQuote
            ->where('seller_id', $sellerId)
            ->with(['seller', 'rfq.inquiries', 'rfq.customer', 'seller.shop'])
            ->when(!empty($request['status']), function ($q) use ($request) {
                $q->where('status', $request['status']);
            })
            ->when(!empty($request['qty_type']), function ($q) use ($request) {
                $q->whereHas('rfq', function ($subQuery) use ($request) {
                    $subQuery->where('qty_type', $request['qty_type']);
                });
            })
            ->when(!empty($request['search']), function ($q) use ($request) {
                $q->whereHas('rfq', function ($subQuery) use ($request) {
                    $subQuery->where('product_name', 'like', '%' . $request['search'] . '%');
                });
            })
            ->orderBy('created_at', 'DESC');

        $dateType = $request?->from && $request->to ? 'custom_date' : 'this_year';
        
        return $quotes
            ->filterByDateRange($dateType, $request)
            ->paginate(10);
    }


    // public function handle(int $sellerId = 0, array $request = [])
    // {
    //     $query = SourcingQuote::query()
    //         ->leftJoin('sourcing_rfqs', 'sourcing_quotes.sourcing_rfq_id', '=', 'sourcing_rfqs.id')
    //         ->leftJoin('sourcing_inquiries as si', function ($join) use ($sellerId) {
    //             $join->on('sourcing_rfqs.id', '=', 'si.sourcing_rfq_id')
    //                  ->where('si.seller_id', '=', $sellerId);
    //         })
    //         ->where('sourcing_quotes.seller_id', $sellerId)
    //         ->select([
    //             'sourcing_quotes.price',
    //             'sourcing_quotes.image as quote_image',
    //             'sourcing_quotes.id as quote_id',
    //             'sourcing_rfqs.*',
    //         ])
    //         ->selectRaw('(SELECT COUNT(*) FROM sourcing_quotes sq WHERE sq.sourcing_rfq_id = sourcing_rfqs.id) as total_quotes')
    //         ->selectRaw('CASE WHEN si.id IS NOT NULL THEN 1 ELSE 0 END as inquired');

    //     // Filters
    //     $query->when(!empty($request['search']), function ($q) use ($request) {
    //         $q->where(function ($sub) use ($request) {
    //             $sub->where('sourcing_rfqs.detailed_requirements', 'like', '%' . $request['search'] . '%')
    //                 ->orWhere('sourcing_rfqs.product_name', 'like', '%' . $request['search'] . '%');
    //         });
    //     });

    //     $query->when(!empty($request['filter_by']), fn($q) =>
    //         $q->whereDate('sourcing_rfqs.date_required', $request['filter_by'])
    //     );

    //     $query->when(!empty($request['type']), fn($q) =>
    //         $q->where('sourcing_rfqs.qty_type', $request['type'])
    //     );

    //     $query->when(!empty($request['status']), fn($q) =>
    //         $q->where('sourcing_rfqs.status', $request['status'])
    //     );

    //     return $query->paginate(10)->appends($request);
    // }
}
