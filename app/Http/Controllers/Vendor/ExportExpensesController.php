<?php

namespace App\Http\Controllers\Vendor;

use App\Enums\ExportFileNames\Admin\Report;
use App\Enums\TransactionType;
use App\Exports\ExpensesReportExport;
use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportExpensesController extends Controller
{
    public function __invoke(Request $request)
    {
        $dateType = $request['date_type'] ?? 'this_year';
        $search = $request->input('search', null);
        
        $expenses = Transaction::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->whereIn('transaction_type', [TransactionType::FEE->value, TransactionType::PAYMENT->value])
            ->when(!auth('admin')->check(), fn($query) => $query->where('payer_id', auth('seller')->id()))
            ->filterByDateRange($dateType, $request)
            ->latest()
            ->get();

        $vendor = auth('admin')->check() ? null : Seller::find(auth('seller')->id());

        $data = [
            'data-from' => auth('admin')->check() ? 'admin' : 'vendor',
            'vendor' => $vendor,
            'search' => $request['search'],
            'from' => $request['from'],
            'to' => $request['to'],
            'dateType' => $dateType,
            'expenses' => $expenses,
            'userType' => auth('admin')->check() ? 'admin' : 'vendor'
        ];

        return Excel::download(
            new ExpensesReportExport($data), 
            Report::EXPENSE_REPORT_LIST
        );
    }
}
