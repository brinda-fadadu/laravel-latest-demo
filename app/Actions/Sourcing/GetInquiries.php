<?php

namespace App\Actions\Sourcing;

use App\Models\SourcingRfq;
use Lorisleiva\Actions\Concerns\AsAction;

class GetInquiries
{
    use AsAction;

    public function handle(int $userId = 0, int $sellerId = 0, array $request = [])
    {
        $query = SourcingRfq::query();

        // Always join inquiries to ensure only inquired RFQs are included
        $query->join('sourcing_inquiries as si', 'sourcing_rfqs.id', '=', 'si.sourcing_rfq_id');

        // Join again to count all inquiries for each RFQ (for UI display)
        $query->leftJoin('sourcing_inquiries as all_si', 'sourcing_rfqs.id', '=', 'all_si.sourcing_rfq_id');

        // Join with sellers to get seller names
        $query->leftJoin('sellers as s', 'si.seller_id', '=', 's.id')
            ->addSelect('s.name as seller_name'); // Add seller name to the select

        // Apply filters
        $query->when(!empty($userId), fn ($q) => $q->where('sourcing_rfqs.customer_id', $userId));
        $query->when(!empty($sellerId), fn ($q) => $q->where('si.seller_id', $sellerId));
        $query->when(!empty($request['search']), fn ($q) => $q->where('sourcing_rfqs.product_name', 'like', "%{$request['search']}%"));
        $query->when(!empty($request['filter_by']), fn ($q) => $q->whereDate('sourcing_rfqs.date_required', $request['filter_by']));
        $query->when(!empty($request['type']), fn ($q) => $q->where('sourcing_rfqs.qty_type', $request['type']));
        $query->when(!empty($request['status']), fn ($q) => $q->where('sourcing_rfqs.status', $request['status']));

        $query
            ->select('sourcing_rfqs.*')
            ->selectRaw('CONCAT_WS(" ", s.f_name, s.l_name) as seller_name')
            ->addSelect('si.seller_id')
            ->selectRaw('COUNT(all_si.id) as total_inquiries')
            ->selectRaw("CASE WHEN si.id IS NOT NULL THEN 1 ELSE 0 END as inquired")
            ->orderBy('created_at', 'DESC');

        if (empty($sellerId)) {
            $query->groupBy('sourcing_rfqs.id', 'si.seller_id', 's.f_name', 's.l_name');
        } else {
            $query->groupBy('sourcing_rfqs.id');
        }

        $rfqs = $query->paginate(10)->appends($request);

        return $rfqs;
    }

}
