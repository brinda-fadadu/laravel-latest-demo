<?php

namespace App\Actions\Sourcing;

use App\Models\SourcingRfq;
use App\Models\Seller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Lorisleiva\Actions\Concerns\AsAction;
use Illuminate\Pagination\LengthAwarePaginator;

class GetRfqs
{
    use AsAction;
    
    protected $model;
    
    public function __construct()
    {
        $this->model = new SourcingRfq;
    }

    public function handle(int $userId = 0, int $sellerId = 0, array $request = []): LengthAwarePaginator
    {
        $auth_class = (isset($request['customer_type']) && $request['customer_type'] === 'seller') ? Seller::class : User::class;
        $auth_id = (isset($request['customer_type']) && $request['customer_type'] === 'seller') ? auth('seller')->user()->id : auth('customer')->user()->id;

        $rfqs = $this->model
            ->with('customer')
            ->whereDoesntHave('quotes', function ($query) use ($sellerId) {
                $query->where('seller_id', $sellerId);
            })
            ->when($userId, function ($query) use ($userId, $auth_class) {
                $query->where('customer_id', $userId)->where('customer_type', $auth_class);
            })
            ->select('*')
            ->selectRaw('
                (customer_id = ? AND customer_type = ?) as is_owned
            ', [$auth_id, $auth_class])
            ->withCount([
                'quotes as new_quotes' => function ($query) {
                     $query->where(function($q) {
                        $q->whereNull('sourcing_rfqs.last_checked')
                        ->orWhereRaw('sourcing_quotes.created_at > COALESCE(sourcing_rfqs.last_checked, sourcing_quotes.created_at)');
                    });
                },
                'quotes as approved_quotes' => function ($query) {
                    $query->whereRaw('LOWER(status) = ?', ['approved']);
                },
                'quotes as rejected_quotes' => function ($query) {
                    $query->whereRaw('LOWER(status) = ?', ['rejected']);
                },
                'quotes as total_quotes'
            ])
            ->when(!empty($request['ownership']) && $request['ownership'] !== 'all', function ($query) use ($request, $auth_id, $auth_class) {
                if ($request['ownership'] === 'my_requests') {
                    $query->where('customer_id', $auth_id)
                        ->where('customer_type', $auth_class);
                } elseif ($request['ownership'] === 'not_owned') {
                    $query->where(function ($q) use ($auth_id, $auth_class) {
                        $q->where('customer_id', '!=', $auth_id)
                        ->orWhere('customer_type', '!=', $auth_class);
                    });
                }
            })
            ->when(!empty($request['status']), function ($q) use ($request) {
                $q->whereRaw('LOWER(status) = ?', [$request['status']]);
            })->when(!empty($request['search']), function ($q) use ($request) {
                $q->where('product_name', 'like', '%' . $request['search'] . '%');
            })->when(!empty($request['qty_type']), function ($q) use ($request) {
                $q->where('qty_type', $request['qty_type']);
            })
            ->orderBy('created_at', 'DESC');

        $perPage = $request['per_page'] ?? 10;

        return $rfqs->paginate($perPage);
    }
}
