<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\BaseController;
use App\Enums\ExportFileNames\Admin\Report;
use App\Models\Order;
use App\Models\OrderTransaction;
use App\Utils\Helpers;
use App\Utils\BackEndHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends BaseController
{
    /**
     * @param Request|null $request
     * @param string|null $type
     * @return View Index function is the starting point of a controller
     * Index function is the starting point of a controller
     */
    public function index(Request|null $request, string $type = null): View
    {
        return $this->getView();
    }

    public function getView(): View
    {
        $canDisplayOrderSetting = true; // Modify as needed
        return view('vendor.report.index', compact('canDisplayOrderSetting'));
    }

    public function earning_index(Request $request)
    {
        $from = $request['from'];
        $to = $request['to'];
        $date_type = $request['date_type'] ?? 'this_year';
        
        $shop_id = auth('seller')->id();
        
        // Get earning data for the vendor
        $seller_data = [];
        $seller_earnings = OrderTransaction::where(['seller_id' => $shop_id, 'status' => 'disburse'])
            ->select(
                DB::raw('IFNULL(sum(seller_amount),0) as sums'),
                DB::raw('YEAR(created_at) year, MONTH(created_at) month')
            );
        
        // Apply date filtering
        if ($date_type == 'this_year') {
            $seller_earnings = $seller_earnings->whereYear('created_at', date('Y'));
        } elseif ($date_type == 'this_month') {
            $seller_earnings = $seller_earnings->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'));
        } elseif ($date_type == 'this_week') {
            $seller_earnings = $seller_earnings->whereBetween(
                'created_at', 
                [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]
            );
        } elseif ($date_type == 'custom_date' && !is_null($from) && !is_null($to)) {
            $seller_earnings = $seller_earnings->whereDate('created_at', '>=', $from)
                ->whereDate('created_at', '<=', $to);
        }
        
        $seller_earnings = $seller_earnings->groupBy('year', 'month')->get()->toArray();
        
        // Format data for view
        foreach ($seller_earnings as $earning) {
            $seller_data[] = [
                'month' => $earning['month'],
                'year' => $earning['year'],
                'earnings' => $earning['sums'],
            ];
        }
        
        return view('vendor.report.earning', compact('seller_data', 'date_type', 'from', 'to'));
    }

    public function set_date(Request $request)
    {
        session()->put('vendor_report_date', $request['date_type']);
        return response()->json(['success' => 1]);
    }
}